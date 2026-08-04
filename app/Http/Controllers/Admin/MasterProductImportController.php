<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MasterProductImportApplyRequest;
use App\Http\Requests\Admin\MasterProductImportUploadRequest;
use App\Services\MasterProductImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MasterProductImportController extends Controller
{
    public function index(MasterProductImportService $service): View
    {
        return view('admin.master-import.index', [
            'options' => $service->adminOptions(),
        ]);
    }

    public function template(Request $request, MasterProductImportService $service): StreamedResponse
    {
        $withExample = $request->boolean('example') || (bool) $request->route('example');
        $csv = $service->exportTemplateCsv($withExample);
        $fileName = $withExample
            ? 'plantilla-importador-maestro-productos-ejemplo.csv'
            : 'plantilla-importador-maestro-productos.csv';

        return response()->streamDownload(function () use ($csv) {
            echo $csv;
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function preview(MasterProductImportUploadRequest $request, MasterProductImportService $service): View
    {
        try {
            $options = $request->safe()->except(['file', 'pasted_text']);
            $preview = $request->hasFile('file')
                ? $service->preview($request->file('file'), $options)
                : $service->previewFromPastedText((string) $request->input('pasted_text'), $options);
        } catch (RuntimeException $exception) {
            abort(422, $exception->getMessage());
        }

        return view('admin.master-import.preview', $preview);
    }

    public function apply(MasterProductImportApplyRequest $request, MasterProductImportService $service): RedirectResponse
    {
        try {
            $run = $service->apply($request->validated('token'), $request->user());
        } catch (RuntimeException $exception) {
            return redirect()
                ->route('admin.master-import.index')
                ->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('admin.master-import.index')
            ->with('success', "Importación completada. {$run->created_count} creados y {$run->updated_count} actualizados.");
    }
}
