<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PaymentSettingsService
{
    public function __construct(
        private readonly SettingService $settings,
    ) {
    }

    public function defaults(): array
    {
        return [
            'payment.methods.contra_entrega.active' => true,
            'payment.methods.transferencia_bancaria.active' => true,
            'payment.methods.yape.active' => true,
            'payment.methods.plin.active' => true,
            'payment.transfer.bank' => 'BCP',
            'payment.transfer.account_holder' => config('app.name', 'IITEC'),
            'payment.transfer.account_number' => '',
            'payment.transfer.cci' => '',
            'payment.transfer.currency' => 'PEN',
            'payment.transfer.instructions' => 'Realiza la transferencia y adjunta tu comprobante para validar el pago.',
            'payment.yape.number' => '',
            'payment.yape.account_holder' => config('app.name', 'IITEC'),
            'payment.yape.qr_path' => null,
            'payment.plin.number' => '',
            'payment.plin.account_holder' => config('app.name', 'IITEC'),
            'payment.plin.qr_path' => null,
            'notifications.admin_email' => config('mail.from.address'),
            'notifications.customer_order_created' => true,
            'notifications.customer_payment_approved' => true,
            'notifications.customer_payment_rejected' => true,
            'notifications.customer_order_status_changed' => true,
            'notifications.customer_order_cancelled' => true,
            'notifications.admin_order_created' => true,
            'notifications.admin_payment_proof_uploaded' => true,
        ];
    }

    public function get(string $key): mixed
    {
        return $this->settings->get($key, $this->defaults()[$key] ?? null);
    }

    public function all(): array
    {
        $data = [];

        foreach ($this->defaults() as $key => $default) {
            $data[$key] = $this->settings->get($key, $default);
        }

        return $data;
    }

    public function activeMethodKeys(): array
    {
        return collect($this->methodDefinitions())
            ->filter(fn (array $method) => (bool) $method['active'])
            ->keys()
            ->values()
            ->all();
    }

    public function methodDefinitions(): array
    {
        return [
            'contra_entrega' => [
                'label' => 'Contra entrega',
                'active' => (bool) $this->get('payment.methods.contra_entrega.active'),
                'description' => 'Paga al recibir tu pedido.',
                'instructions' => 'Te contactaremos para coordinar la entrega y el pago final.',
                'accent' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
                'qr_path' => null,
                'meta' => [],
            ],
            'transferencia_bancaria' => [
                'label' => 'Transferencia bancaria',
                'active' => (bool) $this->get('payment.methods.transferencia_bancaria.active'),
                'description' => 'Transfiere desde tu banco y adjunta el comprobante.',
                'instructions' => (string) $this->get('payment.transfer.instructions'),
                'accent' => 'border-sky-200 bg-sky-50 text-sky-800',
                'qr_path' => null,
                'meta' => [
                    'Banco' => (string) $this->get('payment.transfer.bank'),
                    'Titular' => (string) $this->get('payment.transfer.account_holder'),
                    'Cuenta' => (string) $this->get('payment.transfer.account_number'),
                    'CCI' => (string) $this->get('payment.transfer.cci'),
                    'Moneda' => (string) $this->get('payment.transfer.currency'),
                ],
            ],
            'yape' => [
                'label' => 'Yape',
                'active' => (bool) $this->get('payment.methods.yape.active'),
                'description' => 'Escanea el QR o usa el numero configurado.',
                'instructions' => 'Adjunta el comprobante luego de realizar el pago por Yape.',
                'accent' => 'border-violet-200 bg-violet-50 text-violet-800',
                'qr_path' => $this->assetPath($this->get('payment.yape.qr_path')),
                'meta' => [
                    'Numero' => (string) $this->get('payment.yape.number'),
                    'Titular' => (string) $this->get('payment.yape.account_holder'),
                ],
            ],
            'plin' => [
                'label' => 'Plin',
                'active' => (bool) $this->get('payment.methods.plin.active'),
                'description' => 'Muestra el QR o usa el numero de Plin.',
                'instructions' => 'Adjunta el comprobante luego de realizar el pago por Plin.',
                'accent' => 'border-fuchsia-200 bg-fuchsia-50 text-fuchsia-800',
                'qr_path' => $this->assetPath($this->get('payment.plin.qr_path')),
                'meta' => [
                    'Numero' => (string) $this->get('payment.plin.number'),
                    'Titular' => (string) $this->get('payment.plin.account_holder'),
                ],
            ],
        ];
    }

    public function update(array $payload, ?UploadedFile $yapeQr = null, ?UploadedFile $plinQr = null): void
    {
        $current = $this->all();

        if ($yapeQr) {
            $this->deleteIfExists($current['payment.yape.qr_path'] ?? null);
            $payload['payment.yape.qr_path'] = $yapeQr->store('payments/settings', 'public');
        } else {
            $payload['payment.yape.qr_path'] = $current['payment.yape.qr_path'] ?? null;
        }

        if ($plinQr) {
            $this->deleteIfExists($current['payment.plin.qr_path'] ?? null);
            $payload['payment.plin.qr_path'] = $plinQr->store('payments/settings', 'public');
        } else {
            $payload['payment.plin.qr_path'] = $current['payment.plin.qr_path'] ?? null;
        }

        $normalized = [];

        foreach ($this->defaults() as $key => $default) {
            $value = array_key_exists($key, $payload)
                ? $payload[$key]
                : data_get($payload, $key, $current[$key] ?? $default);

            if (is_bool($default)) {
                $normalized[$key] = filter_var($value, FILTER_VALIDATE_BOOL);
                continue;
            }

            $normalized[$key] = is_string($value) ? trim($value) : $value;
        }

        $this->settings->putMany($normalized);
    }

    public function isNotificationEnabled(string $key): bool
    {
        return (bool) $this->get('notifications.'.$key);
    }

    public function adminNotificationEmail(): ?string
    {
        $email = trim((string) $this->get('notifications.admin_email'));

        return $email !== '' ? $email : null;
    }

    private function assetPath(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return Storage::disk('public')->url($path);
    }

    private function deleteIfExists(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
