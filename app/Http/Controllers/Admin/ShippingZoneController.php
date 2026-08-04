<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreShippingZoneRequest;
use App\Http\Requests\Admin\UpdateShippingZoneRequest;
use App\Models\ShippingZone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShippingZoneController extends Controller
{
    public function index(Request $request): View
    {
        $zones = ShippingZone::query()
            ->when($request->filled('department'), fn ($query) => $query->where('department', 'like', '%'.$request->string('department').'%'))
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->string('status') === 'active'))
            ->orderBy('department')
            ->orderBy('province')
            ->orderBy('district')
            ->paginate(15)
            ->withQueryString();

        return view('admin.shipping-zones.index', [
            'zones' => $zones,
            'filters' => $request->only(['department', 'status']),
        ]);
    }

    public function create(): View
    {
        return view('admin.shipping-zones.create', [
            'shippingZone' => new ShippingZone([
                'cost' => 0,
                'is_active' => true,
            ]),
        ]);
    }

    public function store(StoreShippingZoneRequest $request): RedirectResponse
    {
        ShippingZone::query()->create($request->validated());

        return redirect()->route('admin.shipping-zones.index')->with('success', 'Zona de envio creada correctamente.');
    }

    public function edit(ShippingZone $shippingZone): View
    {
        return view('admin.shipping-zones.edit', compact('shippingZone'));
    }

    public function update(UpdateShippingZoneRequest $request, ShippingZone $shippingZone): RedirectResponse
    {
        $shippingZone->update($request->validated());

        return redirect()->route('admin.shipping-zones.index')->with('success', 'Zona de envio actualizada correctamente.');
    }

    public function destroy(ShippingZone $shippingZone): RedirectResponse
    {
        if ($shippingZone->orders()->exists()) {
            return back()->with('error', 'No se puede eliminar una zona usada en pedidos.');
        }

        $shippingZone->delete();

        return redirect()->route('admin.shipping-zones.index')->with('success', 'Zona de envio eliminada correctamente.');
    }

    public function toggle(ShippingZone $shippingZone): RedirectResponse
    {
        $shippingZone->update(['is_active' => ! $shippingZone->is_active]);

        return back()->with('success', 'Estado de la zona actualizado.');
    }
}
