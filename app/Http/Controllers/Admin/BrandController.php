<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBrandRequest;
use App\Http\Requests\Admin\UpdateBrandRequest;
use App\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function index(Request $request): View
    {
        $brands = Brand::query()
            ->withCount('products')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = trim((string) $request->string('q'));

                $query->where(function ($builder) use ($term) {
                    $builder
                        ->where('name', 'like', "%{$term}%")
                        ->orWhere('slug', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('is_active', $request->string('status') === 'active');
            })
            ->when($request->filled('visibility'), function ($query) use ($request) {
                match ((string) $request->string('visibility')) {
                    'home' => $query->where('show_in_home', true),
                    'menu' => $query->where('show_in_menu', true),
                    default => null,
                };
            })
            ->ordered()
            ->paginate(12)
            ->withQueryString();

        return view('admin.brands.index', [
            'brands' => $brands,
            'filters' => $request->only(['q', 'status', 'visibility']),
        ]);
    }

    public function create(): View
    {
        return view('admin.brands.create', [
            'brand' => new Brand(['is_active' => true, 'show_in_home' => false, 'show_in_menu' => false, 'home_order' => 0]),
        ]);
    }

    public function store(StoreBrandRequest $request): RedirectResponse
    {
        $data = $this->payload($request);

        $brand = Brand::create($data);

        if (blank($brand->canonical_url)) {
            $brand->update(['canonical_url' => url('/marca/'.$brand->slug)]);
        }

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'Marca creada correctamente.');
    }

    public function edit(Brand $brand): View
    {
        return view('admin.brands.edit', compact('brand'));
    }

    public function update(UpdateBrandRequest $request, Brand $brand): RedirectResponse
    {
        $brand->update($this->payload($request, $brand));

        if (blank($brand->canonical_url)) {
            $brand->update(['canonical_url' => url('/marca/'.$brand->slug)]);
        }

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'Marca actualizada correctamente.');
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        if ($brand->products()->exists()) {
            return back()->with('error', 'No se puede eliminar una marca con productos asociados.');
        }

        $this->deleteIfExists($brand->logo);
        $this->deleteIfExists($brand->banner);
        $this->deleteIfExists($brand->og_image);
        $brand->delete();

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'Marca eliminada correctamente.');
    }

    public function toggle(Brand $brand): RedirectResponse
    {
        $brand->update(['is_active' => ! $brand->is_active]);

        return back()->with('success', 'Estado de la marca actualizado.');
    }

    private function payload(StoreBrandRequest|UpdateBrandRequest $request, ?Brand $brand = null): array
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $this->deleteIfExists($brand?->logo);
            $data['logo'] = $request->file('logo')->store('brands', 'public');
        } else {
            unset($data['logo']);
        }

        if ($request->hasFile('banner')) {
            $this->deleteIfExists($brand?->banner);
            $data['banner'] = $request->file('banner')->store('brands/banners', 'public');
        } else {
            unset($data['banner']);
        }

        if ($request->hasFile('og_image')) {
            $this->deleteIfExists($brand?->og_image);
            $data['og_image'] = $request->file('og_image')->store('brands/og', 'public');
        } else {
            unset($data['og_image']);
        }

        return $data;
    }

    private function deleteIfExists(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
