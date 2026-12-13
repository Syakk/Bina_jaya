@extends('layouts.storefront')
@section('title', 'Katalog produk | Bina Jaya')
@section('content')
<nav aria-label="Breadcrumb" class="mb-4 text-xs text-bina-muted"><a href="{{ route('store.home') }}">Beranda</a><span class="px-2">/</span>Katalog produk</nav>
<h1 class="text-3xl font-bold sm:text-4xl">Material untuk setiap kebutuhan.</h1>
<p class="mt-2 text-sm text-bina-muted">Temukan produk, cek stok, lalu susun anggaran proyek Anda.</p>

<form method="GET" action="{{ route('store.catalog') }}" class="mt-6">
    <div class="grid gap-3 md:grid-cols-[1fr_170px_auto]">
        <label class="sr-only" for="product-search">Cari produk</label>
        <input id="product-search" name="search" value="{{ request('search') }}" placeholder="Cari semen, pipa, cat, atau merek..." class="h-11 rounded-lg border border-bina-line bg-white px-4">
        <select name="sort" aria-label="Urutkan produk" class="h-11 rounded-lg border border-bina-line bg-white px-3 text-sm">
            <option value="">Urutkan: Rekomendasi</option><option value="price_low" @selected(request('sort') === 'price_low')>Harga terendah</option><option value="price_high" @selected(request('sort') === 'price_high')>Harga tertinggi</option><option value="name" @selected(request('sort') === 'name')>Nama produk</option>
        </select>
        <button class="rounded-lg bg-bina-orange px-6 py-3 text-sm font-semibold text-white">Cari produk</button>
    </div>

    <div class="mt-5 grid items-start gap-5 lg:grid-cols-[220px_1fr]">
        <aside class="rounded-xl border border-bina-line bg-white p-4 sm:p-5">
            <h2 class="font-bold">Filter produk</h2>
            <fieldset class="mt-5">
                <legend class="text-[10px] font-bold tracking-[.12em] text-bina-muted">KATEGORI</legend>
                <div class="mt-3 space-y-3 text-sm">
                    <label class="flex items-center gap-2"><input type="radio" name="category" value="" @checked(! request('category'))> Semua kategori</label>
                    @foreach($categories as $category)
                        <label class="flex items-center gap-2"><input type="radio" name="category" value="{{ $category }}" @checked(request('category') === $category)> {{ $category }}</label>
                    @endforeach
                </div>
            </fieldset>
            <fieldset class="mt-6 border-t border-bina-line pt-5">
                <legend class="text-[10px] font-bold tracking-[.12em] text-bina-muted">MEREK</legend>
                <div class="mt-3 space-y-3 text-sm">
                    @foreach(['tiga-roda' => 'Tiga Roda', 'semen-gresik' => 'Semen Gresik', 'rucika' => 'Rucika', 'nippon-paint' => 'Nippon Paint'] as $value => $label)
                        <label class="flex items-center gap-2"><input type="radio" name="brand" value="{{ $value }}" @checked(request('brand') === $value)> {{ $label }}</label>
                    @endforeach
                    <label class="flex items-center gap-2"><input type="radio" name="brand" value="" @checked(! request('brand'))> Semua merek</label>
                </div>
            </fieldset>
            <fieldset class="mt-6 border-t border-bina-line pt-5">
                <legend class="text-[10px] font-bold tracking-[.12em] text-bina-muted">KETERSEDIAAN</legend>
                <div class="mt-3 space-y-3 text-sm">
                    <label class="flex items-center gap-2"><input type="radio" name="availability" value="" @checked(! request('availability'))> Semua stok</label>
                    <label class="flex items-center gap-2"><input type="radio" name="availability" value="available" @checked(request('availability') === 'available')> Tersedia</label>
                    <label class="flex items-center gap-2"><input type="radio" name="availability" value="out" @checked(request('availability') === 'out')> Hanya stok habis</label>
                </div>
            </fieldset>
            <button class="mt-5 w-full rounded-lg border border-bina-line px-4 py-2.5 text-sm font-semibold hover:border-bina-orange">Terapkan filter</button>
        </aside>

        <section class="min-w-0">
            <p data-reveal="result-count" class="mb-4 text-sm text-bina-muted">Menampilkan <span data-result-count data-count="{{ $products->total() + $outOfStock->count() }}">{{ $products->total() + $outOfStock->count() }}</span> material</p>
            <div class="bj-product-grid grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @forelse($products as $product)
                    <x-store.product-card :product="['slug' => $product->id, 'name' => $product->nama_barang, 'category' => $product->kategori ?: 'Material bangunan', 'price' => $product->harga_jual, 'unit' => $product->satuan, 'stock' => $product->stok, 'image' => $product->store_image]" />
                @empty
                    @if($outOfStock->isEmpty())<p data-empty-state class="rounded-xl border border-bina-line bg-white p-6 sm:col-span-2 xl:col-span-3">Tidak ada produk yang cocok dengan filter ini.</p>@endif
                @endforelse
            </div>
            @if($outOfStock->isNotEmpty())
                <div class="bj-product-grid mt-4 space-y-3">
                    @foreach($outOfStock as $product)
                        <article data-reveal="product" class="flex flex-wrap items-center gap-4 rounded-xl border border-bina-line bg-white p-4 sm:p-5">
                            <a href="{{ route('store.product', $product) }}" class="block rounded-lg bg-bina-canvas p-2"><img src="{{ $product->store_image }}" alt="{{ $product->nama_barang }}" class="size-20 object-contain"></a>
                            <div class="min-w-40 flex-1"><p class="text-[10px] font-semibold tracking-wide text-bina-muted">{{ strtoupper($product->kategori ?: 'MATERIAL BANGUNAN') }}</p><a href="{{ route('store.product', $product) }}" class="mt-1 block font-semibold">{{ $product->nama_barang }}</a><span class="mt-2 inline-flex rounded-md bg-bina-danger-soft px-2.5 py-1 text-xs font-semibold text-bina-danger">Stok habis</span><p class="mt-1 text-xs text-bina-muted">Cek alternatif dengan spesifikasi setara.</p></div>
                            <a href="{{ route('store.product', $product) }}" class="rounded-lg bg-bina-sand px-5 py-3 text-sm font-semibold text-bina-orange">Lihat alternatif <span aria-hidden="true">→</span></a>
                        </article>
                    @endforeach
                </div>
            @endif
            <div class="mt-5">{{ $products->links() }}</div>
            <p class="mt-4 text-xs text-bina-muted">Butuh membandingkan spesifikasi? Pilih material untuk dibandingkan.</p>
            <a href="{{ route('store.compare') }}" class="mt-3 inline-block rounded-lg border border-bina-line bg-white px-5 py-3 text-sm font-semibold">Bandingkan produk</a>
        </section>
    </div>
</form>
@endsection
