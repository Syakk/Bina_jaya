@extends('layouts.storefront')
@section('title', 'Katalog produk | Bina Jaya')
@section('content')
<nav aria-label="Breadcrumb" class="mb-4 text-xs text-bina-muted"><a href="{{ route('store.home') }}">Beranda</a><span class="px-2">/</span>Katalog produk</nav>
<h1 class="text-3xl font-bold sm:text-4xl">Material untuk setiap kebutuhan.</h1>
<p class="mt-2 text-sm text-bina-muted">Temukan produk, cek stok, lalu susun anggaran proyek Anda.</p>

<form method="GET" action="{{ route('store.catalog') }}" class="mt-6">
    <div class="grid gap-3 md:grid-cols-[1fr_230px_auto]">
        <label class="sr-only" for="product-search">Cari produk</label>
        <input id="product-search" name="search" value="{{ request('search') }}" placeholder="Cari semen, pipa, cat, atau merek..." onchange="this.form.requestSubmit()" class="h-11 rounded-lg border border-bina-line bg-white px-4">
        <div x-data="{ open: false, sort: @js(request('sort', '')) }" @click.outside="open = false" @keydown.escape.stop="open = false; $refs.sortTrigger.focus()" class="relative z-20">
            <button x-ref="sortTrigger" type="button" aria-label="Urutkan produk" aria-controls="catalog-sort-options" :aria-expanded="open" @click="open = !open" @keydown.arrow-down.prevent="open = true; $nextTick(() => $refs.sortOption0.focus())" class="flex h-11 w-full items-center gap-2 rounded-lg border border-bina-line bg-white px-3 text-sm font-medium text-bina-ink transition-colors hover:border-bina-orange focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-bina-orange/30">
                <svg class="size-4 shrink-0 text-bina-muted" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 5h12M6.5 10h7M8.5 15h3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                <span class="min-w-0 flex-1 truncate text-left">{{ match(request('sort', '')) { 'price_low' => 'Harga terendah', 'price_high' => 'Harga tertinggi', 'name' => 'Nama produk', default => 'Rekomendasi' } }}</span>
                <svg class="size-4 shrink-0 text-bina-muted transition-transform" :class="open ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
            <div id="catalog-sort-options" x-cloak x-show="open" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="translate-y-1 opacity-0" x-transition:enter-end="translate-y-0 opacity-100" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="translate-y-0 opacity-100" x-transition:leave-end="translate-y-1 opacity-0" role="radiogroup" aria-label="Urutkan produk" class="absolute right-0 top-full mt-2 w-full min-w-56 rounded-xl border border-bina-line bg-white p-2 shadow-lg ring-1 ring-bina-ink/5">
                <p class="px-3 pb-2 pt-1 text-[10px] font-bold uppercase tracking-[.12em] text-bina-muted">Urutkan produk</p>
                <label class="flex cursor-pointer items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition-colors hover:bg-bina-canvas focus-within:ring-2 focus-within:ring-bina-orange/30 has-[:checked]:bg-bina-sand has-[:checked]:font-semibold has-[:checked]:text-bina-orange">
                    <input x-ref="sortOption0" x-model="sort" type="radio" name="sort" value="" @checked(! request('sort')) @change="open = false; $nextTick(() => $el.form.requestSubmit())" class="sr-only">
                    <span class="flex-1">Rekomendasi</span><span x-show="sort === ''" aria-hidden="true" class="text-bina-orange">✓</span>
                </label>
                <label class="flex cursor-pointer items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition-colors hover:bg-bina-canvas focus-within:ring-2 focus-within:ring-bina-orange/30 has-[:checked]:bg-bina-sand has-[:checked]:font-semibold has-[:checked]:text-bina-orange">
                    <input x-model="sort" type="radio" name="sort" value="price_low" @checked(request('sort') === 'price_low') @change="open = false; $nextTick(() => $el.form.requestSubmit())" class="sr-only">
                    <span class="flex-1">Harga terendah</span><span x-show="sort === 'price_low'" aria-hidden="true" class="text-bina-orange">✓</span>
                </label>
                <label class="flex cursor-pointer items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition-colors hover:bg-bina-canvas focus-within:ring-2 focus-within:ring-bina-orange/30 has-[:checked]:bg-bina-sand has-[:checked]:font-semibold has-[:checked]:text-bina-orange">
                    <input x-model="sort" type="radio" name="sort" value="price_high" @checked(request('sort') === 'price_high') @change="open = false; $nextTick(() => $el.form.requestSubmit())" class="sr-only">
                    <span class="flex-1">Harga tertinggi</span><span x-show="sort === 'price_high'" aria-hidden="true" class="text-bina-orange">✓</span>
                </label>
                <label class="flex cursor-pointer items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition-colors hover:bg-bina-canvas focus-within:ring-2 focus-within:ring-bina-orange/30 has-[:checked]:bg-bina-sand has-[:checked]:font-semibold has-[:checked]:text-bina-orange">
                    <input x-model="sort" type="radio" name="sort" value="name" @checked(request('sort') === 'name') @change="open = false; $nextTick(() => $el.form.requestSubmit())" class="sr-only">
                    <span class="flex-1">Nama produk</span><span x-show="sort === 'name'" aria-hidden="true" class="text-bina-orange">✓</span>
                </label>
            </div>
        </div>
        <button class="rounded-lg bg-bina-orange px-6 py-3 text-sm font-semibold text-white">Cari produk</button>
    </div>

    <div class="mt-5 grid items-start gap-5 lg:grid-cols-[220px_1fr]">
        <aside class="rounded-xl border border-bina-line bg-white p-4 sm:p-5">
            <h2 class="font-bold">Filter produk</h2>
            <fieldset class="mt-5">
                <legend class="text-[10px] font-bold tracking-[.12em] text-bina-muted">KATEGORI</legend>
                <div class="mt-3 space-y-3 text-sm">
                    <label class="flex items-center gap-2"><input type="radio" name="category" value="" @checked(! request('category')) onchange="this.form.requestSubmit()" class="accent-bina-orange"> Semua kategori</label>
                    @foreach($categories as $category)
                        <label class="flex items-center gap-2"><input type="radio" name="category" value="{{ $category }}" @checked(request('category') === $category) onchange="this.form.requestSubmit()" class="accent-bina-orange"> {{ $category }}</label>
                    @endforeach
                </div>
            </fieldset>
            <fieldset class="mt-6 border-t border-bina-line pt-5">
                <legend class="text-[10px] font-bold tracking-[.12em] text-bina-muted">MEREK</legend>
                <div class="mt-3 space-y-3 text-sm">
                    @foreach(['tiga-roda' => 'Tiga Roda', 'semen-gresik' => 'Semen Gresik', 'rucika' => 'Rucika', 'nippon-paint' => 'Nippon Paint'] as $value => $label)
                        <label class="flex items-center gap-2"><input type="radio" name="brand" value="{{ $value }}" @checked(request('brand') === $value) onchange="this.form.requestSubmit()" class="accent-bina-orange"> {{ $label }}</label>
                    @endforeach
                    <label class="flex items-center gap-2"><input type="radio" name="brand" value="" @checked(! request('brand')) onchange="this.form.requestSubmit()" class="accent-bina-orange"> Semua merek</label>
                </div>
            </fieldset>
            <fieldset class="mt-6 border-t border-bina-line pt-5">
                <legend class="text-[10px] font-bold tracking-[.12em] text-bina-muted">KETERSEDIAAN</legend>
                <div class="mt-3 space-y-3 text-sm">
                    <label class="flex items-center gap-2"><input type="radio" name="availability" value="" @checked(! request('availability')) onchange="this.form.requestSubmit()" class="accent-bina-orange"> Semua stok</label>
                    <label class="flex items-center gap-2"><input type="radio" name="availability" value="available" @checked(request('availability') === 'available') onchange="this.form.requestSubmit()" class="accent-bina-orange"> Tersedia</label>
                    <label class="flex items-center gap-2"><input type="radio" name="availability" value="out" @checked(request('availability') === 'out') onchange="this.form.requestSubmit()" class="accent-bina-orange"> Hanya stok habis</label>
                </div>
            </fieldset>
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
