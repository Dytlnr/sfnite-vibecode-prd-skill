@extends('layouts.app')

@section('content')
@php
    use App\Enums\SatuanEnum;
@endphp

<div class="w-full space-y-6" x-data="{
    items: @js($dataBarang),
    form: {
        nama_barang: @js(old('nama_barang', '')), warna: @js(old('warna', '')), ukuran: @js(old('ukuran', '')),
        lokasi: @js(old('lokasi', '')), jenis_kaos: @js(old('jenis_kaos', '')), stok: @js(old('stok', '')),
        satuan: @js(old('satuan', '')), harga_modal: @js(old('harga_modal', '')), harga_jual: @js(old('harga_jual', '')),
        harga_diskon: @js(old('harga_diskon', '')), harga_satuan: @js(old('harga_satuan', ''))
    },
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
        this.form[field] = digits;
        input.value = this.formatNominal(digits);
        const cursorValue = digits.slice(0, digitsBeforeCursor);
        const nextCursor = cursorValue ? this.formatNominal(cursorValue).length : 0;
        requestAnimationFrame(() => input.setSelectionRange(nextCursor, nextCursor));
        this.hitungHargaSatuan();
    },
    hitungHargaSatuan() {
        this.form.harga_satuan = Math.max((Number(this.form.harga_jual) || 0) - (Number(this.form.harga_diskon) || 0), 0);
    },
    autofill() {
        const item = this.items.find(row => row.nama_barang === this.form.nama_barang);
        if (!item) {
            Object.keys(this.form).forEach(key => { if (key !== 'nama_barang') this.form[key] = '' });
            this.hitungHargaSatuan();
            return;
        }
        Object.keys(this.form).forEach(key => { if (key !== 'nama_barang' && item[key] !== null) this.form[key] = item[key] ?? '' });
        this.hitungHargaSatuan();
    }
}" x-init="hitungHargaSatuan()">
    <header class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-950 via-indigo-950 to-violet-800 px-6 py-7 text-white shadow-lg sm:px-8">
        <div class="absolute -right-14 -top-20 h-64 w-64 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-20 right-1/3 h-40 w-40 rounded-full border border-white/10"></div>
        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div><span class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-indigo-100 ring-1 ring-white/10">Inventori & Stok</span><h1 class="mt-4 text-2xl font-bold sm:text-3xl">Tambahkan barang ke inventori</h1><p class="mt-2 max-w-2xl text-sm leading-6 text-indigo-100">Lengkapi identitas, stok, dan harga barang. Data yang sudah pernah tercatat dapat terisi otomatis.</p></div>
            <a href="{{ route('barang.index') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold text-white ring-1 ring-white/20 transition hover:bg-white/20"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>Kembali ke Daftar</a>
        </div>
    </header>

    <form action="{{ route('barang.store') }}" method="POST" class="grid gap-6 xl:grid-cols-[minmax(0,2fr)_minmax(300px,.75fr)]">
        @csrf
        <div class="space-y-6">
            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex gap-3 border-b border-gray-100 px-6 py-5 dark:border-gray-700"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m21 8-9 5-9-5 9-5 9 5Z"/><path d="m3 8 9 5 9-5v8l-9 5-9-5V8Z"/></svg></span><div><h2 class="font-semibold text-gray-900 dark:text-white">Identitas Barang</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Pilih barang dan tentukan variasinya.</p></div></div>
                <div class="grid gap-5 p-6 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label for="nama_barang" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama barang <span class="text-rose-500">*</span></label>
                        <input list="nama_barang_tersedia" name="nama_barang" id="nama_barang" x-model="form.nama_barang" @change="autofill()" value="{{ old('nama_barang') }}" required autocomplete="off" placeholder="Ketik nama barang atau pilih saran" class="mt-2 block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        <datalist id="nama_barang_tersedia">@foreach($namaBarangs as $item)<option value="{{ $item->nama_barang }}"></option>@endforeach</datalist>
                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Bisa ketik nama barang baru atau pilih saran. Detail akan terisi otomatis jika nama sudah terdaftar.</p><x-input-error :messages="$errors->get('nama_barang')" class="mt-2" />
                    </div>
                    <div><label for="warna" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Warna</label><input name="warna" id="warna" x-model="form.warna" placeholder="Contoh: Hitam" class="mt-2 block w-full rounded-xl border-gray-300 py-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"><x-input-error :messages="$errors->get('warna')" class="mt-2" /></div>
                    <div><label for="ukuran" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Ukuran</label><input name="ukuran" id="ukuran" x-model="form.ukuran" placeholder="Contoh: M, L, XL" class="mt-2 block w-full rounded-xl border-gray-300 py-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"><x-input-error :messages="$errors->get('ukuran')" class="mt-2" /></div>
                    <div><label for="lokasi" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Lokasi barang</label><select name="lokasi" id="lokasi" x-model="form.lokasi" class="mt-2 block w-full rounded-xl border-gray-300 py-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"><option value="">Pilih lokasi</option><option>Gudang</option><option>Toko Pancor</option><option>Toko Produksi</option></select></div>
                    <div><label for="jenis_kaos" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Jenis barang</label><select name="jenis_kaos" id="jenis_kaos" x-model="form.jenis_kaos" class="mt-2 block w-full rounded-xl border-gray-300 py-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"><option value="">Pilih jenis barang</option>@foreach($jenisKaosOptions as $jenis)<option value="{{ $jenis }}">{{ $jenis }}</option>@endforeach</select><x-input-error :messages="$errors->get('jenis_kaos')" class="mt-2" /></div>
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="border-b border-gray-100 px-6 py-5 dark:border-gray-700"><h2 class="font-semibold text-gray-900 dark:text-white">Stok & Harga</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Tentukan jumlah awal dan struktur harga penjualan.</p></div>
                <div class="space-y-6 p-6">
                    <div class="grid gap-5 md:grid-cols-2">
                        <div><label for="stok" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Stok awal <span class="text-rose-500">*</span></label><input type="number" name="stok" id="stok" min="1" x-model="form.stok" required class="mt-2 block w-full rounded-xl border-gray-300 py-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"><x-input-error :messages="$errors->get('stok')" class="mt-2" /></div>
                        <div><label for="satuan" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Satuan <span class="text-rose-500">*</span></label><select name="satuan" id="satuan" x-model="form.satuan" required class="mt-2 block w-full rounded-xl border-gray-300 py-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"><option value="">Pilih satuan</option>@foreach(SatuanEnum::cases() as $satuan)<option value="{{ $satuan->value }}">{{ $satuan->label() }}</option>@endforeach</select><x-input-error :messages="$errors->get('satuan')" class="mt-2" /></div>
                    </div>
                    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                        @foreach([['harga_modal','Harga dasar',false],['harga_jual','Harga jual',true],['harga_diskon','Harga diskon',false],['harga_satuan','Harga satuan',false]] as [$field,$label,$required])
                            <div><label for="{{ $field }}" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">{{ $label }} @if($required)<span class="text-rose-500">*</span>@endif</label><div class="relative mt-2"><span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm font-semibold text-gray-400">Rp</span><input type="text" inputmode="numeric" id="{{ $field }}" :value="formatNominal(form.{{ $field }})" @input="setNominal('{{ $field }}', $event)" @if($field === 'harga_satuan') readonly class="block w-full rounded-xl border-gray-300 bg-gray-50 py-3 pl-10 shadow-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white" @else class="block w-full rounded-xl border-gray-300 py-3 pl-10 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white" @endif @if($required) required @endif><input type="hidden" name="{{ $field }}" :value="form.{{ $field }}"></div>@if($field === 'harga_satuan')<p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Otomatis dihitung: harga jual dikurangi harga diskon.</p>@endif<x-input-error :messages="$errors->get($field)" class="mt-2" /></div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>

        <aside class="space-y-5 xl:sticky xl:top-6 xl:self-start">
            <section class="overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-700 p-6 text-white shadow-lg shadow-indigo-200/50 dark:shadow-none">
                <p class="text-xs font-semibold uppercase tracking-wider text-indigo-200">Pratinjau barang</p>
                <div class="mt-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-white/10 ring-1 ring-white/20"><svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m21 8-9 5-9-5 9-5 9 5Z"/><path d="m3 8 9 5 9-5v8l-9 5-9-5V8Z"/></svg></div>
                <h3 class="mt-4 text-xl font-bold" x-text="form.nama_barang || 'Nama barang belum dipilih'"></h3>
                <p class="mt-1 text-sm text-indigo-100"><span x-text="form.warna || 'Tanpa warna'"></span> · <span x-text="form.ukuran || 'Tanpa ukuran'"></span></p>
                <div class="my-5 border-t border-white/20"></div>
                <dl class="space-y-3 text-sm"><div class="flex justify-between gap-4"><dt class="text-indigo-200">Lokasi</dt><dd class="font-semibold" x-text="form.lokasi || '-' "></dd></div><div class="flex justify-between gap-4"><dt class="text-indigo-200">Stok awal</dt><dd class="font-semibold"><span x-text="form.stok || 0"></span> <span x-text="form.satuan"></span></dd></div><div class="flex justify-between gap-4"><dt class="text-indigo-200">Harga</dt><dd class="font-semibold" x-text="rupiah(form.harga_satuan)"></dd></div></dl>
            </section>
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 dark:border-amber-800/50 dark:bg-amber-900/20"><div class="flex gap-3"><svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-600 dark:text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg><p class="text-xs leading-5 text-amber-800 dark:text-amber-200">Jika kombinasi nama, warna, ukuran, dan jenis sudah ada, penyimpanan akan menambahkan stok barang tersebut.</p></div></div>
            <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>Simpan Barang</button>
        </aside>
    </form>
</div>
@endsection
