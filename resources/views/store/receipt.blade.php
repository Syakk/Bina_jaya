@extends('layouts.storefront')
@section('title', 'Bukti pesanan | Bina Jaya')
@section('content')
<p class="text-xs font-bold tracking-[.14em] text-bina-orange">BUKTI PESANAN</p>
<h1 class="mt-2 text-3xl font-bold sm:text-4xl">Rincian pesanan Anda.</h1>
<p class="mt-2 text-bina-muted">Bukti pesanan tersimpan bersama detail transaksi Anda.</p>

<article class="mx-auto mt-7 max-w-[760px] rounded-xl border border-bina-line bg-white p-5 sm:p-8">
    <div class="flex flex-wrap items-start justify-between gap-4 border-b border-bina-line pb-5">
        <div>
            <img src="{{ asset('assets/figma/bina-jaya-logo.png') }}" alt="Bina Jaya Bangunan" class="h-9 w-auto">
            <p class="mt-2 text-xs text-bina-muted">#{{ $order->public_id }}</p>
            <p class="mt-1 text-xs text-bina-muted">{{ $order->created_at->format('d F Y, H:i') }}</p>
        </div>
        <span class="rounded-full bg-bina-sand px-3 py-1.5 text-xs font-bold uppercase tracking-wide text-bina-orange">{{ match ($order->payment_status) { 'verified' => 'Pembayaran terverifikasi', 'submitted' => 'Menunggu verifikasi', 'rejected' => 'Bukti pembayaran ditolak', default => $order->status } }}</span>
    </div>

    <div class="mt-5 grid grid-cols-[1fr_auto_auto] gap-x-4 border-b border-bina-line pb-2 text-xs font-semibold text-bina-muted sm:gap-x-8">
        <span>Material</span><span>Jumlah</span><span>Harga satuan</span>
    </div>
    @foreach($order->items as $item)
        <div class="grid grid-cols-[1fr_auto_auto] gap-x-4 border-b border-bina-line py-3 text-sm sm:gap-x-8">
            <span class="font-medium">{{ $item->product_name }}</span><span>{{ $item->quantity }} {{ $item->unit }}</span><span class="text-right">Rp{{ number_format($item->unit_price, 0, ',', '.') }}</span>
        </div>
    @endforeach

    <dl class="mt-5 space-y-3 text-sm">
        <div class="flex justify-between gap-4"><dt class="text-bina-muted">Pemenuhan</dt><dd class="font-semibold">{{ $order->fulfillment === 'pickup' ? 'Bawa sendiri' : 'Diantar toko' }}</dd></div>
        @if ($order->fulfillment === 'delivery')
            @if ($order->delivery_location_label)
                <div class="flex justify-between gap-4"><dt class="text-bina-muted">Nama lokasi</dt><dd class="font-semibold">{{ $order->delivery_location_label }}</dd></div>
            @endif
            <div><dt class="text-bina-muted">Alamat pengiriman</dt><dd class="mt-1 font-semibold">{{ $order->delivery_address }}</dd></div>
            @if ($order->delivery_distance_km !== null)
                <div class="flex justify-between gap-4"><dt class="text-bina-muted">Jarak garis lurus</dt><dd class="font-semibold">{{ number_format($order->delivery_distance_km, 2, ',', '.') }} km</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-bina-muted">Rentang tarif</dt><dd class="font-semibold">{{ $order->delivery_rate_tier }}</dd></div>
            @endif
            @if ($order->googleMapsUrl())
                <div><dt class="text-bina-muted">Peta tujuan</dt><dd class="mt-1"><a href="{{ $order->googleMapsUrl() }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-bina-orange">Lihat tujuan di Google Maps</a></dd></div>
            @endif
        @endif
        <div class="flex justify-between gap-4"><dt class="text-bina-muted">Pembayaran</dt><dd class="font-semibold">{{ match($order->payment_method) { 'transfer' => 'Transfer bank', 'qris' => 'QRIS', default => 'Tunai di toko' } }}</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-bina-muted">Biaya pengiriman</dt><dd>Rp{{ number_format($order->shipping_fee, 0, ',', '.') }}</dd></div>
        <div class="flex justify-between gap-4 border-t border-bina-line pt-4 text-base font-bold"><dt>Total (Rp)</dt><dd>{{ number_format($order->total_amount, 0, ',', '.') }}</dd></div>
    </dl>
    <p class="mt-5 text-xs leading-5 text-bina-muted">Simpan kode pesanan untuk melihat status kembali. Rincian ini memuat harga dan jumlah saat transaksi dibuat.</p>
</article>

<a href="{{ route('store.status', $order->public_id) }}" class="mx-auto mt-4 block max-w-[760px] text-sm font-semibold text-bina-orange">← Kembali ke status pesanan</a>
@endsection
