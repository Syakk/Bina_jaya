@extends('layouts.employee')

@section('title', 'Pratinjau laporan | Bina Jaya')
@section('breadcrumb', 'Ruang kerja / Laporan / Pratinjau ekspor')

@section('content')
    <div class="mx-auto max-w-[1128px] space-y-5">
        <div class="flex flex-wrap items-start justify-between gap-4 print:hidden"><div><h1 class="text-[26px] font-bold leading-tight sm:text-[30px]">Pratinjau ekspor laporan</h1><p class="mt-2 text-sm text-bina-muted">Pratinjau keluaran laporan sebelum dicetak atau disimpan sebagai PDF.</p></div><button type="button" onclick="window.print()" class="h-11 rounded-lg bg-bina-orange px-5 text-xs font-semibold text-white">Cetak / Simpan PDF</button></div>
        <article class="rounded-xl bg-white p-5 sm:p-8 print:rounded-none print:p-0">
            <img src="{{ asset('assets/figma/bina-jaya-logo.png') }}" alt="Bina Jaya Bangunan" class="h-9 w-[190px] object-contain object-left">
            <h2 class="mt-3 text-base font-semibold">Rekap penjualan · {{ $from->format('d') }}–{{ $to->format('d F Y') }}</h2>
            <p class="mt-1 text-xs text-bina-muted">Disiapkan untuk evaluasi usaha berdasarkan transaksi yang tercatat.</p>
            <div class="mt-8 overflow-x-auto"><table class="w-full min-w-[480px] text-left text-sm"><thead><tr class="border-b border-bina-line text-[10px] text-bina-muted"><th class="py-3 font-medium">Keterangan</th><th class="py-3 font-medium">Nilai</th></tr></thead><tbody>
                <tr class="border-b border-bina-line"><td class="py-3">Total transaksi toko</td><td class="py-3">{{ number_format($storeTransactions) }}</td></tr>
                <tr class="border-b border-bina-line"><td class="py-3">Pesanan online</td><td class="py-3">{{ number_format($onlineOrders) }}</td></tr>
                <tr class="border-b border-bina-line"><td class="py-3">Omzet penjualan toko</td><td class="py-3">Rp{{ number_format($storeRevenue, 0, ',', '.') }}</td></tr>
                <tr class="border-b border-bina-line"><td class="py-3">Omzet pesanan online</td><td class="py-3">Rp{{ number_format($onlineRevenue, 0, ',', '.') }}</td></tr>
                <tr class="font-semibold"><td class="py-3">Total omzet</td><td class="py-3">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</td></tr>
            </tbody></table></div>
            <p class="mt-8 text-[10px] text-bina-orange">Pratinjau ini bukan laporan pajak final. Perhitungan pajak mengikuti kebijakan usaha.</p>
        </article>
        <a href="{{ route('reports.sales', ['from' => $from->toDateString(), 'to' => $to->toDateString()]) }}" class="inline-flex h-10 items-center rounded-lg border border-bina-line bg-white px-5 text-xs font-semibold print:hidden">← Kembali ke laporan</a>
    </div>
    @push('scripts')<style>@media print { aside, header { display: none !important; } main { margin: 0 !important; padding: 0 !important; } body { background: white !important; } }</style>@endpush
@endsection
