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
            <div><label for="from" class="mb-1.5 block text-[10px] font-semibold text-bina-muted">Dari tanggal</label><div class="relative"><input id="from" name="from" type="date" value="{{ $from->toDateString() }}" x-ref="fromDate" class="h-11 w-44 cursor-pointer rounded-lg border border-bina-line bg-white px-3 pe-10 text-sm focus:border-bina-orange focus:outline-none"><button type="button" aria-label="Pilih tanggal awal" @click="$refs.fromDate.showPicker ? $refs.fromDate.showPicker() : $refs.fromDate.focus()" class="absolute inset-y-0 end-0 grid w-10 place-items-center text-bina-muted hover:text-bina-orange"><svg aria-hidden="true" viewBox="0 0 20 20" fill="none" class="size-4"><rect x="2.5" y="4" width="15" height="13" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M6 2.5v3M14 2.5v3M3 8h14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></button></div></div>
            <div><label for="to" class="mb-1.5 block text-[10px] font-semibold text-bina-muted">Sampai tanggal</label><div class="relative"><input id="to" name="to" type="date" value="{{ $to->toDateString() }}" x-ref="toDate" class="h-11 w-44 cursor-pointer rounded-lg border border-bina-line bg-white px-3 pe-10 text-sm focus:border-bina-orange focus:outline-none"><button type="button" aria-label="Pilih tanggal akhir" @click="$refs.toDate.showPicker ? $refs.toDate.showPicker() : $refs.toDate.focus()" class="absolute inset-y-0 end-0 grid w-10 place-items-center text-bina-muted hover:text-bina-orange"><svg aria-hidden="true" viewBox="0 0 20 20" fill="none" class="size-4"><rect x="2.5" y="4" width="15" height="13" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M6 2.5v3M14 2.5v3M3 8h14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></button></div>@error('to')<p class="mt-1 text-[10px] text-bina-danger">{{ $message }}</p>@enderror</div>
            <button class="h-10 rounded-lg border border-bina-line px-5 text-xs font-semibold">Terapkan periode</button>
        </form>
        <section class="grid gap-4 md:grid-cols-3">
            @foreach ([['Omzet periode ini', 'Rp'.number_format($totalRevenue, 0, ',', '.')], ['Transaksi & pesanan', number_format($storeTransactions + $onlineOrders)], ['Material terjual', number_format($itemsSold).' unit']] as [$label, $value])
                <article class="rounded-[10px] bg-white p-5"><p class="text-xs text-bina-muted">{{ $label }}</p><p class="mt-2 text-2xl font-bold">{{ $value }}</p><p class="mt-2 text-[10px] text-bina-muted">{{ $from->format('d M Y') }} – {{ $to->format('d M Y') }}</p></article>
            @endforeach
        </section>
        <section data-reveal="sales-chart" class="rounded-xl bg-white p-5">
            <h2 class="text-base font-semibold">Tren penjualan 7 hari</h2><p class="mt-1 text-[10px] text-bina-muted">Omzet berdasarkan tanggal transaksi dan pesanan dibuat</p>
            @php($maximumSales = max(1, (float) $salesTrend->max('revenue')))
            <div class="mt-6 grid h-40 grid-cols-7 items-end gap-3 border-b border-bina-line px-2">
                @foreach ($salesTrend as $day)
                    <div data-sales-column class="group flex h-full cursor-pointer flex-col items-center justify-end gap-2 text-center" aria-label="{{ $day['label'] }}, omzet Rp{{ number_format($day['revenue'], 0, ',', '.') }}"><span data-sales-value class="whitespace-nowrap text-[9px] font-medium text-bina-muted transition duration-200 group-hover:scale-110 group-hover:font-bold group-hover:text-bina-ink sm:text-[11px]">Rp{{ number_format($day['revenue'], 0, ',', '.') }}</span><div data-sales-bar class="w-full max-w-12 rounded-t bg-bina-orange transition duration-200 group-hover:-translate-y-1 group-hover:scale-x-110 group-hover:brightness-110 group-hover:shadow-lg" style="height: {{ max(4, (int) (($day['revenue'] / $maximumSales) * 76)) }}%"></div><span data-sales-date class="mb-[-22px] text-[9px] text-bina-muted transition-colors duration-200 group-hover:font-semibold group-hover:text-bina-orange">{{ $day['label'] }}</span></div>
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
