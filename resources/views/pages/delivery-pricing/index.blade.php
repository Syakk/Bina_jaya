@extends('layouts.employee')
@section('title', 'Pengaturan ongkir')
@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div>
        <p class="text-sm font-semibold text-bina-orange">PENGATURAN TOKO</p>
        <h1 class="mt-2 text-3xl font-bold">Ongkir berdasarkan jarak</h1>
        <p class="mt-2 text-sm text-bina-muted">Jarak dihitung sebagai garis lurus dari titik toko ke titik tujuan.</p>
    </div>
    @if (session('success'))<p class="rounded-lg bg-bina-success-soft p-3 text-sm text-bina-success">{{ session('success') }}</p>@endif
    <form method="POST" action="{{ route('owner.delivery-pricing.update') }}" class="space-y-6 rounded-xl border border-bina-line bg-white p-5 sm:p-6" data-location-picker data-location-context="store">
        @csrf
        @method('PUT')
        <section>
            <h2 class="font-bold">Titik asal toko</h2>
            <p class="mt-1 text-sm text-bina-muted">Gunakan lokasi perangkat owner atau tempel tautan Google Maps yang memuat koordinat. Periksa kembali titiknya sebelum menyimpan.</p>
            <label class="mt-4 block text-sm font-semibold">Tautan lokasi toko dari Google Maps
                <input type="url" name="google_maps_url" value="{{ old('google_maps_url') }}" data-google-maps-url placeholder="Tempel tautan Google Maps di sini" class="mt-2 h-11 w-full rounded-lg border border-bina-line px-3 font-normal">
                <span class="mt-1 block text-xs font-normal text-bina-muted">Gunakan tautan lengkap yang memuat koordinat. Tautan pendek mungkin tidak menyediakan koordinat.</span>
                @error('google_maps_url')<span class="mt-1 block text-xs font-normal text-bina-danger">{{ $message }}</span>@enderror
            </label>
            <button type="button" data-parse-google-maps class="mt-3 rounded-lg border border-bina-line px-4 py-2 text-sm font-semibold">Ambil koordinat dari tautan</button>
            <p data-google-maps-message class="mt-2 text-xs text-bina-muted" aria-live="polite"></p>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <label class="text-sm font-semibold">Latitude
                    <input required type="number" step="any" min="-90" max="90" name="origin_latitude" value="{{ old('origin_latitude', $settings->origin_latitude) }}" data-location-latitude class="mt-2 h-11 w-full rounded-lg border border-bina-line px-3 font-normal">
                    @error('origin_latitude')<span class="mt-1 block text-xs text-bina-danger">{{ $message }}</span>@enderror
                </label>
                <label class="text-sm font-semibold">Longitude
                    <input required type="number" step="any" min="-180" max="180" name="origin_longitude" value="{{ old('origin_longitude', $settings->origin_longitude) }}" data-location-longitude class="mt-2 h-11 w-full rounded-lg border border-bina-line px-3 font-normal">
                    @error('origin_longitude')<span class="mt-1 block text-xs text-bina-danger">{{ $message }}</span>@enderror
                </label>
            </div>
            <div class="mt-3 flex flex-wrap items-center gap-3">
                <button type="button" data-use-current-location class="rounded-lg border border-bina-line px-4 py-2 text-sm font-semibold">Gunakan lokasi perangkat owner</button>
                <a data-location-map href="https://maps.google.com/" target="_blank" rel="noopener noreferrer" class="hidden text-sm font-semibold text-bina-orange">Periksa titik di Google Maps</a>
            </div>
            <p data-location-message class="mt-2 text-sm text-bina-muted" aria-live="polite">{{ $settings->origin_latitude ? 'Titik toko sudah tersimpan.' : 'Belum ada titik toko. Ambil lokasi saat owner berada di toko.' }}</p>
            <p data-location-accuracy class="mt-1 text-xs text-bina-muted"></p>
        </section>
        <section class="border-t border-bina-line pt-5">
            <h2 class="font-bold">Tarif ongkir</h2>
            <p class="mt-1 text-sm text-bina-muted">Jarak dihitung tanpa mengikuti rute jalan. Rentang yang belum diisi belum bisa dipilih pelanggan.</p>
            <div class="mt-4 space-y-4">
                <label class="block text-sm font-semibold">Sampai 3 km
                    <div class="mt-2 flex h-11 items-center rounded-lg border border-bina-line px-3"><span class="text-bina-muted">Rp</span><input required type="number" min="0" step="1000" name="fee_up_to_3_km" value="{{ old('fee_up_to_3_km', $settings->fee_up_to_3_km) }}" class="w-full border-0 px-2 font-normal focus:ring-0"></div>
                    @error('fee_up_to_3_km')<span class="mt-1 block text-xs text-bina-danger">{{ $message }}</span>@enderror
                </label>
                <label class="block text-sm font-semibold">Lebih dari 3 sampai 8 km
                    <div class="mt-2 flex h-11 items-center rounded-lg border border-bina-line px-3"><span class="text-bina-muted">Rp</span><input type="number" min="0" step="1000" name="fee_up_to_8_km" value="{{ old('fee_up_to_8_km', $settings->fee_up_to_8_km) }}" class="w-full border-0 px-2 font-normal focus:ring-0" placeholder="Isi saat tarif ditentukan"></div>
                    @error('fee_up_to_8_km')<span class="mt-1 block text-xs text-bina-danger">{{ $message }}</span>@enderror
                </label>
                <label class="block text-sm font-semibold">Lebih dari 8 sampai 15 km
                    <div class="mt-2 flex h-11 items-center rounded-lg border border-bina-line px-3"><span class="text-bina-muted">Rp</span><input type="number" min="0" step="1000" name="fee_up_to_15_km" value="{{ old('fee_up_to_15_km', $settings->fee_up_to_15_km) }}" class="w-full border-0 px-2 font-normal focus:ring-0" placeholder="Isi saat tarif ditentukan"></div>
                    @error('fee_up_to_15_km')<span class="mt-1 block text-xs text-bina-danger">{{ $message }}</span>@enderror
                </label>
            </div>
        </section>
        <button class="rounded-lg bg-bina-orange px-5 py-3 font-semibold text-white">Simpan pengaturan ongkir</button>
    </form>
</div>
@endsection
