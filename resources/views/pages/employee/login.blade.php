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
    <header class="mx-auto flex h-20 w-full max-w-[1440px] items-center justify-between px-6 sm:px-10 lg:px-12">
        <a href="{{ route('store.home') }}"><img src="{{ asset('assets/figma/bina-jaya-logo.png') }}" alt="Bina Jaya Bangunan" class="h-10 w-[170px] object-contain object-left"></a>
        <a href="{{ route('store.home') }}" class="text-xs font-semibold text-bina-orange sm:text-sm">← Kembali ke website</a>
    </header>
    <main class="mx-auto grid min-h-[calc(100vh-5rem)] w-full max-w-[1440px] grid-cols-1 gap-8 px-5 pb-8 sm:px-8 lg:grid-cols-2 lg:items-center lg:gap-12 lg:px-12 lg:pb-8 lg:pt-2">
        <section class="flex min-h-[460px] flex-col rounded-2xl bg-bina-ink p-7 text-white sm:p-10 lg:h-[min(640px,calc(100vh-7rem))] lg:min-h-0 lg:p-8 xl:p-10">
            <p class="text-[10px] font-bold tracking-[.12em] text-[#f2a27a]">RUANG KERJA BINA JAYA</p>
            <h1 class="mt-6 text-4xl font-bold leading-[1.15] sm:text-5xl">Satu toko.<br>Semua terkendali.</h1>
            <p class="mt-4 max-w-md text-sm leading-relaxed text-[#c9d6df]">Dari meja kasir hingga gudang, kelola operasional dengan informasi yang selalu terhubung.</p>
            <img src="{{ asset('assets/figma/hero-house.png') }}" alt="Proyek pembangunan rumah" class="mt-6 min-h-0 w-full flex-1 rounded-xl object-cover">
            <p class="mt-5 text-[9px] font-medium tracking-[.08em] text-[#c9d6df]">PENJUALAN &nbsp; / &nbsp; PEMBELIAN &nbsp; / &nbsp; PERSEDIAAN</p>
        </section>
        <section class="flex items-center py-7 lg:px-4 xl:px-8">
            <div class="mx-auto w-full max-w-[420px]">
                <h2 class="text-2xl font-bold leading-tight sm:text-[30px]">Masuk ke ruang kerja</h2>
                <p class="mt-3 text-sm leading-relaxed text-bina-muted">Masuk menggunakan akun Owner atau Pegawai yang ditetapkan di kode aplikasi.</p>
                <form method="POST" action="{{ route('employee.access') }}" class="mt-8 space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@email.com" class="h-11 w-full rounded-lg border border-bina-line bg-white px-4 text-sm">
                        @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold">Kata sandi</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" class="h-11 w-full rounded-lg border border-bina-line bg-white px-4 text-sm">
                        @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="h-11 w-full rounded-lg bg-bina-orange px-5 text-sm font-semibold text-white hover:bg-[#c84d1e]">Masuk <span aria-hidden="true">→</span></button>
                </form>
                <div class="mt-7 space-y-3 text-sm leading-relaxed text-bina-muted">
                    <p>Akun Owner dan Pegawai menggunakan email dan kata sandi tetap dari aplikasi.</p>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
