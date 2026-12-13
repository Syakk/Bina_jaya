@extends('layouts.storefront')
@section('title', 'Akun saya | Bina Jaya')
@section('content')
<p class="text-sm font-semibold text-bina-orange">AKUN SAYA</p>
<h1 class="mt-2 text-3xl font-bold sm:text-4xl">Akun dan riwayat</h1>
<p class="mt-2 text-bina-muted">Masuk atau buat akun untuk menyimpan profil dan melihat riwayat pesanan Anda.</p>

@guest
<div class="mt-7 grid items-start gap-6 lg:grid-cols-2">
    <form method="POST" action="{{ route('store.login') }}" class="space-y-4 rounded-xl border border-bina-line bg-white p-5 sm:p-6">
        @csrf
        <div><h2 class="text-lg font-bold">Masuk ke akun</h2><p class="mt-1 text-sm text-bina-muted">Lanjutkan melihat pesanan yang tersimpan.</p></div>
        <label class="block text-sm font-semibold" for="login-email">Email
            <input id="login-email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="mt-2 h-11 w-full rounded-lg border border-bina-line px-3 font-normal">
            @error('email')<span class="mt-1 block text-xs font-normal text-bina-danger">{{ $message }}</span>@enderror
        </label>
        <label class="block text-sm font-semibold" for="login-password">Kata sandi
            <input id="login-password" name="password" type="password" required autocomplete="current-password" class="mt-2 h-11 w-full rounded-lg border border-bina-line px-3 font-normal">
            @error('password')<span class="mt-1 block text-xs font-normal text-bina-danger">{{ $message }}</span>@enderror
        </label>
        <label class="flex items-center gap-2 text-sm text-bina-muted"><input type="checkbox" name="remember" value="1" class="rounded border-bina-line"> Ingat saya</label>
        <button class="rounded-lg bg-bina-orange px-5 py-3 font-semibold text-white">Masuk</button>
    </form>

    <form method="POST" action="{{ route('store.register') }}" class="space-y-4 rounded-xl border border-bina-line bg-white p-5 sm:p-6">
        @csrf
        <div><h2 class="text-lg font-bold">Buat akun pelanggan</h2><p class="mt-1 text-sm text-bina-muted">Riwayat pesanan berikutnya akan tersimpan di akun.</p></div>
        <label class="block text-sm font-semibold" for="register-name">Nama lengkap
            <input id="register-name" name="name" value="{{ old('name') }}" required autocomplete="name" class="mt-2 h-11 w-full rounded-lg border border-bina-line px-3 font-normal">
            @error('name')<span class="mt-1 block text-xs font-normal text-bina-danger">{{ $message }}</span>@enderror
        </label>
        <label class="block text-sm font-semibold" for="register-email">Email
            <input id="register-email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="mt-2 h-11 w-full rounded-lg border border-bina-line px-3 font-normal">
            @error('email')<span class="mt-1 block text-xs font-normal text-bina-danger">{{ $message }}</span>@enderror
        </label>
        <label class="block text-sm font-semibold" for="register-phone">Nomor telepon <span class="font-normal text-bina-muted">(opsional)</span>
            <input id="register-phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" class="mt-2 h-11 w-full rounded-lg border border-bina-line px-3 font-normal">
            @error('phone')<span class="mt-1 block text-xs font-normal text-bina-danger">{{ $message }}</span>@enderror
        </label>
        <label class="block text-sm font-semibold" for="register-password">Kata sandi
            <input id="register-password" name="password" type="password" required autocomplete="new-password" class="mt-2 h-11 w-full rounded-lg border border-bina-line px-3 font-normal">
            @error('password')<span class="mt-1 block text-xs font-normal text-bina-danger">{{ $message }}</span>@enderror
        </label>
        <label class="block text-sm font-semibold" for="register-password-confirmation">Ulangi kata sandi
            <input id="register-password-confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="mt-2 h-11 w-full rounded-lg border border-bina-line px-3 font-normal">
        </label>
        <button class="rounded-lg bg-bina-orange px-5 py-3 font-semibold text-white">Buat akun</button>
    </form>
</div>

<form method="GET" action="{{ route('store.account') }}" class="mt-6 rounded-xl border border-bina-line bg-white p-5 sm:p-6">
    <label for="order-code" class="block text-sm font-semibold">Sudah punya pesanan sebagai tamu? Cari dengan kode pesanan.</label>
    <div class="mt-2 flex flex-col gap-2 sm:flex-row">
        <input id="order-code" name="order" value="{{ $orderCode }}" placeholder="Masukkan UUID pada bukti pesanan" class="h-11 min-w-0 flex-1 rounded-lg border border-bina-line px-3 text-sm">
        <button class="rounded-lg bg-bina-ink px-4 py-2 text-sm font-semibold text-white">Cari pesanan</button>
    </div>
    @if($orders->isNotEmpty())
        <p class="mt-3 text-sm text-bina-muted">Status pesanan #{{ $orders->first()->public_id }}: {{ $orders->first()->status }}</p>
        <a class="mt-2 inline-block text-sm font-semibold text-bina-orange" href="{{ route('store.receipt', $orders->first()->public_id) }}">Lihat struk pesanan</a>
    @elseif($orderCode !== '')
        <p class="mt-3 text-sm text-bina-danger">Pesanan dengan kode tersebut tidak ditemukan.</p>
    @endif
</form>
@endguest

@auth
<div class="mt-7 grid items-start gap-6 lg:grid-cols-2">
    <form method="POST" action="{{ route('store.account.update') }}" class="space-y-4 rounded-xl border border-bina-line bg-white p-5 sm:p-6">
        @csrf @method('PUT')
        <h2 class="text-lg font-bold">Informasi kontak</h2>
        @foreach(['name' => 'Nama lengkap', 'email' => 'Email', 'phone' => 'Nomor telepon', 'address' => 'Alamat'] as $field => $label)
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

    <div class="space-y-4">
        <section class="rounded-xl border border-bina-line bg-white p-5 sm:p-6">
            <h2 class="text-lg font-bold">Riwayat pesanan</h2>
            <p class="mt-1 text-sm text-bina-muted">Pesanan online yang dibuat saat masuk akan tersimpan di akun ini.</p>
            @forelse($orders as $order)
                <article class="mt-4 rounded-lg border border-bina-line p-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="font-semibold">Pesanan #{{ $order->public_id }}</p>
                        <span class="rounded-full bg-bina-success-soft px-3 py-1 text-xs font-semibold text-bina-success">{{ $order->status }}</span>
                    </div>
                    <p class="mt-2 text-sm text-bina-muted">{{ $order->created_at->format('d M Y') }} · {{ $order->items->sum('quantity') }} item · {{ strtoupper($order->payment_method) }}</p>
                    <p class="mt-2 font-semibold">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</p>
                    <a class="mt-3 inline-block text-sm font-semibold text-bina-orange" href="{{ route('store.status', $order->public_id) }}">Lihat status pesanan →</a>
                    <a class="ml-4 inline-block text-sm font-semibold text-bina-muted" href="{{ route('store.receipt', $order->public_id) }}">Lihat struk digital</a>
                </article>
            @empty
                <p data-empty-state class="mt-4 rounded-lg bg-bina-canvas p-4 text-sm text-bina-muted">Belum ada pesanan di akun ini. Pesanan Anda akan muncul di sini.</p>
            @endforelse
            {{ $orders->links() }}
        </section>
        <form method="POST" action="{{ route('store.logout') }}">@csrf<button class="rounded-lg border border-bina-line px-5 py-3 text-sm font-semibold">Keluar dari akun</button></form>
    </div>
</div>
@endauth
@endsection
