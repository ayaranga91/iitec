<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSeoPageRequest;
use App\Http\Requests\Admin\UpdateSeoPageRequest;
use App\Models\SeoPage;
use App\Services\SeoPageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SeoPageController extends Controller
{
    public function index(Request $request, SeoPageService $seoPageService): View
    {
        $pages = SeoPage::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = trim((string) $request->string('q'));
                $query->where(fn ($builder) => $builder
                    ->where('title', 'like', "%{$term}%")
                    ->orWhere('slug', 'like', "%{$term}%"));
            })
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->string('status') === 'active'))
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        return view('admin.seo-pages.index', [
            'pages' => $pages,
            'defaults' => $seoPageService->adminPages(),
            'filters' => $request->only(['q', 'status']),
        ]);
    }

    public function create(): View
    {
        return view('admin.seo-pages.create', [
            'page' => new SeoPage(['is_active' => true]),
        ]);
    }

    public function store(StoreSeoPageRequest $request): RedirectResponse
    {
        $page = SeoPage::create($this->payload($request));

        if (blank($page->canonical_url)) {
            $page->update(['canonical_url' => url('/'.$page->slug)]);
        }

        return redirect()->route('admin.seo.index')->with('success', 'Pagina SEO creada correctamente.');
    }

    public function edit(SeoPage $seoPage): View
    {
        return view('admin.seo-pages.edit', ['page' => $seoPage]);
    }

    public function update(UpdateSeoPageRequest $request, SeoPage $seoPage): RedirectResponse
    {
        $seoPage->update($this->payload($request, $seoPage));

        return redirect()->route('admin.seo.index')->with('success', 'Pagina SEO actualizada correctamente.');
    }

    public function destroy(SeoPage $seoPage): RedirectResponse
    {
        $this->deleteIfExists($seoPage->og_image);
        $seoPage->delete();

        return redirect()->route('admin.seo.index')->with('success', 'Pagina SEO eliminada correctamente.');
    }

    private function payload(StoreSeoPageRequest|UpdateSeoPageRequest $request, ?SeoPage $page = null): array
    {
        $data = $request->validated();

        if ($request->hasFile('og_image')) {
            $this->deleteIfExists($page?->og_image);
            $data['og_image'] = $request->file('og_image')->store('seo/pages', 'public');
        } else {
            unset($data['og_image']);
        }

        if (blank($data['canonical_url'] ?? null)) {
            $data['canonical_url'] = url('/'.$data['slug']);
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
