@extends('layouts.employee')

@section('title', 'Pesanan online | Bina Jaya')
@section('breadcrumb', 'Ruang kerja / Pegawai / Pesanan online')

@section('content')
    <div class="mx-auto max-w-[1128px] space-y-5">
        <div><h1 class="text-[26px] font-bold leading-tight sm:text-[30px]">Pesanan online</h1><p class="mt-2 text-sm text-bina-muted">Periksa detail pesanan dan siapkan pemenuhan material.</p></div>
        @if ($errors->any())<div role="alert" class="rounded-lg bg-bina-danger-soft px-4 py-3 text-xs text-bina-danger">{{ $errors->first() }}</div>@endif
        <div class="grid gap-4 lg:grid-cols-[.78fr_1.22fr]">
            <section class="min-w-0 rounded-xl bg-white p-4 sm:p-5">
                <form method="GET" action="{{ route($ordersIndexRoute) }}">
                    <label for="order-search" class="sr-only">Cari pesanan atau pelanggan</label>
                    <input id="order-search" type="search" name="q" value="{{ request('q') }}" placeholder="Cari pesanan atau pelanggan..." class="h-10 w-full rounded-lg border border-bina-line px-3 text-xs focus:border-bina-orange focus:outline-none">
                    @if(request('selected'))<input type="hidden" name="selected" value="{{ request('selected') }}">@endif
                    <div class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-4">
                        @foreach ([['all', 'Semua', $statusCounts->sum()], ['Diproses', 'Diproses', $statusCounts->get('Diproses', 0)], ['Siap diambil', 'Siap', $statusCounts->get('Siap diambil', 0)], ['payment_pending', 'Bukti', $paymentProofCount]] as [$value, $label, $count])
                            <button name="status" value="{{ $value }}" class="h-9 rounded-lg border px-2 text-[10px] font-semibold {{ request('status', 'all') === $value ? 'border-transparent bg-[#fff0e7] text-bina-orange' : 'border-bina-line' }}">{{ $label }} {{ $count }}</button>
                        @endforeach
                    </div>
                </form>
                <div class="mt-4 space-y-2">
                    @forelse ($orders as $order)
                        <a href="{{ route($ordersIndexRoute, ['selected' => $order->public_id, 'q' => request('q'), 'status' => request('status')]) }}" class="block rounded-lg p-3 transition {{ $selectedOrder?->is($order) ? 'bg-[#fff0e7]' : 'bg-[#f7f8fa] hover:bg-[#eef1f2]' }}">
                            <p class="text-xs font-semibold">#BJB-{{ strtoupper(substr(str_replace('-', '', $order->public_id), 0, 8)) }}</p>
                            <p class="mt-2 text-[11px]">{{ $order->customer_name }} <span class="text-bina-muted">· {{ $order->customer_phone }}</span></p>
                            <p class="mt-2 text-[10px] text-bina-muted">{{ $order->fulfillment === 'pickup' ? 'Ambil sendiri' : 'Diantar toko' }} · {{ $order->created_at->format('H.i') }} WIB</p>
                            <p class="mt-1 text-[10px] font-semibold text-bina-orange">{{ $order->status }}</p>
                            @if (in_array($order->payment_method, ['transfer', 'qris'], true))
                                <p class="mt-1 text-[10px] font-semibold {{ $order->payment_status === 'verified' ? 'text-bina-success' : ($order->payment_status === 'submitted' ? 'text-bina-orange' : 'text-bina-muted') }}">{{ $order->payment_status === 'verified' ? 'Pembayaran diverifikasi' : ($order->payment_status === 'submitted' ? 'Bukti pembayaran perlu diperiksa' : 'Menunggu pembayaran') }}</p>
                            @endif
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
                        @if ($selectedOrder->delivery_location_label)<p class="mt-1 text-xs font-semibold">{{ $selectedOrder->delivery_location_label }}</p>@endif
                        @if ($selectedOrder->delivery_address)<p class="mt-1 text-xs text-bina-muted">{{ $selectedOrder->delivery_address }}</p>@endif
                        @if ($selectedOrder->delivery_distance_km !== null)<p class="mt-1 text-xs text-bina-muted">Jarak garis lurus {{ number_format($selectedOrder->delivery_distance_km, 2, ',', '.') }} km · {{ $selectedOrder->delivery_rate_tier }} · Ongkir Rp{{ number_format($selectedOrder->shipping_fee, 0, ',', '.') }}</p>@endif
                        @if ($selectedOrder->fulfillment === 'delivery' && $selectedOrder->googleMapsUrl())
                            <a href="{{ $selectedOrder->googleMapsUrl() }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex text-[10px] font-semibold text-bina-orange">Lihat tujuan di Google Maps</a>
                        @endif
                        @if ($selectedOrder->status === 'Pesanan dibuat' && (! in_array($selectedOrder->payment_method, ['transfer', 'qris'], true) || $selectedOrder->payment_status === 'verified'))
                            <form action="{{ route('employee.orders.update', $selectedOrder) }}" method="POST" class="mt-3">@csrf @method('PATCH')<input type="hidden" name="action" value="prepare"><button class="h-9 w-full rounded-lg bg-bina-orange text-[10px] font-semibold text-white hover:bg-[#c84d1e]">Siapkan pesanan</button></form>
                        @elseif ($selectedOrder->status === 'Pesanan dibuat' && in_array($selectedOrder->payment_method, ['transfer', 'qris'], true))
                            <p class="mt-3 rounded-lg bg-bina-sand p-3 text-[10px] leading-4 text-bina-muted">Periksa bukti dan verifikasi pembayaran sebelum menyiapkan pesanan.</p>
                        @endif
                    </div>
                    <div class="mt-4 divide-y divide-bina-line border-y border-bina-line">
                        @foreach ($selectedOrder->items as $item)<div class="flex items-center justify-between gap-3 py-3 text-xs"><span>{{ $item->product_name }}</span><span class="font-semibold">{{ $item->quantity }} {{ $item->unit }}</span></div>@endforeach
                    </div>
                    <div class="flex justify-between gap-3 py-4 text-xs"><span class="text-bina-muted">Total pesanan</span><strong>Rp{{ number_format($selectedOrder->total_amount, 0, ',', '.') }}</strong></div>
                    @if (in_array($selectedOrder->payment_method, ['transfer', 'qris'], true))
                        <div class="mb-4 rounded-lg border border-bina-line p-4">
                            <p class="text-[9px] font-bold tracking-wide text-bina-muted">PEMBAYARAN {{ strtoupper($selectedOrder->payment_method) }}</p>
                            <p class="mt-2 text-xs font-semibold">{{ $selectedOrder->payment_status === 'verified' ? 'Pembayaran sudah diverifikasi' : ($selectedOrder->payment_status === 'submitted' ? 'Bukti pembayaran menunggu pemeriksaan' : ($selectedOrder->payment_status === 'rejected' ? 'Bukti ditolak, menunggu unggahan ulang pelanggan' : 'Pelanggan belum mengirim bukti pembayaran')) }}</p>
                            @if ($selectedOrder->payment_proof_path)
                                <a href="{{ route('employee.orders.payment-proof', $selectedOrder) }}" target="_blank" rel="noopener" class="mt-3 inline-flex h-9 items-center rounded-lg border border-bina-line px-3 text-[10px] font-semibold">Lihat bukti pembayaran</a>
                                @if ($selectedOrder->payment_status === 'submitted')
                                    <div class="mt-3 flex flex-wrap gap-2">
                                        <form action="{{ route('employee.orders.update', $selectedOrder) }}" method="POST">@csrf @method('PATCH')<input type="hidden" name="action" value="verify-payment"><button class="h-9 rounded-lg bg-bina-orange px-3 text-[10px] font-semibold text-white">Verifikasi pembayaran</button></form>
                                        <form action="{{ route('employee.orders.update', $selectedOrder) }}" method="POST">@csrf @method('PATCH')<input type="hidden" name="action" value="reject-payment"><button class="h-9 rounded-lg border border-bina-line px-3 text-[10px] font-semibold">Minta unggah ulang</button></form>
                                    </div>
                                @endif
                            @endif
                        </div>
                    @endif
                    <p class="text-[9px] font-bold tracking-wide text-bina-muted">PERBARUI STATUS</p>
                    <div class="mt-3 grid gap-2 sm:grid-cols-2">
                        @if ($selectedOrder->status === 'Diproses' && $selectedOrder->fulfillment === 'pickup')<form action="{{ route('employee.orders.update', $selectedOrder) }}" method="POST">@csrf @method('PATCH')<input type="hidden" name="action" value="ready"><button class="h-10 w-full rounded-lg bg-bina-orange text-[10px] font-semibold text-white hover:bg-[#c84d1e]">Tandai siap diambil</button></form>@endif
                        @if ($selectedOrder->status === 'Siap diambil' && $selectedOrder->fulfillment === 'pickup')<form action="{{ route('employee.orders.update', $selectedOrder) }}" method="POST">@csrf @method('PATCH')<input type="hidden" name="action" value="complete-pickup"><button class="h-10 w-full rounded-lg bg-bina-orange text-[10px] font-semibold text-white hover:bg-[#c84d1e]">Konfirmasi barang diserahkan</button></form>@endif
                        @if ($selectedOrder->status === 'Diproses' && $selectedOrder->fulfillment === 'delivery')<form action="{{ route('employee.orders.update', $selectedOrder) }}" method="POST">@csrf @method('PATCH')<input type="hidden" name="action" value="ship"><button class="h-10 w-full rounded-lg bg-bina-orange text-[10px] font-semibold text-white">Tandai dikirim</button></form>@endif
                        @if ($selectedOrder->status === 'Dikirim' && $selectedOrder->fulfillment === 'delivery')<form action="{{ route('employee.orders.update', $selectedOrder) }}" method="POST">@csrf @method('PATCH')<input type="hidden" name="action" value="complete-delivery"><button class="h-10 w-full rounded-lg bg-bina-orange text-[10px] font-semibold text-white">Konfirmasi pesanan sudah diantar</button></form>@endif
                    </div>
                    <p class="mt-3 text-[10px] leading-4 text-bina-muted">Pegawai mengonfirmasi pesanan selesai setelah barang diserahkan kepada pelanggan, baik di toko maupun di alamat tujuan.</p>
                </section>
            @else
                <section class="grid min-h-[360px] place-items-center rounded-xl bg-white p-6 text-center"><div><p class="text-sm font-semibold">Pilih pesanan</p><p class="mt-1 text-xs text-bina-muted">Detail pesanan akan tampil di panel ini.</p></div></section>
            @endif
        </div>
    </div>
@endsection
