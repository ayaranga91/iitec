<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCouponRequest;
use App\Http\Requests\Admin\UpdateCouponRequest;
use App\Models\Coupon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CouponController extends Controller
{
    public function index(Request $request): View
    {
        $coupons = Coupon::query()
            ->withCount('usages')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = trim((string) $request->string('q'));
                $query->where(fn ($builder) => $builder
                    ->where('code', 'like', "%{$term}%")
                    ->orWhere('name', 'like', "%{$term}%"));
            })
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->string('status') === 'active'))
            ->when($request->filled('validity'), function ($query) use ($request) {
                $now = now();
                $validity = (string) $request->string('validity');

                if ($validity === 'vigente') {
                    $query
                        ->where('is_active', true)
                        ->where(fn ($builder) => $builder->whereNull('starts_at')->orWhere('starts_at', '<=', $now))
                        ->where(fn ($builder) => $builder->whereNull('ends_at')->orWhere('ends_at', '>=', $now));
                }

                if ($validity === 'programado') {
                    $query->whereNotNull('starts_at')->where('starts_at', '>', $now);
                }

                if ($validity === 'vencido') {
                    $query->whereNotNull('ends_at')->where('ends_at', '<', $now);
                }
            })
            ->latest('updated_at')
            ->paginate(12)
            ->withQueryString();

        return view('admin.coupons.index', [
            'coupons' => $coupons,
            'filters' => $request->only(['q', 'status', 'validity']),
        ]);
    }

    public function create(): View
    {
        return view('admin.coupons.create', [
            'coupon' => new Coupon([
                'type' => Coupon::TYPE_PERCENT,
                'is_active' => true,
            ]),
        ]);
    }

    public function store(StoreCouponRequest $request): RedirectResponse
    {
        Coupon::query()->create($request->validated());

        return redirect()->route('admin.coupons.index')->with('success', 'Cupon creado correctamente.');
    }

    public function edit(Coupon $coupon): View
    {
        return view('admin.coupons.edit', [
            'coupon' => $coupon,
        ]);
    }

    public function update(UpdateCouponRequest $request, Coupon $coupon): RedirectResponse
    {
        $coupon->update($request->validated());

        return redirect()->route('admin.coupons.index')->with('success', 'Cupon actualizado correctamente.');
    }

    public function destroy(Coupon $coupon): RedirectResponse
    {
        if ($coupon->usages()->exists()) {
            return back()->with('error', 'No se puede eliminar un cupon con usos registrados.');
        }

        $coupon->delete();

        return redirect()->route('admin.coupons.index')->with('success', 'Cupon eliminado correctamente.');
    }

    public function toggle(Coupon $coupon): RedirectResponse
    {
        $coupon->update(['is_active' => ! $coupon->is_active]);

        return back()->with('success', 'Estado del cupon actualizado.');
    }
}
