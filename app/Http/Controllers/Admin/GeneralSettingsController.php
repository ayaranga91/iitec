<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateGeneralSettingsRequest;
use App\Services\GeneralSettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GeneralSettingsController extends Controller
{
    public function edit(Request $request, GeneralSettingsService $generalSettings): View
    {
        abort_unless($request->user()?->hasAnyRole(['super_admin', 'admin']), 403);

        return view('admin.settings.general', [
            'settings' => $generalSettings->all(),
            'company' => $generalSettings->publicData(),
        ]);
    }

    public function update(
        UpdateGeneralSettingsRequest $request,
        GeneralSettingsService $generalSettings
    ): RedirectResponse {
        $payload = [];

        foreach (array_keys($generalSettings->defaults()) as $key) {
            $payload[$key] = $request->input($key);
        }

        $generalSettings->update(
            $payload,
            $request->file('company.logo_main'),
            $request->file('company.logo_light'),
            $request->file('company.favicon')
        );

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Configuracion general actualizada correctamente.');
    }
}
