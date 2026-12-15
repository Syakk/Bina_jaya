<?php

namespace App\Http\Controllers;

use App\Models\DeliveryLocation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CustomerDeliveryLocationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $request->user()->deliveryLocations()->create($validated);

        return redirect()->route('store.account')->with('success', 'Alamat pengiriman berhasil disimpan.');
    }

    public function update(Request $request, DeliveryLocation $deliveryLocation): RedirectResponse
    {
        $deliveryLocation = $request->user()->deliveryLocations()->findOrFail($deliveryLocation->id);
        $deliveryLocation->update($request->validate($this->rules()));

        return redirect()->route('store.account')->with('success', 'Alamat pengiriman berhasil diperbarui.');
    }

    public function destroy(Request $request, DeliveryLocation $deliveryLocation): RedirectResponse
    {
        $request->user()->deliveryLocations()->findOrFail($deliveryLocation->id)->delete();

        return redirect()->route('store.account')->with('success', 'Alamat pengiriman berhasil dihapus.');
    }

    /**
     * @return array<string, list<string>>
     */
    private function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:80'],
            'address' => ['required', 'string', 'max:500'],
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
        ];
    }
}
