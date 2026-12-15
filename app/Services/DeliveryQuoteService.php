<?php

namespace App\Services;

use App\Models\DeliveryPricingSetting;

class DeliveryQuoteService
{
    /**
     * @return array{distance_km: float, fee: int, tier: string}|null
     */
    public function quote(DeliveryPricingSetting $settings, float $distanceKm): ?array
    {
        $roundedDistance = round($distanceKm, 2);

        if ($distanceKm <= 3) {
            return ['distance_km' => $roundedDistance, 'fee' => (int) $settings->fee_up_to_3_km, 'tier' => 'Sampai 3 km'];
        }

        if ($distanceKm <= 8 && $settings->fee_up_to_8_km !== null) {
            return ['distance_km' => $roundedDistance, 'fee' => (int) $settings->fee_up_to_8_km, 'tier' => 'Lebih dari 3 sampai 8 km'];
        }

        if ($distanceKm <= 15 && $settings->fee_up_to_15_km !== null) {
            return ['distance_km' => $roundedDistance, 'fee' => (int) $settings->fee_up_to_15_km, 'tier' => 'Lebih dari 8 sampai 15 km'];
        }

        return null;
    }
}
