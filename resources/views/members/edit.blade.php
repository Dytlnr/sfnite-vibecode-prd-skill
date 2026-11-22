@extends('layouts.app')

@section('content')
<div class="w-full space-y-6" x-data="{ nama: @js(old('nama', $member->nama)), telepon: @js(old('telepon', $member->telepon ?? '')), alamat: @js(old('alamat', $member->alamat ?? '')) }">
    <header class="relative isolate overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-indigo-950 to-violet-800 px-6 py-7 text-white shadow-xl sm:px-9 sm:py-8">
        <div class="absolute -right-12 -top-24 -z-10 h-72 w-72 rounded-full bg-fuchsia-400/20 blur-3xl"></div>
        <div class="absolute -bottom-32 right-1/3 -z-10 h-64 w-64 rounded-full bg-indigo-300/10 blur-2xl"></div>
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold text-indigo-100"><span class="h-2 w-2 rounded-full bg-emerald-300"></span> PROGRAM LOYALITAS · MEMBER #{{ str_pad($member->id, 4, '0', STR_PAD_LEFT) }}</span>
                <h1 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-4xl">Perbarui profil member</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-indigo-100/80">Pastikan informasi pelanggan tetap akurat agar tim SFNite mudah menghubungi dan melayani mereka.</p>
            </div>
            <a href="{{ route('members.index') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/20"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>Kembali ke daftar</a>
        </div>
        <div class="mt-7 grid grid-cols-2 gap-3 sm:max-w-md">
            <div class="rounded-2xl border border-white/10 bg-white/[.07] p-4 backdrop-blur"><p class="text-xs text-indigo-200">Terdaftar sejak</p><p class="mt-1 font-semibold">{{ $member->created_at?->translatedFormat('d M Y') ?? '—' }}</p></div>
            <div class="rounded-2xl border border-white/10 bg-white/[.07] p-4 backdrop-blur"><p class="text-xs text-indigo-200">Saldo poin saat ini</p><p class="mt-1 font-semibold">{{ number_format($member->point?->total_point ?? 0, 0, ',', '.') }} poin</p></div>
        </div>
    </header>

    @if($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-700 dark:border-rose-900/50 dark:bg-rose-950/30 dark:text-rose-200"><p class="font-semibold">Periksa kembali data yang ditandai.</p><ul class="mt-2 list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <form action="{{ route('members.update', $member) }}" method="POST" class="grid items-start gap-6 xl:grid-cols-[minmax(0,1.5fr)_minmax(320px,.8fr)]">
        @csrf
        @method('PUT')

        <section class="overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="flex items-start gap-4 border-b border-gray-100 px-6 py-5 dark:border-gray-700 sm:px-8">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0M19 8v6m3-3h-6"/></svg></span>
                <div><h2 class="text-lg font-bold text-gray-900 dark:text-white">Informasi pelanggan</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Ubah data kontak member di bawah ini.</p></div>
            </div>
            <div class="space-y-5 p-6 sm:p-8">
                <div>
                    <label for="nama" class="block text-sm font-semibold text-gray-800 dark:text-gray-200">Nama lengkap <span class="text-rose-500">*</span></label>
                    <div class="relative mt-2"><svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg><input type="text" id="nama" name="nama" x-model="nama" maxlength="255" required autocomplete="name" placeholder="Nama pelanggan" class="block w-full rounded-xl border-gray-300 py-3 pl-12 pr-4 shadow-sm transition placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div>
                    <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                </div>
                <div>
                    <label for="telepon" class="block text-sm font-semibold text-gray-800 dark:text-gray-200">Nomor telepon <span class="font-normal text-gray-400">(opsional)</span></label>
                    <div class="relative mt-2"><svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7l.4 2.8a2 2 0 0 1-.6 1.7L7 10.1a16 16 0 0 0 6 6l1.9-1.9a2 2 0 0 1 1.7-.6l2.8.4a2 2 0 0 1 1.6 1.9Z"/></svg><input type="tel" id="telepon" name="telepon" x-model="telepon" maxlength="50" autocomplete="tel" placeholder="Contoh: 081234567890" class="block w-full rounded-xl border-gray-300 py-3 pl-12 pr-4 shadow-sm transition placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div>
                    <p class="mt-2 text-xs text-gray-400">Nomor ini membantu kasir menghubungi pelanggan tentang pesanannya.</p><x-input-error :messages="$errors->get('telepon')" class="mt-2" />
                </div>
                <div>
                    <label for="alamat" class="block text-sm font-semibold text-gray-800 dark:text-gray-200">Alamat <span class="font-normal text-gray-400">(opsional)</span></label>
                    <textarea id="alamat" name="alamat" x-model="alamat" rows="4" maxlength="255" autocomplete="street-address" placeholder="Alamat pelanggan" class="mt-2 block w-full resize-y rounded-xl border-gray-300 px-4 py-3 shadow-sm transition placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></textarea>
                    <div class="mt-2 flex items-center justify-between text-xs text-gray-400"><span>Alamat hanya digunakan untuk keperluan layanan.</span><span x-text="alamat.length + '/255'"></span></div><x-input-error :messages="$errors->get('alamat')" class="mt-2" />
                </div>
            </div>
        </section>

        <aside class="space-y-5 xl:sticky xl:top-6">
            <section class="relative isolate overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-600 via-violet-700 to-fuchsia-700 p-6 text-white shadow-xl shadow-indigo-200/50 dark:shadow-none">
                <div class="absolute -right-10 -top-12 -z-10 h-40 w-40 rounded-full bg-white/10 blur-sm"></div><div class="absolute -bottom-20 -left-12 -z-10 h-40 w-40 rounded-full border border-white/15"></div>
                <div class="relative">
                    <div class="flex items-start justify-between"><div><p class="text-xs font-bold uppercase tracking-[.2em] text-indigo-200">Kartu member</p><p class="mt-1 text-sm text-indigo-100">SFNite Industries</p></div><span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/15 text-xl font-extrabold ring-1 ring-white/20" x-text="nama.trim() ? nama.trim().charAt(0).toUpperCase() : 'M'"></span></div>
                    <div class="mt-12"><p class="text-xs text-indigo-200">Nama member</p><h3 class="mt-1 truncate text-2xl font-extrabold" x-text="nama || 'Nama Member'"></h3><p class="mt-2 min-h-5 text-sm text-indigo-100" x-text="telepon || 'Nomor telepon belum diisi'"></p></div>
                    <div class="mt-6 flex items-center justify-between border-t border-white/20 pt-4"><span class="text-xs font-semibold uppercase tracking-wider text-indigo-200">Poin tersedia</span><span class="text-lg font-extrabold">{{ number_format($member->point?->total_point ?? 0, 0, ',', '.') }} <span class="text-sm font-semibold">poin</span></span></div>
                </div>
            </section>

            <section class="rounded-3xl border border-indigo-100 bg-gradient-to-br from-white to-indigo-50/70 p-5 dark:border-gray-700 dark:from-gray-800 dark:to-gray-800"><div class="flex gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-600 dark:bg-amber-900/30 dark:text-amber-300"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z"/></svg></span><div><h3 class="font-bold text-gray-900 dark:text-white">Poin tetap aman</h3><p class="mt-1 text-sm leading-6 text-gray-600 dark:text-gray-300">Mengedit profil tidak mengubah saldo maupun riwayat poin member.</p></div></div></section>

            <div class="grid grid-cols-2 gap-3"><a href="{{ route('members.index') }}" class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:hover:bg-gray-700">Batal</a><button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-200/60 transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:shadow-none"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 13 9 17 19 7"/></svg>Simpan perubahan</button></div>
        </aside>
    </form>
</div>
@endsection
