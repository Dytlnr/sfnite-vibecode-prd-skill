@extends('layouts.app')

@section('content')
@php
    $kelompok = [
        ['jenis' => 'jenis_barang', 'judul' => 'Jenis Barang', 'deskripsi' => 'Tambahkan model barang yang dipakai pada katalog dan transaksi.', 'data' => $jenisBarang, 'harga' => false, 'placeholder' => 'Nama jenis barang', 'warna' => 'emerald', 'ikon' => 'M3 7h18M5 7V4h14v3M5 7l1 14h12l1-14M9 11v6M15 11v6'],
        ['jenis' => 'gramasi', 'judul' => 'Jenis Gramasi', 'deskripsi' => 'Klasifikasi ketebalan dan berat bahan.', 'data' => $gramasi, 'harga' => false, 'placeholder' => 'Nama gramasi', 'warna' => 'indigo', 'ikon' => 'M4 6h16M6 10h12M8 14h8M10 18h4'],
        ['jenis' => 'tinta', 'judul' => 'Jenis Tinta', 'deskripsi' => 'Pilihan tinta dan biaya tambahannya.', 'data' => $tinta, 'harga' => true, 'placeholder' => 'Nama tinta', 'warna' => 'violet', 'ikon' => 'M12 2s6 6.5 6 12a6 6 0 0 1-12 0c0-5.5 6-12 6-12Z'],
        ['jenis' => 'cotton', 'judul' => 'Jenis Cotton', 'deskripsi' => 'Pilihan bahan cotton untuk rincian pesanan.', 'data' => $cotton, 'harga' => false, 'placeholder' => 'Contoh: Cotton Combed', 'warna' => 'emerald', 'ikon' => 'M12 3v18M3 12h18M5.6 5.6l12.8 12.8m0-12.8L5.6 18.4'],
        ['jenis' => 'ukuran', 'judul' => 'Ukuran Kaos', 'deskripsi' => 'Daftar ukuran dewasa dan anak dalam satu tempat.', 'data' => $ukuran, 'harga' => false, 'placeholder' => 'Nama ukuran, misalnya XXL', 'warna' => 'blue', 'ikon' => 'M20 7h-5V2H9v5H4l-2 4 4 3v8h12v-8l4-3-2-4Z'],
        ['jenis' => 'warna', 'judul' => 'Jenis Warna', 'deskripsi' => 'Jumlah kombinasi warna dan biaya cetak.', 'data' => $warna, 'harga' => true, 'placeholder' => 'Nama warna', 'warna' => 'amber', 'ikon' => 'M12 22a10 10 0 1 1 10-10c0 2-1 3-3 3h-1.5a2.5 2.5 0 0 0 0 5H12ZM7.5 10h.01M10 6.5h.01M14 6.5h.01M16.5 10h.01'],
    ];
    $kelompok = collect($kelompok)->map(function ($group) use ($fixedGroups) {
        $settings = $fixedGroups->get($group['jenis']);
        $group['judul'] = $settings['nama'];
        $group['deskripsi'] = $settings['deskripsi'];
        $group['aktif'] = $settings['aktif'];
        return $group;
    })->filter(fn ($group) => $group['aktif'])->values()->all();
    $totalReferensi = collect($kelompok)->sum(fn ($item) => $item['data']->count())
        + $customCategories->sum(fn ($category) => $category->variants->count());
@endphp

