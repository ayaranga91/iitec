<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class QueueMonitorService
{
    public function summary(): array
    {
        return [
            'pending_jobs' => DB::table('jobs')->count(),
            'failed_jobs' => DB::table('failed_jobs')->count(),
            'latest_failed' => DB::table('failed_jobs')->latest('failed_at')->limit(5)->get()->map(fn ($job) => $this->mapFailedJob($job)),
        ];
    }

    public function pendingJobs(int $limit = 15): Collection
    {
        return DB::table('jobs')
            ->latest('id')
            ->limit($limit)
            ->get()
            ->map(function ($job) {
                $payload = $this->decodePayload($job->payload);

                return (object) [
                    'id' => $job->id,
                    'queue' => $job->queue,
                    'attempts' => $job->attempts,
                    'reserved_at' => $job->reserved_at,
                    'created_at' => $job->created_at,
                    'display_name' => $payload['displayName'] ?? ($payload['job'] ?? 'Trabajo en cola'),
                ];
            });
    }

    public function failedJobs(int $limit = 25): Collection
    {
        return DB::table('failed_jobs')
            ->latest('failed_at')
            ->limit($limit)
            ->get()
            ->map(fn ($job) => $this->mapFailedJob($job));
    }

    public function failedJob(string $uuid): ?object
    {
        $job = DB::table('failed_jobs')->where('uuid', $uuid)->first();

        return $job ? $this->mapFailedJob($job) : null;
    }

    public function retry(string $uuid): void
    {
        Artisan::call('queue:retry', ['id' => [$uuid]]);

        if (Artisan::output() === '' && DB::table('failed_jobs')->where('uuid', $uuid)->exists()) {
            throw new RuntimeException('No se pudo reintentar el job fallido.');
        }
    }

    public function forget(string $uuid): void
    {
        Artisan::call('queue:forget', ['id' => $uuid]);

        if (DB::table('failed_jobs')->where('uuid', $uuid)->exists()) {
            throw new RuntimeException('No se pudo eliminar el job fallido.');
        }
    }

    private function mapFailedJob(object $job): object
    {
        $payload = $this->decodePayload($job->payload);

        return (object) [
            'id' => $job->id,
            'uuid' => $job->uuid,
            'connection' => $job->connection,
            'queue' => $job->queue,
            'failed_at' => $job->failed_at,
            'display_name' => $payload['displayName'] ?? ($payload['job'] ?? 'Trabajo fallido'),
            'exception' => $job->exception,
            'payload' => $payload,
        ];
    }

    private function decodePayload(string $payload): array
    {
        $decoded = json_decode($payload, true);

        return is_array($decoded) ? $decoded : [];
    }
}
