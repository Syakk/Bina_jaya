<?php

namespace App\Http\Controllers;

use App\Models\DeliveryPricingSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OwnerDeliveryPricingController extends Controller
{
    public function index(): View
    {
        return view('pages.delivery-pricing.index', [
            'settings' => DeliveryPricingSetting::query()->firstOrFail(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'origin_latitude' => ['required', 'numeric', 'between:-90,90'],
            'origin_longitude' => ['required', 'numeric', 'between:-180,180'],
            'google_maps_url' => ['nullable', 'url', 'max:2048'],
            'fee_up_to_3_km' => ['required', 'integer', 'min:0'],
            'fee_up_to_8_km' => ['nullable', 'integer', 'min:0'],
            'fee_up_to_15_km' => ['nullable', 'integer', 'min:0'],
        ]);

        if (filled($validated['google_maps_url'] ?? null)) {
            $coordinates = $this->coordinatesFromGoogleMapsUrl($validated['google_maps_url']);
            if ($coordinates === null) {
                return back()->withErrors(['google_maps_url' => 'Koordinat tidak ditemukan. Gunakan tautan Google Maps lengkap yang memuat titik koordinat.'])->withInput();
            }

            $validated['origin_latitude'] = $coordinates['latitude'];
            $validated['origin_longitude'] = $coordinates['longitude'];
        }

        unset($validated['google_maps_url']);

        DeliveryPricingSetting::query()->firstOrFail()->update($validated);

        return redirect()->route('owner.delivery-pricing.index')->with('success', 'Pengaturan ongkir berhasil disimpan.');
    }

    /**
     * @return array{latitude: float, longitude: float}|null
     */
    private function coordinatesFromGoogleMapsUrl(string $url): ?array
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        if (! in_array($host, ['google.com', 'www.google.com', 'maps.google.com', 'maps.app.goo.gl', 'goo.gl'], true)) {
            return null;
        }

        $decodedUrl = urldecode($url);
        if (preg_match_all('/!3d(-?\d+(?:\.\d+)?)!4d(-?\d+(?:\.\d+)?)/', $decodedUrl, $matches, PREG_SET_ORDER) > 0) {
            $lastPlaceCoordinates = end($matches);
            $coordinates = $this->validatedCoordinates((float) $lastPlaceCoordinates[1], (float) $lastPlaceCoordinates[2]);
            if ($coordinates !== null) {
                return $coordinates;
            }
        }

        $patterns = [
            '/(?:[?&](?:q|query|ll|center)=)(-?\d+(?:\.\d+)?)(?:%2C|,|%252C)(-?\d+(?:\.\d+)?)/i',
            '/@(-?\d+(?:\.\d+)?),\s*(-?\d+(?:\.\d+)?)/',
        ];
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $decodedUrl, $matches) === 1) {
                return $this->validatedCoordinates((float) $matches[1], (float) $matches[2]);
            }
        }

        return null;
    }

    /**
     * @return array{latitude: float, longitude: float}|null
     */
    private function validatedCoordinates(float $latitude, float $longitude): ?array
    {
        if ($latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180) {
            return null;
        }

        return ['latitude' => $latitude, 'longitude' => $longitude];
    }
}
