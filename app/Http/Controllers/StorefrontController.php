<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DeliveryPricingSetting;
use App\Models\PaymentMethod;
use App\Models\StoreOrder;
use App\Services\DeliveryDistanceCalculator;
use App\Services\DeliveryQuoteService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function home(): View
    {
        $products = Schema::hasTable('barangs') ? $this->products()->latest()->take(4)->get()->map(fn (Barang $barang): array => [
            'slug' => $barang->id,
            'name' => $barang->nama_barang,
            'category' => $barang->kategori ?: 'Material bangunan',
            'price' => $barang->harga_jual,
            'unit' => $barang->satuan,
            'stock' => $barang->stok,
            'image' => $this->productImage($barang),
        ]) : collect();

        return view('store.home', compact('products'));
    }

    public function catalog(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:120'],
            'brand' => ['nullable', 'in:tiga-roda,semen-gresik,rucika,nippon-paint'],
            'availability' => ['nullable', 'in:available,out'],
            'sort' => ['nullable', 'in:price_low,price_high,name'],
        ]);
        $query = $this->products();
        $categories = $this->products()->whereNotNull('kategori')->distinct()->orderBy('kategori')->pluck('kategori');
        if (filled($filters['search'] ?? null)) {
            $term = $filters['search'];
            $query->where(fn ($builder) => $builder->where('nama_barang', 'like', "%{$term}%")
                ->orWhere('kategori', 'like', "%{$term}%")
                ->orWhere('kode_barang', 'like', "%{$term}%"));
        }
        if (filled($filters['category'] ?? null) && $filters['category'] !== 'Semua material') {
            $query->where('kategori', $filters['category']);
        }
        $brandMatchers = ['tiga-roda' => 'tiga roda', 'semen-gresik' => 'gresik', 'rucika' => 'rucika', 'nippon-paint' => 'nippon'];
        if (isset($brandMatchers[$filters['brand'] ?? ''])) {
            $query->where('nama_barang', 'like', '%'.$brandMatchers[$filters['brand']].'%');
        }
        if (($filters['availability'] ?? '') === 'out') {
            $query->where('stok', 0);
            $outOfStock = collect();
        } elseif (($filters['availability'] ?? '') === 'available') {
            $query->where('stok', '>', 0);
            $outOfStock = collect();
        } else {
            $outOfStock = (clone $query)->where('stok', 0)->latest()->get();
            $query->where('stok', '>', 0);
        }
        match ($filters['sort'] ?? '') {
            'price_low' => $query->orderBy('harga_jual'),
            'price_high' => $query->orderByDesc('harga_jual'),
            'name' => $query->orderBy('nama_barang'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();
        $products->getCollection()->each(fn (Barang $barang) => $barang->setAttribute('store_image', $this->productImage($barang)));
        $outOfStock->each(fn (Barang $barang) => $barang->setAttribute('store_image', $this->productImage($barang)));

        return view('store.catalog', ['products' => $products, 'categories' => $categories, 'outOfStock' => $outOfStock]);
    }

    public function product(Barang $product): View
    {
        $alternativeQuery = $this->products()->where('id', '!=', $product->id);
        $alternatives = (clone $alternativeQuery)
            ->when($product->kategori, fn ($query, $category) => $query->where('kategori', $category))
            ->orderByDesc('stok')
            ->limit(1)
            ->get();
        if ($alternatives->isEmpty()) {
            $alternatives = $alternativeQuery->orderByDesc('stok')->limit(1)->get();
        }
        $alternatives->each(fn (Barang $barang) => $barang->setAttribute('store_image', $this->productImage($barang)));

        return view('store.product', ['product' => $product, 'image' => $this->productImage($product), 'alternatives' => $alternatives]);
    }

    public function compare(Request $request): View
    {
        $ids = $request->session()->get('store_compare', []);

        $products = $this->products()->whereIn('id', $ids)->get();
        $products->each(fn (Barang $barang) => $barang->setAttribute('store_image', $this->productImage($barang)));

        return view('store.compare', compact('products'));
    }

    public function toggleCompare(Request $request, Barang $product): RedirectResponse
    {
        $ids = $request->session()->get('store_compare', []);
        $ids = in_array($product->id, $ids) ? array_values(array_diff($ids, [$product->id])) : [...$ids, $product->id];
        $request->session()->put('store_compare', array_slice($ids, -3));

        return back()->with('success', 'Daftar perbandingan diperbarui.');
    }

    public function cart(Request $request): View
    {
        $cart = $this->synchronizeCartWithStock($request);
        $products = $this->products()->whereIn('id', array_keys($cart))->get()->keyBy('id');
        $products->each(fn (Barang $barang) => $barang->setAttribute('store_image', $this->productImage($barang)));

        return view('store.cart', compact('cart', 'products'));
    }

    public function addCart(Request $request, Barang $product): RedirectResponse
    {
        $validated = $request->validate(['quantity' => ['sometimes', 'integer', 'min:1', 'max:9999']]);
        abort_if($product->stok < 1, 422, 'Produk sedang tidak tersedia.');
        $cart = $request->session()->get('store_cart', []);
        $cart[$product->id] = min(($cart[$product->id] ?? 0) + ($validated['quantity'] ?? 1), $product->stok);
        $request->session()->put('store_cart', $cart);

        return back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function updateCart(Request $request, Barang $product): RedirectResponse
    {
        $validated = $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:9999']]);
        $cart = $request->session()->get('store_cart', []);
        if ($validated['quantity'] === 0 || $product->stok < 1) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = min($validated['quantity'], $product->stok);
        }
        $request->session()->put('store_cart', $cart);

        return back()->with('success', $validated['quantity'] === 0 || $product->stok < 1 ? 'Produk dihapus dari keranjang.' : 'Jumlah barang diperbarui.');
    }

    public function checkout(Request $request, DeliveryQuoteService $quoteService): View|RedirectResponse
    {
        $cart = $this->synchronizeCartWithStock($request);
        if ($cart === []) {
            return redirect()->route('store.cart')->with('error', 'Keranjang kosong. Produk tanpa stok sudah dihapus.');
        }
        $products = $this->products()->whereIn('id', array_keys($cart))->get()->keyBy('id');
        $deliveryLocations = $request->user()->deliveryLocations()->orderBy('label')->get();
        $pricingSettings = DeliveryPricingSetting::query()->firstOrFail();
        $defaultLocation = $deliveryLocations->first();
        $initialQuote = null;
        if ($defaultLocation?->latitude !== null && $defaultLocation?->longitude !== null && $pricingSettings->origin_latitude !== null && $pricingSettings->origin_longitude !== null) {
            $initialDistance = app(DeliveryDistanceCalculator::class)->kilometers(
                (float) $pricingSettings->origin_latitude,
                (float) $pricingSettings->origin_longitude,
                (float) $defaultLocation->latitude,
                (float) $defaultLocation->longitude,
            );
            $initialQuote = $quoteService->quote($pricingSettings, $initialDistance);
        }

        return view('store.checkout', [
            'cart' => $cart,
            'products' => $products,
            'deliveryFee' => $initialQuote['fee'] ?? 0,
            'deliveryQuote' => $initialQuote,
            'pricingSettings' => $pricingSettings,
            'profile' => $request->user()->only(['name', 'phone', 'address']),
            'deliveryLocations' => $deliveryLocations,
            'defaultDeliveryLocationId' => $deliveryLocations->first()?->id,
            'hasBankAccounts' => PaymentMethod::query()->where('type', 'transfer')->exists(),
            'hasQris' => PaymentMethod::query()->where('type', 'qris')->exists(),
        ]);
    }

    public function placeOrder(Request $request, DeliveryDistanceCalculator $distanceCalculator, DeliveryQuoteService $quoteService): RedirectResponse
    {
        $validated = $request->validate([
            'fulfillment' => ['required', 'in:delivery,pickup'],
            'payment' => ['required', 'in:transfer,qris,cash'],
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => [
                'nullable',
                'string',
                'max:500',
                Rule::requiredIf(fn (): bool => $request->input('fulfillment') === 'delivery' && blank($request->input('delivery_location_id'))),
            ],
            'delivery_location_id' => [
                'nullable',
                'integer',
                Rule::exists('user_delivery_locations', 'id')->where('user_id', $request->user()->id),
            ],
            'delivery_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'delivery_longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);
        if ($validated['payment'] === 'transfer' && ! PaymentMethod::query()->where('type', 'transfer')->exists()) {
            return back()->withErrors(['payment' => 'Pembayaran transfer belum tersedia. Silakan pilih metode lain.'])->withInput();
        }
        if ($validated['payment'] === 'qris' && ! PaymentMethod::query()->where('type', 'qris')->exists()) {
            return back()->withErrors(['payment' => 'Pembayaran QRIS belum tersedia. Silakan pilih metode lain.'])->withInput();
        }
        $deliveryLocation = $validated['fulfillment'] === 'delivery' && filled($validated['delivery_location_id'] ?? null)
            ? $request->user()->deliveryLocations()->findOrFail($validated['delivery_location_id'])
            : null;
        $deliveryAddress = $validated['fulfillment'] === 'delivery'
            ? ($deliveryLocation?->address ?? ($validated['address'] ?? null))
            : null;
        $pricingSettings = DeliveryPricingSetting::query()->firstOrFail();
        $deliveryLatitude = $deliveryLocation?->latitude ?? ($validated['delivery_latitude'] ?? null);
        $deliveryLongitude = $deliveryLocation?->longitude ?? ($validated['delivery_longitude'] ?? null);
        $deliveryQuote = null;
        if ($validated['fulfillment'] === 'delivery') {
            if ($deliveryLatitude === null || $deliveryLongitude === null) {
                return back()->withErrors(['delivery_location_id' => 'Pilih alamat tersimpan yang memiliki titik lokasi atau ambil lokasi tujuan dengan tombol lokasi perangkat.'])->withInput();
            }
            if ($pricingSettings->origin_latitude === null || $pricingSettings->origin_longitude === null) {
                return back()->withErrors(['fulfillment' => 'Titik asal toko belum diatur. Owner perlu menyimpan lokasi toko terlebih dahulu.'])->withInput();
            }
            $distanceKm = $distanceCalculator->kilometers(
                (float) $pricingSettings->origin_latitude,
                (float) $pricingSettings->origin_longitude,
                (float) $deliveryLatitude,
                (float) $deliveryLongitude,
            );
            $deliveryQuote = $quoteService->quote($pricingSettings, $distanceKm);
            if ($deliveryQuote === null) {
                $message = $distanceKm > 15
                    ? 'Jarak tujuan melebihi jangkauan pengiriman 15 km.'
                    : 'Tarif untuk rentang jarak tujuan ini belum ditetapkan oleh toko.';

                return back()->withErrors(['delivery_location_id' => $message])->withInput();
            }
        }
        $cart = $this->synchronizeCartWithStock($request);
        abort_if($cart === [], 422, 'Keranjang kosong.');
        $order = DB::transaction(function () use ($cart, $validated, $request, $deliveryLocation, $deliveryAddress, $deliveryLatitude, $deliveryLongitude, $deliveryQuote): ?StoreOrder {
            $products = Barang::query()->whereIn('id', array_keys($cart))->lockForUpdate()->get()->keyBy('id');
            if ($products->count() !== count($cart)) {
                return null;
            }

            $total = 0;
            foreach ($cart as $id => $quantity) {
                $product = $products->get($id);
                if ($product->stok < 1 || $quantity > $product->stok) {
                    return null;
                }

                $total += $product->harga_jual * $quantity;
            }
            $shippingFee = $deliveryQuote['fee'] ?? 0;
            $user = $request->user();
            if ($user) {
                $user->fill([
                    'name' => $validated['name'],
                    'phone' => $validated['phone'],
                ])->save();
            }

            $order = StoreOrder::query()->create([
                'public_id' => (string) Str::uuid(),
                'user_id' => $user?->id,
                'customer_name' => $validated['name'],
                'customer_email' => $user?->email ?? $request->session()->get('store_profile.email'),
                'customer_phone' => $validated['phone'],
                'delivery_address' => $deliveryAddress,
                'delivery_location_label' => $deliveryLocation?->label,
                'delivery_latitude' => $validated['fulfillment'] === 'delivery' ? $deliveryLatitude : null,
                'delivery_longitude' => $validated['fulfillment'] === 'delivery' ? $deliveryLongitude : null,
                'delivery_distance_km' => $deliveryQuote['distance_km'] ?? null,
                'delivery_rate_tier' => $deliveryQuote['tier'] ?? null,
                'fulfillment' => $validated['fulfillment'],
                'payment_method' => $validated['payment'],
                'status' => 'Pesanan dibuat',
                'total_amount' => $total + $shippingFee,
                'shipping_fee' => $shippingFee,
            ]);
            foreach ($cart as $id => $quantity) {
                $product = $products->get($id);
                $order->items()->create([
                    'barang_id' => $product->id,
                    'product_name' => $product->nama_barang,
                    'sku' => $product->kode_barang,
                    'unit' => $product->satuan,
                    'quantity' => $quantity,
                    'unit_price' => $product->harga_jual,
                    'subtotal' => $product->harga_jual * $quantity,
                ]);
                $product->decrement('stok', $quantity);
            }

            return $order;
        });

        if ($order === null) {
            $this->synchronizeCartWithStock($request);

            return redirect()->route('store.cart')->with('error', 'Stok berubah saat checkout. Produk habis sudah dihapus dan jumlah lainnya disesuaikan.');
        }

        $request->session()->put('store_cart', []);

        return redirect()->route('store.status', $order->public_id)->with('success', 'Pesanan berhasil dibuat.');
    }

    public function status(string $order): View
    {
        $order = StoreOrder::query()->with('items')->where('public_id', $order)->where('user_id', request()->user()->id)->firstOrFail();
        $bankAccounts = PaymentMethod::query()->where('type', 'transfer')->orderBy('bank_name')->get();
        $qris = PaymentMethod::query()->where('type', 'qris')->first();

        return view('store.status', compact('order', 'bankAccounts', 'qris'));
    }

    public function receipt(string $order): View
    {
        $order = StoreOrder::query()->with('items')->where('public_id', $order)->where('user_id', request()->user()->id)->firstOrFail();

        return view('store.receipt', compact('order'));
    }

    public function account(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        if ($user === null) {
            return redirect()->route('login');
        }
        $orders = null;
        if ($user !== null) {
            $orders = StoreOrder::query()
                ->with('items')
                ->where('user_id', $user->id)
                ->latest()
                ->paginate(10)
                ->withQueryString();
        }

        $profile = $request->session()->get('store_profile', []);
        if ($user !== null) {
            $profile = $user->only(['name', 'email', 'phone', 'address']);
        }
        $deliveryLocations = $user->deliveryLocations()->orderBy('label')->get();

        return view('store.account', compact('orders', 'profile', 'deliveryLocations'));
    }

    public function saveAccount(Request $request): RedirectResponse
    {
        $profile = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($request->user()->id)],
        ]);
        $request->user()->fill($profile)->save();

        return back()->with('success', 'Informasi akun berhasil diperbarui.');
    }

    public function uploadProof(Request $request, string $order): RedirectResponse
    {
        $validated = $request->validate(['payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120']]);
        $storeOrder = StoreOrder::query()->where('public_id', $order)->where('user_id', $request->user()->id)->firstOrFail();
        abort_unless(in_array($storeOrder->payment_method, ['transfer', 'qris'], true), 403);
        abort_unless(in_array($storeOrder->payment_status, ['unpaid', 'rejected'], true), 422, 'Bukti pembayaran sedang diperiksa atau sudah diverifikasi.');
        $previousPath = $storeOrder->payment_proof_path;
        $proofPath = $validated['payment_proof']->store('payment-proofs', 'local');

        try {
            if (! $storeOrder->update(['payment_proof_path' => $proofPath, 'payment_status' => 'submitted'])) {
                Storage::disk('local')->delete($proofPath);

                abort(500, 'Bukti pembayaran tidak dapat disimpan.');
            }
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($proofPath);

            throw $exception;
        }

        if ($previousPath) {
            Storage::disk('local')->delete($previousPath);
        }

        return redirect()->route('store.status', $storeOrder->public_id)->with('success', 'Bukti pembayaran berhasil diunggah.');
    }

    private function products()
    {
        return Barang::query();
    }

    /**
     * Remove unavailable products and keep requested quantities within current stock.
     *
     * @return array<int, int>
     */
    private function synchronizeCartWithStock(Request $request): array
    {
        $cart = $request->session()->get('store_cart', []);
        if (! is_array($cart)) {
            $cart = [];
        }

        $products = Barang::query()->whereIn('id', array_keys($cart))->get()->keyBy('id');
        $availableCart = [];

        foreach ($cart as $productId => $quantity) {
            $product = $products->get($productId);
            if ($product === null || $product->stok < 1 || ! is_numeric($quantity) || (int) $quantity < 1) {
                continue;
            }

            $availableCart[(int) $productId] = min((int) $quantity, $product->stok);
        }

        if ($cart !== $availableCart) {
            $request->session()->put('store_cart', $availableCart);
        }

        return $availableCart;
    }

    private function productImage(Barang $barang): string
    {
        if ($barang->gambar) {
            return Storage::disk('public')->url($barang->gambar);
        }

        $name = mb_strtolower($barang->nama_barang.' '.($barang->kategori ?? ''));
        $image = match (true) {
            str_contains($name, 'pipa') => 'pvc-pipe.png',
            str_contains($name, 'nippon'), str_contains($name, 'cat') => 'nippon-vinilex.png',
            str_contains($name, 'gresik') => 'cement-gresik.png',
            default => 'cement-three-roads.png',
        };

        return asset('assets/figma/'.$image);
    }
}
