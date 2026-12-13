<!DOCTYPE html>
<html lang="id" class="min-h-full bg-bina-canvas">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ruang kerja | Bina Jaya Bangunan')</title>
    <meta name="description" content="Ruang kerja operasional Bina Jaya Bangunan.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="min-h-screen bg-bina-canvas font-bina text-bina-ink antialiased" x-data="{ employeeMenuOpen: false }">
    <div class="min-h-screen lg:flex">
        <div x-cloak x-show="employeeMenuOpen" x-transition:enter="transition-opacity ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="employeeMenuOpen = false" class="fixed inset-0 z-40 bg-bina-ink/55 lg:hidden"></div>
        @include('layouts.employee-sidebar')

        <div class="min-w-0 flex-1 lg:ms-[248px]">
            @include('layouts.employee-header')

            <main class="bj-page-content bj-page-enter mx-auto w-full max-w-[1440px] p-5 sm:p-6 lg:px-8 lg:py-7">
                @if (session('success'))
                    <div role="status" class="mb-5 rounded-lg border border-bina-success/20 bg-bina-success-soft px-4 py-3 text-sm font-medium text-bina-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div role="alert" class="mb-5 rounded-lg border border-bina-danger/20 bg-bina-danger-soft px-4 py-3 text-sm font-medium text-bina-danger">{{ session('error') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
