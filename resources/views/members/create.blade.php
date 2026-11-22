@extends('layouts.app')

@section('content')
<div class="w-full space-y-6" x-data="{ nama: @js(old('nama', '')), telepon: @js(old('telepon', '')), alamat: @js(old('alamat', '')) }">
    <header class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-950 via-indigo-950 to-violet-800 px-6 py-7 text-white shadow-lg sm:px-8">
        <div class="absolute -right-14 -top-20 h-64 w-64 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-20 right-1/3 h-40 w-40 rounded-full border border-white/10"></div>
        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div><span class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-indigo-100 ring-1 ring-white/10">Program Loyalitas</span><h1 class="mt-4 text-2xl font-bold sm:text-3xl">Sambut member baru</h1><p class="mt-2 max-w-2xl text-sm leading-6 text-indigo-100">Daftarkan pelanggan agar setiap transaksi lunas dapat menghasilkan poin dan hubungan pelanggan lebih mudah dikelola.</p></div>
            <a href="{{ route('members.index') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold text-white ring-1 ring-white/20 transition hover:bg-white/20"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>Kembali ke Daftar</a>
        </div>
    </header>

    <form action="{{ route('members.store') }}" method="POST" class="grid gap-6 xl:grid-cols-[minmax(0,1.65fr)_minmax(320px,.85fr)]">
        @csrf
        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="flex items-start gap-3 border-b border-gray-100 px-6 py-5 dark:border-gray-700">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21a8 8 0 0 0-16 0M12 13a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM19 8v6M22 11h-6"/></svg></span>
                <div><h2 class="font-semibold text-gray-900 dark:text-white">Data Pribadi Member</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Isi informasi utama yang digunakan saat transaksi.</p></div>
            </div>

            <div class="space-y-5 p-6">
                <div>
                    <label for="nama" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama lengkap atau usaha <span class="text-rose-500">*</span></label>
                    <div class="relative mt-2"><span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg></span><input type="text" name="nama" id="nama" x-model="nama" required autocomplete="name" placeholder="Contoh: Alya Studio" class="block w-full rounded-xl border-gray-300 py-3 pl-12 pr-4 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div>
                    <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                </div>

                <div>
                    <label for="telepon" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nomor telepon</label>
                    <div class="relative mt-2"><span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.78.62 2.63a2 2 0 0 1-.45 2.11L8 9.73a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.85.29 1.73.5 2.63.62A2 2 0 0 1 22 16.92Z"/></svg></span><input type="tel" name="telepon" id="telepon" x-model="telepon" inputmode="tel" autocomplete="tel" placeholder="Contoh: 0812 3456 7890" class="block w-full rounded-xl border-gray-300 py-3 pl-12 pr-4 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div>
                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Digunakan untuk mencari member dengan cepat saat transaksi.</p><x-input-error :messages="$errors->get('telepon')" class="mt-2" />
                </div>

                <div>
                    <label for="alamat" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Alamat</label>
                    <textarea name="alamat" id="alamat" x-model="alamat" rows="5" autocomplete="street-address" placeholder="Masukkan alamat lengkap member..." class="mt-2 block w-full resize-none rounded-xl border-gray-300 px-4 py-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></textarea>
                    <div class="mt-2 flex justify-between text-xs text-gray-400"><span>Opsional</span><span x-text="alamat.length + '/255'"></span></div><x-input-error :messages="$errors->get('alamat')" class="mt-2" />
                </div>
            </div>
        </section>

        <aside class="space-y-5 xl:sticky xl:top-6 xl:self-start">
            <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-700 p-6 text-white shadow-lg shadow-indigo-200/50 dark:shadow-none">
                <div class="absolute -right-12 -top-12 h-36 w-36 rounded-full bg-white/10"></div><div class="absolute -bottom-16 -left-12 h-36 w-36 rounded-full border border-white/10"></div>
                <div class="relative">
                    <div class="flex items-start justify-between"><div><p class="text-xs font-semibold uppercase tracking-[.2em] text-indigo-200">Member Card</p><p class="mt-1 text-sm text-indigo-100">SFinate Industries</p></div><span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/10 text-xl font-bold ring-1 ring-white/20" x-text="nama ? nama.charAt(0).toUpperCase() : 'M'"></span></div>
                    <div class="mt-14"><p class="text-xs text-indigo-200">Nama member</p><h3 class="mt-1 truncate text-xl font-bold" x-text="nama || 'Nama Member'"></h3><p class="mt-2 text-sm text-indigo-100" x-text="telepon || 'Nomor telepon belum diisi'"></p></div>
                    <div class="mt-6 flex items-center justify-between border-t border-white/20 pt-4"><span class="text-xs text-indigo-200">SALDO AWAL</span><span class="font-bold">0 poin</span></div>
                </div>
            </section>

            <section class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800"><h3 class="text-sm font-semibold text-gray-900 dark:text-white">Keuntungan member</h3><ul class="mt-4 space-y-3 text-sm text-gray-600 dark:text-gray-300">@foreach(['Mendapat poin dari transaksi lunas','Riwayat poin tercatat otomatis','Poin dapat ditukar menjadi potongan harga pesanan'] as $benefit)<li class="flex items-center gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-300"><svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m5 12 4 4L19 6"/></svg></span>{{ $benefit }}</li>@endforeach</ul></section>

            <div class="grid grid-cols-2 gap-3"><a href="{{ route('members.index') }}" class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:hover:bg-gray-700">Batal</a><button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>Simpan</button></div>
        </aside>
    </form>
</div>
@endsection
