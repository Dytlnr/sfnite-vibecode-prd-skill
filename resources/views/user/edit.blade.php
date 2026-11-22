@extends('layouts.app')

@section('content')
<div class="w-full space-y-6" x-data="{
    name: @js(old('name', $user->name)),
    email: @js(old('email', $user->email)),
    role: @js(old('role', $user->role)),
    password: '', confirmation: '', showPassword: false,
    roles: {
        admin: { label: 'Administrator', description: 'Akses penuh untuk mengelola sistem, data, dan laporan.' },
        kasir: { label: 'Kasir', description: 'Melayani transaksi, mencatat barang masuk, dan memeriksa orderan.' }
    },
    selectedRole() { return this.roles[this.role] || { label: 'Role belum dipilih', description: 'Pilih hak akses untuk akun ini.' } }
}">
    <header class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-950 via-indigo-950 to-violet-800 px-6 py-7 text-white shadow-lg sm:px-8">
        <div class="absolute -right-14 -top-20 h-64 w-64 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-20 right-1/3 h-40 w-40 rounded-full border border-white/10"></div>
        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-indigo-100 ring-1 ring-white/10">Manajemen Akses</span>
                <h1 class="mt-4 text-2xl font-bold sm:text-3xl">Edit akun pengguna</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-indigo-100">Perbarui identitas, kata sandi, atau hak akses akun.</p>
            </div>
            <a href="{{ route('user.index') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold text-white ring-1 ring-white/20 transition hover:bg-white/20">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>Kembali ke Daftar
            </a>
        </div>
    </header>

    @if($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700 dark:border-rose-900/50 dark:bg-rose-950/30 dark:text-rose-300">
            <p class="font-semibold">Periksa kembali data yang dimasukkan:</p>
            <ul class="mt-2 list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('user.update', $user->id) }}" method="POST" class="grid gap-6 xl:grid-cols-[minmax(0,1.65fr)_minmax(330px,.85fr)]">
        @csrf
        @method('PUT')
        <div class="space-y-6">
            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-start gap-3 border-b border-gray-100 px-6 py-5 dark:border-gray-700">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg></span>
                    <div><h2 class="font-semibold text-gray-900 dark:text-white">Informasi Akun</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Identitas yang digunakan untuk masuk ke aplikasi.</p></div>
                </div>
                <div class="grid gap-5 p-6 md:grid-cols-2">
                    <div><label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama pengguna <span class="text-rose-500">*</span></label><input id="name" name="name" type="text" x-model="name" value="{{ old('name', $user->name) }}" required autocomplete="name" class="mt-2 block w-full rounded-xl border-gray-300 py-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"><x-input-error :messages="$errors->get('name')" class="mt-2" /></div>
                    <div><label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Alamat email <span class="text-rose-500">*</span></label><input id="email" name="email" type="email" x-model="email" value="{{ old('email', $user->email) }}" required autocomplete="email" class="mt-2 block w-full rounded-xl border-gray-300 py-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"><x-input-error :messages="$errors->get('email')" class="mt-2" /></div>
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="border-b border-gray-100 px-6 py-5 dark:border-gray-700"><h2 class="font-semibold text-gray-900 dark:text-white">Keamanan & Hak Akses</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Password boleh dikosongkan jika tidak ingin diubah.</p></div>
                <div class="space-y-6 p-6">
                    <div class="grid gap-5 md:grid-cols-2">
                        <div><label for="password" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Password baru</label><div class="relative mt-2"><input id="password" name="password" :type="showPassword ? 'text' : 'password'" x-model="password" autocomplete="new-password" placeholder="Minimal 6 karakter" class="block w-full rounded-xl border-gray-300 py-3 pl-4 pr-12 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"><button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-400 hover:text-indigo-600" :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"><svg x-show="!showPassword" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg><svg x-show="showPassword" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 4.2A10.8 10.8 0 0 1 12 4c6.5 0 10 8 10 8a17 17 0 0 1-2.1 3.2M6.6 6.6C3.5 8.5 2 12 2 12s3.5 8 10 8a9.8 9.8 0 0 0 4-.8"/></svg></button></div><x-input-error :messages="$errors->get('password')" class="mt-2" /></div>
                        <div><label for="password_confirmation" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Konfirmasi password</label><div class="mt-2"><x-password-toggle-input id="password_confirmation" name="password_confirmation" x-model="confirmation" autocomplete="new-password" placeholder="Ulangi password baru" class="block w-full rounded-xl border-gray-300 py-3 pl-4 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white" /></div><p x-show="confirmation && confirmation !== password" class="mt-2 text-xs font-medium text-rose-600">Konfirmasi password belum sama.</p></div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Pilih role <span class="text-rose-500">*</span></label>
                        <div class="mt-3 grid gap-3 md:grid-cols-2">
                            @foreach([['admin','Administrator','Akses penuh ke seluruh fitur dan pengaturan sistem.'],['kasir','Kasir','Melayani transaksi, mencatat barang masuk, memeriksa orderan, dan melihat daftar member.']] as [$value,$label,$caption])
                                <label class="cursor-pointer"><input type="radio" name="role" value="{{ $value }}" x-model="role" required class="peer sr-only"><span class="block rounded-xl border border-gray-200 p-4 transition hover:border-indigo-300 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 peer-checked:ring-1 peer-checked:ring-indigo-500 dark:border-gray-600 dark:peer-checked:bg-indigo-900/20"><span class="flex items-center justify-between"><span class="font-semibold text-gray-900 dark:text-white">{{ $label }}</span><span class="flex h-5 w-5 items-center justify-center rounded-full border-2 border-gray-300 peer-checked:border-indigo-600"><span class="h-2.5 w-2.5 rounded-full bg-indigo-600 opacity-0 peer-checked:opacity-100"></span></span></span><span class="mt-1 block text-xs leading-5 text-gray-500 dark:text-gray-400">{{ $caption }}</span></span></label>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('role')" class="mt-2" />
                    </div>
                </div>
            </section>
        </div>

        <aside class="space-y-5 xl:sticky xl:top-6 xl:self-start">
            <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-700 p-6 text-white shadow-lg shadow-indigo-200/50 dark:shadow-none"><div class="absolute -right-12 -top-12 h-36 w-36 rounded-full bg-white/10"></div><div class="relative"><p class="text-xs font-semibold uppercase tracking-[.2em] text-indigo-200">Pratinjau Akun</p><div class="mt-6 flex h-16 w-16 items-center justify-center rounded-2xl bg-white/10 text-2xl font-bold ring-1 ring-white/20" x-text="name ? name.charAt(0).toUpperCase() : 'U'"></div><h3 class="mt-4 truncate text-xl font-bold" x-text="name || 'Nama pengguna'"></h3><p class="mt-1 truncate text-sm text-indigo-100" x-text="email || 'email@perusahaan.com'"></p><div class="my-5 border-t border-white/20"></div><div class="rounded-xl bg-white/10 p-4 ring-1 ring-white/10"><p class="text-xs text-indigo-200">Hak akses</p><p class="mt-1 font-bold" x-text="selectedRole().label"></p><p class="mt-2 text-xs leading-5 text-indigo-100" x-text="selectedRole().description"></p></div></div></section>
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 dark:border-amber-800/50 dark:bg-amber-900/20"><div class="flex gap-3"><svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-600 dark:text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg><p class="text-xs leading-5 text-amber-800 dark:text-amber-200">Password lama tidak ditampilkan. Isi password baru hanya jika ingin menggantinya.</p></div></div>
            <div class="grid grid-cols-2 gap-3"><a href="{{ route('user.index') }}" class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-white">Batal</a><button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50" :disabled="password && password !== confirmation"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m5 12 4 4L19 6"/></svg>Simpan Perubahan</button></div>
        </aside>
    </form>
</div>
@endsection
