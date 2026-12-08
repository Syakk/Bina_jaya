@extends('layouts.employee')

@section('title', 'Laporan penjualan | Bina Jaya')
@section('breadcrumb', 'Ruang kerja / Manajemen toko / Laporan')

@section('content')
    <div class="mx-auto max-w-[1128px] space-y-4">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div><h1 class="text-[26px] font-bold leading-tight sm:text-[30px]">Laporan penjualan</h1><p class="mt-2 text-sm text-bina-muted">Rekap usaha untuk evaluasi dan persiapan laporan pajak.</p></div>
            <div class="flex gap-2"><a href="{{ route('reports.preview', ['from' => $from->toDateString(), 'to' => $to->toDateString()]) }}" class="inline-flex h-11 items-center rounded-lg border border-bina-line bg-white px-5 text-xs font-semibold">Pratinjau PDF</a><a href="{{ route('reports.export', ['from' => $from->toDateString(), 'to' => $to->toDateString()]) }}" class="inline-flex h-11 items-center rounded-lg bg-bina-orange px-5 text-xs font-semibold text-white">Ekspor Excel</a></div>
        </div>
        <form method="GET" action="{{ route('reports.sales') }}" class="flex flex-wrap items-end gap-3 rounded-xl bg-white p-4">
            <div><label for="from" class="mb-1.5 block text-[10px] font-semibold text-bina-muted">Dari tanggal</label><input id="from" name="from" type="date" value="{{ $from->toDateString() }}" class="h-10 rounded-lg border border-bina-line px-3 text-xs"></div>
            <div><label for="to" class="mb-1.5 block text-[10px] font-semibold text-bina-muted">Sampai tanggal</label><input id="to" name="to" type="date" value="{{ $to->toDateString() }}" class="h-10 rounded-lg border border-bina-line px-3 text-xs">@error('to')<p class="mt-1 text-[10px] text-bina-danger">{{ $message }}</p>@enderror</div>
            <button class="h-10 rounded-lg border border-bina-line px-5 text-xs font-semibold">Terapkan periode</button>
        </form>
        <section class="grid gap-4 md:grid-cols-3">
            @foreach ([['Omzet periode ini', 'Rp'.number_format($totalRevenue, 0, ',', '.')], ['Transaksi & pesanan', number_format($storeTransactions + $onlineOrders)], ['Material terjual', number_format($itemsSold).' unit']] as [$label, $value])
                <article class="rounded-[10px] bg-white p-5"><p class="text-xs text-bina-muted">{{ $label }}</p><p class="mt-2 text-2xl font-bold">{{ $value }}</p><p class="mt-2 text-[10px] text-bina-muted">{{ $from->format('d M Y') }} – {{ $to->format('d M Y') }}</p></article>
            @endforeach
        </section>
        <section class="rounded-xl bg-white p-5">
            <h2 class="text-base font-semibold">Tren penjualan 7 hari</h2><p class="mt-1 text-[10px] text-bina-muted">Omzet berdasarkan tanggal transaksi dan pesanan dibuat</p>
            @php($maximumSales = max(1, (float) $salesTrend->max('revenue')))
            <div class="mt-6 grid h-40 grid-cols-7 items-end gap-3 border-b border-bina-line px-2">
                @foreach ($salesTrend as $day)
                    <div class="flex h-full flex-col items-center justify-end gap-2" title="{{ $day['label'] }} · Rp{{ number_format($day['revenue'], 0, ',', '.') }}"><div class="w-full max-w-12 rounded-t {{ $loop->last ? 'bg-bina-orange' : 'bg-[#d5e0e4]' }}" style="height: {{ max(4, (int) (($day['revenue'] / $maximumSales) * 100)) }}%"></div><span class="mb-[-22px] text-[9px] text-bina-muted">{{ $day['label'] }}</span></div>
                @endforeach
            </div>
        </section>
        <section class="rounded-xl bg-white p-5">
            <h2 class="text-base font-semibold">Ringkasan per kanal</h2>
            <div class="mt-4 overflow-x-auto"><table class="w-full min-w-[540px] text-left text-xs"><thead><tr class="border-b border-bina-line text-[10px] text-bina-muted"><th class="py-3 font-medium">Kanal</th><th class="py-3 font-medium">Transaksi</th><th class="py-3 font-medium">Omzet</th><th class="py-3 font-medium">Kontribusi</th></tr></thead><tbody>
                @foreach ($channelRows as $row)<tr class="border-b border-bina-line last:border-0"><td class="py-3">{{ $row['label'] }}</td><td class="py-3">{{ number_format($row['count']) }}</td><td class="py-3">Rp{{ number_format($row['revenue'], 0, ',', '.') }}</td><td class="py-3">{{ number_format($row['share'], 2, ',', '.') }}%</td></tr>@endforeach
                <tr class="font-semibold"><td class="py-3">Total</td><td class="py-3">{{ number_format($storeTransactions + $onlineOrders) }}</td><td class="py-3">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</td><td class="py-3">{{ $totalRevenue > 0 ? '100%' : '0%' }}</td></tr>
            </tbody></table></div>
        </section>
    </div>
@endsection
