@extends('layouts.employee')

@section('title', 'Ringkasan usaha | Bina Jaya')
@section('breadcrumb', 'Ruang kerja / Manajemen toko')

@section('content')
    <div class="mx-auto max-w-[1128px] space-y-4">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div><h1 class="text-[26px] font-bold leading-tight sm:text-[30px]">Ringkasan usaha</h1><p class="mt-2 text-sm text-bina-muted">Kondisi toko berdasarkan catatan transaksi dan persediaan.</p></div>
            <a href="{{ route('reports.sales') }}" class="inline-flex h-11 items-center justify-center rounded-lg bg-bina-orange px-5 text-xs font-semibold text-white">Lihat laporan →</a>
        </div>
        <section data-stagger-cards class="grid gap-4 md:grid-cols-3">
            @foreach ([['Omzet hari ini', 'Rp'.number_format($omzetHariIni, 0, ',', '.')], ['Transaksi hari ini', number_format($transaksiHariIni)], ['Stok di bawah minimum', number_format($barangMenipis->count()).' SKU']] as [$label, $value])
                <article class="min-h-[116px] rounded-[10px] bg-white p-5"><p class="text-xs text-bina-muted">{{ $label }}</p><p class="mt-3 text-[24px] font-bold leading-tight">{{ $value }}</p>@if (str_contains($label, 'hari ini'))<p class="mt-2 text-[10px] text-bina-muted">Kasir + pesanan online</p>@endif</article>
            @endforeach
        </section>
        <section data-reveal="sales-chart" class="rounded-xl bg-white p-5">
            <h2 class="text-base font-semibold">Penjualan 7 hari terakhir</h2>
            <p class="mt-1 text-[10px] text-bina-muted">Berdasarkan transaksi kasir dan pesanan online</p>
            @php($maximumSales = max(1, (float) $salesTrend->max('total')))
            <div class="mt-6 grid h-40 grid-cols-7 items-end gap-3 border-b border-bina-line px-2">
                @foreach ($salesTrend as $day)
                    <div data-sales-column class="group flex h-full cursor-pointer flex-col items-center justify-end gap-2 text-center" aria-label="{{ $day['label'] }} · Rp{{ number_format($day['total'], 0, ',', '.') }}">
                        <span data-sales-value class="whitespace-nowrap text-[9px] font-medium text-bina-muted transition duration-200 group-hover:scale-110 group-hover:font-bold group-hover:text-bina-ink sm:text-[11px]">Rp{{ number_format($day['total'], 0, ',', '.') }}</span>
                        <div data-sales-bar class="w-full max-w-12 rounded-t bg-bina-orange transition duration-200 group-hover:-translate-y-1 group-hover:scale-x-110 group-hover:brightness-110 group-hover:shadow-lg" style="height: {{ max(4, (int) (($day['total'] / $maximumSales) * 76)) }}%"></div>
                        <span data-sales-date class="mb-[-22px] text-[9px] text-bina-muted transition-colors duration-200 group-hover:font-semibold group-hover:text-bina-orange">{{ $day['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>
        <section class="rounded-xl bg-white p-5">
            <div class="flex items-center justify-between gap-3"><h2 class="text-base font-semibold">Perlu restock segera</h2><a href="{{ route('owner.barang.index', ['view' => 'stock']) }}" class="rounded-lg border border-bina-line px-4 py-2 text-xs font-semibold">Buka gudang →</a></div>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[540px] text-left text-xs">
                    <thead><tr class="border-b border-bina-line text-[10px] text-bina-muted"><th class="py-3 font-medium">Produk</th><th class="py-3 font-medium">Stok tersedia</th><th class="py-3 font-medium">Minimum</th><th class="py-3 font-medium">Rekomendasi</th></tr></thead>
                    <tbody>
                        @forelse ($barangMenipis as $barang)
                            <tr class="border-b border-bina-line last:border-0"><td class="py-3">{{ $barang->nama_barang }}</td><td class="py-3">{{ $barang->stok }} {{ $barang->satuan }}</td><td class="py-3">{{ $barang->stok_minimum }} {{ $barang->satuan }}</td><td class="py-3 text-bina-orange">Restock {{ max($barang->stok_minimum * 2 - $barang->stok, $barang->stok_minimum) }} {{ $barang->satuan }}</td></tr>
                        @empty
                            <tr><td data-empty-state colspan="4" class="py-7 text-center text-bina-muted">Tidak ada stok yang berada di bawah batas minimum.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