<div class="w-full space-y-6">
    <section class="relative isolate overflow-hidden rounded-2xl px-6 py-6 text-white shadow-lg sm:px-8" style="background: linear-gradient(115deg, #312e81 0%, #5b21b6 55%, #9333ea 100%)">
        <div class="absolute -right-12 -top-20 -z-10 h-56 w-56 rounded-full bg-white/10"></div>
        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="inline-flex rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-white/90">Master Data Produk</span>
                <h1 class="mt-3 text-2xl font-bold sm:text-3xl">Kelola jenis dan variasi barang</h1>
                <p class="mt-1.5 max-w-2xl text-sm leading-6 text-white/80">Tambah jenis barang yang akan tersedia pada form katalog, lalu atur ukuran dan variasi produksinya.</p>
            </div>
            <div class="flex gap-3 sm:shrink-0">
                <div class="min-w-28 rounded-xl bg-white/10 px-4 py-3"><p class="text-xs text-white/75">Jenis barang</p><p class="mt-1 text-xl font-bold">{{ $fixedGroups->where('aktif', true)->count() + $customCategories->count() }}</p></div>
                <div class="min-w-32 rounded-xl bg-white/10 px-4 py-3"><p class="text-xs text-white/75">Total data</p><p class="mt-1 text-xl font-bold">{{ number_format($totalReferensi, 0, ',', '.') }}</p></div>
            </div>
        </div>
    </section>

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700 dark:border-red-800 dark:bg-red-900/20 dark:text-red-300">
            <p class="font-semibold">Data belum dapat disimpan.</p>
            <ul class="mt-1 list-inside list-disc"><li>{{ $errors->first() }}</li></ul>
        </div>
    @endif
    <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="mb-4 flex items-start gap-3">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            </span>
            <div><h2 class="font-bold text-gray-900 dark:text-white">Tambah Jenis Barang</h2><p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Buat kelompok baru, lalu tambahkan beberapa varian di dalamnya.</p></div>
        </div>
        <form method="POST" action="{{ route('jenis-barang.categories.store') }}" class="grid gap-3 sm:grid-cols-12">
            @csrf
            <div class="sm:col-span-4"><label for="category-name" class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-300">Nama jenis</label><input id="category-name" name="nama" maxlength="100" placeholder="Contoh: Jenis Jahitan" required class="w-full rounded-lg border-gray-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div>
            <div class="sm:col-span-6"><label for="category-description" class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-300">Keterangan <span class="font-normal text-gray-400">(opsional)</span></label><input id="category-description" name="deskripsi" maxlength="255" placeholder="Contoh: Pilihan model jahitan pada produk" class="w-full rounded-lg border-gray-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div>
            <div class="flex items-end sm:col-span-2"><button type="submit" class="inline-flex w-full items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-3 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>Tambah</button></div>
        </form>
    </section>

    <section class="columns-1 gap-6 lg:columns-2">
        @foreach($kelompok as $grup)
            @php
                $aksen = match($grup['warna']) {
                    'violet' => 'bg-violet-50 text-violet-600 dark:bg-violet-900/30 dark:text-violet-300',
                    'blue' => 'bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-300',
                    'emerald' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-300',
                    'amber' => 'bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-300',
                    default => 'bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300',
                };
            @endphp
            <article class="mb-6 inline-block w-full break-inside-avoid overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <header class="flex items-center justify-between gap-3 border-b border-gray-100 px-5 py-4 dark:border-gray-700">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $aksen }}">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $grup['ikon'] }}"/></svg>
                        </span>
                        <div>
                            <h2 class="font-bold text-gray-900 dark:text-white">{{ $grup['judul'] }}</h2>
                            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">{{ $grup['deskripsi'] }}</p>
                        </div>
                    </div>
                    <div class="flex shrink-0 items-center gap-2">
                        <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-bold text-gray-600 dark:bg-gray-700 dark:text-gray-300">{{ $grup['data']->count() }} data</span>
                        <details class="relative"><summary class="cursor-pointer list-none rounded-md px-2 py-1 text-xs font-semibold text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/20">Edit jenis</summary><form method="POST" action="{{ route('jenis-barang.fixed-groups.update', $grup['jenis']) }}" class="absolute right-0 z-30 mt-2 w-72 space-y-2 rounded-xl border border-gray-200 bg-white p-3 shadow-xl dark:border-gray-600 dark:bg-gray-800">@csrf<input name="nama" value="{{ $grup['judul'] }}" required maxlength="100" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white" aria-label="Nama kategori"><input name="deskripsi" value="{{ $grup['deskripsi'] }}" maxlength="255" placeholder="Keterangan (opsional)" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white" aria-label="Keterangan kategori"><button class="w-full rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white">Simpan perubahan</button></form></details>
                        @if(!in_array($grup['jenis'], ['ukuran', 'jenis_barang'], true))<form method="POST" action="{{ route('jenis-barang.fixed-groups.delete', $grup['jenis']) }}" onsubmit="return confirm('Hapus kategori {{ addslashes($grup['judul']) }} dari form transaksi baru? Data pilihan dan order lama tetap disimpan.')">@csrf<button class="rounded-md px-2 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-900/20" title="Hapus kategori">Hapus</button></form>@endif
                    </div>
                </header>

                <form @if($grup['jenis'] === 'jenis_barang') id="form-jenis-barang" @endif method="POST" action="{{ route('jenis-barang.store') }}" class="grid gap-3 bg-gray-50/70 p-4 sm:grid-cols-12 dark:bg-gray-900/25">
                    @csrf
                    @if($grup['jenis'] === 'ukuran')
                        <div class="sm:col-span-2"><label class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-300">Kategori</label><select name="jenis" class="w-full rounded-lg border-gray-300 px-3 py-2.5 text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white"><option value="size_dewasa">Dewasa</option><option value="size_anak">Anak</option></select></div>
                    @else
                        <input type="hidden" name="jenis" value="{{ $grup['jenis'] }}">
                    @endif
                    <div class="{{ $grup['jenis'] === 'ukuran' ? 'sm:col-span-3' : 'sm:col-span-3' }}">
                        <label class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-300">Kode</label>
                        <input type="text" name="kode" placeholder="Contoh: {{ $grup['jenis'] === 'jenis_barang' ? 'JB001' : ($grup['jenis'] === 'gramasi' ? 'G30' : ($grup['jenis'] === 'cotton' ? 'COT1' : 'A1')) }}" maxlength="20" class="w-full rounded-lg border-gray-300 px-3 py-2.5 text-sm uppercase focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white" required>
                    </div>
                    <div class="{{ $grup['harga'] ? 'sm:col-span-4' : ($grup['jenis'] === 'ukuran' ? 'sm:col-span-5' : 'sm:col-span-6') }}">
                        <label class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-300">Nama</label>
                        <input type="text" name="nama" placeholder="{{ $grup['placeholder'] }}" class="w-full rounded-lg border-gray-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white" required>
                    </div>
                    @if($grup['harga'])
                        <div class="sm:col-span-3">
                            <label class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-300">Harga tambahan</label>
                            <div class="relative"><span class="absolute inset-y-0 left-0 flex items-center pl-3 text-xs text-gray-400">Rp</span><input type="number" name="harga" min="0" placeholder="0" class="w-full rounded-lg border-gray-300 py-2.5 pl-9 pr-3 text-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white" required></div>
                        </div>
                    @endif
                    <div class="flex items-end {{ $grup['harga'] || $grup['jenis'] === 'ukuran' ? 'sm:col-span-2' : 'sm:col-span-3' }}">
                        <button type="submit" class="inline-flex w-full items-center justify-center rounded-lg bg-indigo-600 px-3 py-2.5 text-sm font-bold text-white transition hover:bg-indigo-700">
                            <svg class="mr-1 h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg> Tambah item
                        </button>
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-white text-left text-xs font-semibold uppercase tracking-wide text-gray-400 dark:bg-gray-800 dark:text-gray-500">
                            <tr><th class="px-5 py-3">Kode</th><th class="px-5 py-3">Nama</th>@if($grup['harga'])<th class="px-5 py-3">Harga</th>@endif<th class="px-5 py-3 text-right">Aksi</th></tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @forelse($grup['data'] as $item)
                                <tr class="text-gray-600 transition hover:bg-indigo-50/40 dark:text-gray-300 dark:hover:bg-gray-700/30">
                                    <td class="px-5 py-3"><span class="rounded-md bg-gray-100 px-2 py-1 font-mono text-xs font-bold text-gray-700 dark:bg-gray-700 dark:text-gray-200">{{ $item->kode }}</span></td>
                                    <td class="px-5 py-3 font-semibold text-gray-900 dark:text-white">{{ $item->nama }}@if(isset($item->kategori)) <span class="ml-2 rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-500">{{ $item->kategori }}</span>@endif</td>
                                    @if($grup['harga'])<td class="whitespace-nowrap px-5 py-3">Rp{{ number_format($item->harga, 0, ',', '.') }}</td>@endif
                                    <td class="whitespace-nowrap px-5 py-3 text-right">
                                        <button type="button" @click="$dispatch('open-edit-modal', {{ Illuminate\Support\Js::from(['jenis' => $item->jenis ?? $grup['jenis'], 'id' => $item->id, 'kode' => $item->kode, 'nama' => $item->nama, 'harga' => $grup['harga'] ? $item->harga : null]) }})" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-gray-400 transition hover:bg-indigo-50 hover:text-indigo-600 dark:hover:bg-gray-700" title="Edit">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                        </button>
                                        <form method="POST" action="{{ route('jenis-barang.delete') }}" class="inline" onsubmit="return confirm('Hapus {{ addslashes($item->nama) }}?')">
                                            @csrf
                                            <input type="hidden" name="jenis" value="{{ $item->jenis ?? $grup['jenis'] }}"><input type="hidden" name="id" value="{{ $item->id }}">
                                            <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-gray-400 transition hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-900/20" title="Hapus">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5"/></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="{{ $grup['harga'] ? 4 : 3 }}" class="px-5 py-8"><div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-gray-200 bg-gray-50/70 px-4 py-6 text-center dark:border-gray-700 dark:bg-gray-900/30"><span class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-50 text-indigo-500 dark:bg-indigo-900/30 dark:text-indigo-300"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg></span><p class="mt-2 text-sm font-semibold text-gray-700 dark:text-gray-200">Belum ada {{ strtolower($grup['judul']) }}</p><p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Isi formulir di atas untuk menambahkan item pertama.</p></div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </article>
        @endforeach

        @foreach($customCategories as $category)
            <article class="mb-6 inline-block w-full break-inside-avoid overflow-hidden rounded-xl border border-indigo-100 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <header class="flex items-start justify-between gap-3 border-b border-gray-100 px-5 py-4 dark:border-gray-700">
                    <div class="flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></span>
                        <div><h2 class="font-bold text-gray-900 dark:text-white">{{ $category->nama }}</h2><p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">{{ $category->deskripsi ?: 'Tambahkan varian yang tersedia untuk jenis barang ini.' }}</p></div>
                    </div>
                    <div class="flex shrink-0 items-center gap-2"><span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-bold text-gray-600 dark:bg-gray-700 dark:text-gray-300">{{ $category->variants->count() }} varian</span>
                        <details class="relative"><summary class="cursor-pointer list-none rounded-md px-2 py-1 text-xs font-semibold text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/20">Edit jenis</summary><form method="POST" action="{{ route('jenis-barang.categories.update', $category) }}" class="absolute right-0 z-30 mt-2 w-72 space-y-2 rounded-xl border border-gray-200 bg-white p-3 shadow-xl dark:border-gray-600 dark:bg-gray-800">@csrf<input name="nama" value="{{ $category->nama }}" required maxlength="100" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white" aria-label="Nama jenis"><input name="deskripsi" value="{{ $category->deskripsi }}" maxlength="255" placeholder="Keterangan (opsional)" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white" aria-label="Keterangan"><button class="w-full rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white">Simpan jenis</button></form></details>
                        <form method="POST" action="{{ route('jenis-barang.categories.delete', $category) }}" onsubmit="return confirm('Hapus jenis {{ addslashes($category->nama) }} beserta semua variannya?')">@csrf<button class="rounded-md px-2 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-900/20" title="Hapus jenis">Hapus</button></form>
                    </div>
                </header>
                <form method="POST" action="{{ route('jenis-barang.variants.store') }}" class="grid gap-3 bg-gray-50/70 p-4 sm:grid-cols-12 dark:bg-gray-900/25">
                    @csrf<input type="hidden" name="category_id" value="{{ $category->id }}">
                    <div class="sm:col-span-3"><label class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-300">Kode</label><input name="kode" maxlength="20" placeholder="Contoh: {{ strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $category->nama), 0, 3)) ?: 'A1' }}01" required class="w-full rounded-lg border-gray-300 px-3 py-2.5 text-sm uppercase focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div>
                    <div class="sm:col-span-5"><label class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-300">Nama varian</label><input name="nama" placeholder="Nama varian" required class="w-full rounded-lg border-gray-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div>
                    <div class="sm:col-span-2"><label class="mb-1 block text-xs font-semibold text-gray-600 dark:text-gray-300">Harga <span class="font-normal text-gray-400">opsional</span></label><input type="number" name="harga" min="0" placeholder="Rp 0" class="w-full rounded-lg border-gray-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div>
                    <div class="flex items-end sm:col-span-2"><button class="inline-flex w-full items-center justify-center gap-1 rounded-lg bg-indigo-600 px-3 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>Tambah</button></div>
                </form>
                <div class="overflow-x-auto"><table class="min-w-full text-sm"><thead class="bg-white text-left text-xs font-semibold uppercase tracking-wide text-gray-400 dark:bg-gray-800 dark:text-gray-500"><tr><th class="px-5 py-3">Kode</th><th class="px-5 py-3">Nama varian</th><th class="px-5 py-3">Harga</th><th class="px-5 py-3 text-right">Aksi</th></tr></thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($category->variants as $variant)
                        <tr class="text-gray-600 dark:text-gray-300"><td class="px-5 py-3"><span class="rounded-md bg-gray-100 px-2 py-1 font-mono text-xs font-bold dark:bg-gray-700">{{ $variant->kode }}</span></td><td class="px-5 py-3 font-semibold text-gray-900 dark:text-white">{{ $variant->nama }}</td><td class="px-5 py-3">{{ $variant->harga !== null ? 'Rp'.number_format($variant->harga, 0, ',', '.') : '—' }}</td><td class="px-5 py-3 text-right"><details class="relative inline-block text-left"><summary class="cursor-pointer list-none rounded-md px-2 py-1 text-xs font-semibold text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/20">Edit</summary><form method="POST" action="{{ route('jenis-barang.variants.update', $variant) }}" class="absolute right-0 z-30 mt-2 w-64 space-y-2 rounded-xl border border-gray-200 bg-white p-3 shadow-xl dark:border-gray-600 dark:bg-gray-800">@csrf<input name="kode" value="{{ $variant->kode }}" maxlength="20" required class="w-full rounded-lg border-gray-300 text-sm uppercase dark:border-gray-600 dark:bg-gray-900 dark:text-white" aria-label="Kode varian"><input name="nama" value="{{ $variant->nama }}" required class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white" aria-label="Nama varian"><input type="number" name="harga" value="{{ $variant->harga }}" min="0" placeholder="Harga tambahan (opsional)" class="w-full rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white" aria-label="Harga varian"><button class="w-full rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white">Simpan varian</button></form></details><form method="POST" action="{{ route('jenis-barang.variants.delete', $variant) }}" class="inline" onsubmit="return confirm('Hapus varian {{ addslashes($variant->nama) }}?')">@csrf<button class="rounded-md px-2 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-900/20">Hapus</button></form></td></tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-6 text-center text-sm text-gray-500 dark:text-gray-400">Belum ada varian. Isi formulir di atas untuk menambahkan varian pertama.</td></tr>
                    @endforelse
                    </tbody></table></div>
            </article>
        @endforeach
    </section>
