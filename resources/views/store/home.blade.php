@extends('layouts.storefront')
@section('title', 'Bina Jaya Bangunan | Beranda')
@section('content')
<section class="grid overflow-hidden rounded-[14px] bg-bina-sand lg:min-h-[342px] lg:grid-cols-[1.2fr_.8fr]">
    <div data-reveal="hero-copy" class="flex flex-col items-start justify-center gap-5 p-7 md:p-10">
        <p class="text-xs font-bold tracking-[.14em] text-bina-orange">PARTNER SETIAP TAHAP BANGUNAN</p>
        <h1 class="max-w-3xl text-3xl font-bold leading-tight tracking-tight sm:text-4xl lg:text-[39px]">Bahan bangunan lengkap.<br>Rencana jadi lebih mantap.</h1>
        <p class="max-w-xl text-bina-muted">Cek stok terbaru, bandingkan material, dan hitung anggaran proyek Anda — semuanya dari satu tempat.</p>
        <div class="flex flex-wrap gap-3 pt-2"><a href="{{ route('store.catalog') }}" class="rounded-lg bg-bina-orange px-6 py-3 text-sm font-semibold text-white">Mulai belanja →</a><a href="{{ route('store.cart') }}" class="rounded-lg border border-bina-line bg-white px-6 py-3 text-sm font-semibold">Hitung anggaran</a></div>
    </div>
    <div data-reveal="image" class="relative min-h-64 bg-[#d9d2c3] lg:min-h-[342px]">
        <img src="{{ asset('assets/figma/hero-house.png') }}" alt="Rumah yang sedang dibangun" class="absolute inset-0 h-full w-full rounded-[10px] object-cover">
        <div class="absolute inset-x-4 bottom-4 rounded-lg bg-white/95 px-5 py-4 text-sm font-semibold sm:inset-x-auto sm:right-5">Stok transparan / Harga terkini / Siap diantar</div>
    </div>
</section>
<section class="bj-category-grid mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
    @foreach (['Semua material', 'Semen & perekat', 'Pipa & sanitasi', 'Cat & pelapis', 'Besi & baja', 'Alat pertukangan'] as $category)
        <a data-reveal="category" href="{{ route('store.catalog', ['category' => $category]) }}" class="rounded-lg border border-bina-line px-3 py-3 text-center text-xs font-semibold sm:px-4 sm:text-sm {{ $loop->first ? 'border-bina-ink bg-bina-ink text-white' : 'bg-white hover:border-bina-orange hover:text-bina-orange' }}">{{ $category }}</a>
    @endforeach
</section>
<section data-reveal="product-section" class="mt-10">
    <div class="mb-5 flex items-end justify-between gap-3"><h2 class="text-xl font-bold sm:text-[27px]">Material pilihan untuk proyek Anda</h2><a href="{{ route('store.catalog') }}" class="shrink-0 text-sm font-semibold text-bina-orange">Lihat semua produk →</a></div>
    <div class="bj-product-grid grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @forelse ($products as $product)
            <x-store.product-card :product="$product" />
        @empty
            <p data-empty-state class="rounded-xl border border-bina-line bg-white p-5 text-sm text-bina-muted sm:col-span-2 lg:col-span-4">Produk belum tersedia. Katalog akan menampilkan barang setelah stok ditambahkan oleh pegawai.</p>
        @endforelse
    </div>
</section>
@endsection
