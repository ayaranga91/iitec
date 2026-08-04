<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBannerRequest;
use App\Http\Requests\Admin\UpdateBannerRequest;
use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function index(Request $request): View
    {
        $banners = Banner::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = trim((string) $request->string('q'));

                $query->where(function ($builder) use ($term) {
                    $builder
                        ->where('title', 'like', "%{$term}%")
                        ->orWhere('subtitle', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('placement'), fn ($query) => $query->where('placement', (string) $request->string('placement')))
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('is_active', $request->string('status') === 'active');
            })
            ->ordered()
            ->paginate(12)
            ->withQueryString();

        return view('admin.banners.index', [
            'banners' => $banners,
            'filters' => $request->only(['q', 'placement', 'status']),
            'placements' => Banner::placements(),
        ]);
    }

    public function create(): View
    {
        return view('admin.banners.create', [
            'banner' => new Banner([
                'placement' => Banner::PLACEMENT_HERO,
                'is_active' => true,
                'sort_order' => 0,
            ]),
            'placements' => Banner::placements(),
        ]);
    }

    public function store(StoreBannerRequest $request): RedirectResponse
    {
        Banner::create($this->payload($request));

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner creado correctamente.');
    }

    public function edit(Banner $banner): View
    {
        return view('admin.banners.edit', [
            'banner' => $banner,
            'placements' => Banner::placements(),
        ]);
    }

    public function update(UpdateBannerRequest $request, Banner $banner): RedirectResponse
    {
        $banner->update($this->payload($request, $banner));

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner actualizado correctamente.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $this->deleteIfExists($banner->image);
        $banner->delete();

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner eliminado correctamente.');
    }

    public function toggle(Banner $banner): RedirectResponse
    {
        $banner->update(['is_active' => ! $banner->is_active]);

        return back()->with('success', 'Estado del banner actualizado.');
    }

    private function payload(StoreBannerRequest|UpdateBannerRequest $request, ?Banner $banner = null): array
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $this->deleteIfExists($banner?->image);
            $data['image'] = $request->file('image')->store('banners', 'public');
        } else {
            unset($data['image']);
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
