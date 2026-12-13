@extends('layouts.storefront')
@section('title', 'Bandingkan produk | Bina Jaya')
@section('content')
<p class="text-sm font-semibold text-bina-orange">PERBANDINGAN PRODUK</p>
<h1 class="mt-2 text-3xl font-bold sm:text-4xl">Material setara, pilihan lebih pasti.</h1>
<p class="mt-2 text-bina-muted">Bandingkan harga, spesifikasi, dan ketersediaan sebelum menentukan pilihan.</p>

<div class="mt-7 overflow-x-auto rounded-xl border border-bina-line bg-white">
    @if($products->isEmpty())
        <div data-empty-state class="p-8">
            <h2 class="font-semibold">Pilih material yang ingin dibandingkan.</h2>
            <p class="mt-2 text-sm text-bina-muted">Tambahkan produk ke daftar perbandingan dari katalog atau halaman detail.</p>
            <a href="{{ route('store.catalog') }}" class="mt-5 inline-block rounded-lg bg-bina-orange px-5 py-3 text-sm font-semibold text-white">Pilih dari katalog</a>
        </div>
    @else
        <table class="w-full min-w-[680px] border-collapse text-left text-sm">
            <thead>
                <tr>
                    <th class="w-[30%] p-5 align-top text-xs font-bold uppercase tracking-wide text-bina-muted">Perbandingan produk</th>
                    @foreach($products as $product)
                        <th class="min-w-[210px] border-l border-bina-line bg-bina-canvas/60 p-4 align-top">
                            <a href="{{ route('store.product', $product) }}" class="block rounded-lg bg-bina-canvas p-3"><img src="{{ $product->store_image }}" alt="{{ $product->nama_barang }}" class="h-28 w-full object-contain"></a>
                            <a href="{{ route('store.product', $product) }}" class="mt-3 block font-bold text-bina-ink hover:text-bina-orange">{{ $product->nama_barang }}</a>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-bina-line">
                <tr><th class="p-4 font-medium text-bina-muted">Harga</th>@foreach($products as $product)<td class="border-l border-bina-line p-4">Rp{{ number_format($product->harga_jual, 0, ',', '.') }} / {{ $product->satuan }}</td>@endforeach</tr>
                <tr><th class="p-4 font-medium text-bina-muted">Kategori</th>@foreach($products as $product)<td class="border-l border-bina-line p-4">{{ $product->kategori ?: 'Material bangunan' }}</td>@endforeach</tr>
                <tr><th class="p-4 font-medium text-bina-muted">Kode produk</th>@foreach($products as $product)<td class="border-l border-bina-line p-4">{{ $product->kode_barang }}</td>@endforeach</tr>
                <tr><th class="p-4 font-medium text-bina-muted">Satuan</th>@foreach($products as $product)<td class="border-l border-bina-line p-4">{{ $product->satuan }}</td>@endforeach</tr>
                <tr><th class="p-4 font-medium text-bina-muted">Ketersediaan</th>@foreach($products as $product)<td class="border-l border-bina-line p-4 {{ $product->stok > 0 ? 'text-bina-success' : 'text-bina-danger' }}">{{ $product->stok > 0 ? $product->stok.' '.$product->satuan.' tersedia' : 'Stok habis' }}</td>@endforeach</tr>
                <tr><th class="p-4 font-medium text-bina-muted">Pilih produk</th>@foreach($products as $product)<td class="border-l border-bina-line p-4"><a class="block rounded-lg bg-bina-orange px-3 py-2 text-center text-xs font-semibold text-white" href="{{ route('store.product', $product) }}">Lihat detail</a><form method="POST" action="{{ route('store.compare.toggle', $product) }}">@csrf<button class="mt-2 w-full rounded-lg border border-bina-line px-3 py-2 text-xs font-semibold">Hapus dari daftar</button></form></td>@endforeach</tr>
            </tbody>
        </table>
    @endif
</div>
<a class="mt-5 inline-block rounded-lg border border-bina-line bg-white px-5 py-3 text-sm font-semibold" href="{{ route('store.catalog') }}">← Kembali ke katalog</a>
@endsection
