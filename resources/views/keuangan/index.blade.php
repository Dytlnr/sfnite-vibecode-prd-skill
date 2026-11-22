@extends('layouts.app')

@section('content')
<div class="w-full space-y-6">
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-800 via-teal-800 to-slate-900 px-6 py-7 text-white shadow-lg sm:px-8">
        <div class="absolute -right-16 -top-20 h-56 w-56 rounded-full bg-white/10"></div><div class="absolute -bottom-20 right-32 h-44 w-44 rounded-full border border-white/10"></div>
        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between"><div><span class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-emerald-100">Arus Kas Bisnis</span><h1 class="mt-3 text-2xl font-bold sm:text-3xl">Laporan Keuangan</h1><p class="mt-2 max-w-2xl text-sm leading-6 text-emerald-100/80">Pantau pemasukan, pengeluaran, dan saldo operasional bisnis dalam satu tampilan.</p></div><div class="flex flex-col gap-3 sm:items-end"><div class="rounded-xl bg-white/10 px-5 py-3 backdrop-blur-sm"><p class="text-xs text-emerald-100">Rasio Pengeluaran</p><p class="mt-1 text-2xl font-bold">{{ $rasioPengeluaran }}%</p><div class="mt-2 h-1.5 w-36 overflow-hidden rounded-full bg-white/20"><div class="h-full rounded-full bg-emerald-300" style="width: {{ $rasioPengeluaran }}%"></div></div></div></div></div>
    </section>

    <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach([
            ['label' => 'Total Pemasukan', 'value' => 'Rp'.number_format($totalMasuk, 0, ',', '.'), 'note' => 'arus dana masuk', 'class' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-300'],
            ['label' => 'Total Pengeluaran', 'value' => 'Rp'.number_format($totalKeluar, 0, ',', '.'), 'note' => 'arus dana keluar', 'class' => 'bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-300'],
            ['label' => 'Saldo Saat Ini', 'value' => 'Rp'.number_format($saldo, 0, ',', '.'), 'note' => $saldo >= 0 ? 'saldo positif' : 'saldo negatif', 'class' => $saldo >= 0 ? 'bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-300' : 'bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-300'],
            ['label' => 'Total Transaksi', 'value' => number_format($jumlahTransaksi, 0, ',', '.'), 'note' => 'catatan keuangan', 'class' => 'bg-violet-50 text-violet-600 dark:bg-violet-900/30 dark:text-violet-300'],
        ] as $item)
            <article class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5 dark:border-gray-700 dark:bg-gray-800"><div class="flex items-start justify-between gap-3"><div class="min-w-0"><p class="text-xs font-medium text-gray-500 sm:text-sm dark:text-gray-400">{{ $item['label'] }}</p><p class="mt-2 truncate text-xl font-bold text-gray-900 sm:text-2xl dark:text-white" title="{{ $item['value'] }}">{{ $item['value'] }}</p><p class="mt-1 hidden text-xs text-gray-400 sm:block">{{ $item['note'] }}</p></div><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $item['class'] }}"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18v12H3zM3 10h18M7 15h3"/></svg></span></div></article>
        @endforeach
    </section>

    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="flex flex-col gap-4 border-b border-gray-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6 dark:border-gray-700">
            <div><h2 class="text-lg font-bold text-gray-900 dark:text-white">Riwayat Arus Kas</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Catatan pemasukan dan pengeluaran berdasarkan transaksi.</p></div>
            <form action="{{ route('keuangan.index') }}" method="GET" class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                <div class="relative flex-1 sm:w-64"><svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg><input type="search" name="cari" value="{{ $pencarian }}" placeholder="Cari keterangan atau catatan..." class="w-full rounded-lg border-gray-300 py-2.5 pl-10 pr-3 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div>
                <select name="jenis" class="rounded-lg border-gray-300 px-3 py-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"><option value="">Semua jenis</option><option value="masuk" @selected($jenis === 'masuk')>Pemasukan</option><option value="keluar" @selected($jenis === 'keluar')>Pengeluaran</option></select>
                <button type="submit" class="rounded-lg bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 dark:bg-emerald-700">Filter</button>
                <button type="submit" formaction="{{ route('keuangan.export.excel') }}" formtarget="_blank" class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6M8 13h8M8 17h5"/></svg>Export Excel</button>
                @if($pencarian !== '' || $jenis)<a href="{{ route('keuangan.index') }}" class="inline-flex items-center justify-center rounded-lg border border-gray-200 px-3 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">Reset</a>@endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:bg-gray-900/40 dark:text-gray-400"><tr><th class="px-6 py-3.5">Tanggal</th><th class="px-6 py-3.5">Keterangan</th><th class="px-6 py-3.5">Bukti</th><th class="px-6 py-3.5">Sumber</th><th class="px-6 py-3.5 text-center">Jenis</th><th class="px-6 py-3.5 text-right">Jumlah</th></tr></thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($keuangans as $item)
                        @php $isMasuk = $item->jenis === 'masuk'; @endphp
                        <tr class="text-gray-600 transition hover:bg-emerald-50/30 dark:text-gray-300 dark:hover:bg-gray-700/30">
                            <td class="whitespace-nowrap px-6 py-4">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                            <td class="px-6 py-4"><p class="font-semibold text-gray-900 dark:text-white">{{ $item->keterangan }}</p>@if($item->catatan)<p class="mt-1 whitespace-pre-line text-xs text-gray-500 dark:text-gray-400">{{ $item->catatan }}</p>@endif @if($item->sumber_id)<p class="mt-0.5 text-xs text-gray-400">Referensi #{{ $item->sumber_id }}</p>@endif</td>
                            <td class="px-6 py-4">@if($item->bukti_path)<a href="{{ route('keuangan.bukti', $item) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-lg bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700 transition hover:bg-rose-100 dark:bg-rose-900/25 dark:text-rose-300 dark:hover:bg-rose-900/40"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6M8 13h8M8 17h5"/></svg>Lihat bukti</a>@else<span class="text-xs text-gray-400">—</span>@endif</td>
                            <td class="px-6 py-4 capitalize">{{ $item->sumber ? str_replace('_', ' ', $item->sumber) : 'Manual' }}</td>
                            <td class="px-6 py-4 text-center"><span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-bold {{ $isMasuk ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/25 dark:text-emerald-300' : 'bg-red-50 text-red-700 dark:bg-red-900/25 dark:text-red-300' }}"><span>{{ $isMasuk ? '↗' : '↘' }}</span>{{ $isMasuk ? 'Masuk' : 'Keluar' }}</span></td>
                            <td class="whitespace-nowrap px-6 py-4 text-right text-base font-bold {{ $isMasuk ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400' }}">{{ $isMasuk ? '+' : '-' }} Rp{{ number_format($item->jumlah, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-14 text-center"><svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 6h18v12H3zM3 10h18M7 15h3"/></svg><p class="mt-4 font-semibold text-gray-700 dark:text-gray-200">Belum ada catatan keuangan</p><p class="mt-1 text-sm text-gray-400">Transaksi keuangan akan muncul di bagian ini.</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($keuangans->hasPages())<div class="border-t border-gray-100 px-6 py-4 dark:border-gray-700">{{ $keuangans->links() }}</div>@endif
    </section>
</div>
@endsection
