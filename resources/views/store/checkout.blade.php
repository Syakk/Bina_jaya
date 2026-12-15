@extends('layouts.storefront')
@section('title', 'Checkout | Bina Jaya')
@section('content')
<p class="text-sm font-semibold text-bina-orange">LANGKAH TERAKHIR</p>
<h1 class="mt-2 text-3xl font-bold sm:text-4xl">Checkout pesanan</h1>
<p class="mt-2 text-bina-muted">Pilih pemenuhan dan pembayaran, lalu konfirmasi data pesanan Anda.</p>

@php($itemsTotal = $products->sum(fn ($product) => $product->harga_jual * $cart[$product->id]))
@php($defaultPayment = $hasBankAccounts ? 'transfer' : ($hasQris ? 'qris' : 'cash'))
<form method="POST" action="{{ route('store.order.store') }}" class="mt-7 grid items-start gap-6 lg:grid-cols-[1fr_380px]" x-data="{ fulfillment: '{{ old('fulfillment', 'delivery') }}', payment: '{{ old('payment', $defaultPayment) }}', subtotal: {{ $itemsTotal }}, deliveryFee: {{ $deliveryFee }} }">
    @csrf
    <section class="space-y-6 rounded-xl border border-bina-line bg-white p-5 sm:p-6">
        <fieldset>
            <legend class="font-bold">Metode pengambilan</legend>
            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                <label class="flex cursor-pointer gap-3 rounded-lg border p-4" :class="fulfillment === 'delivery' ? 'border-bina-orange bg-bina-sand/40' : 'border-bina-line'">
                    <input type="radio" name="fulfillment" value="delivery" x-model="fulfillment">
                    <span><strong class="block text-sm">Diantar toko</strong><small class="mt-1 block text-bina-muted">Kami antar ke alamat Anda.</small></span>
                </label>
                <label class="flex cursor-pointer gap-3 rounded-lg border p-4" :class="fulfillment === 'pickup' ? 'border-bina-orange bg-bina-sand/40' : 'border-bina-line'">
                    <input type="radio" name="fulfillment" value="pickup" x-model="fulfillment">
                    <span><strong class="block text-sm">Bawa sendiri</strong><small class="mt-1 block text-bina-muted">Ambil material langsung di toko.</small></span>
                </label>
            </div>
            @error('fulfillment')<p class="mt-2 text-sm text-bina-danger">{{ $message }}</p>@enderror
        </fieldset>

        <div class="grid gap-4 sm:grid-cols-2">
            <label class="block text-sm font-semibold">Nama penerima
                <input required name="name" value="{{ old('name', $profile['name'] ?? session('store_profile.name')) }}" autocomplete="name" class="mt-2 h-11 w-full rounded-lg border border-bina-line px-3 font-normal">
                @error('name')<span class="mt-1 block text-xs font-normal text-bina-danger">{{ $message }}</span>@enderror
            </label>
            <label class="block text-sm font-semibold">Nomor telepon
                <input required name="phone" value="{{ old('phone', $profile['phone'] ?? session('store_profile.phone')) }}" autocomplete="tel" type="tel" class="mt-2 h-11 w-full rounded-lg border border-bina-line px-3 font-normal">
                @error('phone')<span class="mt-1 block text-xs font-normal text-bina-danger">{{ $message }}</span>@enderror
            </label>
        </div>
        <label x-show="fulfillment === 'delivery'" x-transition.opacity.duration.150ms x-cloak class="block text-sm font-semibold">Alamat pengiriman
            <textarea name="address" rows="3" autocomplete="street-address" :required="fulfillment === 'delivery'" :disabled="fulfillment !== 'delivery'" class="mt-2 w-full rounded-lg border border-bina-line p-3 font-normal">{{ old('address', $profile['address'] ?? session('store_profile.address')) }}</textarea>
            @error('address')<span class="mt-1 block text-xs font-normal text-bina-danger">{{ $message }}</span>@enderror
        </label>
        <div x-show="fulfillment === 'pickup'" x-transition.opacity.duration.150ms x-cloak class="rounded-lg bg-bina-canvas p-4 text-sm">
            <strong class="block">Ambil di Bina Jaya Bangunan</strong>
            <p class="mt-2 text-bina-muted">Senin–Sabtu, 07.00–17.00 WIB</p>
            <p class="mt-2 text-bina-muted">Kami akan memberi tahu saat pesanan siap diambil.</p>
        </div>

        <fieldset>
            <legend class="font-bold">Metode pembayaran</legend>
            <div class="mt-3 grid gap-3 sm:grid-cols-3">
                @foreach(['transfer' => ['Transfer bank', $hasBankAccounts], 'qris' => ['QRIS', $hasQris], 'cash' => ['Tunai di toko', true]] as $value => [$label, $isAvailable])
                    <label class="flex cursor-pointer items-center gap-2 rounded-lg border p-3 text-sm font-medium" :class="payment === '{{ $value }}' ? 'border-bina-orange bg-bina-sand/40' : 'border-bina-line'">
                        <input type="radio" name="payment" value="{{ $value }}" x-model="payment" @disabled(! $isAvailable)>{{ $label }}@unless($isAvailable)<span class="text-[10px] text-bina-muted">(belum tersedia)</span>@endunless
                    </label>
                @endforeach
            </div>
            <p x-show="payment === 'transfer'" x-transition.opacity.duration.150ms class="mt-3 rounded-lg bg-bina-canvas p-3 text-sm text-bina-muted">Nomor rekening dan formulir unggah bukti tersedia setelah pesanan dibuat.</p>
            <p x-show="payment === 'qris'" x-transition.opacity.duration.150ms class="mt-3 rounded-lg bg-bina-canvas p-3 text-sm text-bina-muted">Gambar QRIS dan formulir unggah bukti tersedia setelah pesanan dibuat.</p>
            <p x-show="payment === 'cash'" x-transition.opacity.duration.150ms class="mt-3 rounded-lg bg-bina-canvas p-3 text-sm text-bina-muted">Pembayaran tunai dilakukan di toko saat pengambilan atau konfirmasi.</p>
            @error('payment')<p class="mt-2 text-sm text-bina-danger">{{ $message }}</p>@enderror
        </fieldset>
    </section>

    <aside class="h-fit rounded-xl border border-bina-line bg-white p-5 sm:p-6">
        <h2 class="text-lg font-bold">Ringkasan pesanan</h2>
        @foreach($products as $product)
            @php($lineTotal = $product->harga_jual * $cart[$product->id])
            <p class="mt-4 flex justify-between gap-4 text-sm"><span>{{ $product->nama_barang }} × {{ $cart[$product->id] }}</span><span class="shrink-0">Rp{{ number_format($lineTotal, 0, ',', '.') }}</span></p>
        @endforeach
        <p class="mt-5 flex justify-between border-t border-bina-line pt-4 text-sm"><span>Subtotal material</span><strong>Rp{{ number_format($itemsTotal, 0, ',', '.') }}</strong></p>
        <p class="mt-3 flex justify-between text-sm"><span>Biaya pengiriman</span><strong x-text="'Rp' + new Intl.NumberFormat('id-ID').format(fulfillment === 'delivery' ? deliveryFee : 0)">Rp{{ number_format($deliveryFee, 0, ',', '.') }}</strong></p>
        <p class="mt-4 flex justify-between border-t border-bina-line pt-4"><strong>Total pembayaran</strong><strong x-text="'Rp' + new Intl.NumberFormat('id-ID').format(subtotal + (fulfillment === 'delivery' ? deliveryFee : 0))">Rp{{ number_format($itemsTotal + $deliveryFee, 0, ',', '.') }}</strong></p>
        <p class="mt-2 text-xs leading-5 text-bina-muted">Harga dan jumlah barang disimpan pada detail pesanan setelah dikonfirmasi.</p>
        <button class="mt-5 w-full rounded-lg bg-bina-orange px-4 py-3 font-semibold text-white">Buat pesanan</button>
        <a href="{{ route('store.cart') }}" class="mt-4 block text-center text-sm font-semibold text-bina-muted hover:text-bina-orange">Kembali ke keranjang</a>
    </aside>
</form>
@endsection
