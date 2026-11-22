@extends('layouts.app')

@section('content')
<div class="w-full space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold text-indigo-600 dark:text-indigo-400">Member & Poin</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">Tukar Poin Member</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kurangi poin member untuk hadiah, voucher, atau potongan manual.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('members.index') }}" class="inline-flex items-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 dark:hover:bg-gray-700">
                Daftar Member
            </a>
            <a href="{{ route('member.poin.riwayat', $member->id) }}" class="inline-flex items-center rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 dark:bg-indigo-600 dark:hover:bg-indigo-700">
                Riwayat Poin
            </a>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-[360px_1fr]">
        <section class="rounded-lg border border-gray-100 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Member</p>
            <h2 class="mt-1 text-xl font-bold text-gray-900 dark:text-white">{{ $member->nama }}</h2>
            <div class="mt-4 space-y-2 text-sm text-gray-600 dark:text-gray-300">
                <div class="flex justify-between gap-4">
                    <span>Telepon</span>
                    <span class="font-semibold text-gray-900 dark:text-white">{{ $member->telepon ?? '-' }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span>Alamat</span>
                    <span class="text-right font-semibold text-gray-900 dark:text-white">{{ $member->alamat ?? '-' }}</span>
                </div>
            </div>

            <div class="mt-6 rounded-lg bg-indigo-50 p-5 dark:bg-indigo-900/25">
                <p class="text-sm font-semibold text-indigo-700 dark:text-indigo-300">Poin Tersedia</p>
                <p class="mt-2 text-4xl font-extrabold text-indigo-900 dark:text-white">{{ number_format($totalPoin, 0, ',', '.') }}</p>
            </div>
        </section>

        <section class="rounded-lg border border-gray-100 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <form action="{{ route('member.tukar.proses', $member->id) }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="poin" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Jumlah Poin yang Ditukar</label>
                    <input
                        type="number"
                        name="poin"
                        id="poin"
                        min="1"
                        max="{{ $totalPoin }}"
                        value="{{ old('poin') }}"
                        class="mt-2 block w-full rounded-lg border-gray-300 bg-white px-4 py-3 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 disabled:cursor-not-allowed disabled:bg-gray-100 dark:border-gray-600 dark:bg-gray-900 dark:text-white dark:disabled:bg-gray-700"
                        placeholder="Contoh: 25"
                        required
                        @disabled($totalPoin < 1)
                    >
                    <x-input-error :messages="$errors->get('poin')" class="mt-2" />
                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Maksimal penukaran: {{ number_format($totalPoin, 0, ',', '.') }} poin.</p>
                    <div class="mt-3">
                        <label for="nilai-penukaran" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Nilai rupiah penukaran otomatis</label>
                        <div class="relative mt-1"><span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-sm font-semibold text-gray-500 dark:text-gray-400">Rp</span><input type="text" id="nilai-penukaran" value="0" readonly class="block w-full rounded-lg border-gray-300 bg-gray-100 py-3 pl-12 pr-4 font-bold text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"></div>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Mengikuti pengaturan: Rp{{ number_format($nominalPengaliPoin, 0, ',', '.') }} belanja = {{ number_format($jumlahPoinPerNominal, 0, ',', '.') }} poin.</p>
                    </div>
                    <div class="mt-3 rounded-lg border border-indigo-100 bg-indigo-50 px-4 py-3 text-sm text-indigo-800 dark:border-indigo-800 dark:bg-indigo-900/20 dark:text-indigo-200">
                        <span class="font-semibold">Sisa poin setelah ditukar:</span>
                        <strong id="sisa-poin-preview">{{ number_format($totalPoin, 0, ',', '.') }} poin</strong>
                        <span class="mt-1 block text-xs">Sisa poin akan tetap masuk ke saldo member dan bisa digunakan pada penukaran berikutnya.</span>
                    </div>
                </div>

                <div>
                    <label for="keterangan" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Keterangan / Hadiah</label>
                    <input
                        type="text"
                        name="keterangan"
                        id="keterangan"
                        value="{{ old('keterangan') }}"
                        class="mt-2 block w-full rounded-lg border-gray-300 bg-white px-4 py-3 text-gray-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
                        placeholder="Contoh: Potongan belanja atau hadiah yang diberikan"
                    >
                    <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
                </div>

                <button type="submit"
                        class="inline-flex w-full items-center justify-center rounded-lg bg-indigo-600 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:bg-gray-400"
                        @disabled($totalPoin < 1)>
                    Tukarkan Poin
                </button>

                @if($totalPoin < 1)
                    <p class="rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-700 dark:bg-amber-900/25 dark:text-amber-300">
                        Member ini belum punya poin yang bisa ditukar.
                    </p>
                @endif
            </form>
        </section>
    </div>

    <section class="rounded-lg border border-gray-100 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="border-b border-gray-100 px-5 py-4 dark:border-gray-700">
            <h2 class="text-base font-semibold text-gray-900 dark:text-white">Riwayat Terbaru</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">Lima aktivitas poin terakhir untuk member ini.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:bg-gray-900/40 dark:text-gray-400">
                    <tr>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Tipe</th>
                        <th class="px-5 py-3 text-right">Poin</th>
                        <th class="px-5 py-3 text-right">Nilai Rupiah</th>
                        <th class="px-5 py-3">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($riwayatTerbaru as $item)
                        <tr class="text-gray-700 dark:text-gray-200">
                            <td class="whitespace-nowrap px-5 py-4">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $item->tipe === 'tambah' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300' : 'bg-red-50 text-red-700 dark:bg-red-900/30 dark:text-red-300' }}">
                                    {{ $item->tipe === 'tambah' ? 'Tambah' : 'Tukar' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right font-semibold">{{ number_format($item->poin, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right font-semibold">{{ $item->nilai_rupiah !== null ? 'Rp'.number_format($item->nilai_rupiah, 0, ',', '.') : '-' }}</td>
                            <td class="px-5 py-4">{{ $item->keterangan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-gray-500 dark:text-gray-400">Belum ada riwayat poin.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
<script>
    (() => {
        const input = document.getElementById('poin');
        const preview = document.getElementById('sisa-poin-preview');
        const nilaiPenukaran = document.getElementById('nilai-penukaran');
        const tersedia = {{ (int) $totalPoin }};
        const nilaiPerPoin = @json($nilaiPerPoin);
        if (!input || !preview || !nilaiPenukaran) return;

        const updateSisaPoin = () => {
            const ditukar = Math.max(0, Number.parseInt(input.value, 10) || 0);
            const sisa = Math.max(0, tersedia - Math.min(ditukar, tersedia));
            preview.textContent = new Intl.NumberFormat('id-ID').format(sisa) + ' poin';
            nilaiPenukaran.value = new Intl.NumberFormat('id-ID').format(Math.round(ditukar * nilaiPerPoin));
        };

        input.addEventListener('input', updateSisaPoin);
        updateSisaPoin();
    })();
</script>
@endsection
