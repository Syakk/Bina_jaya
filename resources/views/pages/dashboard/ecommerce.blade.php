@extends('layouts.employee')

@section('title', 'Dashboard pegawai | Bina Jaya')
@section('breadcrumb', 'Ruang kerja / Pegawai')

@section('content')
    <div class="mx-auto max-w-[1128px] space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-[26px] font-bold leading-tight sm:text-[30px]">Siap melayani hari ini?</h1>
                <p class="mt-2 text-sm text-bina-muted">Fokus pada pesanan masuk dan pelayanan di meja kasir.</p>
            </div>
            <a href="{{ route('employee.transaksi.create') }}" class="inline-flex h-11 items-center justify-center rounded-lg bg-bina-orange px-5 text-xs font-semibold text-white hover:bg-[#c84d1e]">+ Transaksi baru</a>
        </div>

        <section aria-label="Ringkasan pesanan" data-stagger-cards class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([['Pesanan masuk', $pesananMasuk, 'Online yang perlu disiapkan'], ['Siap diambil', $pesananSiap, 'Menunggu serah terima di toko'], ['Dalam pengiriman', $pesananDikirim, 'Menunggu konfirmasi pegawai'], ['Selesai hari ini', $pesananSelesaiHariIni, 'Sudah diserahterimakan']] as [$label, $value, $note])
                <article class="min-h-[116px] rounded-[10px] bg-white p-5">
                    <p class="text-xs font-medium text-bina-muted">{{ $label }}</p>
                    <p class="mt-2 text-[30px] font-bold leading-none">{{ number_format($value, 0, ',', '.') }}</p>
                    <p class="mt-2 text-[11px] text-bina-success">{{ $note }}</p>
                </article>
            @endforeach
        </section>

        @if ($totalBarang > 0)
            <a href="{{ route('employee.barang.index') }}" class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-[#fff0e7] px-5 py-4">
                <span><span class="block text-[9px] font-bold tracking-wide text-bina-orange">KONDISI INVENTARIS</span><span class="mt-1 block text-sm font-semibold">{{ number_format($totalBarang) }} SKU · {{ number_format($totalStok) }} unit tersedia</span></span>
                <span class="text-xs text-bina-muted">{{ $stokMenipisCount }} perlu diperiksa <span aria-hidden="true">→</span></span>
            </a>
        @endif

        <section class="rounded-xl bg-white p-4 sm:p-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-base font-semibold">Antrean pesanan online</h2>
                <a href="{{ route('employee.orders') }}" class="rounded-lg border border-bina-line px-5 py-2.5 text-xs font-semibold">Lihat semua →</a>
            </div>
            <div class="mt-5 overflow-x-auto">
                <table class="w-full min-w-[620px] text-left">
                    <thead><tr class="border-b border-bina-line text-[10px] text-bina-muted"><th class="py-3 font-medium">Pesanan</th><th class="py-3 font-medium">Pelanggan</th><th class="py-3 font-medium">Pemenuhan</th><th class="py-3 font-medium">Status</th></tr></thead>
                    <tbody>
                        @forelse ($pesananTerbaru as $order)
                            <tr class="border-b border-bina-line last:border-0">
                                <td class="py-4 text-xs font-semibold">#{{ strtoupper(substr($order->public_id, 0, 8)) }}</td>
                                <td class="py-4 text-xs">{{ $order->customer_name }}</td>
                                <td class="py-4 text-xs">{{ $order->fulfillment === 'pickup' ? 'Ambil sendiri' : 'Diantar toko' }}</td>
                                <td class="py-4 text-xs font-semibold text-bina-orange">{{ $order->status }}</td>
                            </tr>
                        @empty
                            <tr><td data-empty-state colspan="4" class="py-8 text-center text-xs text-bina-muted">Belum ada pesanan online. Pesanan pelanggan akan muncul di sini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <a href="{{ route('employee.transaksi.create') }}" class="mt-5 inline-flex h-10 items-center justify-center rounded-lg bg-bina-orange px-6 text-xs font-semibold text-white">Buka kasir <span class="ms-2" aria-hidden="true">→</span></a>
        </section>
    </div>
@endsection
