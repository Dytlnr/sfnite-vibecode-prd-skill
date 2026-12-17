@extends('layouts.app')

@section('content')
<div class="mx-auto w-full space-y-6" style="max-width: 1080px;">
    <header class="px-6 py-6 text-white shadow-sm sm:px-8" style="border-radius: 20px; background: linear-gradient(115deg, #064e3b, #047857);">
        <div class="flex items-center gap-4">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center" style="border-radius: 14px; background: rgba(255,255,255,.14);">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 7.5A2.5 2.5 0 0 1 5.5 5H20v14H5.5A2.5 2.5 0 0 1 3 16.5z"/><path d="M3 8h17M16 13h4"/></svg>
            </span>
            <div>
                <p class="text-xs font-bold uppercase tracking-[.15em]" style="color: #a7f3d0;">Riwayat inventori · {{ $barangMasuk->kode_masuk }}</p>
                <h1 class="mt-1 text-2xl font-bold">Edit Catatan Barang Masuk</h1>
                <p class="mt-1 text-sm" style="color: #d1fae5;">Perbarui informasi penerimaan tanpa mengubah stok barang.</p>
            </div>
        </div>
    </header>

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-800 dark:bg-red-900/20 dark:text-red-300">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('barang_masuk.update', $barangMasuk->id) }}" method="POST" class="overflow-hidden border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800" style="border-radius: 20px;">
        @csrf
        @method('PUT')
        <div class="border-b border-gray-100 px-6 py-5 dark:border-gray-700">
            <h2 class="font-bold text-gray-900 dark:text-white">Informasi penerimaan</h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Periksa kembali detail barang masuk sebelum menyimpan.</p>
        </div>
        <div class="grid gap-x-6 gap-y-5 p-6 sm:grid-cols-2">
            <div class="sm:col-span-2"><span class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Barang / varian</span><div class="mt-2 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 font-semibold text-gray-800 dark:border-gray-600 dark:bg-gray-900 dark:text-white">{{ $barangMasuk->nama_barang }}@if($barangMasuk->barang) <span class="ml-2 text-xs font-medium text-gray-500">{{ $barangMasuk->barang->kode_barang }}</span>@endif</div><p class="mt-1 text-xs text-gray-500">Barang pada catatan ini tetap. Untuk mencatat barang lain, buat catatan penerimaan baru.</p></div>
            <div class="sm:col-span-2">
                <span class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Jenis barang masuk</span>
                <div class="mt-2 grid gap-3 sm:grid-cols-2">
                    <label class="cursor-pointer"><input type="radio" name="jenis_penerimaan" value="pembelian" @checked(old('jenis_penerimaan', $barangMasuk->jenis_penerimaan ?? 'pembelian') === 'pembelian') required class="peer sr-only"><span class="block rounded-xl border border-gray-200 p-4 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 dark:border-gray-600 dark:peer-checked:bg-emerald-900/20"><span class="font-semibold text-gray-900 dark:text-white">Pembelian</span><span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">Harga modal × jumlah menjadi pengeluaran.</span></span></label>
                    <label class="cursor-pointer"><input type="radio" name="jenis_penerimaan" value="produksi" @checked(old('jenis_penerimaan', $barangMasuk->jenis_penerimaan ?? 'pembelian') === 'produksi') required class="peer sr-only"><span class="block rounded-xl border border-gray-200 p-4 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 dark:border-gray-600 dark:peer-checked:bg-emerald-900/20"><span class="font-semibold text-gray-900 dark:text-white">Hasil produksi</span><span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">Tidak membuat pengeluaran pembelian.</span></span></label>
                </div>
                <x-input-error :messages="$errors->get('jenis_penerimaan')" class="mt-2" />
            </div>
            <div>
                <label for="jumlah" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Jumlah masuk ({{ $barangMasuk->barang?->satuan?->label() ?? 'unit' }})</label>
                <input type="number" min="1" id="jumlah" name="jumlah" value="{{ old('jumlah', $barangMasuk->jumlah) }}" required class="mt-2 block w-full rounded-xl border-gray-300 px-4 py-3 focus:border-emerald-600 focus:ring-emerald-600 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
            </div>
            <div>
                <label for="harga_modal" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Harga modal per {{ $barangMasuk->barang?->satuan?->label() ?? 'unit' }}</label>
                <input type="number" min="0" step="0.01" id="harga_modal" name="harga_modal" value="{{ old('harga_modal', $barangMasuk->harga_modal) }}" class="mt-2 block w-full rounded-xl border-gray-300 px-4 py-3 focus:border-emerald-600 focus:ring-emerald-600 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
            </div>
            <div>
                <label for="supplier" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Supplier</label>
                <input type="text" id="supplier" name="supplier" value="{{ old('supplier', $barangMasuk->supplier) }}" class="mt-2 block w-full rounded-xl border-gray-300 px-4 py-3 focus:border-emerald-600 focus:ring-emerald-600 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
            </div>
            <div>
                <label for="tanggal_masuk" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Tanggal masuk</label>
                <input type="date" id="tanggal_masuk" name="tanggal_masuk" value="{{ old('tanggal_masuk', \Carbon\Carbon::parse($barangMasuk->tanggal_masuk)->format('Y-m-d')) }}" required class="mt-2 block w-full rounded-xl border-gray-300 px-4 py-3 focus:border-emerald-600 focus:ring-emerald-600 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
            </div>
            <div class="sm:col-span-2">
                <label for="keterangan" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Keterangan</label>
                <textarea id="keterangan" name="keterangan" rows="4" class="mt-2 block w-full rounded-xl border-gray-300 px-4 py-3 focus:border-emerald-600 focus:ring-emerald-600 dark:border-gray-600 dark:bg-gray-900 dark:text-white">{{ old('keterangan', $barangMasuk->keterangan) }}</textarea>
            </div>
        </div>
        <div class="flex flex-col-reverse justify-between gap-3 border-t border-gray-100 px-6 py-4 sm:flex-row sm:items-center dark:border-gray-700" style="background: #f8fafc;">
            <span class="text-xs text-gray-500 dark:text-gray-400">Jumlah akan menyesuaikan stok jika catatan ini sudah diterapkan.</span>
            <div class="flex flex-col-reverse gap-3 sm:flex-row">
                <a href="{{ route('barang_masuk.index') }}" class="rounded-xl border border-gray-200 px-5 py-2.5 text-center text-sm font-semibold text-gray-600 hover:bg-white dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-800">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-sm font-bold text-white" style="border-radius: 12px; background-color: #047857;">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
