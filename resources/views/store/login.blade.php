@extends('layouts.storefront')
@section('title', 'Masuk | Bina Jaya')
@section('content')
<div class="mx-auto max-w-lg">
    <p class="text-sm font-semibold text-bina-orange">AKUN PELANGGAN</p>
    <h1 class="mt-2 text-3xl font-bold">Masuk ke akun</h1>
    <p class="mt-2 text-bina-muted">Masuk untuk melanjutkan checkout dan melihat riwayat pesanan.</p>
    @if (parse_url(session('url.intended', ''), PHP_URL_PATH) === parse_url(route('store.checkout'), PHP_URL_PATH))
        <div role="status" class="mt-5 rounded-lg border border-bina-orange/20 bg-bina-sand px-4 py-3 text-sm">Setelah masuk, Anda akan kembali ke checkout.</div>
    @endif
    <form method="POST" action="{{ route('store.login') }}" class="mt-6 space-y-4 rounded-xl border border-bina-line bg-white p-5 sm:p-6">
        @csrf
        <label class="block text-sm font-semibold" for="login-email">Email
            <input id="login-email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="mt-2 h-11 w-full rounded-lg border border-bina-line px-3 font-normal">
            @error('email', 'login')<span class="mt-1 block text-xs font-normal text-bina-danger">{{ $message }}</span>@enderror
        </label>
        <label class="block text-sm font-semibold" for="login-password">Kata sandi
            <input id="login-password" name="password" type="password" required autocomplete="current-password" class="mt-2 h-11 w-full rounded-lg border border-bina-line px-3 font-normal">
            @error('password', 'login')<span class="mt-1 block text-xs font-normal text-bina-danger">{{ $message }}</span>@enderror
        </label>
        <label class="flex items-center gap-2 text-sm text-bina-muted"><input type="checkbox" name="remember" value="1" class="rounded border-bina-line"> Ingat saya</label>
        <button class="rounded-lg bg-bina-orange px-5 py-3 font-semibold text-white">Masuk</button>
        <p class="text-sm text-bina-muted">Belum punya akun? <a class="font-semibold text-bina-orange" href="{{ route('store.register.show') }}">Daftar akun baru</a></p>
    </form>
</div>
@endsection
