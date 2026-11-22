<x-guest-layout>
    <div class="mb-7">
        <div class="flex items-center gap-3">
            <img src="{{ asset('logo/686df0b42de99.jpg') }}" alt="Logo Sfinate" class="hidden h-14 w-14 rounded-full object-cover ring-1 ring-neutral-200 sm:block">
            <div>
                <p class="text-xs font-bold uppercase tracking-wide text-red-700">Admin Panel</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-normal text-neutral-950">Masuk ke Sfinate</h1>
            </div>
        </div>
        <p class="mt-4 text-sm leading-6 text-neutral-600">
            Gunakan akun admin atau kasir untuk mengakses dashboard, kasir, stok, pembayaran, dan laporan.
        </p>
    </div>

    <x-auth-session-status class="mb-4 rounded-lg bg-emerald-50 p-3 text-sm font-medium text-emerald-700" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-bold text-neutral-800">Email</label>
            <div class="mt-2">
                <input
                    id="email"
                    class="block w-full rounded-lg border border-neutral-300 bg-white px-4 py-3 text-sm text-neutral-950 shadow-sm outline-none transition placeholder:text-neutral-400 focus:border-neutral-950 focus:ring-2 focus:ring-neutral-950/10"
                    type="email"
                    name="email"
                    value="{{ old('email', 'superadmin@gmail.com') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="superadmin@gmail.com"
                >
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <div class="flex items-center justify-between gap-3">
                <label for="password" class="block text-sm font-bold text-neutral-800">Password</label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-neutral-500 transition hover:text-neutral-950" href="{{ route('password.request') }}">
                        Lupa password?
                    </a>
                @endif
            </div>
            <div class="mt-2">
                <x-password-toggle-input
                    id="password"
                    class="block w-full rounded-lg border border-neutral-300 bg-white px-4 py-3 text-sm text-neutral-950 shadow-sm outline-none transition placeholder:text-neutral-400 focus:border-neutral-950 focus:ring-2 focus:ring-neutral-950/10"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between gap-4">
            <label for="remember_me" class="inline-flex items-center gap-2">
                <input id="remember_me" type="checkbox" class="rounded border-neutral-300 text-neutral-950 shadow-sm focus:ring-neutral-950" name="remember">
                <span class="text-sm font-medium text-neutral-600">Ingat saya</span>
            </label>
        </div>

        <button type="submit" class="inline-flex w-full items-center justify-center rounded-lg bg-neutral-950 px-5 py-3 text-sm font-extrabold text-white shadow-sm transition hover:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-800 focus:ring-offset-2">
            Login Sekarang
        </button>
    </form>
</x-guest-layout>
