<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\ShippingMethod;
use App\Models\ShippingZone;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class ShippingService
{
    public function activeMethods(): Collection
    {
        return ShippingMethod::query()
            ->where('is_active', true)
            ->ordered()
            ->get();
    }

    public function activeZones(): Collection
    {
        return ShippingZone::query()
            ->where('is_active', true)
            ->orderBy('department')
            ->orderBy('province')
            ->orderBy('district')
            ->get();
    }

    public function resolveCheckoutMethod(?int $shippingMethodId = null, ?string $legacyDeliveryMethod = null): ShippingMethod
    {
        if ($shippingMethodId) {
            $method = ShippingMethod::query()
                ->whereKey($shippingMethodId)
                ->where('is_active', true)
                ->first();

            if ($method) {
                return $method;
            }
        }

        $type = $legacyDeliveryMethod === 'recojo_tienda'
            ? ShippingMethod::TYPE_PICKUP
            : ShippingMethod::TYPE_DELIVERY;

        $method = ShippingMethod::query()
            ->where('is_active', true)
            ->where('type', $type)
            ->ordered()
            ->first();

        if (! $method) {
            $method = ShippingMethod::query()->where('is_active', true)->ordered()->first();
        }

        if (! $method) {
            throw ValidationException::withMessages([
                'shipping_method_id' => 'No hay metodos de envio activos en este momento.',
            ]);
        }

        return $method;
    }

    public function quote(Cart $cart, ShippingMethod $method, array $address = []): array
    {
        $subtotal = (float) $cart->subtotal;
        $discount = (float) $cart->discount_amount;
        $taxableSubtotal = round(max($subtotal - $discount, 0), 2);

        if ($method->type === ShippingMethod::TYPE_PICKUP) {
            return [
                'method' => $method,
                'zone' => null,
                'shipping_cost' => 0.0,
                'delivery_estimate' => $method->estimated_time,
            ];
        }

        $department = $this->normalize($address['department'] ?? null);
        $province = $this->normalize($address['province'] ?? null);
        $district = $this->normalize($address['district'] ?? null);

        $zone = $this->resolveZone($department, $province, $district);
        $cost = $zone ? (float) $zone->cost : (float) $method->base_cost;
        $freeFrom = $zone?->free_from !== null ? (float) $zone->free_from : (float) ($method->free_from ?? 0);

        if ($freeFrom > 0 && $taxableSubtotal >= $freeFrom) {
            $cost = 0.0;
        }

        return [
            'method' => $method,
            'zone' => $zone,
            'shipping_cost' => round($cost, 2),
            'delivery_estimate' => $method->estimated_time,
        ];
    }

    public function resolveZone(?string $department, ?string $province = null, ?string $district = null): ?ShippingZone
    {
        if (! $department) {
            return null;
        }

        $zones = ShippingZone::query()
            ->where('is_active', true)
            ->whereRaw('LOWER(department) = ?', [mb_strtolower($department)])
            ->get();

        if ($zones->isEmpty()) {
            return null;
        }

        $districtMatch = $zones
            ->first(fn (ShippingZone $zone) => $zone->district && mb_strtolower((string) $zone->district) === mb_strtolower((string) $district));

        if ($districtMatch) {
            return $districtMatch;
        }

        $provinceMatch = $zones
            ->first(fn (ShippingZone $zone) => $zone->province && mb_strtolower((string) $zone->province) === mb_strtolower((string) $province) && ! $zone->district);

        if ($provinceMatch) {
            return $provinceMatch;
        }

        return $zones->first(fn (ShippingZone $zone) => ! $zone->province && ! $zone->district)
            ?: $zones->first();
    }

    private function normalize(?string $value): ?string
    {
        $value = trim((string) $value);

        return $value !== '' ? $value : null;
    }
}
