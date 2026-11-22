@extends('layouts.app')

@section('content')
<div class="w-full space-y-6">
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-cyan-700 via-blue-700 to-indigo-800 px-6 py-7 text-white shadow-lg sm:px-8">
        <div class="absolute -right-16 -top-20 h-56 w-56 rounded-full bg-white/10"></div><div class="absolute -bottom-20 right-32 h-44 w-44 rounded-full border border-white/10"></div>
        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between"><div><span class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-cyan-100">Customer Insight</span><h1 class="mt-3 text-2xl font-bold sm:text-3xl">Laporan Pelanggan</h1><p class="mt-2 max-w-2xl text-sm leading-6 text-cyan-100/80">Kenali pelanggan paling aktif, kontribusi omzet, serta perkembangan member dan poin loyalitas.</p></div><a href="{{ route('members.index') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-blue-700 shadow-md transition hover:-translate-y-0.5 hover:bg-cyan-50"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM19 8v6M22 11h-6"/></svg> Kelola Member</a></div>
    </section>

    <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach([
            ['label' => 'Total Pelanggan', 'value' => number_format($ringkasan['total_pelanggan'], 0, ',', '.'), 'note' => 'per hasil filter', 'class' => 'bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-300'],
            ['label' => 'Pelanggan Member', 'value' => number_format($ringkasan['total_member'], 0, ',', '.'), 'note' => 'terdaftar member', 'class' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-300'],
            ['label' => 'Total Order', 'value' => number_format($ringkasan['total_order'], 0, ',', '.'), 'note' => 'transaksi pelanggan', 'class' => 'bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300'],
            ['label' => 'Total Omzet', 'value' => 'Rp'.number_format($ringkasan['total_omzet'], 0, ',', '.'), 'note' => 'kontribusi pelanggan', 'class' => 'bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-300'],
        ] as $item)
            <article class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5 dark:border-gray-700 dark:bg-gray-800"><div class="flex items-start justify-between gap-3"><div class="min-w-0"><p class="text-xs font-medium text-gray-500 sm:text-sm dark:text-gray-400">{{ $item['label'] }}</p><p class="mt-2 truncate text-xl font-bold text-gray-900 sm:text-2xl dark:text-white" title="{{ $item['value'] }}">{{ $item['value'] }}</p><p class="mt-1 hidden text-xs text-gray-400 sm:block">{{ $item['note'] }}</p></div><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $item['class'] }}"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM22 21v-2a4 4 0 0 0-3-3.87"/></svg></span></div></article>
        @endforeach
    </section>

    <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="mb-4"><h2 class="font-bold text-gray-900 dark:text-white">Filter Pelanggan</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Analisis pelanggan berdasarkan periode atau nama tertentu.</p></div>
        <form action="{{ route('laporan.pelanggan') }}" method="GET" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-3"><label for="start_date" class="block text-xs font-semibold text-gray-600 dark:text-gray-300">Tanggal awal</label><input type="text" name="start_date" id="start_date" value="{{ request('start_date') }}" placeholder="Pilih tanggal" class="mt-2 w-full rounded-lg border-gray-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div>
            <div class="lg:col-span-3"><label for="end_date" class="block text-xs font-semibold text-gray-600 dark:text-gray-300">Tanggal akhir</label><input type="text" name="end_date" id="end_date" value="{{ request('end_date') }}" placeholder="Pilih tanggal" class="mt-2 w-full rounded-lg border-gray-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div>
            <div class="lg:col-span-4"><label for="cari" class="block text-xs font-semibold text-gray-600 dark:text-gray-300">Nama pelanggan</label><input type="search" name="cari" id="cari" value="{{ request('cari') }}" placeholder="Cari nama pelanggan..." class="mt-2 w-full rounded-lg border-gray-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div>
            <div class="flex items-end gap-2 lg:col-span-2"><button type="submit" class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-blue-700">Terapkan</button>@if(request()->hasAny(['start_date', 'end_date', 'cari']))<a href="{{ route('laporan.pelanggan') }}" class="inline-flex rounded-lg border border-gray-200 px-3 py-2.5 text-sm font-semibold text-gray-500 hover:bg-gray-50 dark:border-gray-600 dark:hover:bg-gray-700">Reset</a>@endif</div>
        </form>
    </section>

    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="flex items-center justify-between border-b border-gray-100 px-6 py-5 dark:border-gray-700"><div><h2 class="font-bold text-gray-900 dark:text-white">Peringkat Pelanggan</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Diurutkan berdasarkan kontribusi omzet tertinggi.</p></div><div class="hidden text-right sm:block"><p class="text-xs text-gray-400">Pelanggan terbaik</p><p class="mt-1 text-sm font-bold text-blue-600 dark:text-blue-400">{{ $ringkasan['pelanggan_terbaik'] }}</p></div></div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:bg-gray-900/40 dark:text-gray-400"><tr><th class="w-20 px-6 py-3.5 text-center">Peringkat</th><th class="px-6 py-3.5">Pelanggan</th><th class="px-6 py-3.5 text-center">Status</th><th class="px-6 py-3.5 text-center">Order</th><th class="px-6 py-3.5 text-center">Barang</th><th class="px-6 py-3.5">Kontribusi Omzet</th><th class="px-6 py-3.5 text-right">Poin</th></tr></thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($data as $item)
                        @php
                            $peringkat = ($data->firstItem() ?? 1) + $loop->index;
                            $persentase = $ringkasan['omzet_tertinggi'] > 0 ? min(100, round(($item->total_omzet / $ringkasan['omzet_tertinggi']) * 100)) : 0;
                        @endphp
                        <tr class="text-gray-600 transition hover:bg-blue-50/30 dark:text-gray-300 dark:hover:bg-gray-700/30">
                            <td class="px-6 py-4 text-center"><span class="inline-flex h-8 w-8 items-center justify-center rounded-full text-xs font-bold {{ $peringkat === 1 ? 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' }}">#{{ $peringkat }}</span></td>
                            <td class="px-6 py-4"><div class="flex items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-500 to-blue-600 font-bold uppercase text-white">{{ mb_substr($item->nama_pelanggan, 0, 1) }}</span><p class="font-semibold text-gray-900 dark:text-white">{{ $item->nama_pelanggan }}</p></div></td>
                            <td class="px-6 py-4 text-center">@if($item->member_id)<span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700 dark:bg-emerald-900/25 dark:text-emerald-300">Member</span>@else<span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-500 dark:bg-gray-700 dark:text-gray-300">Non-member</span>@endif</td>
                            <td class="px-6 py-4 text-center font-bold text-gray-900 dark:text-white">{{ number_format($item->total_order, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-center">{{ number_format($item->total_barang, 0, ',', '.') }}</td>
                            <td class="min-w-56 px-6 py-4"><div class="flex items-center justify-between gap-3"><span class="font-bold text-blue-600 dark:text-blue-400">Rp{{ number_format($item->total_omzet, 0, ',', '.') }}</span><span class="text-xs text-gray-400">{{ $persentase }}%</span></div><div class="mt-2 h-1.5 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-700"><div class="h-full rounded-full bg-gradient-to-r from-cyan-500 to-blue-600" style="width: {{ $persentase }}%"></div></div></td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">@if($item->member_id)<span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-1 font-bold text-amber-700 dark:bg-amber-900/25 dark:text-amber-300">★ {{ number_format($item->total_point, 0, ',', '.') }}</span>@else<span class="text-gray-400">-</span>@endif</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-14 text-center"><svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8"/></svg><p class="mt-4 font-semibold text-gray-700 dark:text-gray-200">Tidak ada data pelanggan</p><p class="mt-1 text-sm text-gray-400">Coba gunakan periode atau pencarian yang berbeda.</p></td></tr>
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