</div>

<div x-data="{ open: false, data: {} }" @open-edit-modal.window="data = $event.detail; open = true" @keydown.escape.window="open = false" x-show="open" x-transition.opacity x-cloak class="fixed inset-0 z-[1000] flex items-center justify-center bg-gray-950/60 p-4 backdrop-blur-sm">
    <div @click.outside="open = false" x-show="open" x-transition class="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl dark:bg-gray-800">
        <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4 dark:border-gray-700">
            <div><h3 class="font-bold text-gray-900 dark:text-white">Edit Referensi</h3><p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Perbarui informasi tanpa mengubah data lain.</p></div>
            <button type="button" @click="open = false" class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-gray-700 dark:hover:text-white" aria-label="Tutup">✕</button>
        </div>
        <form action="{{ route('jenis-barang.update') }}" method="POST" class="space-y-4 p-6">
            @csrf
            <input type="hidden" name="jenis" x-model="data.jenis"><input type="hidden" name="id" x-model="data.id">
            <div><label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Kode</label><input type="text" name="kode" x-model="data.kode" required class="mt-2 w-full rounded-lg border-gray-300 px-4 py-3 uppercase focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div>
            <div><label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama</label><input type="text" name="nama" x-model="data.nama" required class="mt-2 w-full rounded-lg border-gray-300 px-4 py-3 focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div>
            <template x-if="data.jenis === 'tinta' || data.jenis === 'warna'">
                <div><label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Harga tambahan</label><div class="relative mt-2"><span class="absolute inset-y-0 left-0 flex items-center pl-4 text-sm text-gray-400">Rp</span><input type="number" name="harga" x-model="data.harga" min="0" class="w-full rounded-lg border-gray-300 py-3 pl-11 pr-4 focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div></div>
            </template>
            <div class="flex justify-end gap-3 border-t border-gray-100 pt-5 dark:border-gray-700"><button type="button" @click="open = false" class="rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">Batal</button><button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">Simpan Perubahan</button></div>
        </form>
    </div>
</div>
@endsection
