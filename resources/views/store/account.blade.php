@extends('layouts.storefront')
@section('title', 'Akun saya | Bina Jaya')
@section('content')
<p class="text-sm font-semibold text-bina-orange">AKUN SAYA</p>
<h1 class="mt-2 text-3xl font-bold sm:text-4xl">Akun dan riwayat</h1>
<p class="mt-2 text-bina-muted">Kelola profil, alamat pengiriman tersimpan, dan status pesanan Anda.</p>

<div class="mt-7 grid items-start gap-6 lg:grid-cols-2">
    <div class="space-y-4">
        <form method="POST" action="{{ route('store.account.update') }}" class="space-y-4 rounded-xl border border-bina-line bg-white p-5 sm:p-6">
            @csrf @method('PUT')
            <h2 class="text-lg font-bold">Informasi kontak</h2>
            @foreach(['name' => 'Nama lengkap', 'email' => 'Email', 'phone' => 'Nomor telepon'] as $field => $label)
                <label class="block text-sm font-semibold" for="profile-{{ $field }}">{{ $label }}
                    <input id="profile-{{ $field }}" name="{{ $field }}" type="{{ $field === 'email' ? 'email' : ($field === 'phone' ? 'tel' : 'text') }}" value="{{ old($field, $profile[$field] ?? '') }}" class="mt-2 h-11 w-full rounded-lg border border-bina-line px-3 font-normal">
                    @error($field)<span class="mt-1 block text-xs font-normal text-bina-danger">{{ $message }}</span>@enderror
                </label>
            @endforeach
            <button class="rounded-lg bg-bina-orange px-5 py-3 font-semibold text-white">Simpan informasi</button>
        </form>

        <section class="space-y-4 rounded-xl border border-bina-line bg-white p-5 sm:p-6">
            <div>
                <h2 class="text-lg font-bold">Alamat pengiriman tersimpan</h2>
                <p class="mt-1 text-sm text-bina-muted">Simpan alamat rumah, kantor, atau lokasi lain. Saat checkout, Anda tinggal memilih salah satunya.</p>
            </div>

            <form method="POST" action="{{ route('store.delivery-locations.store') }}" class="space-y-3 rounded-lg bg-bina-canvas p-4" data-location-picker>
                @csrf
                <h3 class="text-sm font-semibold">Tambah alamat</h3>
                <label class="block text-xs font-medium text-bina-muted" for="new-location-label">Nama lokasi
                    <input id="new-location-label" name="label" value="{{ old('label') }}" required maxlength="80" placeholder="Contoh: Rumah" class="mt-1 h-10 w-full rounded-lg border border-bina-line bg-white px-3 text-sm font-normal text-bina-ink">
                    @error('label')<span class="mt-1 block text-xs text-bina-danger">{{ $message }}</span>@enderror
                </label>
                <label class="block text-xs font-medium text-bina-muted" for="new-location-address">Alamat lengkap
                    <textarea id="new-location-address" name="address" rows="3" required maxlength="500" placeholder="Nama jalan, nomor rumah, kelurahan, kecamatan" class="mt-1 w-full rounded-lg border border-bina-line bg-white p-3 text-sm font-normal text-bina-ink">{{ old('address') }}</textarea>
                    @error('address')<span class="mt-1 block text-xs text-bina-danger">{{ $message }}</span>@enderror
                </label>
                <input type="hidden" name="latitude" value="{{ old('latitude') }}" data-location-latitude>
                <input type="hidden" name="longitude" value="{{ old('longitude') }}" data-location-longitude>
                <div class="flex flex-wrap items-center gap-3">
                    <button type="button" data-use-current-location class="rounded-lg border border-bina-line bg-white px-4 py-2 text-xs font-semibold">Gunakan lokasi saya</button>
                    <a data-location-map href="https://maps.google.com/" target="_blank" rel="noopener noreferrer" class="hidden text-xs font-semibold text-bina-orange">Periksa di Google Maps</a>
                </div>
                <p data-location-accuracy class="text-xs text-bina-muted"></p>
                <p data-location-message role="status" aria-live="polite" class="text-xs text-bina-muted"></p>
                @error('latitude')<p class="text-xs text-bina-danger">{{ $message }}</p>@enderror
                @error('longitude')<p class="text-xs text-bina-danger">{{ $message }}</p>@enderror
                <button class="rounded-lg bg-bina-orange px-4 py-2.5 text-xs font-semibold text-white">Simpan alamat</button>
            </form>

            @forelse($deliveryLocations as $deliveryLocation)
                <article class="rounded-lg border border-bina-line p-4">
                    <form method="POST" action="{{ route('store.delivery-locations.update', $deliveryLocation) }}" class="space-y-3" data-location-picker>
                        @csrf @method('PUT')
                        <label class="block text-xs font-medium text-bina-muted" for="location-label-{{ $deliveryLocation->id }}">Nama lokasi
                            <input id="location-label-{{ $deliveryLocation->id }}" name="label" value="{{ $deliveryLocation->label }}" required maxlength="80" class="mt-1 h-10 w-full rounded-lg border border-bina-line px-3 text-sm font-normal text-bina-ink">
                        </label>
                        <label class="block text-xs font-medium text-bina-muted" for="location-address-{{ $deliveryLocation->id }}">Alamat lengkap
                            <textarea id="location-address-{{ $deliveryLocation->id }}" name="address" rows="3" required maxlength="500" class="mt-1 w-full rounded-lg border border-bina-line p-3 text-sm font-normal text-bina-ink">{{ $deliveryLocation->address }}</textarea>
                        </label>
                        <input type="hidden" name="latitude" value="{{ $deliveryLocation->latitude }}" data-location-latitude>
                        <input type="hidden" name="longitude" value="{{ $deliveryLocation->longitude }}" data-location-longitude>
                        <div class="flex flex-wrap items-center gap-3">
                            <button type="button" data-use-current-location class="rounded-lg border border-bina-line bg-white px-4 py-2 text-xs font-semibold">Perbarui lokasi perangkat</button>
                            <a data-location-map href="https://maps.google.com/" target="_blank" rel="noopener noreferrer" class="hidden text-xs font-semibold text-bina-orange">Periksa di Google Maps</a>
                        </div>
                        <p data-location-accuracy class="text-xs text-bina-muted"></p>
                        <p data-location-message role="status" aria-live="polite" class="text-xs text-bina-muted"></p>
                        <div class="flex flex-wrap gap-2">
                            <button class="rounded-lg bg-bina-orange px-4 py-2.5 text-xs font-semibold text-white">Simpan perubahan</button>
                        </div>
                    </form>
                    <form method="POST" action="{{ route('store.delivery-locations.destroy', $deliveryLocation) }}" class="mt-2" onsubmit="return confirm('Hapus alamat pengiriman ini?')">
                        @csrf @method('DELETE')
                        <button class="rounded-lg border border-bina-line px-4 py-2.5 text-xs font-semibold text-bina-danger">Hapus alamat</button>
                    </form>
                </article>
            @empty
                <p class="rounded-lg bg-bina-canvas p-4 text-sm text-bina-muted">Belum ada alamat tersimpan. Tambahkan alamat di atas agar bisa dipilih saat checkout.</p>
            @endforelse
        </section>
    </div>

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
@endsection
