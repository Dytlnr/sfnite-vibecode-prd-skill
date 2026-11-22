<div x-data="{ passwordVisible: false }" class="relative">
    <input
        {{ $attributes->except('type')->class(['pr-12']) }}
        :type="passwordVisible ? 'text' : 'password'"
    >
    <button
        type="button"
        @click="passwordVisible = !passwordVisible"
        :aria-label="passwordVisible ? 'Sembunyikan password' : 'Tampilkan password'"
        :aria-pressed="passwordVisible.toString()"
        class="absolute inset-y-0 right-0 inline-flex items-center px-4 text-gray-400 transition hover:text-indigo-600 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500 dark:text-gray-500 dark:hover:text-indigo-300"
    >
        <svg x-show="!passwordVisible" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
        <svg x-show="passwordVisible" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 4.2A10.8 10.8 0 0 1 12 4c6.5 0 10 8 10 8a17 17 0 0 1-2.1 3.2M6.6 6.6C3.5 8.5 2 12 2 12s3.5 8 10 8a9.8 9.8 0 0 0 4-.8"/></svg>
    </button>
</div>
