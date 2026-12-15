@extends('layouts.storefront')
@section('title', 'Status pesanan | Bina Jaya')
@section('content')
<p class="text-xs font-bold tracking-[.14em] text-bina-orange">BELANJA MATERIAL</p>
<h1 class="mt-2 text-3xl font-bold sm:text-4xl">Pesanan berhasil dibuat.</h1>
<p class="mt-2 text-bina-muted">Terima kasih, {{ $order->customer_name }}. Pantau persiapan material Anda dari halaman ini.</p>

@php
    $steps = $order->fulfillment === 'pickup'
        ? ['Pesanan dibuat', 'Diproses', 'Siap diambil', 'Selesai']
        : ['Pesanan dibuat', 'Diproses', 'Dikirim', 'Selesai'];
    $currentStep = match (strtolower($order->status)) {
        'diproses', 'dikonfirmasi' => 1,
        'siap diambil', 'dikirim' => 2,
        'selesai' => 3,
        default => 0,
    };
    $paymentName = match($order->payment_method) { 'transfer' => 'Transfer bank', 'qris' => 'QRIS', default => 'Tunai di toko' };
@endphp

<div class="mt-7 grid items-start gap-5 lg:grid-cols-[1fr_340px]">
    <div class="space-y-5">
        <section class="rounded-xl border border-bina-line bg-white p-5 sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div><p class="text-sm text-bina-muted">Kode pesanan</p><strong class="mt-1 block break-all text-lg">#{{ $order->public_id }}</strong><p class="mt-1 text-xs text-bina-muted">{{ $order->created_at->format('d F Y, H:i') }}</p></div>
                <span class="font-semibold text-bina-orange">{{ $order->status }}</span>
            </div>
            <ol class="mt-8 grid grid-cols-4 gap-2">
                @foreach($steps as $index => $step)
                    <li class="min-w-0">
                        <div class="h-1.5 rounded-full {{ $index <= $currentStep ? 'bg-bina-orange' : 'bg-bina-line' }}"></div>
                        <span class="mt-2 block text-[11px] font-medium leading-4 {{ $index <= $currentStep ? 'text-bina-ink' : 'text-bina-muted' }}">{{ $step }}</span>
                    </li>
                @endforeach
            </ol>
            <p class="mt-4 text-xs text-bina-muted">{{ $order->fulfillment === 'pickup' ? 'Silakan ambil pesanan saat status siap diambil. Pegawai akan menandai selesai setelah barang diserahkan.' : 'Status akan diperbarui oleh tim toko sesuai tahap pengiriman.' }}</p>
        </section>

        <section class="rounded-xl border border-bina-line bg-white p-5 sm:p-6">
            <h2 class="font-bold">Pengambilan & alamat</h2>
            <p class="mt-3 font-semibold text-bina-orange">{{ $order->fulfillment === 'pickup' ? 'Bawa sendiri' : 'Diantar toko' }}</p>
            @if ($order->delivery_location_label)<p class="mt-2 text-sm font-semibold">{{ $order->delivery_location_label }}</p>@endif
            <p class="mt-2 text-sm">{{ $order->customer_name }} · {{ $order->customer_phone }}</p>
            <p class="mt-2 text-sm text-bina-muted">{{ $order->delivery_address ?: 'Pesanan diambil di Bina Jaya Bangunan.' }}</p>
            @if ($order->fulfillment === 'delivery' && $order->delivery_distance_km !== null)
                <p class="mt-2 text-xs text-bina-muted">Jarak garis lurus {{ number_format($order->delivery_distance_km, 2, ',', '.') }} km · {{ $order->delivery_rate_tier }}</p>
            @endif
            @if ($order->fulfillment === 'delivery' && $order->googleMapsUrl())
                <a href="{{ $order->googleMapsUrl() }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex text-sm font-semibold text-bina-orange">Lihat tujuan di Google Maps</a>
            @endif
            @if ($order->fulfillment === 'pickup' && $order->status === 'Selesai')
                <p class="mt-5 rounded-lg bg-bina-success-soft p-3 text-sm font-semibold text-bina-success">Pegawai telah menandai pesanan selesai setelah barang diserahkan.</p>
            @endif
        </section>
    </div>

    <aside class="rounded-xl border border-bina-line bg-white p-5 sm:p-6">
        <h2 class="text-lg font-bold">Ringkasan pembayaran</h2>
        <p class="mt-5 flex justify-between text-xs text-bina-muted"><span>Subtotal material</span><span>Rp{{ number_format($order->total_amount - $order->shipping_fee, 0, ',', '.') }}</span></p>
        <p class="mt-2 flex justify-between text-xs text-bina-muted"><span>Biaya pengiriman</span><span>Rp{{ number_format($order->shipping_fee, 0, ',', '.') }}</span></p>
        <p class="mt-5 text-sm text-bina-muted">Total tagihan (Rp)</p>
        <p class="mt-1 text-3xl font-bold">{{ number_format($order->total_amount, 0, ',', '.') }}</p>
        <p class="mt-5 text-sm font-semibold">{{ $paymentName }}</p>
        <p class="mt-3 text-xs text-bina-muted">Status pembayaran</p>
        <p class="mt-1 text-sm font-semibold {{ $order->payment_status === 'verified' ? 'text-bina-success' : (in_array($order->payment_status, ['submitted', 'rejected'], true) ? 'text-bina-orange' : 'text-bina-muted') }}">{{ $order->payment_status === 'verified' ? 'Pembayaran sudah diverifikasi toko' : ($order->payment_status === 'submitted' ? 'Bukti pembayaran diterima, menunggu verifikasi toko' : ($order->payment_status === 'rejected' ? 'Bukti ditolak. Silakan unggah ulang bukti pembayaran yang benar.' : ($order->payment_method === 'cash' ? 'Bayar saat di toko' : 'Menunggu pembayaran'))) }}</p>

        @if ($order->payment_method === 'transfer')
            <div class="mt-5 border-t border-bina-line pt-4">
                <h3 class="text-sm font-bold">Tujuan transfer</h3>
                @forelse ($bankAccounts as $bankAccount)
                    <div class="mt-3 rounded-lg bg-bina-canvas p-3 text-xs leading-5"><p class="font-semibold">{{ $bankAccount->bank_name }}</p><p>Nomor rekening: <strong>{{ $bankAccount->account_number }}</strong></p><p>Atas nama: {{ $bankAccount->account_name }}</p></div>
                @empty
                    <p class="mt-2 text-xs text-bina-muted">Informasi rekening belum tersedia. Silakan hubungi toko.</p>
                @endforelse
                <p class="mt-3 text-xs text-bina-muted">Transfer tepat sebesar Rp{{ number_format($order->total_amount, 0, ',', '.') }}.</p>
            </div>
        @elseif ($order->payment_method === 'qris')
            <div class="mt-5 border-t border-bina-line pt-4">
                <h3 class="text-sm font-bold">Bayar dengan QRIS</h3>
                @if ($qris)
                    <img src="{{ Storage::disk('public')->url($qris->image_path) }}" alt="Kode QRIS pembayaran toko" class="mx-auto mt-3 h-64 w-full rounded-lg border border-bina-line object-contain p-2">
                    <p class="mt-3 text-xs leading-5 text-bina-muted">Pindai QR di atas dan bayar sebesar Rp{{ number_format($order->total_amount, 0, ',', '.') }}. Setelah membayar, unggah bukti agar toko dapat memeriksanya.</p>
                @else
                    <p class="mt-2 text-xs text-bina-muted">Gambar QRIS belum tersedia. Silakan hubungi toko.</p>
                @endif
            </div>
        @endif

        @if (in_array($order->payment_method, ['transfer', 'qris'], true) && in_array($order->payment_status, ['unpaid', 'rejected'], true))
            <form class="mt-5 border-t border-bina-line pt-4" method="POST" enctype="multipart/form-data" action="{{ route('store.payment-proof', $order->public_id) }}">
                @csrf
                <label class="block text-sm font-semibold" for="payment-proof">Unggah bukti pembayaran
                    <input id="payment-proof" required type="file" accept="image/jpeg,image/png,image/webp" name="payment_proof" class="mt-2 block w-full text-xs font-normal file:mr-2 file:rounded-md file:border-0 file:bg-bina-canvas file:px-2 file:py-2">
                </label>
                <p class="mt-2 text-xs text-bina-muted">JPG, PNG, atau WebP · Maks. 5 MB</p>
                @error('payment_proof')<span class="mt-2 block text-sm text-bina-danger">{{ $message }}</span>@enderror
                <button class="mt-3 w-full rounded-lg border border-bina-line px-4 py-2.5 text-sm font-semibold">Kirim bukti transfer</button>
            </form>
        @elseif($order->payment_proof_path)
            <p class="mt-4 rounded-lg bg-bina-sand p-3 text-xs leading-5 text-bina-muted">Bukti transfer tersimpan. {{ $order->payment_status === 'verified' ? 'Toko sudah memverifikasi pembayaran.' : 'Toko akan memeriksa pembayaran Anda.' }}</p>
        @endif
        <a href="{{ route('store.receipt', $order->public_id) }}" class="mt-5 block w-full rounded-lg border border-bina-line px-4 py-3 text-center text-sm font-semibold hover:border-bina-orange">Lihat bukti pesanan</a>
    </aside>
</div>

<div class="mt-5 flex flex-wrap gap-3">
    <a href="{{ route('store.account') }}" class="rounded-lg bg-bina-orange px-5 py-3 text-sm font-semibold text-white">Lihat riwayat pesanan</a>
    <a href="{{ route('store.catalog') }}" class="rounded-lg border border-bina-line bg-white px-5 py-3 text-sm font-semibold">Lanjut belanja</a>
</div>
@endsection
