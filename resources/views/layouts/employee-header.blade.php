<header class="sticky top-0 z-30 flex min-h-[64px] items-center justify-between gap-3 border-b border-bina-line bg-white px-4 sm:px-6 lg:px-8">
    <div class="flex min-w-0 items-center gap-3">
        <button type="button" @click="employeeMenuOpen = !employeeMenuOpen" aria-label="Buka navigasi pegawai" class="grid size-10 shrink-0 place-items-center rounded-lg border border-bina-line text-bina-ink lg:hidden">☰</button>
        <p class="truncate text-xs text-bina-muted sm:text-sm">@yield('breadcrumb', 'Ruang kerja / Pegawai')</p>
    </div>
    <div class="flex shrink-0 items-center gap-3 sm:gap-6">
        <p class="hidden text-xs text-bina-muted md:block">{{ now()->translatedFormat('l, d F Y') }}</p>
        <a href="{{ route('employee.login') }}" class="rounded-lg border border-bina-line px-3 py-2 text-[11px] font-semibold sm:px-5 sm:text-xs">
            {{ session('employee_role') === 'owner' ? 'Owner · Demo' : 'Pegawai · Demo' }}
        </a>
    </div>
</header>
