<aside class="bj-employee-sidebar fixed inset-y-0 start-0 z-50 flex w-[248px] -translate-x-full flex-col bg-bina-ink px-4 py-5 text-white transition-transform duration-200 lg:translate-x-0" :class="employeeMenuOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
    <a href="{{ route('dashboard') }}" class="px-1">
        <img src="{{ asset('assets/figma/bina-jaya-logo-footer.png') }}" alt="Bina Jaya Bangunan" class="h-10 w-[145px] object-contain object-left">
        <span class="mt-1 block text-[9px] tracking-[.08em] text-white/65">OPERASIONAL TOKO</span>
    </a>

    <nav aria-label="Navigasi pegawai" class="mt-8 flex-1 overflow-y-auto">
        <p class="mb-3 px-2 text-[9px] font-semibold uppercase tracking-[.12em] text-white/55">Workspace</p>
        <ul class="space-y-1">
            <li><a href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif class="flex h-11 items-center rounded-lg px-3 text-[13px] font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-bina-orange text-white' : 'text-white/85 hover:bg-white/10' }}">Dashboard</a></li>
            <li><a href="{{ route('transaksi.create') }}" @if (request()->routeIs('transaksi.create')) aria-current="page" @endif class="flex h-11 items-center rounded-lg px-3 text-[13px] font-semibold transition {{ request()->routeIs('transaksi.create') ? 'bg-bina-orange text-white' : 'text-white/85 hover:bg-white/10' }}">Kasir digital</a></li>
            <li><a href="{{ route('employee.orders') }}" @if (request()->routeIs('employee.orders*')) aria-current="page" @endif class="flex h-11 items-center rounded-lg px-3 text-[13px] font-semibold transition {{ request()->routeIs('employee.orders*') ? 'bg-bina-orange text-white' : 'text-white/85 hover:bg-white/10' }}">Pesanan online</a></li>
            <li><a href="{{ route('transaksi.index') }}" @if (request()->routeIs('transaksi.index')) aria-current="page" @endif class="flex h-11 items-center rounded-lg px-3 text-[13px] font-semibold transition {{ request()->routeIs('transaksi.index') ? 'bg-bina-orange text-white' : 'text-white/85 hover:bg-white/10' }}">Riwayat transaksi</a></li>
            <li><a href="{{ route('barang.index') }}" @if (request()->routeIs('barang.*') && request('view') !== 'stock') aria-current="page" @endif class="flex h-11 items-center rounded-lg px-3 text-[13px] font-semibold transition {{ request()->routeIs('barang.*') && request('view') !== 'stock' ? 'bg-bina-orange text-white' : 'text-white/85 hover:bg-white/10' }}">Produk &amp; harga</a></li>
            <li><a href="{{ route('barang.index', ['view' => 'stock']) }}" @if (request()->routeIs('barang.*') && request('view') === 'stock') aria-current="page" @endif class="flex h-11 items-center rounded-lg px-3 text-[13px] font-semibold transition {{ request()->routeIs('barang.*') && request('view') === 'stock' ? 'bg-bina-orange text-white' : 'text-white/85 hover:bg-white/10' }}">Stok &amp; gudang</a></li>
            @if (session('employee_role') === 'owner')
                <li><a href="{{ route('reports.sales') }}" @if (request()->routeIs('reports.*')) aria-current="page" @endif class="flex h-11 items-center rounded-lg px-3 text-[13px] font-semibold transition {{ request()->routeIs('reports.*') ? 'bg-bina-orange text-white' : 'text-white/85 hover:bg-white/10' }}">Laporan penjualan</a></li>
            @endif
        </ul>
    </nav>

    <div class="mb-5 rounded-lg bg-[#203e50] px-3 py-3 text-[10px] text-white/80">
        <p class="flex items-center gap-2"><span class="size-2 rounded-full bg-[#b9dfc8]"></span>Sistem tersinkron</p>
        <p class="mt-2 text-[9px] text-white/50">Stok dan transaksi dari database toko.</p>
    </div>
    <a href="{{ route('store.home') }}" class="px-2 py-1 text-[11px] text-white/85 hover:text-white">← Kembali ke website</a>
</aside>
