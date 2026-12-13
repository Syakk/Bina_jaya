@extends('layouts.storefront')
@section('title', 'Daftar akun | Bina Jaya')
@section('content')
<div class="mx-auto max-w-lg">
    <p class="text-sm font-semibold text-bina-orange">AKUN PELANGGAN</p>
    <h1 class="mt-2 text-3xl font-bold">Buat akun pelanggan</h1>
    <p class="mt-2 text-bina-muted">Simpan profil dan pantau pesanan Anda dalam satu akun.</p>
    @if (parse_url(session('url.intended', ''), PHP_URL_PATH) === parse_url(route('store.checkout'), PHP_URL_PATH))
        <div role="status" class="mt-5 rounded-lg border border-bina-orange/20 bg-bina-sand px-4 py-3 text-sm">Setelah akun dibuat, Anda akan kembali ke checkout.</div>
    @endif
    <form method="POST" action="{{ route('store.register') }}" class="mt-6 space-y-4 rounded-xl border border-bina-line bg-white p-5 sm:p-6">
        @csrf
        <label class="block text-sm font-semibold" for="register-name">Nama lengkap
            <input id="register-name" name="name" value="{{ old('name') }}" required autocomplete="name" class="mt-2 h-11 w-full rounded-lg border border-bina-line px-3 font-normal">
            @error('name', 'register')<span class="mt-1 block text-xs font-normal text-bina-danger">{{ $message }}</span>@enderror
        </label>
        <label class="block text-sm font-semibold" for="register-email">Email
            <input id="register-email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="mt-2 h-11 w-full rounded-lg border border-bina-line px-3 font-normal">
            @error('email', 'register')<span class="mt-1 block text-xs font-normal text-bina-danger">{{ $message }}</span>@enderror
        </label>
        <label class="block text-sm font-semibold" for="register-phone">Nomor telepon <span class="font-normal text-bina-muted">(opsional)</span>
            <input id="register-phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" class="mt-2 h-11 w-full rounded-lg border border-bina-line px-3 font-normal">
            @error('phone', 'register')<span class="mt-1 block text-xs font-normal text-bina-danger">{{ $message }}</span>@enderror
        </label>
        <label class="block text-sm font-semibold" for="register-password">Kata sandi
            <input id="register-password" name="password" type="password" required autocomplete="new-password" class="mt-2 h-11 w-full rounded-lg border border-bina-line px-3 font-normal">
            @error('password', 'register')<span class="mt-1 block text-xs font-normal text-bina-danger">{{ $message }}</span>@enderror
        </label>
        <label class="block text-sm font-semibold" for="register-password-confirmation">Ulangi kata sandi
            <input id="register-password-confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="mt-2 h-11 w-full rounded-lg border border-bina-line px-3 font-normal">
        </label>
        <button class="rounded-lg bg-bina-orange px-5 py-3 font-semibold text-white">Buat akun</button>
        <p class="text-sm text-bina-muted">Sudah punya akun? <a class="font-semibold text-bina-orange" href="{{ route('login') }}">Masuk</a></p>
    </form>
</div>
@endsection
