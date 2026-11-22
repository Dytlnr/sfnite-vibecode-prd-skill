<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{ sidebarOpen: false, showToggle: window.innerWidth < 768 }"
      x-init="
        window.addEventListener('resize', () => {
            showToggle = window.innerWidth < 768;
        });
      ">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts & Favicon -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <!-- Tailwind & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Dark Mode & Auto-hide Alert -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Tema gelap (dark mode)
            const html = document.documentElement;
            const icon = document.getElementById('themeIcon');
            const isDark = localStorage.getItem('theme') === 'dark';

            if (isDark) {
                html.classList.add('dark');
                if (icon) icon.innerText = '☀️';
            } else {
                html.classList.remove('dark');
                if (icon) icon.innerText = '🌙';
            }

            // Sembunyikan notifikasi setelah 5 detik
            setTimeout(() => {
                document.querySelectorAll('#alert-success, #alert-error').forEach(el => {
                    el.style.display = 'none';
                });
            }, 5000);

        });

        function toggleDarkMode() {
            const html = document.documentElement;
            const icon = document.getElementById('themeIcon');

            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                localStorage.setItem('theme', 'light');
                if (icon) icon.innerText = '🌙';
            } else {
                html.classList.add('dark');
                localStorage.setItem('theme', 'dark');
                if (icon) icon.innerText = '☀️';
            }
        }
    </script>
</head>
<body class="font-sans antialiased bg-gray-100 dark:bg-gray-900">

    {{-- Toggle Button: hanya muncul saat layar < 768px --}}
    <div
        x-show="showToggle"
        x-transition
        class="fixed top-0 left-0 right-0 z-50 flex items-center justify-between bg-white dark:bg-gray-900 p-4 shadow md:hidden"
    >
        <button @click="sidebarOpen = true" class="text-gray-800 dark:text-white">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <div class="text-lg font-semibold text-gray-800 dark:text-white">SFINATE INDUSTRIES</div>
    </div>


    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        @include('layouts.sidebar')

        {{-- Main Content --}}
        <div class="flex min-w-0 flex-1 flex-col">
            @include('layouts.navbar')

            @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="w-full py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="flex-1 p-4 pb-24 sm:p-6 sm:pb-24 lg:p-8 lg:pb-24 overflow-x-hidden pt-16 md:pt-0">
                @if(session('success'))
                    <div id="alert-success" class="mb-5 flex items-center gap-3 rounded-xl border border-emerald-200 bg-white px-4 py-3 text-emerald-800 shadow-sm dark:border-emerald-900 dark:bg-gray-800 dark:text-emerald-200" role="status" aria-live="polite">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-900/40 dark:text-emerald-300">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/></svg>
                        </span>
                        <div class="min-w-0 flex-1 text-sm"><span class="mr-1 font-semibold">Berhasil.</span><span class="text-emerald-700 dark:text-emerald-300">{{ session('success') }}</span></div>
                        <button type="button" onclick="document.getElementById('alert-success')?.remove()" class="rounded-md p-1 text-emerald-500 transition hover:bg-emerald-50 hover:text-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:hover:bg-emerald-900/40" aria-label="Tutup notifikasi">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/></svg>
                        </button>
                    </div>
                @endif
                @if(session('error'))
                    <div id="alert-error" class="mb-5 flex items-center gap-3 rounded-xl border border-rose-200 bg-white px-4 py-3 text-rose-800 shadow-sm dark:border-rose-900 dark:bg-gray-800 dark:text-rose-200" role="alert" aria-live="assertive">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-rose-50 text-rose-600 dark:bg-rose-900/40 dark:text-rose-300">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 8v5m0 3h.01"/></svg>
                        </span>
                        <div class="min-w-0 flex-1 text-sm"><span class="mr-1 font-semibold">Belum berhasil.</span><span class="text-rose-700 dark:text-rose-300">{{ session('error') }}</span></div>
                        <button type="button" onclick="document.getElementById('alert-error')?.remove()" class="rounded-md p-1 text-rose-500 transition hover:bg-rose-50 hover:text-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 dark:hover:bg-rose-900/40" aria-label="Tutup notifikasi">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/></svg>
                        </button>
                    </div>
                @endif
                @yield('content')
            </main>

            @include('layouts.footer')
        </div>
    </div>
</body>
</html>
