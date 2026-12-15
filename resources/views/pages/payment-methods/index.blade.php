@extends('layouts.employee')

@section('title', 'Pengaturan pembayaran | Bina Jaya')
@section('breadcrumb', 'Ruang kerja / Pembayaran toko')

@section('content')
    <div class="mx-auto max-w-[1128px] space-y-5">
        <div>
            <h1 class="text-[26px] font-bold leading-tight sm:text-[30px]">Pembayaran toko</h1>
            <p class="mt-2 text-sm text-bina-muted">Atur rekening transfer dan gambar QRIS yang ditampilkan kepada pelanggan.</p>
        </div>

        <section class="rounded-xl bg-white p-5 sm:p-6">
            <h2 class="text-base font-semibold">Tambah rekening transfer</h2>
            <form action="{{ route('owner.payment-methods.store') }}" method="POST" class="mt-5 grid gap-4 md:grid-cols-3">@csrf
                <input type="hidden" name="type" value="transfer">
                <div><label for="bank_name" class="mb-2 block text-xs font-medium text-bina-muted">Nama bank</label><input id="bank_name" name="bank_name" value="{{ old('bank_name') }}" required placeholder="Contoh: BCA" class="h-11 w-full rounded-lg border border-bina-line bg-[#f7f8fa] px-3 text-xs">@error('bank_name')<p class="mt-1 text-xs text-bina-danger">{{ $message }}</p>@enderror</div>
                <div><label for="account_number" class="mb-2 block text-xs font-medium text-bina-muted">Nomor rekening</label><input id="account_number" name="account_number" value="{{ old('account_number') }}" required class="h-11 w-full rounded-lg border border-bina-line bg-[#f7f8fa] px-3 text-xs">@error('account_number')<p class="mt-1 text-xs text-bina-danger">{{ $message }}</p>@enderror</div>
                <div><label for="account_name" class="mb-2 block text-xs font-medium text-bina-muted">Nama pemilik rekening</label><input id="account_name" name="account_name" value="{{ old('account_name') }}" required class="h-11 w-full rounded-lg border border-bina-line bg-[#f7f8fa] px-3 text-xs">@error('account_name')<p class="mt-1 text-xs text-bina-danger">{{ $message }}</p>@enderror</div>
                <div class="md:col-span-3"><button class="h-10 rounded-lg bg-bina-orange px-5 text-xs font-semibold text-white">Tambah rekening</button></div>
            </form>
        </section>

        <section class="rounded-xl bg-white p-5 sm:p-6">
            <h2 class="text-base font-semibold">Rekening transfer aktif</h2>
            @forelse ($bankAccounts as $bankAccount)
                <div class="mt-4 rounded-lg border border-bina-line p-4">
                    <form action="{{ route('owner.payment-methods.update', $bankAccount) }}" method="POST" class="grid gap-3 md:grid-cols-[1fr_1fr_1fr_auto] md:items-end">@csrf @method('PUT')
                        <div><label for="bank_name_{{ $bankAccount->id }}" class="mb-2 block text-[10px] text-bina-muted">Bank</label><input id="bank_name_{{ $bankAccount->id }}" name="bank_name" value="{{ $bankAccount->bank_name }}" required class="h-10 w-full rounded-lg border border-bina-line bg-[#f7f8fa] px-3 text-xs"></div>
                        <div><label for="account_number_{{ $bankAccount->id }}" class="mb-2 block text-[10px] text-bina-muted">Nomor rekening</label><input id="account_number_{{ $bankAccount->id }}" name="account_number" value="{{ $bankAccount->account_number }}" required class="h-10 w-full rounded-lg border border-bina-line bg-[#f7f8fa] px-3 text-xs"></div>
                        <div><label for="account_name_{{ $bankAccount->id }}" class="mb-2 block text-[10px] text-bina-muted">Nama pemilik</label><input id="account_name_{{ $bankAccount->id }}" name="account_name" value="{{ $bankAccount->account_name }}" required class="h-10 w-full rounded-lg border border-bina-line bg-[#f7f8fa] px-3 text-xs"></div>
                        <button class="h-10 rounded-lg bg-bina-orange px-4 text-xs font-semibold text-white">Simpan</button>
                    </form>
                    <form action="{{ route('owner.payment-methods.destroy', $bankAccount) }}" method="POST" class="mt-3">@csrf @method('DELETE')<button class="h-9 rounded-lg border border-bina-line px-4 text-xs font-semibold text-bina-danger" onclick="return confirm('Hapus rekening ini?')">Hapus rekening</button></form>
                </div>
            @empty
                <p class="mt-3 rounded-lg bg-bina-canvas p-4 text-sm text-bina-muted">Belum ada rekening. Tambahkan rekening agar pelanggan dapat membayar dengan transfer.</p>
            @endforelse
        </section>

        <section class="rounded-xl bg-white p-5 sm:p-6">
            <h2 class="text-base font-semibold">QRIS</h2>
            @if ($qris)
                <div class="mt-4 grid gap-5 md:grid-cols-[220px_1fr]">
                    <img src="{{ Storage::disk('public')->url($qris->image_path) }}" alt="Kode QRIS pembayaran toko" class="mx-auto h-64 w-full max-w-[220px] rounded-lg border border-bina-line object-contain p-2">
                    <div>
                        <form action="{{ route('owner.payment-methods.update', $qris) }}" method="POST" enctype="multipart/form-data" class="space-y-3">@csrf @method('PUT')
                            <label for="qris-image" class="block text-xs font-medium text-bina-muted">Ganti gambar QR (JPG, PNG, atau WebP, maks. 5 MB)</label>
                            <input id="qris-image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-bina-line bg-[#f7f8fa] px-3 py-3 text-xs file:mr-3 file:rounded-md file:border-0 file:bg-[#fff0e7] file:px-3 file:py-2 file:text-xs file:font-semibold file:text-bina-orange">
                            @error('image')<p class="text-xs text-bina-danger">{{ $message }}</p>@enderror
                            <button class="h-10 rounded-lg bg-bina-orange px-5 text-xs font-semibold text-white">Simpan gambar QR</button>
                        </form>
                        <form action="{{ route('owner.payment-methods.destroy', $qris) }}" method="POST" class="mt-3">@csrf @method('DELETE')<button class="h-10 rounded-lg border border-bina-line px-4 text-xs font-semibold text-bina-danger" onclick="return confirm('Hapus gambar QRIS?')">Hapus QRIS</button></form>
                    </div>
                </div>
            @else
                <form action="{{ route('owner.payment-methods.store') }}" method="POST" enctype="multipart/form-data" class="mt-4 max-w-xl space-y-3">@csrf
                    <input type="hidden" name="type" value="qris">
                    <label for="new-qris-image" class="block text-xs font-medium text-bina-muted">Unggah gambar QRIS (JPG, PNG, atau WebP, maks. 5 MB)</label>
                    <input id="new-qris-image" name="image" type="file" required accept="image/jpeg,image/png,image/webp" class="block w-full rounded-lg border border-bina-line bg-[#f7f8fa] px-3 py-3 text-xs file:mr-3 file:rounded-md file:border-0 file:bg-[#fff0e7] file:px-3 file:py-2 file:text-xs file:font-semibold file:text-bina-orange">
                    @error('image')<p class="text-xs text-bina-danger">{{ $message }}</p>@enderror
                    <button class="h-10 rounded-lg bg-bina-orange px-5 text-xs font-semibold text-white">Tambahkan QRIS</button>
                </form>
            @endif
        </section>
    </div>
@endsection
