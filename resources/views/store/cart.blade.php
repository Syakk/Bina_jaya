@extends('layouts.storefront')
@section('title', 'Keranjang | Bina Jaya')
@section('content')
<p class="text-sm font-semibold text-bina-orange">RENCANAKAN BELANJA</p>
<h1 class="mt-2 text-3xl font-bold sm:text-4xl">Keranjang dan anggaran</h1>
<p class="mt-2 text-bina-muted">Atur kebutuhan material sebelum melanjutkan pesanan.</p>
@php($total = 0)
<div class="mt-7 grid gap-6 lg:grid-cols-[1fr_340px]">
    <section class="space-y-3">
        @forelse($products as $product)
            @php($subtotal = $product->harga_jual * ($cart[$product->id] ?? 0))
            @php($total += $subtotal)
            <article class="flex flex-wrap items-center gap-4 rounded-xl border border-bina-line bg-white p-4 sm:p-5">
                <img src="{{ $product->store_image }}" alt="{{ $product->nama_barang }}" class="size-20 rounded-lg bg-bina-canvas p-2 object-contain sm:size-24">
                <div class="min-w-40 flex-1">
                    <a class="font-semibold hover:text-bina-orange" href="{{ route('store.product', $product) }}">{{ $product->nama_barang }}</a>
                    <p class="mt-1 text-sm text-bina-muted">Rp{{ number_format($product->harga_jual, 0, ',', '.') }} / {{ $product->satuan }}</p>
                </div>
                <form method="POST" action="{{ route('store.cart.update', $product) }}" class="flex items-center gap-1 rounded-lg border border-bina-line p-1" x-data="{ quantity: {{ $cart[$product->id] }} }" x-ref="quantityForm">
                    @csrf @method('PATCH')
                    <input type="hidden" name="quantity" x-model="quantity">
                    <button type="button" aria-label="Kurangi {{ $product->nama_barang }}" class="grid size-8 place-items-center rounded-md hover:bg-bina-canvas" @click="quantity = Math.max(0, quantity - 1); $nextTick(() => $refs.quantityForm.requestSubmit())">−</button>
                    <output class="w-8 text-center text-sm font-semibold" x-text="quantity">{{ $cart[$product->id] }}</output>
                    <button type="button" aria-label="Tambah {{ $product->nama_barang }}" class="grid size-8 place-items-center rounded-md hover:bg-bina-canvas disabled:opacity-40" @click="quantity = Math.min({{ $product->stok }}, quantity + 1); $nextTick(() => $refs.quantityForm.requestSubmit())" @disabled($cart[$product->id] >= $product->stok)>+</button>
                </form>
                <strong class="w-full text-right sm:w-auto">Rp{{ number_format($subtotal, 0, ',', '.') }}</strong>
            </article>
        @empty
            <div data-empty-state class="rounded-xl border border-bina-line bg-white p-8 text-center">
                <p class="font-semibold">Keranjang Anda masih kosong.</p>
                <a href="{{ route('store.catalog') }}" class="mt-4 inline-block rounded-lg bg-bina-orange px-5 py-3 font-semibold text-white">Jelajahi katalog</a>
            </div>
        @endforelse
    </section>
    @if($products->isNotEmpty())
        <div class="rounded-xl bg-bina-sand p-5 lg:col-start-1">
            <h2 class="font-bold">Rencanakan sebelum membangun.</h2>
            <p class="mt-2 text-sm text-bina-muted">Estimasi material mengikuti jumlah barang yang Anda pilih. Biaya pengiriman dikonfirmasi saat checkout.</p>
        </div>
    @endif
    <aside class="h-fit rounded-xl border border-bina-line bg-white p-5 sm:p-6">
        <h2 class="text-lg font-bold">Ringkasan anggaran</h2>
        <p class="mt-5 flex justify-between gap-3"><span>Subtotal</span><strong>Rp{{ number_format($total, 0, ',', '.') }}</strong></p>
        <p class="mt-3 flex justify-between gap-3 text-sm text-bina-muted"><span>Pengiriman</span><span>Dihitung saat checkout</span></p>
        <p class="mt-4 flex justify-between border-t border-bina-line pt-4"><strong>Estimasi material</strong><strong>Rp{{ number_format($total, 0, ',', '.') }}</strong></p>
        <a href="{{ route('store.checkout') }}" class="mt-6 block rounded-lg bg-bina-orange px-4 py-3 text-center font-semibold text-white {{ $products->isEmpty() ? 'pointer-events-none opacity-50' : '' }}" @if($products->isEmpty()) aria-disabled="true" @endif>Lanjut checkout</a>
        <a href="{{ route('store.catalog') }}" class="mt-4 block text-center text-sm font-semibold text-bina-muted hover:text-bina-orange">Lanjut belanja</a>
    </aside>
</div>
@endsection
