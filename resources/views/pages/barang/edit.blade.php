@extends('layouts.employee')

@section('title', 'Edit produk dan harga | Bina Jaya')
@section('breadcrumb', 'Ruang kerja / Produk & harga / Edit produk')

@section('content')
    <div class="mx-auto max-w-[1128px] space-y-5">
        <div><h1 class="text-[26px] font-bold leading-tight sm:text-[30px]">Form produk dan harga</h1><p class="mt-2 text-sm text-bina-muted">Perbarui data {{ $barang->nama_barang }}. Nilai lama ditampilkan sebagai acuan.</p></div>
        <section class="rounded-xl bg-white p-5 sm:p-6">
            <h2 class="text-base font-semibold">Data &amp; spesifikasi produk</h2>
            <form action="{{ route('barang.update', $barang) }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-5">@csrf @method('PUT')
                <div class="grid gap-5 md:grid-cols-2">
                    <div><label for="nama_barang" class="mb-2 block text-[10px] font-medium text-bina-muted">Nama produk *</label><input id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required class="h-11 w-full rounded-lg border border-bina-line bg-[#f7f8fa] px-3 text-xs focus:border-bina-orange focus:outline-none">@error('nama_barang')<p class="mt-1 text-xs text-bina-danger">{{ $message }}</p>@enderror</div>
                    <div><label for="kode_barang" class="mb-2 block text-[10px] font-medium text-bina-muted">Kode SKU *</label><input id="kode_barang" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang) }}" required class="h-11 w-full rounded-lg border border-bina-line bg-[#f7f8fa] px-3 text-xs focus:border-bina-orange focus:outline-none">@error('kode_barang')<p class="mt-1 text-xs text-bina-danger">{{ $message }}</p>@enderror</div>
                    <div><label for="kategori" class="mb-2 block text-[10px] font-medium text-bina-muted">Kategori</label><input id="kategori" name="kategori" value="{{ old('kategori', $barang->kategori) }}" class="h-11 w-full rounded-lg border border-bina-line bg-[#f7f8fa] px-3 text-xs focus:border-bina-orange focus:outline-none">@error('kategori')<p class="mt-1 text-xs text-bina-danger">{{ $message }}</p>@enderror</div>
                    <div><label for="satuan" class="mb-2 block text-[10px] font-medium text-bina-muted">Satuan *</label><input id="satuan" name="satuan" value="{{ old('satuan', $barang->satuan) }}" required class="h-11 w-full rounded-lg border border-bina-line bg-[#f7f8fa] px-3 text-xs focus:border-bina-orange focus:outline-none">@error('satuan')<p class="mt-1 text-xs text-bina-danger">{{ $message }}</p>@enderror</div>
                    <div><label for="harga_beli" class="mb-2 block text-[10px] font-medium text-bina-muted">Harga beli (Rp) *</label><input id="harga_beli" type="number" min="0" name="harga_beli" value="{{ old('harga_beli', (int) $barang->harga_beli) }}" required class="h-11 w-full rounded-lg border border-bina-line bg-[#f7f8fa] px-3 text-xs focus:border-bina-orange focus:outline-none">@error('harga_beli')<p class="mt-1 text-xs text-bina-danger">{{ $message }}</p>@enderror</div>
                    <div><label for="harga_jual" class="mb-2 block text-[10px] font-medium text-bina-muted">Harga jual (Rp) *</label><input id="harga_jual" type="number" min="0" name="harga_jual" value="{{ old('harga_jual', (int) $barang->harga_jual) }}" required class="h-11 w-full rounded-lg border border-bina-line bg-[#f7f8fa] px-3 text-xs focus:border-bina-orange focus:outline-none">@error('harga_jual')<p class="mt-1 text-xs text-bina-danger">{{ $message }}</p>@enderror</div>
                    <div><label for="stok" class="mb-2 block text-[10px] font-medium text-bina-muted">Stok saat ini *</label><input id="stok" type="number" min="0" name="stok" value="{{ old('stok', $barang->stok) }}" required class="h-11 w-full rounded-lg border border-bina-line bg-[#f7f8fa] px-3 text-xs focus:border-bina-orange focus:outline-none">@error('stok')<p class="mt-1 text-xs text-bina-danger">{{ $message }}</p>@enderror</div>
                    <div><label for="stok_minimum" class="mb-2 block text-[10px] font-medium text-bina-muted">Stok minimum *</label><input id="stok_minimum" type="number" min="0" name="stok_minimum" value="{{ old('stok_minimum', $barang->stok_minimum) }}" required class="h-11 w-full rounded-lg border border-bina-line bg-[#f7f8fa] px-3 text-xs focus:border-bina-orange focus:outline-none">@error('stok_minimum')<p class="mt-1 text-xs text-bina-danger">{{ $message }}</p>@enderror</div>
                </div>
                <div>
                    <label for="gambar" class="mb-2 block text-[10px] font-medium text-bina-muted">Foto produk</label>
                    @if ($barang->gambar)
                        <img src="{{ Storage::disk('public')->url($barang->gambar) }}" alt="{{ $barang->nama_barang }}" class="mb-3 size-24 rounded-lg bg-[#f7f8fa] object-contain p-2">
                    @endif
                    <input id="gambar" name="gambar" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-bina-line bg-[#f7f8fa] px-3 py-3 text-xs file:mr-3 file:rounded-md file:border-0 file:bg-[#fff0e7] file:px-3 file:py-2 file:text-xs file:font-semibold file:text-bina-orange">
                    <p class="mt-1 text-[10px] text-bina-muted">Pilih file baru jika ingin mengganti foto. JPG, PNG, atau WebP, maksimal 5 MB.</p>
                    @error('gambar')<p class="mt-1 text-xs text-bina-danger">{{ $message }}</p>@enderror
                </div>
                <p class="text-xs text-bina-orange">Harga jual yang diperbarui akan digunakan pada penjualan berikutnya.</p>
                <div class="flex flex-wrap justify-end gap-3"><a href="{{ route($productIndexRoute) }}" class="inline-flex h-10 items-center rounded-lg border border-bina-line px-5 text-xs font-semibold">Batal</a><button class="h-10 rounded-lg bg-bina-orange px-6 text-xs font-semibold text-white">Simpan perubahan</button></div>
            </form>
        </section>
    </div>
@endsection
