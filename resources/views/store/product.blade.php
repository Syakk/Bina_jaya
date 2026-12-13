@extends('layouts.storefront')
@section('title', $product->nama_barang.' | Bina Jaya')
@section('content')
<nav aria-label="Breadcrumb" class="mb-5 text-xs text-bina-muted">
    <a href="{{ route('store.home') }}" class="hover:text-bina-orange">Beranda</a><span class="px-2">/</span>
    <a href="{{ route('store.catalog') }}" class="hover:text-bina-orange">Katalog produk</a><span class="px-2">/</span>
    <span>{{ $product->kategori ?: 'Material bangunan' }}</span>
</nav>

<div class="grid gap-6 lg:grid-cols-[.9fr_1.1fr]">
    <figure class="flex min-h-[320px] flex-col items-center justify-center rounded-2xl bg-bina-sand p-5 sm:min-h-[450px] sm:p-8">
        <img src="{{ $image }}" alt="{{ $product->nama_barang }}" class="max-h-[370px] w-full object-contain">
        <figcaption class="mt-3 text-xs text-bina-muted">Foto produk · Satuan {{ $product->satuan }}</figcaption>
    </figure>

    <section class="flex flex-col items-start py-1 sm:py-3">
        <p class="text-xs font-bold tracking-[.12em] text-bina-orange">{{ strtoupper($product->kategori ?: 'MATERIAL BANGUNAN') }}</p>
        <h1 class="mt-2 text-3xl font-bold leading-tight sm:text-[34px]">{{ $product->nama_barang }}</h1>
        <p class="mt-2 text-xs text-bina-muted">SKU {{ $product->kode_barang }} <span class="px-1">·</span> {{ $product->kategori ?: 'Material bangunan' }}</p>
        <p class="mt-5 text-3xl font-bold">Rp{{ number_format($product->harga_jual, 0, ',', '.') }} <span class="text-sm font-medium text-bina-muted">/ {{ $product->satuan }}</span></p>

        <div class="mt-4 w-full rounded-lg p-4 {{ $product->stok > 0 ? 'bg-bina-success-soft' : 'bg-bina-danger-soft' }}">
            <p class="text-sm font-semibold {{ $product->stok > 0 ? 'text-bina-success' : 'text-bina-danger' }}">{{ $product->stok > 0 ? 'Tersedia · '.$product->stok.' '.$product->satuan : 'Stok habis' }}</p>
            <p class="mt-1 text-[11px] text-bina-muted">Diperbarui {{ $product->updated_at?->format('d M Y, H.i') }} WIB</p>
        </div>

        @if($product->stok > 0)
            <div class="mt-5 w-full">
                <label class="text-xs font-semibold" for="product-quantity">Jumlah pembelian</label>
                <div class="mt-2 grid grid-cols-2 gap-3 sm:grid-cols-3">
                    <form method="POST" action="{{ route('store.cart.add', $product) }}" class="col-span-2 grid grid-cols-[110px_1fr] gap-3 sm:col-span-2 sm:grid-cols-[160px_1fr]" x-data="{ quantity: 1 }">
                        @csrf
                        <div class="flex h-11 items-center justify-between rounded-lg border border-bina-line bg-white px-2">
                            <button type="button" aria-label="Kurangi jumlah" class="grid size-8 place-items-center rounded-md hover:bg-bina-canvas" @click="quantity = Math.max(1, quantity - 1)">−</button>
                            <input id="product-quantity" name="quantity" type="number" min="1" max="{{ $product->stok }}" x-model.number="quantity" class="w-12 border-0 p-0 text-center text-sm focus:ring-0">
                            <button type="button" aria-label="Tambah jumlah" class="grid size-8 place-items-center rounded-md hover:bg-bina-canvas" @click="quantity = Math.min({{ $product->stok }}, quantity + 1)">+</button>
                        </div>
                        <button class="rounded-lg bg-bina-orange px-5 py-3 text-sm font-semibold text-white">Tambah ke keranjang</button>
                    </form>
                    <form method="POST" action="{{ route('store.compare.toggle', $product) }}" class="col-span-2 sm:col-span-1">@csrf<button class="w-full rounded-lg border border-bina-line bg-white px-5 py-3 text-sm font-semibold">Bandingkan</button></form>
                </div>
            </div>
        @else
            <div class="mt-5 grid w-full gap-3 sm:grid-cols-2">
                <a href="#alternatives" class="rounded-lg bg-bina-sand px-5 py-3 text-center text-sm font-semibold text-bina-orange">Lihat alternatif setara <span aria-hidden="true">→</span></a>
                <form method="POST" action="{{ route('store.compare.toggle', $product) }}">@csrf<button class="w-full rounded-lg border border-bina-line bg-white px-5 py-3 text-sm font-semibold">Bandingkan produk</button></form>
            </div>
        @endif
    </section>
