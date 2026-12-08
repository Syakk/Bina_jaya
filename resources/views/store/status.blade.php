@extends('layouts.storefront')
@section('title', 'Status pesanan | Bina Jaya')
@section('content')
<p class="text-xs font-bold tracking-[.14em] text-bina-orange">BELANJA MATERIAL</p>
<h1 class="mt-2 text-3xl font-bold sm:text-4xl">Pesanan berhasil dibuat.</h1>
<p class="mt-2 text-bina-muted">Terima kasih, {{ $order->customer_name }}. Pantau persiapan material Anda dari halaman ini.</p>

@php
    $steps = ['Pesanan dibuat', 'Diproses', 'Siap diambil', 'Dikirim'];
    $currentStep = match (strtolower($order->status)) {
        'diproses', 'dikonfirmasi' => 1,
        'siap diambil' => 2,
        'dikirim', 'selesai' => 3,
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
            <p class="mt-4 text-xs text-bina-muted">Status akan diperbarui oleh tim toko sesuai tahap pemenuhan.</p>
        </section>

        <section class="rounded-xl border border-bina-line bg-white p-5 sm:p-6">
            <h2 class="font-bold">Pengambilan & alamat</h2>
            <p class="mt-3 font-semibold text-bina-orange">{{ $order->fulfillment === 'pickup' ? 'Bawa sendiri' : 'Diantar toko' }}</p>
            <p class="mt-2 text-sm">{{ $order->customer_name }} · {{ $order->customer_phone }}</p>
            <p class="mt-2 text-sm text-bina-muted">{{ $order->delivery_address ?: 'Pesanan diambil di Bina Jaya Bangunan.' }}</p>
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
        <p class="mt-1 text-sm font-semibold {{ $order->payment_proof_path ? 'text-bina-orange' : 'text-bina-muted' }}">{{ $order->payment_proof_path ? 'Menunggu verifikasi toko' : ($order->payment_method === 'cash' ? 'Bayar saat di toko' : 'Menunggu pembayaran') }}</p>

        @if($order->payment_method === 'transfer' && ! $order->payment_proof_path)
            <form class="mt-5 border-t border-bina-line pt-4" method="POST" enctype="multipart/form-data" action="{{ route('store.payment-proof', $order->public_id) }}">
                @csrf
                <label class="block text-sm font-semibold" for="payment-proof">Unggah bukti transfer
                    <input id="payment-proof" required type="file" accept="image/jpeg,image/png,image/webp" name="payment_proof" class="mt-2 block w-full text-xs font-normal file:mr-2 file:rounded-md file:border-0 file:bg-bina-canvas file:px-2 file:py-2">
                </label>
                <p class="mt-2 text-xs text-bina-muted">JPG, PNG, atau WebP · Maks. 5 MB</p>
                @error('payment_proof')<span class="mt-2 block text-sm text-bina-danger">{{ $message }}</span>@enderror
                <button class="mt-3 w-full rounded-lg border border-bina-line px-4 py-2.5 text-sm font-semibold">Kirim bukti transfer</button>
            </form>
        @elseif($order->payment_proof_path)
            <p class="mt-4 rounded-lg bg-bina-sand p-3 text-xs leading-5 text-bina-muted">Bukti transfer tersimpan dan menunggu verifikasi.</p>
        @endif
        <a href="{{ route('store.receipt', $order->public_id) }}" class="mt-5 block w-full rounded-lg border border-bina-line px-4 py-3 text-center text-sm font-semibold hover:border-bina-orange">Lihat bukti pesanan</a>
    </aside>
</div>

<div class="mt-5 flex flex-wrap gap-3">
    <a href="{{ route('store.account') }}" class="rounded-lg bg-bina-orange px-5 py-3 text-sm font-semibold text-white">Lihat riwayat pesanan</a>
    <a href="{{ route('store.catalog') }}" class="rounded-lg border border-bina-line bg-white px-5 py-3 text-sm font-semibold">Lanjut belanja</a>
</div>
@endsection
