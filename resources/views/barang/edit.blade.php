@extends('layouts.app')

@section('content')
@php
    use App\Enums\SatuanEnum;
@endphp

<div class="w-full space-y-6"
     x-data="{
        namaBarang: @js(old('nama_barang', $barang->nama_barang)),
        warna: @js(old('warna', $barang->warna ?? '')),
        ukuran: @js(old('ukuran', $barang->ukuran ?? '')),
        lokasi: @js(old('lokasi', $barang->lokasi ?? '')),
        stok: @js(old('stok', $barang->stok)),
        satuan: @js(old('satuan', $barang->satuan->value)),
        hargaModal: @js(old('harga_modal', $barang->harga_modal ?? 0)),
        hargaJual: @js(old('harga_jual', $barang->harga_jual ?? 0)),
        hargaDiskon: @js(old('harga_diskon', $barang->harga_diskon ?? 0)),
        hargaSatuan: @js(old('harga_jual', $barang->harga_jual ?? 0) - old('harga_diskon', $barang->harga_diskon ?? 0)),
        rupiah(value) { return 'Rp' + new Intl.NumberFormat('id-ID').format(Number(value) || 0) },
        formatNominal(value) {
            const digits = String(value ?? '').replace(/\D/g, '');
            return digits ? new Intl.NumberFormat('id-ID').format(Number(digits)) : '';
        },
        setNominal(field, event) {
            const input = event.target;
            const cursor = input.selectionStart ?? input.value.length;
            const digitsBeforeCursor = input.value.slice(0, cursor).replace(/\D/g, '').length;
            const digits = input.value.replace(/\D/g, '');
            this[field] = digits;
            input.value = this.formatNominal(digits);
            const cursorValue = digits.slice(0, digitsBeforeCursor);
            const nextCursor = cursorValue ? this.formatNominal(cursorValue).length : 0;
            requestAnimationFrame(() => input.setSelectionRange(nextCursor, nextCursor));
            this.hitungHargaSatuan();
        },
        hitungHargaSatuan() {
            this.hargaSatuan = Math.max((Number(this.hargaJual) || 0) - (Number(this.hargaDiskon) || 0), 0);
        }
     }"
     x-init="hitungHargaSatuan()">
    <header class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-950 via-indigo-950 to-violet-800 px-6 py-7 text-white shadow-lg sm:px-8">
        <div class="absolute -right-14 -top-20 h-64 w-64 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-20 right-1/3 h-40 w-40 rounded-full border border-white/10"></div>
        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-indigo-100 ring-1 ring-white/10">Inventori & Stok</span>
                <h1 class="mt-4 text-2xl font-bold sm:text-3xl">Edit data barang</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-indigo-100">Perbarui informasi barang dan harga. Harga satuan akan dihitung otomatis dari harga jual setelah diskon.</p>
            </div>
            <a href="{{ route('barang.index') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold text-white ring-1 ring-white/20 transition hover:bg-white/20">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>Kembali ke Daftar
            </a>
        </div>
    </header>

    <form action="{{ route('barang.update', $barang->id) }}" method="POST" class="grid gap-6 xl:grid-cols-[minmax(0,2fr)_minmax(300px,.75fr)]">
        @csrf
        @method('PUT')
        <div class="space-y-6">
            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex gap-3 border-b border-gray-100 px-6 py-5 dark:border-gray-700">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m21 8-9 5-9-5 9-5 9 5Z"/><path d="m3 8 9 5 9-5v8l-9 5-9-5V8Z"/></svg></span>
                    <div><h2 class="font-semibold text-gray-900 dark:text-white">Identitas Barang</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Informasi nama, variasi, serta lokasi penyimpanan.</p></div>
                </div>
                <div class="grid gap-5 p-6 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label for="nama_barang" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama barang <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_barang" id="nama_barang" x-model="namaBarang" required placeholder="Contoh: Kaos Polos" class="mt-2 block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        <x-input-error :messages="$errors->get('nama_barang')" class="mt-2" />
                    </div>
                    <div><label for="warna" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Warna</label><input type="text" name="warna" id="warna" x-model="warna" placeholder="Contoh: Hitam" class="mt-2 block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"><x-input-error :messages="$errors->get('warna')" class="mt-2" /></div>
                    <div><label for="ukuran" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Ukuran</label><input type="text" name="ukuran" id="ukuran" x-model="ukuran" placeholder="Contoh: M, L, XL" class="mt-2 block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"><x-input-error :messages="$errors->get('ukuran')" class="mt-2" /></div>
                    <div><label for="lokasi" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Lokasi barang</label><select name="lokasi" id="lokasi" x-model="lokasi" class="mt-2 block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"><option value="">Pilih lokasi</option><option value="Gudang">Gudang</option><option value="Toko Pancor">Toko Pancor</option><option value="Toko Produksi">Toko Produksi</option></select><x-input-error :messages="$errors->get('lokasi')" class="mt-2" /></div>
                    <div><label for="jenis_kaos" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Jenis barang</label><select name="jenis_kaos" id="jenis_kaos" class="mt-2 block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"><option value="">Pilih jenis barang</option>@foreach($jenisKaosOptions as $jenis)<option value="{{ $jenis }}" {{ old('jenis_kaos', $barang->jenis_kaos) == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>@endforeach</select><x-input-error :messages="$errors->get('jenis_kaos')" class="mt-2" /></div>
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="border-b border-gray-100 px-6 py-5 dark:border-gray-700"><h2 class="font-semibold text-gray-900 dark:text-white">Stok & Harga</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Atur jumlah persediaan dan harga barang.</p></div>
                <div class="space-y-6 p-6">
                    <div class="grid gap-5 md:grid-cols-2">
                        <div><label for="stok" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Stok <span class="text-rose-500">*</span></label><input type="number" name="stok" id="stok" min="0" x-model="stok" required class="mt-2 block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"><x-input-error :messages="$errors->get('stok')" class="mt-2" /></div>
                        <div><label for="satuan" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Satuan <span class="text-rose-500">*</span></label><select name="satuan" id="satuan" x-model="satuan" required class="mt-2 block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"><option value="">Pilih satuan</option>@foreach(SatuanEnum::cases() as $satuan)<option value="{{ $satuan->value }}">{{ $satuan->label() }}</option>@endforeach</select><x-input-error :messages="$errors->get('satuan')" class="mt-2" /></div>
                    </div>
                    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                        <div><label for="harga_modal" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Harga dasar</label><div class="relative mt-2"><span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm font-semibold text-gray-400">Rp</span><input type="text" inputmode="numeric" id="harga_modal" :value="formatNominal(hargaModal)" @input="setNominal('hargaModal', $event)" class="block w-full rounded-xl border-gray-300 py-3 pl-10 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"><input type="hidden" name="harga_modal" :value="hargaModal"></div><x-input-error :messages="$errors->get('harga_modal')" class="mt-2" /></div>
                        <div><label for="harga_jual" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Harga jual <span class="text-rose-500">*</span></label><div class="relative mt-2"><span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm font-semibold text-gray-400">Rp</span><input type="text" inputmode="numeric" id="harga_jual" :value="formatNominal(hargaJual)" @input="setNominal('hargaJual', $event)" required class="block w-full rounded-xl border-gray-300 py-3 pl-10 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"><input type="hidden" name="harga_jual" :value="hargaJual"></div><x-input-error :messages="$errors->get('harga_jual')" class="mt-2" /></div>
                        <div><label for="harga_diskon" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Harga diskon</label><div class="relative mt-2"><span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm font-semibold text-gray-400">Rp</span><input type="text" inputmode="numeric" id="harga_diskon" :value="formatNominal(hargaDiskon)" @input="setNominal('hargaDiskon', $event)" class="block w-full rounded-xl border-gray-300 py-3 pl-10 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"><input type="hidden" name="harga_diskon" :value="hargaDiskon"></div><x-input-error :messages="$errors->get('harga_diskon')" class="mt-2" /></div>
                        <div class="md:col-span-2 xl:col-span-3"><label for="harga_satuan" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Harga satuan</label><div class="relative mt-2"><span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm font-semibold text-gray-400">Rp</span><input type="text" inputmode="numeric" id="harga_satuan" :value="formatNominal(hargaSatuan)" readonly class="block w-full rounded-xl border-gray-300 bg-gray-50 py-3 pl-10 shadow-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"><input type="hidden" name="harga_satuan" :value="hargaSatuan"></div><p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Otomatis dihitung: harga jual dikurangi harga diskon.</p><x-input-error :messages="$errors->get('harga_satuan')" class="mt-2" /></div>
                    </div>
                </div>
            </section>
        </div>

        <aside class="space-y-5 xl:sticky xl:top-6 xl:self-start">
            <section class="overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-700 p-6 text-white shadow-lg shadow-indigo-200/50 dark:shadow-none">
                <p class="text-xs font-semibold uppercase tracking-wider text-indigo-200">Pratinjau barang</p>
                <div class="mt-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-white/10 ring-1 ring-white/20"><svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m21 8-9 5-9-5 9-5 9 5Z"/><path d="m3 8 9 5 9-5v8l-9 5-9-5V8Z"/></svg></div>
                <h3 class="mt-4 text-xl font-bold" x-text="namaBarang || 'Nama barang'">{{ $barang->nama_barang }}</h3>
                <p class="mt-1 text-sm text-indigo-100"><span x-text="warna || 'Tanpa warna'"></span> · <span x-text="ukuran || 'Tanpa ukuran'"></span></p>
                <div class="my-5 border-t border-white/20"></div>
                <dl class="space-y-3 text-sm"><div class="flex justify-between gap-4"><dt class="text-indigo-200">Lokasi</dt><dd class="font-semibold" x-text="lokasi || '-'">{{ $barang->lokasi ?: '-' }}</dd></div><div class="flex justify-between gap-4"><dt class="text-indigo-200">Stok</dt><dd class="font-semibold"><span x-text="stok || 0"></span> <span x-text="satuan"></span></dd></div><div class="flex justify-between gap-4"><dt class="text-indigo-200">Harga satuan</dt><dd class="font-semibold" x-text="rupiah(hargaSatuan)"></dd></div></dl>
            </section>
            <div class="rounded-2xl border border-indigo-100 bg-indigo-50 p-4 dark:border-indigo-800/50 dark:bg-indigo-900/20"><p class="text-xs leading-5 text-indigo-800 dark:text-indigo-200">Pastikan stok dan harga sudah sesuai sebelum menyimpan perubahan.</p></div>
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('barang.index') }}" class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m5 12 4 4L19 6"/></svg>Simpan</button>
            </div>
        </aside>
    </form>
</div>
@endsection
