@extends('layouts.app')

@section('content')
<div class="w-full space-y-6" x-data="{
    logoPreview: null, bankPreview: null,
    preview(event, target) {
        const file = event.target.files[0]; if (!file) return;
        if (this[target]) URL.revokeObjectURL(this[target]);
        this[target] = URL.createObjectURL(file);
    }
}">
    <header class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-950 via-indigo-950 to-violet-800 px-6 py-7 text-white shadow-lg sm:px-8">
        <div class="absolute -right-12 -top-20 h-56 w-56 rounded-full bg-white/10"></div>
        <div class="absolute bottom-0 right-40 h-28 w-28 translate-y-1/2 rounded-full border border-white/10"></div>
        <div class="relative flex items-center justify-between gap-6">
            <div>
                <span class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-indigo-100 ring-1 ring-white/10">Identitas bisnis</span>
                <h1 class="mt-4 text-2xl font-bold sm:text-3xl">Atur wajah usaha Anda</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-indigo-100">Kelola identitas perusahaan yang digunakan pada sistem dan dokumen transaksi.</p>
            </div>
            <span class="hidden h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-white/10 ring-1 ring-white/20 sm:flex">
                <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 21h16M6 21V8l6-4 6 4v13M9 12h2v2H9zM13 12h2v2h-2zM9 17h6v4H9z"/></svg>
            </span>
        </div>
    </header>

    <form action="{{ route('pengaturan.umum.simpan') }}" method="POST" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-[minmax(0,1.25fr)_minmax(320px,.75fr)]">
        @csrf
        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="flex items-start gap-3 border-b border-gray-100 px-6 py-5 dark:border-gray-700">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 9h2v2H9zM13 9h2v2h-2zM9 14h6v7H9z"/></svg>
                </span>
                <div><h2 class="font-semibold text-gray-900 dark:text-white">Informasi Perusahaan</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Lengkapi nama dan deskripsi alamat usaha.</p></div>
            </div>
            <div class="space-y-5 p-6">
                <div>
                    <label for="nama_perusahaan" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama perusahaan <span class="text-rose-500">*</span></label>
                    <div class="relative mt-2">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M6 21V8h12v13M9 11h2M13 11h2M9 15h2M13 15h2M9 21v-3h6v3"/></svg></span>
                        <input id="nama_perusahaan" type="text" name="nama_perusahaan" value="{{ old('nama_perusahaan', $data->nama_perusahaan ?? '') }}" required placeholder="Contoh: SFinate Industries" class="block w-full rounded-xl border-gray-300 py-3 pl-12 pr-4 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                    </div>
                    <x-input-error :messages="$errors->get('nama_perusahaan')" class="mt-2" />
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="alamat_1" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Baris alamat utama</label>
                        <textarea id="alamat_1" name="alamat_1" rows="4" placeholder="Alamat atau tagline utama" class="mt-2 block w-full resize-none rounded-xl border-gray-300 px-4 py-3 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">{{ old('alamat_1', $data->alamat_1 ?? '') }}</textarea>
                        <x-input-error :messages="$errors->get('alamat_1')" class="mt-2" />
                    </div>
                    <div>
                        <label for="alamat_2" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Baris alamat tambahan</label>
                        <textarea id="alamat_2" name="alamat_2" rows="4" placeholder="Kota, kontak, atau keterangan tambahan" class="mt-2 block w-full resize-none rounded-xl border-gray-300 px-4 py-3 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">{{ old('alamat_2', $data->alamat_2 ?? '') }}</textarea>
                        <x-input-error :messages="$errors->get('alamat_2')" class="mt-2" />
                    </div>
                </div>
                <div class="flex gap-3 rounded-xl border border-indigo-100 bg-indigo-50/70 p-4 text-sm leading-6 text-indigo-800 dark:border-indigo-800/50 dark:bg-indigo-900/20 dark:text-indigo-200">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                    <p>Kosongkan kolom unggah jika ingin tetap menggunakan logo yang sekarang.</p>
                </div>
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="border-b border-gray-100 px-6 py-5 dark:border-gray-700"><h2 class="font-semibold text-gray-900 dark:text-white">Aset Visual</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Logo utama dan logo pembayaran.</p></div>
            <div class="space-y-5 p-6">
                @foreach ([['field' => 'logo', 'preview' => 'logoPreview', 'title' => 'Logo perusahaan', 'file' => $data->logo ?? null], ['field' => 'logo_bank', 'preview' => 'bankPreview', 'title' => 'Logo bank', 'file' => $data->logo_bank ?? null]] as $asset)
                    <div class="rounded-xl border border-dashed border-gray-300 p-4 dark:border-gray-600">
                        <div class="flex items-center gap-4">
                            <div class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-gray-100 ring-1 ring-gray-200 dark:bg-gray-900 dark:ring-gray-700">
                                <template x-if="{{ $asset['preview'] }}"><img :src="{{ $asset['preview'] }}" alt="Pratinjau" class="h-full w-full object-contain p-1"></template>
                                @if($asset['file'])<img x-show="!{{ $asset['preview'] }}" src="{{ asset('logo/' . $asset['file']) }}" alt="{{ $asset['title'] }}" class="h-full w-full object-contain p-1">@else<svg x-show="!{{ $asset['preview'] }}" class="h-8 w-8 text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>@endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <h3 class="text-sm font-semibold text-gray-900 dark:text-white">{{ $asset['title'] }}</h3>
                                <p class="mt-1 text-xs leading-5 text-gray-500 dark:text-gray-400">PNG atau JPG, maksimal 2 MB.</p>
                                <label class="mt-3 inline-flex cursor-pointer rounded-lg {{ $asset['field'] === 'logo' ? 'bg-gray-900 text-white hover:bg-gray-700 dark:bg-indigo-600' : 'border border-gray-200 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-white' }} px-3 py-2 text-xs font-semibold transition">
                                    Pilih gambar<input type="file" name="{{ $asset['field'] }}" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="sr-only" @change="preview($event, '{{ $asset['preview'] }}')">
                                </label>
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get($asset['field'])" class="mt-2" />
                    </div>
                @endforeach
            </div>
        </section>

        <div class="flex flex-col-reverse gap-3 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between lg:col-span-2 dark:border-gray-700 dark:bg-gray-800">
            <p class="text-xs text-gray-500 dark:text-gray-400">Perubahan akan langsung diterapkan setelah disimpan.</p>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>
                Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
@endsection
