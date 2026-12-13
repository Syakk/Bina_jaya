@extends('layouts.employee')

@section('title', 'Pesanan online | Bina Jaya')
@section('breadcrumb', 'Ruang kerja / Pegawai / Pesanan online')

@section('content')
    <div class="mx-auto max-w-[1128px] space-y-5">
        <div><h1 class="text-[26px] font-bold leading-tight sm:text-[30px]">Pesanan online</h1><p class="mt-2 text-sm text-bina-muted">Periksa detail pesanan dan siapkan pemenuhan material.</p></div>
        @if ($errors->any())<div role="alert" class="rounded-lg bg-bina-danger-soft px-4 py-3 text-xs text-bina-danger">{{ $errors->first() }}</div>@endif
        <div class="grid gap-4 lg:grid-cols-[.78fr_1.22fr]">
            <section class="min-w-0 rounded-xl bg-white p-4 sm:p-5">
                <form method="GET" action="{{ route('employee.orders') }}">
                    <label for="order-search" class="sr-only">Cari pesanan atau pelanggan</label>
                    <input id="order-search" type="search" name="q" value="{{ request('q') }}" placeholder="Cari pesanan atau pelanggan..." class="h-10 w-full rounded-lg border border-bina-line px-3 text-xs focus:border-bina-orange focus:outline-none">
                    @if(request('selected'))<input type="hidden" name="selected" value="{{ request('selected') }}">@endif
                    <div class="mt-3 grid grid-cols-3 gap-2">
                        @foreach ([['all', 'Semua', $statusCounts->sum()], ['Diproses', 'Diproses', $statusCounts->get('Diproses', 0)], ['Siap diambil', 'Siap', $statusCounts->get('Siap diambil', 0)]] as [$value, $label, $count])
                            <button name="status" value="{{ $value }}" class="h-9 rounded-lg border px-2 text-[10px] font-semibold {{ request('status', 'all') === $value ? 'border-transparent bg-[#fff0e7] text-bina-orange' : 'border-bina-line' }}">{{ $label }} {{ $count }}</button>
                        @endforeach
                    </div>
                </form>
                <div class="mt-4 space-y-2">
                    @forelse ($orders as $order)
                        <a href="{{ route('employee.orders', ['selected' => $order->public_id, 'q' => request('q'), 'status' => request('status')]) }}" class="block rounded-lg p-3 transition {{ $selectedOrder?->is($order) ? 'bg-[#fff0e7]' : 'bg-[#f7f8fa] hover:bg-[#eef1f2]' }}">
                            <p class="text-xs font-semibold">#BJB-{{ strtoupper(substr(str_replace('-', '', $order->public_id), 0, 8)) }}</p>
                            <p class="mt-2 text-[11px]">{{ $order->customer_name }} <span class="text-bina-muted">· {{ $order->customer_phone }}</span></p>
                            <p class="mt-2 text-[10px] text-bina-muted">{{ $order->fulfillment === 'pickup' ? 'Ambil sendiri' : 'Diantar toko' }} · {{ $order->created_at->format('H.i') }} WIB</p>
                            <p class="mt-1 text-[10px] font-semibold text-bina-orange">{{ $order->status }}</p>
                        </a>
                    @empty
                        <p data-empty-state class="rounded-lg bg-[#f7f8fa] px-4 py-8 text-center text-xs text-bina-muted">Belum ada pesanan untuk filter ini.</p>
                    @endforelse
                </div>
                <div class="mt-4">{{ $orders->links() }}</div>
            </section>

            @if ($selectedOrder)
                <section class="min-w-0 rounded-xl bg-white p-5 sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3"><div><h2 class="text-xl font-bold">#BJB-{{ strtoupper(substr(str_replace('-', '', $selectedOrder->public_id), 0, 8)) }}</h2><p class="mt-2 text-xs text-bina-muted">{{ $selectedOrder->customer_name }} · {{ $selectedOrder->customer_phone }}</p></div><span class="rounded-full bg-[#fff0e7] px-3 py-1.5 text-[10px] font-semibold text-bina-orange">{{ $selectedOrder->status }}</span></div>
                    <div class="mt-5 border-t border-bina-line pt-4">
                        <p class="text-[9px] font-bold tracking-wide text-bina-muted">{{ $selectedOrder->fulfillment === 'pickup' ? 'PENGAMBILAN' : 'PENGIRIMAN' }}</p>
                        <p class="mt-2 text-xs font-semibold">{{ $selectedOrder->fulfillment === 'pickup' ? 'Ambil sendiri di toko' : 'Diantar toko' }}</p>
                        @if ($selectedOrder->delivery_address)<p class="mt-1 text-xs text-bina-muted">{{ $selectedOrder->delivery_address }}</p>@endif
                        @if ($selectedOrder->status === 'Pesanan dibuat')
                            <form action="{{ route('employee.orders.update', $selectedOrder) }}" method="POST" class="mt-3">@csrf @method('PATCH')<input type="hidden" name="action" value="prepare"><button class="h-9 w-full rounded-lg bg-bina-orange text-[10px] font-semibold text-white hover:bg-[#c84d1e]">Verifikasi &amp; siapkan pesanan</button></form>
                        @endif
                    </div>
                    <div class="mt-4 divide-y divide-bina-line border-y border-bina-line">
                        @foreach ($selectedOrder->items as $item)<div class="flex items-center justify-between gap-3 py-3 text-xs"><span>{{ $item->product_name }}</span><span class="font-semibold">{{ $item->quantity }} {{ $item->unit }}</span></div>@endforeach
                    </div>
                    <div class="flex justify-between gap-3 py-4 text-xs"><span class="text-bina-muted">Total pesanan</span><strong>Rp{{ number_format($selectedOrder->total_amount, 0, ',', '.') }}</strong></div>
                    <p class="text-[9px] font-bold tracking-wide text-bina-muted">PERBARUI STATUS</p>
                    <div class="mt-3 grid gap-2 sm:grid-cols-2">
                        @if ($selectedOrder->status === 'Diproses' && $selectedOrder->fulfillment === 'pickup')<form action="{{ route('employee.orders.update', $selectedOrder) }}" method="POST">@csrf @method('PATCH')<input type="hidden" name="action" value="ready"><button class="h-10 w-full rounded-lg bg-bina-orange text-[10px] font-semibold text-white hover:bg-[#c84d1e]">Tandai siap diambil</button></form>@endif
                        @if ($selectedOrder->status === 'Diproses' && $selectedOrder->fulfillment === 'delivery')<form action="{{ route('employee.orders.update', $selectedOrder) }}" method="POST">@csrf @method('PATCH')<input type="hidden" name="action" value="ship"><button class="h-10 w-full rounded-lg bg-bina-orange text-[10px] font-semibold text-white">Tandai dikirim</button></form>@endif
                    </div>
                    <p class="mt-3 text-[10px] leading-4 text-bina-muted">Perubahan status akan terlihat di halaman status pesanan pelanggan.</p>
                    <a href="{{ route('store.status', $selectedOrder->public_id) }}" class="mt-4 flex h-10 items-center justify-center rounded-lg border border-bina-line text-[10px] font-semibold">Lihat status pelanggan ↗</a>
                </section>
            @else
                <section class="grid min-h-[360px] place-items-center rounded-xl bg-white p-6 text-center"><div><p class="text-sm font-semibold">Pilih pesanan</p><p class="mt-1 text-xs text-bina-muted">Detail pesanan akan tampil di panel ini.</p></div></section>
            @endif
        </div>
    </div>
@endsection
