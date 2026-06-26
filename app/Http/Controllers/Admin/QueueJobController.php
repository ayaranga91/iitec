<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\QueueMonitorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class QueueJobController extends Controller
{
    public function index(Request $request, QueueMonitorService $queueMonitor): View
    {
        abort_unless($request->user()?->hasAnyRole(['super_admin', 'admin']), 403);

        return view('admin.queues.index', [
            'summary' => $queueMonitor->summary(),
            'pendingJobs' => $queueMonitor->pendingJobs(),
            'failedJobs' => $queueMonitor->failedJobs(),
        ]);
    }

    public function show(Request $request, string $uuid, QueueMonitorService $queueMonitor): View
    {
        abort_unless($request->user()?->hasAnyRole(['super_admin', 'admin']), 403);

        $job = $queueMonitor->failedJob($uuid);
        abort_unless($job, 404);

        return view('admin.queues.show', [
            'job' => $job,
        ]);
    }

    public function retry(Request $request, string $uuid, QueueMonitorService $queueMonitor): RedirectResponse
    {
        abort_unless($request->user()?->hasAnyRole(['super_admin', 'admin']), 403);

        try {
            $queueMonitor->retry($uuid);

            return redirect()
                ->route('admin.queues.index')
                ->with('success', 'Job reenviado a la cola correctamente.');
        } catch (RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    public function destroy(Request $request, string $uuid, QueueMonitorService $queueMonitor): RedirectResponse
    {
        abort_unless($request->user()?->hasAnyRole(['super_admin', 'admin']), 403);

        try {
            $queueMonitor->forget($uuid);

            return redirect()
                ->route('admin.queues.index')
                ->with('success', 'Job fallido eliminado correctamente.');
        } catch (RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }
}
