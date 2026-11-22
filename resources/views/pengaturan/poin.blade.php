@extends('layouts.app')

@section('content')
@php
    $nominalAwal = (int) old('nominal', $setting->nominal ?? 10000);
    $poinAwal = (int) old('point', $setting->point ?? 1);
@endphp

<div class="w-full space-y-6" x-data="{
    nominal: {{ $nominalAwal }}, poin: {{ $poinAwal }}, contohBelanja: 100000,
    rupiah(angka) { return new Intl.NumberFormat('id-ID').format(Number(angka) || 0) },
    poinDidapat() {
        if (Number(this.nominal) < 1 || Number(this.poin) < 1) return 0
        return Math.floor(this.contohBelanja / Number(this.nominal)) * Number(this.poin)
    }
}">
    <header class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-950 via-indigo-950 to-violet-800 px-6 py-7 text-white shadow-lg sm:px-8">
        <div class="absolute -right-12 -top-20 h-56 w-56 rounded-full bg-white/10"></div>
        <div class="absolute bottom-0 right-40 h-28 w-28 translate-y-1/2 rounded-full border border-white/10"></div>
        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-indigo-100 ring-1 ring-white/10">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span> Program loyalitas aktif
                </span>
                <h1 class="mt-4 text-2xl font-bold sm:text-3xl">Poin yang bikin pelanggan kembali</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-indigo-100">Atur hadiah setiap transaksi sekaligus pantau saldo seluruh member dalam satu halaman.</p>
            </div>
            <div class="grid grid-cols-3 gap-2 sm:gap-3">
                <div class="min-w-24 rounded-xl bg-white/10 p-3 ring-1 ring-white/10 backdrop-blur-sm">
                    <p class="text-[10px] font-medium uppercase tracking-wider text-indigo-200">Member</p>
                    <p class="mt-1 text-xl font-bold">{{ number_format($ringkasanPoin['total_member'], 0, ',', '.') }}</p>
                </div>
                <div class="min-w-24 rounded-xl bg-white/10 p-3 ring-1 ring-white/10 backdrop-blur-sm">
                    <p class="text-[10px] font-medium uppercase tracking-wider text-indigo-200">Punya poin</p>
                    <p class="mt-1 text-xl font-bold">{{ number_format($ringkasanPoin['member_aktif'], 0, ',', '.') }}</p>
                </div>
                <div class="min-w-24 rounded-xl bg-white/10 p-3 ring-1 ring-white/10 backdrop-blur-sm">
                    <p class="text-[10px] font-medium uppercase tracking-wider text-indigo-200">Poin beredar</p>
                    <p class="mt-1 text-xl font-bold">{{ number_format($ringkasanPoin['total_poin'], 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </header>

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1.35fr)_minmax(320px,0.65fr)]">
        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="border-b border-gray-100 px-6 py-5 dark:border-gray-700">
                <div class="flex items-start gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .34 1.88l.06.06-2.83 2.83-.06-.06a1.7 1.7 0 0 0-1.88-.34 1.7 1.7 0 0 0-1.03 1.56V21h-4v-.08A1.7 1.7 0 0 0 8.94 19.4a1.7 1.7 0 0 0-1.88.34l-.06.06-2.83-2.83.06-.06A1.7 1.7 0 0 0 4.57 15 1.7 1.7 0 0 0 3 14H3v-4h.08A1.7 1.7 0 0 0 4.6 8.94a1.7 1.7 0 0 0-.34-1.88L4.2 7l2.83-2.83.06.06A1.7 1.7 0 0 0 9 4.57 1.7 1.7 0 0 0 10 3V3h4v.08a1.7 1.7 0 0 0 1.06 1.52 1.7 1.7 0 0 0 1.88-.34L17 4.2 19.83 7l-.06.06A1.7 1.7 0 0 0 19.43 9 1.7 1.7 0 0 0 21 10h.08v4H21a1.7 1.7 0 0 0-1.6 1Z"/></svg>
                    </span>
                    <div>
                        <h2 class="font-semibold text-gray-900 dark:text-white">Aturan Perolehan Poin</h2>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Aturan baru berlaku pada transaksi berikutnya dan tidak mengubah saldo poin yang sudah ada.</p>
                    </div>
                </div>
            </div>

            <form action="{{ route('pengaturan.poin.update') }}" method="POST" class="space-y-6 p-6">
                @csrf
                <div>
                    <label for="nominal" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nominal belanja</label>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Kelipatan belanja yang menjadi dasar perhitungan poin.</p>
                    <div class="relative mt-2">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-sm font-semibold text-gray-500 dark:text-gray-400">Rp</span>
                        <input type="number" name="nominal" id="nominal" x-model.number="nominal" min="1" step="1" inputmode="numeric" class="block w-full rounded-lg border-gray-300 bg-white py-3 pl-12 pr-4 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white" required>
                    </div>
                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400" x-show="nominal > 0">Terbaca: Rp <span x-text="rupiah(nominal)"></span></p>
                    <x-input-error :messages="$errors->get('nominal')" class="mt-2" />
                </div>

                <div>
                    <label for="point" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Poin yang didapat</label>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Jumlah poin untuk setiap satu kelipatan nominal di atas.</p>
                    <div class="relative mt-2">
                        <input type="number" name="point" id="point" x-model.number="poin" min="1" step="1" inputmode="numeric" class="block w-full rounded-lg border-gray-300 bg-white px-4 py-3 pr-16 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white" required>
                        <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4 text-sm font-medium text-gray-500 dark:text-gray-400">poin</span>
                    </div>
                    <x-input-error :messages="$errors->get('point')" class="mt-2" />
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:items-center sm:justify-between dark:border-gray-700">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Pastikan aturan sudah sesuai sebelum disimpan.</p>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </section>

        <aside class="space-y-4">
            <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-700 p-6 text-white shadow-lg shadow-indigo-200/50 dark:shadow-none">
                <div class="absolute -right-8 -top-8 h-28 w-28 rounded-full bg-white/10"></div>
                <p class="text-sm font-medium text-indigo-100">Pratinjau aturan</p>
                <p class="mt-3 text-lg font-semibold leading-relaxed">Setiap <span class="whitespace-nowrap">Rp <span x-text="rupiah(nominal)"></span></span> belanja mendapat <span class="whitespace-nowrap"><span x-text="rupiah(poin)"></span> poin</span></p>
                <div class="my-5 border-t border-white/20"></div>
                <label for="contoh_belanja" class="text-xs font-medium uppercase tracking-wide text-indigo-100">Simulasi nilai transaksi</label>
                <div class="relative mt-2">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm text-indigo-100">Rp</span>
                    <input id="contoh_belanja" type="number" min="0" step="1000" x-model.number="contohBelanja" class="w-full rounded-lg border-white/20 bg-white/10 py-2.5 pl-10 pr-3 text-white placeholder-indigo-200 focus:border-white focus:ring-white">
                </div>
                <div class="mt-4 rounded-xl bg-white/10 p-4 ring-1 ring-white/10">
                    <p class="text-xs text-indigo-100">Poin yang diperoleh</p>
                    <p class="mt-1 text-3xl font-bold"><span x-text="rupiah(poinDidapat())"></span> <span class="text-base font-medium text-indigo-100">poin</span></p>
                </div>
            </section>

            <section class="rounded-xl border border-amber-200 bg-amber-50 p-5 dark:border-amber-800/60 dark:bg-amber-900/20">
                <div class="flex gap-3">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-600 dark:text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                    <div>
                        <h3 class="text-sm font-semibold text-amber-900 dark:text-amber-200">Cara perhitungan</h3>
                        <p class="mt-1 text-xs leading-5 text-amber-800 dark:text-amber-300">Poin dihitung dari kelipatan penuh. Sisa nominal yang belum mencapai satu kelipatan tidak menghasilkan poin.</p>
                    </div>
                </div>
            </section>
        </aside>
    </div>

    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="flex flex-col gap-4 border-b border-gray-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between dark:border-gray-700">
            <div>
                <h2 class="font-semibold text-gray-900 dark:text-white">Saldo Poin Member</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Pilih member untuk melihat riwayat atau menukarkan poinnya.</p>
            </div>
            <div class="flex flex-col gap-2 sm:flex-row">
                <form action="{{ route('pengaturan.poin.index') }}" method="GET" class="flex gap-2">
                    <label for="cari_member" class="sr-only">Cari member</label>
                    <input id="cari_member" name="cari" type="search" value="{{ $pencarian }}" placeholder="Cari nama / telepon" class="w-full rounded-lg border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500 sm:w-56 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                    <button type="submit" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600">Cari</button>
                </form>
                <a href="{{ route('members.create') }}" class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">+ Tambah Member</a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:bg-gray-900/40 dark:text-gray-400">
                    <tr>
                        <th class="px-6 py-3">Nama Member</th>
                        <th class="px-6 py-3">Telepon</th>
                        <th class="px-6 py-3 text-center">Saldo Poin</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($members as $member)
                        <tr class="text-gray-700 hover:bg-gray-50/70 dark:text-gray-200 dark:hover:bg-gray-700/30">
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 text-sm font-bold text-white shadow-sm">{{ mb_strtoupper(mb_substr($member->nama, 0, 1)) }}</span>
                                    <div>
                                        <p class="font-semibold text-gray-900 dark:text-white">{{ $member->nama }}</p>
                                        <p class="text-xs text-gray-400">Member #{{ str_pad($member->id, 4, '0', STR_PAD_LEFT) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">{{ $member->telepon ?: '-' }}</td>
                            <td class="px-6 py-4 text-center">
                                @php($saldoPoin = (int) ($member->point->total_point ?? 0))
                                <div class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-3 py-1.5 text-amber-700 ring-1 ring-amber-100 dark:bg-amber-900/20 dark:text-amber-300 dark:ring-amber-800/50">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm1 15h-2v-1.1a4.8 4.8 0 0 1-2.2-.9l.8-1.6c.8.5 1.6.8 2.4.8.7 0 1.1-.2 1.1-.6 0-.4-.4-.6-1.5-.9-1.6-.4-2.6-1-2.6-2.5 0-1.3.8-2.2 2-2.5V6.6h2v1a5 5 0 0 1 1.8.7l-.7 1.6a4 4 0 0 0-2-.6c-.7 0-1 .2-1 .6 0 .4.4.5 1.6.9 1.6.4 2.5 1 2.5 2.5 0 1.3-.8 2.2-2.2 2.5V17Z"/></svg>
                                    <span class="font-bold">{{ number_format($saldoPoin, 0, ',', '.') }}</span>
                                    <span class="text-xs font-medium">poin</span>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <a href="{{ route('member.poin.riwayat', $member->id) }}" class="font-semibold text-indigo-600 hover:text-indigo-800 dark:text-indigo-400">Riwayat</a>
                                <a href="{{ route('kasir.transaksi.barang', ['member_id' => $member->id]) }}" class="ml-4 inline-flex rounded-lg bg-indigo-600 px-3 py-2 font-semibold text-white hover:bg-indigo-700">Tukar saat order</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-gray-500 dark:text-gray-400">
                                {{ $pencarian !== '' ? 'Member yang dicari tidak ditemukan.' : 'Belum ada data member.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($members->hasPages())
            <div class="border-t border-gray-100 px-6 py-4 dark:border-gray-700">{{ $members->links() }}</div>
        @endif
    </section>
</div>
@endsection
