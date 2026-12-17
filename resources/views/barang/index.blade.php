@extends('layouts.app')

@section('content')
<div class="w-full space-y-6">
    @if($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-5 py-3 text-sm font-medium text-rose-800 dark:border-rose-800 dark:bg-rose-900/20 dark:text-rose-300">{{ $errors->first() }}</div>
    @endif
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-900 via-indigo-900 to-violet-800 px-6 py-7 text-white shadow-lg sm:px-8">
        <div class="absolute -right-16 -top-20 h-56 w-56 rounded-full bg-indigo-400/20"></div>
        <div class="absolute bottom-0 right-40 h-28 w-28 translate-y-1/2 rounded-full border border-white/10"></div>
        <div class="relative flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <span class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-indigo-100">Inventori & Stok</span>
                <h1 class="mt-3 text-2xl font-bold sm:text-3xl">Semua barang, lebih mudah dipantau</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-indigo-100/80">Cek ketersediaan stok dan pantau barang masuk.</p>
            </div>
            <div class="flex flex-col gap-2 sm:flex-row">
                <a href="{{ route('barang_masuk.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 px-5 py-3 text-sm font-bold text-white shadow-md transition hover:-translate-y-0.5 hover:bg-emerald-400 hover:shadow-lg">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3v12M7 10l5 5 5-5"/><path d="M5 21h14"/></svg>
                    Input Barang Masuk
                </a>
                @if(auth()->user()->role === 'admin')<a href="{{ route('barang.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-indigo-800 shadow-md transition hover:-translate-y-0.5 hover:bg-indigo-50 hover:shadow-lg">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    Tambah Barang
                </a>@endif
            </div>
        </div>
    </section>

    <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @php
            $kartu = [
                ['label' => 'Jenis Barang', 'nilai' => $ringkasan['jenis_barang'], 'class' => 'bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300', 'icon' => 'M20 7 12 3 4 7l8 4 8-4ZM4 7v10l8 4 8-4V7M12 11v10'],
                ['label' => 'Total Stok', 'nilai' => $ringkasan['total_stok'], 'class' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-300', 'icon' => 'M3 9h18M5 9v11h14V9M9 13h6'],
                ['label' => 'Stok Menipis', 'nilai' => $ringkasan['stok_menipis'], 'class' => 'bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-300', 'icon' => 'M12 9v4M12 17h.01M10.3 3.6 2.4 18a2 2 0 0 0 1.75 3h15.7a2 2 0 0 0 1.75-3L13.7 3.6a2 2 0 0 0-3.4 0Z'],
                ['label' => 'Stok Habis', 'nilai' => $ringkasan['stok_habis'], 'class' => 'bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-300', 'icon' => 'm15 9-6 6M9 9l6 6M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
            ];
        @endphp
        @foreach($kartu as $item)
            <article class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5 dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="truncate text-xs font-medium text-gray-500 sm:text-sm dark:text-gray-400">{{ $item['label'] }}</p>
                        <p class="mt-2 text-2xl font-bold text-gray-900 sm:text-3xl dark:text-white">{{ number_format($item['nilai'], 0, ',', '.') }}</p>
                    </div>
                    <span class="hidden h-11 w-11 shrink-0 items-center justify-center rounded-xl sm:flex {{ $item['class'] }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="{{ $item['icon'] }}"/></svg>
                    </span>
                </div>
            </article>
        @endforeach
    </section>

    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="flex flex-col gap-4 border-b border-gray-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6 dark:border-gray-700">
            <div>
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">Daftar Barang</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Peringatan muncul saat stok satuan biasa tersisa 5 atau kurang, atau gulungan tersisa 1.</p>
            </div>
            <form action="{{ route('barang.index') }}" method="GET" class="flex w-full gap-2 sm:w-auto">
                <div class="relative flex-1 sm:w-72">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                    <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama barang..." class="w-full rounded-lg border-gray-300 py-2.5 pl-10 pr-3 text-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                </div>
                <button type="submit" class="rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 dark:bg-indigo-600">Cari</button>
                @if($search !== '')
                    <a href="{{ route('barang.index') }}" class="inline-flex items-center rounded-lg border border-gray-200 px-3 text-sm font-medium text-gray-600 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:bg-gray-900/40 dark:text-gray-400">
                    <tr>
                        <th class="px-6 py-3.5">Barang</th>
                        <th class="px-6 py-3.5">Varian</th>
                        <th class="px-6 py-3.5">Lokasi</th>
                        <th class="px-6 py-3.5 text-center">Ketersediaan</th>
                        @if(auth()->user()->role === 'admin')<th class="px-6 py-3.5 text-right">Aksi</th>@endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($barangs as $barang)
                        @php
                            $stok = (int) $barang->stok;
                            $batasStokMenipis = $barang->satuan->batasStokMenipis();
                            $menipis = $stok > 0 && $stok <= $batasStokMenipis;
                            $status = $stok <= 0 ? 'Habis' : ($menipis ? 'Menipis' : 'Tersedia');
                            $statusClass = $stok <= 0
                                ? 'bg-red-50 text-red-700 dark:bg-red-900/25 dark:text-red-300'
                                : ($menipis
                                    ? 'bg-amber-50 text-amber-700 dark:bg-amber-900/25 dark:text-amber-300'
                                    : 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/25 dark:text-emerald-300');
                        @endphp
                        <tr class="group transition hover:bg-indigo-50/40 dark:hover:bg-gray-700/30">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 text-white shadow-sm">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m21 8-9 5-9-5M3 8l9-5 9 5v8l-9 5-9-5Z"/><path d="M12 13v8"/></svg>
                                    </span>
                                    <div>
                                        <p class="font-semibold text-gray-900 dark:text-white">{{ $barang->nama_barang }}</p>
                                        <p class="mt-0.5 text-xs text-gray-400">{{ $barang->kode_barang ?: 'Tanpa kode' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                                <div>{{ $barang->warna ?: '-' }}{{ $barang->ukuran ? ' · '.$barang->ukuran : '' }}</div>
                                @if($barang->jenis_kaos)<div class="mt-1 text-xs text-gray-400">{{ $barang->jenis_kaos }}</div>@endif
                            </td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $barang->lokasi ?: '-' }}</td>
                            <td class="px-6 py-4 text-center">
                                <p class="font-bold text-gray-900 dark:text-white">{{ number_format($stok, 0, ',', '.') }} {{ $barang->satuan->label() }}</p>
                                <span class="mt-1 inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClass }}">{{ $status }}</span>
                            </td>
                            @if(auth()->user()->role === 'admin')<td class="whitespace-nowrap px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('barang.edit', $barang) }}" class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-xs font-semibold text-indigo-600 transition hover:bg-indigo-50 dark:text-indigo-400 dark:hover:bg-gray-700">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg> Edit
                                    </a>
                                    <form action="{{ route('barang.destroy', $barang) }}" method="POST" onsubmit="return confirm('Hapus barang {{ addslashes($barang->nama_barang) }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-gray-400 transition hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-900/20" title="Hapus barang" aria-label="Hapus {{ $barang->nama_barang }}">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>@endif
                        </tr>
                    @empty
                        <tr><td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}" class="px-6 py-14 text-center text-gray-500 dark:text-gray-400">{{ $search !== '' ? 'Barang yang dicari tidak ditemukan.' : 'Belum ada data barang.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($barangs->hasPages())
            <div class="border-t border-gray-100 px-6 py-4 dark:border-gray-700">{{ $barangs->links() }}</div>
        @endif
    </section>

    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="flex items-center justify-between border-b border-gray-100 px-6 py-5 dark:border-gray-700">
            <div>
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">Aktivitas Barang Masuk</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Sepuluh pencatatan stok terbaru.</p>
            </div>
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-900/25 dark:text-emerald-300">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3v12M7 10l5 5 5-5M5 21h14"/></svg>
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-emerald-50/60 text-left text-xs font-semibold uppercase tracking-wider text-emerald-800 dark:bg-emerald-900/10 dark:text-emerald-300">
                    <tr><th class="px-6 py-3.5">Barang</th><th class="px-6 py-3.5">Referensi</th><th class="px-6 py-3.5 text-center">Jumlah Masuk</th><th class="px-6 py-3.5">Tanggal</th>@if(auth()->user()->role === 'admin')<th class="px-6 py-3.5 text-right">Aksi</th>@endif</tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($barangMasukTerbaru as $masuk)
                        <tr class="text-gray-600 dark:text-gray-300">
                            <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">{{ $masuk->nama_barang }}</td>
                            <td class="px-6 py-4">{{ $masuk->kode_masuk ?: '-' }}</td>
                            <td class="px-6 py-4 text-center"><span class="rounded-full bg-emerald-50 px-3 py-1.5 font-bold text-emerald-700 dark:bg-emerald-900/25 dark:text-emerald-300">+{{ number_format($masuk->jumlah, 0, ',', '.') }}</span></td>
                            <td class="whitespace-nowrap px-6 py-4">{{ \Carbon\Carbon::parse($masuk->tanggal_masuk)->translatedFormat('d M Y') }}</td>
                            @if(auth()->user()->role === 'admin')<td class="whitespace-nowrap px-6 py-4 text-right">
                                <a href="{{ route('barang_masuk.edit', $masuk->id) }}" class="mr-1 inline-flex rounded-lg px-2.5 py-1.5 text-xs font-bold text-amber-700 hover:bg-amber-50 dark:text-amber-300 dark:hover:bg-amber-900/20">Edit</a>
                                <form action="{{ route('barang_masuk.destroy', $masuk->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus catatan ini? Stok pada Data Barang tidak berubah.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex rounded-lg px-2.5 py-1.5 text-xs font-bold text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/20">Hapus</button>
                                </form>
                            </td>@endif
                        </tr>
                    @empty
                        <tr><td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}" class="px-6 py-10 text-center text-gray-500 dark:text-gray-400">Belum ada riwayat barang masuk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
