<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SFINATE INDUSTRIES</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-neutral-950 font-sans text-white antialiased">
    <main class="min-h-screen">
        <section class="relative flex min-h-screen overflow-hidden">
            <img
                src="{{ asset('logo/686df0b42de99.jpg') }}"
                alt="SFINATE INDUSTRIES"
                class="absolute inset-0 h-full w-full object-cover opacity-35"
            >
            <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(0,0,0,0.96)_0%,rgba(0,0,0,0.82)_42%,rgba(0,0,0,0.42)_100%)]"></div>

            <nav class="absolute left-0 right-0 top-0 z-20">
                <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-5 sm:px-8">
                    <a href="{{ url('/') }}" class="flex min-w-0 items-center gap-3">
                        <img src="{{ asset('logo/686df0b42de99.jpg') }}" alt="Logo Sfinate" class="h-11 w-11 rounded-full border border-white/20 object-cover">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold tracking-wide">SFINATE INDUSTRIES</p>
                            <p class="truncate text-xs text-white/60">Professional Clothing Maker</p>
                        </div>
                    </a>

                    <div class="flex items-center gap-2">
                        @auth
                            <a href="{{ route('dashboard') }}" class="rounded-lg bg-white px-4 py-2 text-sm font-semibold text-neutral-950 transition hover:bg-zinc-200">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="rounded-lg border border-white/20 px-4 py-2 text-sm font-semibold text-white transition hover:border-white/40 hover:bg-white/10">
                                Login
                            </a>
                        @endauth
                    </div>
                </div>
            </nav>

            <div class="relative z-10 mx-auto flex w-full max-w-7xl items-end px-5 pb-12 pt-28 sm:px-8 lg:pb-16">
                <div class="w-full">
                    <div class="max-w-3xl">
                        <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs font-semibold uppercase tracking-wide text-white/75">
                            Sablon · Konveksi · Custom Apparel
                        </div>
                        <h1 class="text-5xl font-extrabold leading-none tracking-normal text-white sm:text-6xl lg:text-7xl">
                            SFINATE INDUSTRIES
                        </h1>
                        <p class="mt-5 max-w-2xl text-base leading-7 text-white/72 sm:text-lg">
                            Sistem operasional untuk mengelola pesanan, stok bahan, pembayaran, member, dan laporan produksi dalam satu aplikasi.
                        </p>

                        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                            @auth
                                <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-lg bg-white px-5 py-3 text-sm font-bold text-neutral-950 transition hover:bg-zinc-200">
                                    Buka Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-lg bg-white px-5 py-3 text-sm font-bold text-neutral-950 transition hover:bg-zinc-200">
                                    Masuk ke Aplikasi
                                </a>
                            @endauth
                            <a href="#layanan" class="inline-flex items-center justify-center rounded-lg border border-white/20 px-5 py-3 text-sm font-bold text-white transition hover:border-white/40 hover:bg-white/10">
                                Lihat Layanan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="layanan" class="bg-zinc-50 px-5 py-16 text-neutral-950 sm:px-8">
            <div class="mx-auto max-w-7xl">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-wide text-red-700">Workflow Produksi</p>
                        <h2 class="mt-2 text-3xl font-extrabold tracking-normal sm:text-4xl">Dibuat untuk ritme kerja konveksi.</h2>
                    </div>
                    <p class="max-w-xl text-sm leading-6 text-neutral-600">
                        Dari pencatatan order sampai laporan keuangan, setiap modul dibuat untuk memudahkan operasional harian Sfinate.
                    </p>
                </div>

                <div class="mt-10 grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm">
                        <img src="{{ asset('icons/cash-machine.png') }}" alt="" class="h-10 w-10">
                        <h3 class="mt-5 text-base font-bold">Kasir & Orderan</h3>
                        <p class="mt-2 text-sm leading-6 text-neutral-600">Input pesanan, DP, diskon, pembayaran, dan nota order dalam satu alur.</p>
                    </div>
                    <div class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm">
                        <img src="{{ asset('icons/procurement.png') }}" alt="" class="h-10 w-10">
                        <h3 class="mt-5 text-base font-bold">Stok Barang</h3>
                        <p class="mt-2 text-sm leading-6 text-neutral-600">Pantau stok rendah, barang masuk, harga modal, harga jual, dan lokasi rak.</p>
                    </div>
                    <div class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm">
                        <img src="{{ asset('icons/network.png') }}" alt="" class="h-10 w-10">
                        <h3 class="mt-5 text-base font-bold">Member & Poin</h3>
                        <p class="mt-2 text-sm leading-6 text-neutral-600">Kelola pelanggan tetap, poin member, riwayat penukaran, dan data kontak.</p>
                    </div>
                    <div class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm">
                        <img src="{{ asset('icons/finance.png') }}" alt="" class="h-10 w-10">
                        <h3 class="mt-5 text-base font-bold">Laporan</h3>
                        <p class="mt-2 text-sm leading-6 text-neutral-600">Lihat omzet, piutang, barang terjual, pelanggan, dan arus kas operasional.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