</div>

<div class="mt-6 grid gap-5 lg:grid-cols-2">
    <section class="rounded-xl border border-bina-line bg-white p-5">
        <h2 class="font-bold">Spesifikasi produk</h2>
        <dl class="mt-4 divide-y divide-bina-line text-xs">
            <div class="grid grid-cols-[95px_1fr] gap-3 py-2.5"><dt class="text-bina-muted">Kategori</dt><dd>{{ $product->kategori ?: 'Material bangunan' }}</dd></div>
            <div class="grid grid-cols-[95px_1fr] gap-3 py-2.5"><dt class="text-bina-muted">Kode</dt><dd>{{ $product->kode_barang }}</dd></div>
            <div class="grid grid-cols-[95px_1fr] gap-3 py-2.5"><dt class="text-bina-muted">Satuan</dt><dd>{{ $product->satuan }}</dd></div>
            <div class="grid grid-cols-[95px_1fr] gap-3 py-2.5"><dt class="text-bina-muted">Ketersediaan</dt><dd>{{ $product->stok }} {{ $product->satuan }}</dd></div>
        </dl>
    </section>
    <section id="alternatives" class="rounded-xl border border-bina-line bg-white p-5">
        <h2 class="font-bold">{{ $product->stok > 0 ? 'Alternatif dengan spesifikasi setara' : 'Stok habis? Proyek tetap jalan.' }}</h2>
        <p class="mt-1 text-xs text-bina-muted">Pilihan material lain dalam katalog Bina Jaya.</p>
        @forelse($alternatives as $alternative)
            <article class="mt-4 flex flex-wrap items-center gap-3 border-t border-bina-line pt-4">
                <a href="{{ route('store.product', $alternative) }}" class="rounded-lg bg-bina-canvas p-2"><img src="{{ $alternative->store_image }}" alt="{{ $alternative->nama_barang }}" class="size-16 object-contain"></a>
                <div class="min-w-32 flex-1"><a href="{{ route('store.product', $alternative) }}" class="text-sm font-semibold">{{ $alternative->nama_barang }}</a><p class="mt-1 text-xs font-semibold">Rp{{ number_format($alternative->harga_jual, 0, ',', '.') }} / {{ $alternative->satuan }}</p><p class="mt-1 text-[11px] {{ $alternative->stok > 0 ? 'text-bina-success' : 'text-bina-danger' }}">{{ $alternative->stok > 0 ? 'Tersedia · '.$alternative->stok.' '.$alternative->satuan : 'Stok habis' }}</p></div>
                <a href="{{ route('store.product', $alternative) }}" class="rounded-lg border border-bina-line px-4 py-2 text-xs font-semibold">Lihat produk</a>
            </article>
        @empty
            <p data-empty-state class="mt-4 border-t border-bina-line pt-4 text-sm text-bina-muted">Belum ada material alternatif yang tercatat di katalog.</p>
        @endforelse
    </section>
</div>
@endsection
