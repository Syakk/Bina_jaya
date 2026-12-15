@extends('layouts.employee')

@section('title', (request('view') === 'stock' ? 'Stok & gudang' : 'Produk & harga').' | Bina Jaya')
@section('breadcrumb', 'Ruang kerja / Manajemen toko')

@section('content')
    @php($stockView = request('view') === 'stock')
    @php($activeFilterCount = (filled(request('category')) ? 1 : 0) + (request('stock_status', 'all') !== 'all' ? 1 : 0))
    <div class="mx-auto max-w-[1128px] space-y-5" x-data="{
        stokModalOpen: false,
        filterOpen: false,
        stockMode: 'tambah',
        selectedBarang: { id: null, nama: '', stok: 0, satuan: '' },
        openStokModal(id, nama, stok, satuan, mode = 'tambah') { this.selectedBarang = { id, nama, stok, satuan }; this.stockMode = mode; this.stokModalOpen = true; }
    }">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-[26px] font-bold leading-tight sm:text-[30px]">{{ $stockView ? 'Stok & gudang' : 'Produk & harga' }}</h1>
                <p class="mt-2 text-sm text-bina-muted">{{ $stockView ? 'Pantau persediaan dan jaga catatan stok tetap akurat.' : 'Kelola katalog dan pusat pembaruan harga toko.' }}</p>
            </div>
            @if ($canManageProducts)
            <div class="flex flex-wrap gap-2">
                @if ($stockView)
                    <button type="button" @click="if ({{ $barangs->first() ? 'true' : 'false' }}) openStokModal({{ $barangs->first()?->id ?? 'null' }}, @js($barangs->first()?->nama_barang ?? ''), {{ $barangs->first()?->stok ?? 0 }}, @js($barangs->first()?->satuan ?? ''), 'set')" @disabled($barangs->isEmpty()) class="h-11 rounded-lg border border-bina-line bg-white px-4 text-xs font-semibold disabled:opacity-50">Stock opname</button>
                    <button type="button" @click="if ({{ $barangs->first() ? 'true' : 'false' }}) openStokModal({{ $barangs->first()?->id ?? 'null' }}, @js($barangs->first()?->nama_barang ?? ''), {{ $barangs->first()?->stok ?? 0 }}, @js($barangs->first()?->satuan ?? ''), 'tambah')" @disabled($barangs->isEmpty()) class="h-11 rounded-lg bg-bina-orange px-5 text-xs font-semibold text-white disabled:opacity-50">+ Barang masuk</button>
                @else
                    <a href="{{ route('barang.create') }}" class="inline-flex h-11 items-center rounded-lg bg-bina-orange px-5 text-xs font-semibold text-white">+ Tambah produk</a>
                @endif
            </div>
            @endif
        </div>

        @if ($stockView)
            <section data-stagger-cards class="grid gap-4 md:grid-cols-3">
                <article class="rounded-[10px] bg-white p-4"><p class="text-[11px] text-bina-muted">SKU aktif</p><p class="mt-2 text-2xl font-bold">{{ number_format($totalProducts) }}</p><p class="mt-1 text-[10px] text-bina-muted">Produk dalam katalog</p></article>
                <article class="rounded-[10px] bg-white p-4"><p class="text-[11px] text-bina-muted">Di bawah minimum</p><p class="mt-2 text-2xl font-bold">{{ number_format($minimumStockCount) }} SKU</p><p class="mt-1 text-[10px] text-bina-muted">Prioritaskan restock</p></article>
                <article class="rounded-[10px] bg-white p-4"><p class="text-[11px] text-bina-muted">Total persediaan</p><p class="mt-2 text-2xl font-bold">{{ number_format($totalStock) }} unit</p><p class="mt-1 text-[10px] text-bina-muted">Gabungan seluruh barang</p></article>
            </section>
        @else
            <div class="rounded-lg bg-[#fff0e7] px-4 py-4">
                <p class="text-sm font-semibold">Pembaruan harga terpusat</p>
                <p class="mt-1 text-xs text-bina-muted">Perubahan harga jual pada data produk akan digunakan di katalog dan kasir.</p>
            </div>
        @endif

        <section class="rounded-xl bg-white p-4 sm:p-5">
            <div class="mb-4 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <form action="{{ route($productIndexRoute) }}" method="GET" class="relative min-w-0 flex-1">
                    @if ($stockView)<input type="hidden" name="view" value="stock">@endif
                    <div class="flex min-w-0 gap-3">
                        <button type="button" @click="filterOpen = !filterOpen" :aria-expanded="filterOpen" aria-controls="barang-filter-panel" class="inline-flex h-11 shrink-0 items-center gap-2 rounded-lg border border-bina-line px-4 text-xs font-semibold transition-colors hover:border-bina-orange hover:text-bina-orange">
                            <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" class="size-4"><path d="M3 4h14l-5.5 6.2v4.3L8.5 16v-5.8L3 4Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
                            Filter
                            @if ($activeFilterCount > 0)<span class="grid size-5 place-items-center rounded-full bg-bina-ink text-[10px] text-white">{{ $activeFilterCount }}</span>@endif
                        </button>
                        <label class="sr-only" for="barang-search">Cari nama produk, kode, atau kategori</label>
                        <input id="barang-search" type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama produk, kode, atau kategori..." class="h-11 min-w-0 flex-1 rounded-lg border border-bina-line px-4 text-xs focus:border-bina-orange focus:outline-none">
                        <button class="h-11 rounded-lg border border-bina-line px-5 text-xs font-semibold">Cari</button>
                    </div>
                    <div id="barang-filter-panel" x-cloak x-show="filterOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-1 scale-[.98]" x-transition:enter-end="opacity-100 translate-y-0 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0 scale-100" x-transition:leave-end="opacity-0 -translate-y-1 scale-[.98]" @click.outside="filterOpen = false" @keydown.escape.window="filterOpen = false" class="absolute start-0 top-full z-30 mt-2 w-[min(32rem,calc(100vw-3rem))] space-y-5 rounded-xl border border-bina-line bg-white p-5 shadow-lg">
                        <fieldset>
                            <legend class="mb-2 text-xs font-semibold text-bina-muted">Kategori</legend>
                            <div class="flex flex-wrap gap-2">
                                <label class="cursor-pointer">
                                    <input class="peer sr-only" type="radio" name="category" value="" @checked(request('category', '') === '') @change="$el.form.requestSubmit()">
                                    <span class="inline-flex rounded-full border px-3 py-2 text-xs font-medium transition duration-150 hover:-translate-y-px peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-bina-orange {{ request('category', '') === '' ? 'border-bina-ink bg-bina-ink text-white' : 'border-bina-line bg-white text-bina-muted hover:border-bina-orange hover:text-bina-ink' }}">Semua kategori</span>
                                </label>
                                @foreach ($categories as $category)
                                    <label class="cursor-pointer">
                                        <input class="peer sr-only" type="radio" name="category" value="{{ $category }}" @checked(request('category') === $category) @change="$el.form.requestSubmit()">
                                        <span class="inline-flex rounded-full border px-3 py-2 text-xs font-medium transition duration-150 hover:-translate-y-px peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-bina-orange {{ request('category') === $category ? 'border-bina-ink bg-bina-ink text-white' : 'border-bina-line bg-white text-bina-muted hover:border-bina-orange hover:text-bina-ink' }}">{{ $category }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend class="mb-2 text-xs font-semibold text-bina-muted">Status stok</legend>
                            <div class="flex flex-wrap gap-2">
                                @foreach (['all' => 'Semua status', 'available' => 'Stok tersedia', 'low' => 'Di bawah minimum', 'empty' => 'Stok habis', 'normal' => 'Stok aman'] as $value => $label)
                                    @php($isStockFilterSelected = request('stock_status', 'all') === $value)
                                <label class="cursor-pointer">
                                        <input class="peer sr-only" type="radio" name="stock_status" value="{{ $value }}" @checked($isStockFilterSelected) @change="$el.form.requestSubmit()">
                                        <span class="inline-flex rounded-full border px-3 py-2 text-xs font-medium transition duration-150 hover:-translate-y-px peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-bina-orange {{ $isStockFilterSelected ? 'border-bina-ink bg-bina-ink text-white' : 'border-bina-line bg-white text-bina-muted hover:border-bina-orange hover:text-bina-ink' }}">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                        @if ($activeFilterCount > 0)
                            <div class="flex justify-end border-t border-bina-line pt-3"><a href="{{ route($productIndexRoute, ['view' => $stockView ? 'stock' : null, 'search' => request('search')]) }}" class="text-xs font-semibold text-bina-muted transition-colors hover:text-bina-orange">Hapus semua filter</a></div>
                        @endif
                    </div>
                </form>
                <a href="{{ route($productIndexRoute, ['view' => $stockView ? null : 'stock', 'search' => request('search'), 'category' => request('category'), 'stock_status' => request('stock_status')]) }}" class="inline-flex h-11 items-center justify-center rounded-lg border border-bina-line px-4 text-xs font-semibold">{{ $stockView ? 'Lihat produk & harga' : 'Buka stok & gudang' }}</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-left">
                    <thead><tr class="border-b border-bina-line text-[10px] text-bina-muted"><th class="py-3 font-medium">Produk / SKU</th><th class="py-3 font-medium">Kategori</th><th class="py-3 font-medium">{{ $stockView ? 'Stok sistem' : 'Harga satuan' }}</th><th class="py-3 font-medium">{{ $stockView ? 'Minimum' : 'Stok' }}</th>@if ($canManageProducts)<th class="py-3 text-right font-medium">Aksi</th>@endif</tr></thead>
                    <tbody>
                        @forelse ($barangs as $barang)
                            <tr class="border-b border-bina-line last:border-0">
                                <td class="py-3.5"><div class="flex items-center gap-3">
                                    <img src="{{ $barang->gambar ? Storage::disk('public')->url($barang->gambar) : asset('assets/figma/cement-three-roads.png') }}" alt="{{ $barang->nama_barang }}" class="size-12 shrink-0 rounded-lg bg-[#f7f8fa] object-contain p-1">
                                    <div><p class="text-xs font-medium">{{ $barang->nama_barang }}</p><p class="mt-1 text-[9px] text-bina-muted">{{ $barang->kode_barang }}</p></div>
                                </div></td>
                                <td class="py-3.5 text-xs">{{ $barang->kategori ?: 'Material bangunan' }}</td>
                                <td class="py-3.5 text-xs">{{ $stockView ? $barang->stok.' '.$barang->satuan : 'Rp'.number_format($barang->harga_jual, 0, ',', '.') }}</td>
                                <td class="py-3.5 text-xs {{ $barang->stok <= $barang->stok_minimum ? 'text-bina-orange' : '' }}">{{ $stockView ? $barang->stok_minimum.' '.$barang->satuan : $barang->stok.' '.$barang->satuan }}</td>
                                @if ($canManageProducts)<td class="py-3.5 text-right"><div class="inline-flex items-center gap-2">
                                    <button type="button" @click="openStokModal({{ $barang->id }}, @js($barang->nama_barang), {{ $barang->stok }}, @js($barang->satuan), '{{ $stockView ? 'set' : 'tambah' }}')" class="rounded-lg border border-bina-line px-3 py-2 text-[10px] font-semibold">{{ $stockView ? 'Sesuaikan' : '+ Stok' }}</button>
                                    <a href="{{ route('barang.edit', $barang) }}" class="rounded-lg border border-bina-line px-3 py-2 text-[10px] font-semibold">{{ $stockView ? 'Detail' : 'Edit' }}</a>
                                    @unless($stockView)
                                        <form action="{{ route('barang.destroy', $barang) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">@csrf @method('DELETE')<button class="rounded-lg px-2 py-2 text-[10px] font-semibold text-bina-danger">Hapus</button></form>
                                    @endunless
                                </div></td>@endif
                            </tr>
                        @empty
                            <tr><td data-empty-state colspan="{{ $canManageProducts ? 5 : 4 }}" class="py-10 text-center"><p class="text-sm font-semibold">Belum ada data barang.</p><p class="mt-1 text-xs text-bina-muted">{{ $canManageProducts ? 'Tambahkan produk melalui formulir agar muncul di inventaris toko.' : 'Data produk akan muncul di sini setelah ditambahkan oleh owner.' }}</p></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-5">{{ $barangs->links() }}</div>
        </section>

        @if ($canManageProducts)
        <div x-cloak x-show="stokModalOpen" x-transition:enter="transition-opacity ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 z-[100] grid place-items-center bg-bina-ink/55 p-4" @keydown.escape.window="stokModalOpen = false">
            <section x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="scale-95 opacity-0" x-transition:enter-end="scale-100 opacity-100" x-transition:leave="transition duration-150 ease-in" x-transition:leave-start="scale-100 opacity-100" x-transition:leave-end="scale-95 opacity-0" @click.outside="stokModalOpen = false" role="dialog" aria-modal="true" aria-labelledby="stock-modal-title" class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
                <h2 id="stock-modal-title" class="text-lg font-semibold">Penyesuaian stok</h2>
                <p class="mt-2 text-sm text-bina-muted"><span x-text="selectedBarang.nama"></span> · stok saat ini <span x-text="selectedBarang.stok + ' ' + selectedBarang.satuan"></span></p>
                <form :action="'{{ url('/barang') }}/' + selectedBarang.id + '/stok'" method="POST" class="mt-5 space-y-4">@csrf @method('PATCH')
                    <div><label for="stock-mode" class="mb-1.5 block text-xs font-semibold">Jenis perubahan</label><select id="stock-mode" name="tipe" x-model="stockMode" class="h-11 w-full rounded-lg border border-bina-line bg-white px-3 text-sm"><option value="tambah">Barang masuk · tambah stok</option><option value="set">Stock opname · sesuaikan jumlah</option></select></div>
                    <div><label for="stock-quantity" class="mb-1.5 block text-xs font-semibold">Jumlah</label><input id="stock-quantity" type="number" min="0" name="jumlah" required class="h-11 w-full rounded-lg border border-bina-line px-3 text-sm"></div>
                    <div class="flex justify-end gap-2"><button type="button" @click="stokModalOpen = false" class="h-10 rounded-lg border border-bina-line px-4 text-xs font-semibold">Batal</button><button class="h-10 rounded-lg bg-bina-orange px-4 text-xs font-semibold text-white">Simpan stok</button></div>
                </form>
            </section>
        </div>
        @endif
    </div>
@endsection
