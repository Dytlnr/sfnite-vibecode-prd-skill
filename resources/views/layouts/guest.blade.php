<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>SFINATE INDUSTRIES</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-neutral-900 antialiased">
        <main class="min-h-screen bg-neutral-950 text-white">
            <div class="grid min-h-screen lg:grid-cols-[1.05fr_0.95fr]">
                <section class="relative hidden overflow-hidden lg:block">
                    <img
                        src="{{ asset('logo/686df0b42de99.jpg') }}"
                        alt="SFINATE INDUSTRIES"
                        class="absolute inset-0 h-full w-full object-cover opacity-40"
                    >
                    <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(0,0,0,0.94)_0%,rgba(0,0,0,0.68)_58%,rgba(0,0,0,0.25)_100%)]"></div>

                    <div class="relative z-10 flex h-full flex-col justify-between p-10 xl:p-14">
                        <a href="{{ url('/') }}" class="flex items-center gap-3">
                            <img src="{{ asset('logo/686df0b42de99.jpg') }}" alt="Logo Sfinate" class="h-12 w-12 rounded-full border border-white/20 object-cover">
                            <div>
                                <p class="text-sm font-extrabold tracking-wide">SFINATE INDUSTRIES</p>
                                <p class="text-xs font-medium text-white/60">Professional Clothing Maker</p>
                            </div>
                        </a>

                        <div class="max-w-xl">
                            <p class="mb-4 inline-flex rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-bold uppercase tracking-wide text-white/70">
                                Sablon · Konveksi · Custom Apparel
                            </p>
                            <h1 class="text-5xl font-extrabold leading-none tracking-normal xl:text-6xl">
                                Kelola order produksi tanpa ribet.
                            </h1>
                            <p class="mt-5 text-base leading-7 text-white/70">
                                Pantau kasir, stok, pembayaran, member, dan laporan Sfinate dari satu dashboard operasional.
                            </p>
                        </div>
                        <div class="h-1 w-28 rounded-full bg-white/70"></div>
                    </div>
                </section>

                <section class="flex min-h-screen items-center justify-center px-5 py-8 sm:px-8">
                    <div class="w-full max-w-md">
                        <div class="mb-8 text-center lg:hidden">
                            <a href="{{ url('/') }}" class="inline-flex flex-col items-center">
                                <img src="{{ asset('logo/686df0b42de99.jpg') }}" alt="Logo Sfinate" class="h-24 w-24 rounded-full border border-white/20 object-cover shadow-2xl">
                                <span class="mt-4 text-base font-extrabold tracking-wide">SFINATE INDUSTRIES</span>
                                <span class="mt-1 text-xs text-white/60">Professional Clothing Maker</span>
                            </a>
                        </div>

                        <div class="rounded-lg border border-white/12 bg-white p-6 text-neutral-950 shadow-2xl sm:p-8">
                            {{ $slot }}
                        </div>

                        <div class="mt-6 text-center text-xs text-white/45">
                            © {{ date('Y') }} SFINATE INDUSTRIES
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </body>
</html>
