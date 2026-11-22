<nav class="sticky top-0 z-30 border-b border-gray-200 bg-white/95 shadow-sm backdrop-blur dark:border-gray-700 dark:bg-gray-900/95">
    <div class="flex h-16 w-full items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <div class="min-w-0">
            <p class="truncate text-base font-semibold text-gray-900 sm:text-lg dark:text-white">
                Selamat datang, <span class="text-indigo-600 dark:text-indigo-400">{{ Auth::user()->name }}</span>
            </p>
            <p class="hidden text-xs text-gray-500 sm:block dark:text-gray-400">Kelola aktivitas bisnis Anda hari ini.</p>
        </div>

        <div class="flex shrink-0 items-center gap-2 sm:gap-3">
            <button id="toggleDark" type="button" onclick="toggleDarkMode()" aria-label="Ganti tema tampilan" title="Ganti tema" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-600 shadow-sm transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:border-gray-600 dark:hover:bg-gray-700">
                <span id="themeIcon" class="text-lg leading-none">🌙</span>
            </button>

            <div class="h-7 w-px bg-gray-200 dark:bg-gray-700"></div>

            <x-dropdown align="right" width="56" contentClasses="py-2 bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700">
                <x-slot name="trigger">
                    <button type="button" class="group flex items-center gap-2 rounded-lg border border-transparent p-1.5 pr-2 transition hover:border-gray-200 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:hover:border-gray-700 dark:hover:bg-gray-800">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-indigo-500 to-violet-600 text-sm font-bold uppercase text-white shadow-sm">
                            {{ mb_substr(Auth::user()->name, 0, 1) }}
                        </span>
                        <span class="hidden max-w-40 text-left sm:block">
                            <span class="block truncate text-sm font-semibold leading-4 text-gray-800 dark:text-gray-100">{{ Auth::user()->name }}</span>
                            <span class="mt-0.5 block text-xs leading-4 text-gray-500 dark:text-gray-400">Akun pengguna</span>
                        </span>
                        <svg class="h-4 w-4 text-gray-400 transition group-hover:text-indigo-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd"/></svg>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <div class="border-b border-gray-100 px-4 pb-2.5 dark:border-gray-700 sm:hidden">
                        <p class="truncate text-sm font-semibold text-gray-900 dark:text-white">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Akun pengguna</p>
                    </div>
                    <x-dropdown-link href="{{ route('profile.edit') }}" class="flex items-center gap-3 hover:bg-indigo-50 dark:hover:bg-gray-700">
                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0ZM12 14a7 7 0 0 0-7 7h14a7 7 0 0 0-7-7Z"/></svg>
                        Profil Saya
                    </x-dropdown-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="flex items-center gap-3 text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0-4-4m4 4H7m6 4v1a3 3 0 0 1-3 3H6a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3h4a3 3 0 0 1 3 3v1"/></svg>
                            Keluar
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>
    </div>
</nav>
