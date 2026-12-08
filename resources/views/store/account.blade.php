@extends('layouts.storefront')
@section('title', 'Akun saya | Bina Jaya')
@section('content')
<p class="text-sm font-semibold text-bina-orange">AKUN SAYA</p>
<h1 class="mt-2 text-3xl font-bold sm:text-4xl">Akun dan riwayat</h1>
<p class="mt-2 text-bina-muted">Kelola informasi kontak dan pantau pesanan material Anda.</p>

<div class="mt-7 grid items-start gap-6 lg:grid-cols-2">
    <form method="POST" action="{{ route('store.account.update') }}" class="space-y-4 rounded-xl border border-bina-line bg-white p-5 sm:p-6">
        @csrf @method('PUT')
        <h2 class="text-lg font-bold">Informasi kontak</h2>
        @foreach(['name' => 'Nama lengkap', 'phone' => 'Nomor telepon', 'email' => 'Email', 'address' => 'Alamat'] as $field => $label)
            <label class="block text-sm font-semibold" for="profile-{{ $field }}">{{ $label }}
                @if($field === 'address')
                    <textarea id="profile-{{ $field }}" name="{{ $field }}" rows="3" class="mt-2 w-full rounded-lg border border-bina-line p-3 font-normal">{{ old($field, $profile[$field] ?? '') }}</textarea>
                @else
                    <input id="profile-{{ $field }}" name="{{ $field }}" type="{{ $field === 'email' ? 'email' : ($field === 'phone' ? 'tel' : 'text') }}" value="{{ old($field, $profile[$field] ?? '') }}" class="mt-2 h-11 w-full rounded-lg border border-bina-line px-3 font-normal">
                @endif
                @error($field)<span class="mt-1 block text-xs font-normal text-bina-danger">{{ $message }}</span>@enderror
            </label>
        @endforeach
        <button class="rounded-lg bg-bina-orange px-5 py-3 font-semibold text-white">Simpan informasi</button>
    </form>

    <section class="rounded-xl border border-bina-line bg-white p-5 sm:p-6">
        <h2 class="text-lg font-bold">Riwayat pesanan</h2>
        @guest
            <form method="GET" action="{{ route('store.account') }}" class="mt-4 rounded-lg bg-bina-canvas p-4">
                <label for="order-code" class="block text-sm font-semibold">Cari pesanan dengan kode pesanan</label>
                <div class="mt-2 flex flex-col gap-2 sm:flex-row">
                    <input id="order-code" name="order" value="{{ $orderCode }}" placeholder="Masukkan UUID pada bukti pesanan" class="h-11 min-w-0 flex-1 rounded-lg border border-bina-line bg-white px-3 text-sm">
                    <button class="rounded-lg bg-bina-ink px-4 py-2 text-sm font-semibold text-white">Cari</button>
                </div>
            </form>
        @endguest
        @forelse($orders as $order)
            <article class="mt-4 rounded-lg border border-bina-line p-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="font-semibold">Pesanan #{{ $order->public_id }}</p>
                    <span class="rounded-full bg-bina-success-soft px-3 py-1 text-xs font-semibold text-bina-success">{{ $order->status }}</span>
                </div>
                <p class="mt-2 text-sm text-bina-muted">{{ $order->created_at->format('d M Y') }} · {{ $order->items->sum('quantity') }} item · {{ strtoupper($order->payment_method) }}</p>
                <p class="mt-2 font-semibold">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</p>
                <a class="mt-3 inline-block text-sm font-semibold text-bina-orange" href="{{ route('store.status', $order->public_id) }}">Lihat status pesanan <span aria-hidden="true">→</span></a>
                <a class="ml-4 inline-block text-sm font-semibold text-bina-muted" href="{{ route('store.receipt', $order->public_id) }}">Lihat struk digital</a>
            </article>
        @empty
            <p class="mt-4 rounded-lg bg-bina-canvas p-4 text-sm text-bina-muted">Pesanan yang baru dibuat akan muncul di sini. Gunakan kode dari halaman status untuk menelusuri pesanan lama.</p>
        @endforelse
    </section>
</div>
@endsection
