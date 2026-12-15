<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OwnerPaymentMethodController extends Controller
{
    public function index(): View
    {
        return view('pages.payment-methods.index', [
            'bankAccounts' => PaymentMethod::query()->where('type', 'transfer')->orderBy('bank_name')->get(),
            'qris' => PaymentMethod::query()->where('type', 'qris')->first(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:transfer,qris'],
            'bank_name' => ['required_if:type,transfer', 'nullable', 'string', 'max:100'],
            'account_number' => ['required_if:type,transfer', 'nullable', 'string', 'max:50'],
            'account_name' => ['required_if:type,transfer', 'nullable', 'string', 'max:120'],
            'image' => ['required_if:type,qris', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($validated['type'] === 'qris') {
            abort_if(PaymentMethod::query()->where('type', 'qris')->exists(), 422, 'QRIS sudah tersedia. Ubah gambar QRIS yang ada.');
            $validated['image_path'] = $request->file('image')->store('payment-methods', 'public');
        }

        unset($validated['image']);
        PaymentMethod::query()->create($validated);

        return redirect()->route('owner.payment-methods.index')->with('success', $validated['type'] === 'qris' ? 'Gambar QRIS berhasil ditambahkan.' : 'Rekening berhasil ditambahkan.');
    }

    public function update(Request $request, PaymentMethod $paymentMethod): RedirectResponse
    {
        if ($paymentMethod->type === 'transfer') {
            $validated = $request->validate([
                'bank_name' => ['required', 'string', 'max:100'],
                'account_number' => ['required', 'string', 'max:50'],
                'account_name' => ['required', 'string', 'max:120'],
            ]);
            $paymentMethod->update($validated);

            return redirect()->route('owner.payment-methods.index')->with('success', 'Rekening berhasil diperbarui.');
        }

        abort_unless($paymentMethod->type === 'qris', 404);
        $validated = $request->validate([
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($request->hasFile('image')) {
            $previousImage = $paymentMethod->image_path;
            $validated['image_path'] = $request->file('image')->store('payment-methods', 'public');
            $paymentMethod->update(['image_path' => $validated['image_path']]);

            if ($previousImage) {
                Storage::disk('public')->delete($previousImage);
            }
        }

        return redirect()->route('owner.payment-methods.index')->with('success', 'Gambar QRIS berhasil diperbarui.');
    }

    public function destroy(PaymentMethod $paymentMethod): RedirectResponse
    {
        $imagePath = $paymentMethod->image_path;
        $paymentMethod->delete();

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()->route('owner.payment-methods.index')->with('success', $paymentMethod->type === 'qris' ? 'Gambar QRIS berhasil dihapus.' : 'Rekening berhasil dihapus.');
    }
}
