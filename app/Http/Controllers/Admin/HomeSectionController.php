<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReorderHomeSectionsRequest;
use App\Http\Requests\Admin\StoreHomeSectionRequest;
use App\Http\Requests\Admin\UpdateHomeSectionRequest;
use App\Models\HomeSection;
use App\Services\HomeBuilderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HomeSectionController extends Controller
{
    public function __construct(private readonly HomeBuilderService $homeBuilderService)
    {
    }

    public function index(): View
    {
        $this->authorize('viewAny', HomeSection::class);

        return view('admin.home-builder.index', [
            'sections' => $this->homeBuilderService->adminSections(),
            'blocks' => $this->homeBuilderService->availableBlocks(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', HomeSection::class);

        return view('admin.home-builder.create', [
            'section' => new HomeSection([
                'is_active' => true,
                'visible_on_mobile' => true,
                'visible_on_desktop' => true,
                'padding' => 'normal',
                'margin_top' => 'normal',
                'margin_bottom' => 'normal',
                'settings' => [],
            ]),
            'options' => $this->homeBuilderService->formOptions(),
        ]);
    }

    public function store(StoreHomeSectionRequest $request): RedirectResponse
    {
        $section = $this->homeBuilderService->store($request->validated(), $request->user());

        return redirect()
            ->route('admin.home-builder.edit', $section)
            ->with('success', 'Bloque del Home creado correctamente.');
    }

    public function edit(HomeSection $homeSection): View
    {
        $this->authorize('update', $homeSection);

        return view('admin.home-builder.edit', [
            'section' => $homeSection->load('items'),
            'options' => $this->homeBuilderService->formOptions(),
        ]);
    }

    public function update(UpdateHomeSectionRequest $request, HomeSection $homeSection): RedirectResponse
    {
        $this->authorize('update', $homeSection);

        $this->homeBuilderService->update($homeSection, $request->validated());

        return redirect()
            ->route('admin.home-builder.edit', $homeSection)
            ->with('success', 'Bloque del Home actualizado.');
    }

    public function destroy(HomeSection $homeSection): RedirectResponse
    {
        $this->authorize('delete', $homeSection);

        $homeSection->delete();

        return redirect()
            ->route('admin.home-builder.index')
            ->with('success', 'Bloque eliminado del Home Builder.');
    }

    public function toggle(HomeSection $homeSection): RedirectResponse
    {
        $this->authorize('update', $homeSection);

        $homeSection->update(['is_active' => ! $homeSection->is_active]);

        return back()->with('success', 'Estado del bloque actualizado.');
    }

    public function duplicate(HomeSection $homeSection): RedirectResponse
    {
        $this->authorize('create', HomeSection::class);

        $copy = $this->homeBuilderService->duplicate($homeSection->load('items'));

        return redirect()
            ->route('admin.home-builder.edit', $copy)
            ->with('success', 'Bloque duplicado correctamente.');
    }

    public function move(HomeSection $homeSection, string $direction): RedirectResponse
    {
        $this->authorize('update', $homeSection);

        if (! in_array($direction, ['up', 'down'], true)) {
            abort(404);
        }

        $this->homeBuilderService->move($homeSection, $direction);

        return back()->with('success', 'Orden del bloque actualizado.');
    }

    public function reorder(ReorderHomeSectionsRequest $request): RedirectResponse
    {
        $this->authorize('update', new HomeSection());

        $this->homeBuilderService->reorder($request->validated('order'));

        return back()->with('success', 'Orden del Home actualizado.');
    }

    public function preview(HomeSection $homeSection): View
    {
        $this->authorize('view', $homeSection);

        return view('admin.home-builder.preview', [
            'section' => $homeSection->load('items'),
            'payload' => $this->homeBuilderService->payload($homeSection->load('items')),
        ]);
    }
}
