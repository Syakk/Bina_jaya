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
    <header class="flex h-20 items-center justify-between px-6 sm:px-10 lg:px-16">
        <a href="{{ route('store.home') }}"><img src="{{ asset('assets/figma/bina-jaya-logo.png') }}" alt="Bina Jaya Bangunan" class="h-10 w-[190px] object-contain object-left"></a>
        <a href="{{ route('store.home') }}" class="text-xs font-semibold text-bina-orange sm:text-sm">← Kembali ke website</a>
    </header>
    <main class="mx-auto grid min-h-[calc(100vh-5rem)] max-w-[1440px] gap-8 px-5 pb-8 sm:px-8 lg:grid-cols-[1fr_1fr] lg:gap-16 lg:px-12">
        <section class="flex min-h-[460px] flex-col rounded-[14px] bg-bina-ink p-7 text-white sm:p-10 lg:min-h-[620px] lg:p-11">
            <p class="text-[10px] font-bold tracking-[.12em] text-[#f2a27a]">RUANG KERJA BINA JAYA</p>
            <h1 class="mt-8 text-4xl font-bold leading-[1.25] sm:text-5xl">Satu toko.<br>Semua terkendali.</h1>
            <p class="mt-5 max-w-md text-sm leading-6 text-[#c9d6df] sm:text-base">Dari meja kasir hingga gudang, kelola operasional dengan informasi yang selalu terhubung.</p>
            <img src="{{ asset('assets/figma/hero-house.png') }}" alt="Proyek pembangunan rumah" class="mt-8 min-h-48 w-full flex-1 rounded-xl object-cover">
            <p class="mt-6 text-[9px] font-medium tracking-[.08em] text-[#c9d6df]">PENJUALAN &nbsp; / &nbsp; PEMBELIAN &nbsp; / &nbsp; PERSEDIAAN</p>
        </section>
        <section class="flex items-center py-7 lg:px-8">
            <div class="mx-auto w-full max-w-[540px]">
                <h2 class="text-3xl font-bold sm:text-[34px]">Masuk ke ruang kerja</h2>
                <p class="mt-2 text-sm text-bina-muted">Pilih akses demo untuk menjelajahi prototipe.</p>
                <div class="mt-8 space-y-5">
                    <div>
                        <label for="demo-email" class="mb-2 block text-xs font-semibold">Email</label>
                        <input id="demo-email" type="email" value="pegawai@binajaya.contoh" readonly class="h-11 w-full rounded-lg border border-bina-line bg-white px-4 text-center text-xs font-semibold">
                    </div>
                    <div>
                        <label for="demo-password" class="mb-2 block text-xs font-semibold">Kata sandi</label>
                        <input id="demo-password" type="password" value="binajaya-demo" readonly class="h-11 w-full rounded-lg border border-bina-line bg-white px-4 text-center text-xs font-semibold">
                    </div>
                </div>
                <p class="mt-7 text-[9px] font-bold tracking-[.12em] text-bina-muted">AKSES DEMO</p>
                <div class="mt-3 grid gap-3">
                    <form method="POST" action="{{ route('employee.access') }}">
                        @csrf
                        <input type="hidden" name="role" value="owner">
                        <button class="h-11 w-full rounded-lg bg-bina-orange px-5 text-xs font-semibold text-white hover:bg-[#c84d1e]">Masuk sebagai Owner <span aria-hidden="true">→</span></button>
                    </form>
                    <form method="POST" action="{{ route('employee.access') }}">
                        @csrf
                        <input type="hidden" name="role" value="employee">
                        <button class="h-11 w-full rounded-lg border border-bina-line bg-white px-5 text-xs font-semibold hover:bg-bina-canvas">Masuk sebagai Pegawai <span aria-hidden="true">→</span></button>
                    </form>
                </div>
                <div class="mt-7 space-y-3 text-[11px] leading-4 text-bina-muted">
                    <p>Owner: produk, harga, stok, dan laporan.<br>Pegawai: kasir dan pelayanan pesanan.</p>
                    <p>Ini simulasi peran, bukan autentikasi akun sebenarnya.</p>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
