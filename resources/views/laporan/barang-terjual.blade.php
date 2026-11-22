@extends('layouts.app')

@section('content')
<div class="w-full space-y-6">
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-700 via-violet-700 to-purple-800 px-6 py-7 text-white shadow-lg sm:px-8">
        <div class="absolute -right-16 -top-20 h-56 w-56 rounded-full bg-white/10"></div><div class="absolute -bottom-20 right-32 h-44 w-44 rounded-full border border-white/10"></div>
        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between"><div><span class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-indigo-100">Performa Produk</span><h1 class="mt-3 text-2xl font-bold sm:text-3xl">Laporan Barang Terjual</h1><p class="mt-2 max-w-2xl text-sm leading-6 text-indigo-100/80">Temukan produk terlaris, volume penjualan, dan kontribusi omzet pada setiap periode.</p></div><a href="{{ route('barang.index') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-indigo-700 shadow-md transition hover:-translate-y-0.5 hover:bg-indigo-50"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m21 8-9 5-9-5M3 8l9-5 9 5v8l-9 5-9-5ZM12 13v8"/></svg> Lihat Stok Barang</a></div>
    </section>

    <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach([
            ['label' => 'Jenis Terjual', 'value' => number_format($ringkasan['jenis_terjual'], 0, ',', '.'), 'note' => 'produk berbeda', 'class' => 'bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300'],
            ['label' => 'Total Unit', 'value' => number_format($ringkasan['total_jumlah'], 0, ',', '.'), 'note' => 'barang terjual', 'class' => 'bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-300'],
            ['label' => 'Total Omzet', 'value' => 'Rp'.number_format($ringkasan['total_omzet'], 0, ',', '.'), 'note' => 'dari produk', 'class' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-300'],
            ['label' => 'Produk Terlaris', 'value' => $ringkasan['produk_terlaris'], 'note' => 'peringkat pertama', 'class' => 'bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-300'],
        ] as $item)
            <article class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5 dark:border-gray-700 dark:bg-gray-800"><div class="flex items-start justify-between gap-3"><div class="min-w-0"><p class="text-xs font-medium text-gray-500 sm:text-sm dark:text-gray-400">{{ $item['label'] }}</p><p class="mt-2 truncate text-xl font-bold text-gray-900 sm:text-2xl dark:text-white" title="{{ $item['value'] }}">{{ $item['value'] }}</p><p class="mt-1 hidden text-xs text-gray-400 sm:block">{{ $item['note'] }}</p></div><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $item['class'] }}"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19V9M10 19V5M16 19v-7M22 19V2"/></svg></span></div></article>
        @endforeach
    </section>

    <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="mb-4"><h2 class="font-bold text-gray-900 dark:text-white">Filter Performa Produk</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Gunakan periode atau cari produk tertentu.</p></div>
        <form action="{{ route('laporan.barang') }}" method="GET" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-3"><label for="start_date" class="block text-xs font-semibold text-gray-600 dark:text-gray-300">Tanggal awal</label><input type="text" name="start_date" id="start_date" value="{{ request('start_date') }}" placeholder="Pilih tanggal" class="mt-2 w-full rounded-lg border-gray-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div>
            <div class="lg:col-span-3"><label for="end_date" class="block text-xs font-semibold text-gray-600 dark:text-gray-300">Tanggal akhir</label><input type="text" name="end_date" id="end_date" value="{{ request('end_date') }}" placeholder="Pilih tanggal" class="mt-2 w-full rounded-lg border-gray-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div>
            <div class="lg:col-span-4"><label for="cari" class="block text-xs font-semibold text-gray-600 dark:text-gray-300">Nama barang</label><input type="search" name="cari" id="cari" value="{{ request('cari') }}" placeholder="Cari nama produk..." class="mt-2 w-full rounded-lg border-gray-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div>
            <div class="flex items-end gap-2 lg:col-span-2"><button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">Terapkan</button>@if(request()->hasAny(['start_date', 'end_date', 'cari']))<a href="{{ route('laporan.barang') }}" class="inline-flex rounded-lg border border-gray-200 px-3 py-2.5 text-sm font-semibold text-gray-500 hover:bg-gray-50 dark:border-gray-600 dark:hover:bg-gray-700">Reset</a>@endif</div>
        </form>
    </section>

    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="border-b border-gray-100 px-6 py-5 dark:border-gray-700"><h2 class="font-bold text-gray-900 dark:text-white">Peringkat Penjualan Produk</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Diurutkan berdasarkan jumlah unit terjual terbanyak.</p></div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:bg-gray-900/40 dark:text-gray-400"><tr><th class="w-20 px-6 py-3.5 text-center">Peringkat</th><th class="px-6 py-3.5">Nama Barang</th><th class="px-6 py-3.5">Performa Unit</th><th class="px-6 py-3.5 text-right">Jumlah Terjual</th><th class="px-6 py-3.5 text-right">Total Omzet</th><th class="px-6 py-3.5 text-right">Rata-rata / Unit</th></tr></thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($data as $item)
                        @php
                            $peringkat = ($data->firstItem() ?? 1) + $loop->index;
                            $persentase = $ringkasan['jumlah_tertinggi'] > 0 ? min(100, round(($item->total_jumlah / $ringkasan['jumlah_tertinggi']) * 100)) : 0;
                            $rataRata = $item->total_jumlah > 0 ? $item->total_omzet / $item->total_jumlah : 0;
                        @endphp
                        <tr class="text-gray-600 transition hover:bg-indigo-50/30 dark:text-gray-300 dark:hover:bg-gray-700/30">
                            <td class="px-6 py-4 text-center"><span class="inline-flex h-8 w-8 items-center justify-center rounded-full text-xs font-bold {{ $peringkat === 1 ? 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' }}">#{{ $peringkat }}</span></td>
                            <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 text-white"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m21 8-9 5-9-5M3 8l9-5 9 5v8l-9 5-9-5ZM12 13v8"/></svg></span><p class="font-semibold text-gray-900 dark:text-white">{{ $item->nama_barang }}</p></div></td>
                            <td class="min-w-48 px-6 py-4"><div class="h-2 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-700"><div class="h-full rounded-full bg-gradient-to-r from-indigo-500 to-violet-500" style="width: {{ $persentase }}%"></div></div><p class="mt-1.5 text-xs text-gray-400">{{ $persentase }}% dari produk teratas</p></td>
                            <td class="whitespace-nowrap px-6 py-4 text-right font-bold text-gray-900 dark:text-white">{{ number_format($item->total_jumlah, 0, ',', '.') }} unit</td>
                            <td class="whitespace-nowrap px-6 py-4 text-right font-bold text-emerald-600 dark:text-emerald-400">Rp{{ number_format($item->total_omzet, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">Rp{{ number_format($rataRata, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-14 text-center"><svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="m21 8-9 5-9-5M3 8l9-5 9 5v8l-9 5-9-5Z"/></svg><p class="mt-4 font-semibold text-gray-700 dark:text-gray-200">Tidak ada barang terjual</p><p class="mt-1 text-sm text-gray-400">Coba gunakan periode atau pencarian yang berbeda.</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($data->hasPages())<div class="border-t border-gray-100 px-6 py-4 dark:border-gray-700">{{ $data->links() }}</div>@endif
    </section>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>flatpickr('#start_date', { dateFormat: 'd/m/Y', allowInput: true }); flatpickr('#end_date', { dateFormat: 'd/m/Y', allowInput: true });</script>
@endsection
