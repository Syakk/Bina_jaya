<!DOCTYPE html>
<html lang="id" class="h-full bg-bina-canvas">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Bina Jaya Bangunan')</title>
    @vite(['resources/css/app.css', 'resources/js/storefront.js'])
</head>
<body class="flex min-h-screen flex-col font-bina text-bina-ink antialiased">
    <header x-data="{ mobileNavOpen: false }" @keydown.escape.window="if (mobileNavOpen) { mobileNavOpen = false; $refs.mobileNavToggle.focus(); }" class="sticky top-0 z-40 border-b border-bina-line bg-white">
        <div class="mx-auto flex min-h-[84px] max-w-[1440px] items-center justify-between gap-5 px-5 md:px-10 lg:px-16">
            <a href="{{ route('store.home') }}" class="shrink-0"><img src="{{ asset('assets/figma/bina-jaya-logo.png') }}" alt="Bina Jaya Bangunan" class="h-9 w-[190px] object-contain"></a>
            <button x-ref="mobileNavToggle" type="button" class="rounded-lg border border-bina-line p-2 md:hidden" aria-controls="store-mobile-nav" :aria-expanded="mobileNavOpen" :aria-label="mobileNavOpen ? 'Tutup navigasi' : 'Buka navigasi'" @click="mobileNavOpen = !mobileNavOpen">☰</button>
            <nav class="bj-store-nav hidden items-center gap-8 text-sm font-semibold md:flex">
                <a href="{{ route('store.home') }}" @if (request()->routeIs('store.home')) aria-current="page" @endif class="{{ request()->routeIs('store.home') ? 'text-bina-orange' : 'text-bina-muted hover:text-bina-orange' }}">Beranda</a>
                <a href="{{ route('store.catalog') }}" @if (request()->routeIs('store.catalog', 'store.product')) aria-current="page" @endif class="{{ request()->routeIs('store.catalog', 'store.product') ? 'text-bina-orange' : 'text-bina-muted hover:text-bina-orange' }}">Katalog produk</a>
                <a href="{{ route('store.compare') }}" @if (request()->routeIs('store.compare')) aria-current="page" @endif class="{{ request()->routeIs('store.compare') ? 'text-bina-orange' : 'text-bina-muted hover:text-bina-orange' }}">Bandingkan</a>
            </nav>
            <div class="hidden items-center gap-3 sm:flex">
                <a href="{{ route('store.cart') }}" class="rounded-lg border border-bina-line px-4 py-3 text-sm font-semibold">Keranjang <span data-cart-badge data-cart-count="{{ count(session('store_cart', [])) }}" aria-live="polite" aria-atomic="true" class="text-bina-orange">({{ count(session('store_cart', [])) }})</span></a>
                <a href="{{ auth()->check() ? route('store.account') : route('login') }}" class="rounded-lg border border-bina-line px-4 py-3 text-sm font-semibold">@auth Akun saya @else Masuk / Daftar @endauth</a>
            </div>
        </div>
        <nav id="store-mobile-nav" x-show="mobileNavOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-1" x-cloak class="space-y-3 border-t border-bina-line bg-white px-5 py-4 md:hidden">
            <a class="block" href="{{ route('store.home') }}">Beranda</a><a class="block" href="{{ route('store.catalog') }}">Katalog produk</a><a class="block" href="{{ route('store.compare') }}">Bandingkan</a><a class="block" href="{{ route('store.cart') }}">Keranjang</a><a class="block" href="{{ auth()->check() ? route('store.account') : route('login') }}">@auth Akun saya @else Masuk / Daftar @endauth</a>
        </nav>
    </header>
    <main class="bj-page-content bj-page-enter mx-auto w-full max-w-[1440px] flex-1 px-5 py-7 md:px-10 lg:px-12">
        @if(session('success'))<div role="status" class="mb-5 rounded-lg bg-bina-success-soft px-4 py-3 text-sm font-medium text-bina-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div role="alert" class="mb-5 rounded-lg bg-bina-danger-soft px-4 py-3 text-sm font-medium text-bina-danger">{{ session('error') }}</div>@endif
        @yield('content')
    </main>
    <footer class="mt-10 bg-bina-ink text-white">
        <div class="mx-auto flex min-h-[108px] max-w-[1440px] flex-col items-start justify-between gap-5 px-5 py-5 text-[13px] sm:flex-row sm:items-center sm:px-10 lg:px-12">
            <div>
                <a href="{{ route('store.home') }}"><img src="{{ asset('assets/figma/bina-jaya-logo-footer.png') }}" alt="Bina Jaya Bangunan" class="h-9 w-[190px] object-contain object-left"></a>
                <p class="mt-1 text-xs">Material untuk kebutuhan rumah &amp; proyek.</p>
            </div>
            <div class="space-y-1"><p class="text-xs font-semibold">JAM TOKO</p><p class="text-xs">Senin–Sabtu, 07.00–17.00 · Ambil di toko atau diantar</p></div>
            <a href="{{ route('employee.login') }}" class="text-xs font-medium hover:text-bina-sand">Akses pegawai <span aria-hidden="true">↗</span></a>
        </div>
    </footer>
</body>
</html>
