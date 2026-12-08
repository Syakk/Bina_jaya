<!DOCTYPE html>
<html lang="id" class="min-h-full bg-bina-canvas">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk ruang kerja | Bina Jaya Bangunan</title>
    <meta name="description" content="Akses demo untuk ruang kerja operasional Bina Jaya Bangunan.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-bina-canvas font-bina text-bina-ink antialiased">
    <header class="mx-auto flex h-20 max-w-[1440px] items-center justify-between px-6 sm:px-10 lg:px-12">
        <a href="{{ route('store.home') }}"><img src="{{ asset('assets/figma/bina-jaya-logo.png') }}" alt="Bina Jaya Bangunan" class="h-10 w-[170px] object-contain object-left"></a>
        <a href="{{ route('store.home') }}" class="text-xs font-semibold text-bina-orange sm:text-sm">← Kembali ke website</a>
    </header>
    <main class="mx-auto grid min-h-[calc(100vh-5rem)] max-w-[1440px] gap-8 px-5 pb-8 sm:px-8 lg:grid-cols-[1.2fr_1fr] lg:items-center lg:gap-16 lg:px-8 lg:pb-9 lg:pt-3">
        <section class="flex min-h-[460px] flex-col rounded-[10px] bg-bina-ink p-7 text-white sm:p-10 lg:min-h-[600px] lg:p-8">
            <p class="text-[10px] font-bold tracking-[.12em] text-[#f2a27a]">RUANG KERJA BINA JAYA</p>
            <h1 class="mt-10 text-4xl font-bold leading-[1.25] sm:text-5xl">Satu toko.<br>Semua terkendali.</h1>
            <p class="mt-5 max-w-md text-sm leading-[1.4] text-[#c9d6df]">Dari meja kasir hingga gudang, kelola operasional dengan informasi yang selalu terhubung.</p>
            <img src="{{ asset('assets/figma/hero-house.png') }}" alt="Proyek pembangunan rumah" class="mt-9 min-h-48 w-full flex-1 rounded-lg object-cover">
            <p class="mt-8 text-[8px] font-medium tracking-[.08em] text-[#c9d6df]">PENJUALAN &nbsp; / &nbsp; PEMBELIAN &nbsp; / &nbsp; PERSEDIAAN</p>
        </section>
        <section class="flex items-center py-7 lg:px-8">
            <div class="mx-auto w-full max-w-[386px]">
                <h2 class="text-[26px] font-bold leading-8">Masuk ke ruang kerja</h2>
                <p class="mt-2 text-[11px] text-bina-muted">Masuk menggunakan akun Owner atau Pegawai yang ditetapkan di kode aplikasi.</p>
                <form method="POST" action="{{ route('employee.access') }}" class="mt-8 space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="mb-2 block text-xs font-semibold">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@email.com" class="h-8 w-full rounded-md border border-bina-line bg-white px-4 text-center text-[10px] font-semibold">
                        @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="password" class="mb-2 block text-xs font-semibold">Kata sandi</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" class="h-8 w-full rounded-md border border-bina-line bg-white px-4 text-center text-[10px] font-semibold">
                        @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="h-8 w-full rounded-md bg-bina-orange px-5 text-[10px] font-semibold text-white hover:bg-[#c84d1e]">Masuk <span aria-hidden="true">→</span></button>
                </form>
                <div class="mt-7 space-y-3 text-[11px] leading-4 text-bina-muted">
                    <p>Akun Owner dan Pegawai menggunakan email dan kata sandi tetap dari aplikasi.</p>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
