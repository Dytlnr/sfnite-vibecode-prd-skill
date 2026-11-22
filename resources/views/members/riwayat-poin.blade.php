@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-4 text-gray-700 dark:text-white">📜 Riwayat Poin - {{ $member->nama }}</h2>

<div class="mb-4 rounded-xl border border-indigo-100 bg-indigo-50 p-5 dark:border-indigo-800 dark:bg-indigo-900/20">
    <p class="text-sm font-semibold text-indigo-700 dark:text-indigo-300">Saldo poin yang masih bisa digunakan</p>
    <p class="mt-1 text-3xl font-extrabold text-indigo-900 dark:text-white">{{ number_format($totalPoin, 0, ',', '.') }} poin</p>
    <p class="mt-1 text-sm text-indigo-700 dark:text-indigo-300">Setiap penukaran mengurangi saldo sesuai jumlah yang dipakai. Poin sisanya tetap tersedia untuk penukaran berikutnya.</p>
</div>

<div class="overflow-x-auto bg-white dark:bg-gray-800 rounded shadow">
    <table class="w-full table-auto text-sm text-left text-gray-700 dark:text-gray-200">
        <thead class="bg-gray-100 dark:bg-gray-700 text-center">
            <tr>
                <th class="border px-4 py-2 dark:border-gray-600">Tanggal</th>
                <th class="border px-4 py-2 dark:border-gray-600">Tipe</th>
                <th class="border px-4 py-2 dark:border-gray-600">Poin</th>
                <th class="border px-4 py-2 dark:border-gray-600">Nilai Rupiah</th>
                <th class="border px-4 py-2 dark:border-gray-600">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($riwayat as $item)
                <tr class="text-center border-t border-gray-300 dark:border-gray-600">
                    <td class="px-4 py-2">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-2">{{ ucfirst($item->tipe) }}</td>
                    <td class="px-4 py-2">{{ $item->poin }}</td>
                    <td class="px-4 py-2">{{ $item->nilai_rupiah !== null ? 'Rp'.number_format($item->nilai_rupiah, 0, ',', '.') : '-' }}</td>
                    <td class="px-4 py-2">{{ $item->keterangan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-gray-500 dark:text-gray-400">Belum ada riwayat poin.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $riwayat->links() }}
</div>
@endsection
