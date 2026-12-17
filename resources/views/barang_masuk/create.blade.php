@extends('layouts.app')

@section('content')
<div class="w-full space-y-6" x-data="{
    nama: @js(old('nama_barang', '')), barangId: @js(old('barang_id', '')), barangQuery: @js(old('nama_barang', '')), satuan: @js(old('satuan_baru', 'meter')), satuanBaru: @js(old('satuan_baru', 'meter')), jumlah: @js(old('jumlah', '')), harga: @js(old('harga_modal', '')),
    supplier: @js(old('supplier', '')), tanggal: @js(old('tanggal_masuk', now()->toDateString())),
    pilihBarang() {
        const option = [...this.$refs.barangOptions.options].find(option => option.value === this.barangQuery);
        this.barangId = option?.dataset.id || '';
        this.nama = option?.dataset.nama || this.barangQuery;
        this.satuan = option?.dataset.satuan || this.satuanBaru || 'meter';
    },
    rupiah(value) { return 'Rp' + new Intl.NumberFormat('id-ID').format(Number(value) || 0) },
    total() { return (Number(this.jumlah) || 0) * (Number(this.harga) || 0) }
}" x-init="const selected = [...$refs.barangOptions.options].find(option => option.dataset.id === barangId); barangQuery = selected?.value || barangQuery; nama = selected?.dataset.nama || nama; satuan = selected?.dataset.satuan || satuanBaru || 'meter'">
    <header class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-950 via-emerald-950 to-teal-700 px-6 py-7 text-white shadow-lg sm:px-8">
        <div class="absolute -right-14 -top-20 h-64 w-64 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-20 right-1/3 h-40 w-40 rounded-full border border-white/10"></div>
        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div><span class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-emerald-100 ring-1 ring-white/10">Penerimaan Stok</span><h1 class="mt-4 text-2xl font-bold sm:text-3xl">Catat barang yang baru datang</h1><p class="mt-2 max-w-2xl text-sm leading-6 text-emerald-100">Rekam jumlah, harga modal, supplier, dan tanggal penerimaan untuk menjaga riwayat inventori tetap tertata.</p></div>
            <a href="{{ route('barang_masuk.index') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold text-white ring-1 ring-white/20 transition hover:bg-white/20"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>Kembali ke Riwayat</a>
        </div>
    </header>

    <form action="{{ route('barang_masuk.store') }}" method="POST" class="grid gap-6 xl:grid-cols-[minmax(0,2fr)_minmax(300px,.75fr)]">
        @csrf
        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="flex items-start gap-3 border-b border-gray-100 px-6 py-5 dark:border-gray-700">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-300"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v12m0 0 4-4m-4 4-4-4M5 19h14"/></svg></span>
                <div><h2 class="font-semibold text-gray-900 dark:text-white">Detail Penerimaan</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kolom bertanda bintang wajib diisi.</p></div>
            </div>
            <div class="space-y-6 p-6">
                <div>
                    <label for="barang_query" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Pilih barang / varian <span class="text-rose-500">*</span></label>
                    <div class="relative mt-2"><span class="pointer-events-none absolute inset-y-0 left-0 z-10 flex items-center pl-4 text-gray-400"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m21 8-9 5-9-5 9-5 9 5Z"/><path d="m3 8 9 5 9-5v8l-9 5-9-5V8Z"/></svg></span><input type="text" id="barang_query" x-model="barangQuery" @input="pilihBarang()" @change="pilihBarang()" list="daftar_barang" autocomplete="off" required placeholder="Ketik nama barang, misalnya kain cotton combed" class="block w-full rounded-xl border-gray-300 py-3 pl-12 pr-4 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"><input type="hidden" name="barang_id" x-model="barangId"><input type="hidden" name="nama_barang" x-model="nama"><datalist id="daftar_barang" x-ref="barangOptions">@foreach($barangs as $barang)<option value="{{ $barang->kode_barang }} · {{ $barang->nama_barang }} · {{ $barang->warna ?: 'Tanpa warna' }} · {{ $barang->ukuran ?: 'Tanpa ukuran' }}" data-id="{{ $barang->id }}" data-nama="{{ $barang->nama_barang }}" data-satuan="{{ $barang->satuan->value }}"></option>@endforeach</datalist></div>
                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Pilih barang yang sudah terdaftar, atau ketik nama kain baru.</p><x-input-error :messages="$errors->get('barang_id')" class="mt-2" /><x-input-error :messages="$errors->get('nama_barang')" class="mt-2" />
                    <div class="mt-4 max-w-sm" x-show="!barangId"><label for="satuan_baru" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Satuan kain <span class="text-rose-500">*</span></label><select name="satuan_baru" id="satuan_baru" x-model="satuanBaru" @change="satuan = satuanBaru" class="mt-2 block w-full rounded-xl border-gray-300 py-3 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"><option value="meter">Meter</option><option value="gulung">Gulungan</option><option value="kg">Kg</option></select><x-input-error :messages="$errors->get('satuan_baru')" class="mt-2" /></div>
                </div>

                <div>
                    <span class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Jenis barang masuk <span class="text-rose-500">*</span></span>
                    <div class="mt-2 grid gap-3 sm:grid-cols-2">
                        <label class="cursor-pointer"><input type="radio" name="jenis_penerimaan" value="pembelian" @checked(old('jenis_penerimaan', 'pembelian') === 'pembelian') required class="peer sr-only"><span class="block rounded-xl border border-gray-200 p-4 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 dark:border-gray-600 dark:peer-checked:bg-emerald-900/20"><span class="font-semibold text-gray-900 dark:text-white">Pembelian</span><span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">Nilai harga modal × jumlah dicatat sebagai pengeluaran.</span></span></label>
                        <label class="cursor-pointer"><input type="radio" name="jenis_penerimaan" value="produksi" @checked(old('jenis_penerimaan') === 'produksi') required class="peer sr-only"><span class="block rounded-xl border border-gray-200 p-4 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 dark:border-gray-600 dark:peer-checked:bg-emerald-900/20"><span class="font-semibold text-gray-900 dark:text-white">Hasil produksi</span><span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">Stok bertambah tanpa mencatat pengeluaran pembelian.</span></span></label>
                    </div>
                    <x-input-error :messages="$errors->get('jenis_penerimaan')" class="mt-2" />
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div><label for="jumlah" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Jumlah masuk <span class="text-rose-500">*</span></label><div class="relative mt-2"><input type="number" name="jumlah" id="jumlah" min="1" x-model="jumlah" required placeholder="0" class="block w-full rounded-xl border-gray-300 py-3 pl-4 pr-20 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"><span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4 text-sm text-gray-400" x-text="satuan"></span></div><x-input-error :messages="$errors->get('jumlah')" class="mt-2" /></div>
                    <div><label for="harga_modal" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Harga modal per <span x-text="satuan"></span></label><div class="relative mt-2"><span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-sm font-semibold text-gray-400">Rp</span><input type="number" name="harga_modal" id="harga_modal" min="0" step="0.01" x-model="harga" placeholder="0" class="block w-full rounded-xl border-gray-300 py-3 pl-12 pr-4 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div><x-input-error :messages="$errors->get('harga_modal')" class="mt-2" /></div>
                    <div><label for="supplier" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Supplier</label><div class="relative mt-2"><span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7h10v14M15 11h4l2 3v7M8 10h4M8 14h4"/></svg></span><input type="text" name="supplier" id="supplier" x-model="supplier" placeholder="Nama pemasok" class="block w-full rounded-xl border-gray-300 py-3 pl-12 pr-4 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div><x-input-error :messages="$errors->get('supplier')" class="mt-2" /></div>
                    <div><label for="tanggal_masuk" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Tanggal masuk <span class="text-rose-500">*</span></label><input type="date" name="tanggal_masuk" id="tanggal_masuk" x-model="tanggal" required class="mt-2 block w-full rounded-xl border-gray-300 py-3 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"><x-input-error :messages="$errors->get('tanggal_masuk')" class="mt-2" /></div>
                </div>

                <div><label for="keterangan" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Keterangan</label><textarea name="keterangan" id="keterangan" rows="4" placeholder="Nomor surat jalan, kondisi barang, atau catatan lainnya..." class="mt-2 block w-full resize-none rounded-xl border-gray-300 px-4 py-3 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">{{ old('keterangan') }}</textarea><x-input-error :messages="$errors->get('keterangan')" class="mt-2" /></div>
            </div>
        </section>

        <aside class="space-y-5 xl:sticky xl:top-6 xl:self-start">
            <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-600 to-teal-700 p-6 text-white shadow-lg shadow-emerald-200/50 dark:shadow-none">
                <div class="absolute -right-10 -top-10 h-32 w-32 rounded-full bg-white/10"></div>
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-100">Ringkasan penerimaan</p>
                <h3 class="mt-4 min-h-7 text-xl font-bold" x-text="nama || 'Barang belum dipilih'"></h3><p class="mt-1 text-sm text-emerald-100" x-text="supplier ? 'Dari ' + supplier : 'Supplier belum diisi'"></p>
                <div class="my-5 border-t border-white/20"></div>
                <dl class="space-y-4"><div class="flex items-end justify-between gap-4"><dt class="text-sm text-emerald-100">Jumlah datang</dt><dd class="text-2xl font-bold"><span x-text="jumlah || 0"></span> <span class="text-sm font-medium" x-text="satuan"></span></dd></div><div class="flex items-center justify-between gap-4"><dt class="text-sm text-emerald-100">Harga/<span x-text="satuan"></span></dt><dd class="font-semibold" x-text="rupiah(harga)"></dd></div><div class="rounded-xl bg-white/10 p-4 ring-1 ring-white/10"><dt class="text-xs text-emerald-100">Total nilai barang</dt><dd class="mt-1 text-2xl font-bold" x-text="rupiah(total())"></dd></div></dl>
            </section>
            <div class="rounded-2xl border border-blue-200 bg-blue-50 p-4 dark:border-blue-800/50 dark:bg-blue-900/20"><div class="flex gap-3"><svg class="mt-0.5 h-5 w-5 shrink-0 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg><p class="text-xs leading-5 text-blue-800 dark:text-blue-200">Untuk pembelian, isi harga modal agar totalnya otomatis masuk ke Laporan Keuangan sebagai pengeluaran. Hasil produksi hanya menambah stok.</p></div></div>
            <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>Simpan Barang Masuk</button>
        </aside>
    </form>
</div>
@endsection
