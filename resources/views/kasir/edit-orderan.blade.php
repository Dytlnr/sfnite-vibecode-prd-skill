@extends('layouts.app')

@section('content')
@php
    $barangOptions = \App\Models\Barang::query()->orderBy('nama_barang')->get();
    $jumlahItem = $order->details->sum('jumlah');
    $statusBayar = in_array($order->status_bayar, ['lunas', 'sudah'], true) ? 'Lunas' : ucfirst($order->status_bayar ?? 'Belum');
@endphp

<div class="w-full space-y-6">
    <header class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-950 via-indigo-950 to-violet-800 px-6 py-7 text-white shadow-lg sm:px-8">
        <div class="absolute -right-14 -top-20 h-64 w-64 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-20 right-1/3 h-40 w-40 rounded-full border border-white/10"></div>
        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-indigo-100 ring-1 ring-white/10">Manajemen Pesanan</span>
                <h1 class="mt-4 text-2xl font-bold sm:text-3xl">Perbarui detail orderan</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-indigo-100">Sesuaikan pelanggan, tenggat, dan jumlah barang dengan lebih terarah.</p>
            </div>
            <a href="{{ route('kasir.data') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold text-white ring-1 ring-white/20 transition hover:bg-white/20">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>Kembali ke Orderan
            </a>
        </div>
    </header>

    @if ($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700 dark:border-rose-900/50 dark:bg-rose-900/20 dark:text-rose-200">
            <p class="font-bold">Periksa kembali data orderan.</p><p class="mt-1">{{ $errors->first() }}</p>
        </div>
    @endif

    <form action="{{ route('kasir.update', $order->id) }}" method="POST" class="grid gap-6 xl:grid-cols-[minmax(0,1.7fr)_minmax(300px,.75fr)]">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-start gap-3 border-b border-gray-100 px-6 py-5 dark:border-gray-700">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg></span>
                    <div><h2 class="font-semibold text-gray-900 dark:text-white">Informasi Pelanggan</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Pastikan identitas dan tanggal penyelesaian sudah sesuai.</p></div>
                </div>
                <div class="grid gap-5 p-6 md:grid-cols-2">
                    <div>
                        <label for="nama_pelanggan" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama pelanggan <span class="text-rose-500">*</span></label>
                        <div class="relative mt-2"><span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg></span><input type="text" name="nama_pelanggan" id="nama_pelanggan" value="{{ old('nama_pelanggan', $order->nama_pelanggan) }}" required class="block w-full rounded-xl border-gray-300 py-3 pl-12 pr-4 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div>
                        <x-input-error :messages="$errors->get('nama_pelanggan')" class="mt-2" />
                    </div>
                    <div>
                        <label for="no_whatsapp" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nomor WhatsApp <span class="text-rose-500">*</span></label>
                        <input type="tel" name="no_whatsapp" id="no_whatsapp" value="{{ old('no_whatsapp', $order->no_whatsapp) }}" placeholder="08xxxxxxxxxx" maxlength="30" required autocomplete="tel" class="mt-2 block w-full rounded-xl border-gray-300 py-3 px-4 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Dipakai untuk mengirim nota dan pengingat pembayaran.</p>
                        <x-input-error :messages="$errors->get('no_whatsapp')" class="mt-2" />
                    </div>
                    <div>
                        <label for="tanggal_selesai" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Tanggal selesai <span class="text-rose-500">*</span></label>
                        <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai', $order->tanggal_selesai ? \Carbon\Carbon::parse($order->tanggal_selesai)->format('Y-m-d') : '') }}" required class="mt-2 block w-full rounded-xl border-gray-300 py-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        <x-input-error :messages="$errors->get('tanggal_selesai')" class="mt-2" />
                    </div>
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex flex-col gap-3 border-b border-gray-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between dark:border-gray-700">
                    <div class="flex items-start gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-600 dark:bg-violet-900/30 dark:text-violet-300"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m21 8-9 5-9-5 9-5 9 5Z"/><path d="m3 8 9 5 9-5v8l-9 5-9-5V8Z"/></svg></span><div><h2 class="font-semibold text-gray-900 dark:text-white">Detail Barang</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Ubah barang atau jumlah pada setiap baris pesanan.</p></div></div>
                    <span class="inline-flex w-fit rounded-full bg-gray-100 px-3 py-1 text-xs font-bold text-gray-600 dark:bg-gray-700 dark:text-gray-300">{{ $order->details->count() }} jenis barang</span>
                </div>
                <div class="space-y-4 p-6">
                    @foreach ($order->details as $index => $detail)
                        <article class="rounded-2xl border border-gray-200 bg-gray-50/70 p-4 transition focus-within:border-indigo-300 focus-within:bg-indigo-50/30 dark:border-gray-700 dark:bg-gray-900/40">
                            <div class="mb-4 flex items-center justify-between"><div class="flex items-center gap-3"><span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white text-xs font-bold text-indigo-600 shadow-sm ring-1 ring-gray-200 dark:bg-gray-800 dark:ring-gray-700">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span><p class="text-sm font-bold text-gray-900 dark:text-white">Item pesanan</p></div><span class="text-xs text-gray-400">#{{ $detail->id }}</span></div>
                            <div class="grid gap-4 md:grid-cols-[minmax(0,1fr)_180px]">
                                <div><label for="barang_{{ $index }}" class="block text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Barang</label><select name="barang_id[]" id="barang_{{ $index }}" required class="mt-2 block w-full rounded-xl border-gray-300 py-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white">@foreach ($barangOptions as $barang)<option value="{{ $barang->id }}" @selected((int) old("barang_id.$index", $detail->barang_id) === $barang->id)>{{ $barang->nama_barang }}</option>@endforeach</select><x-input-error :messages="$errors->get('barang_id.' . $index)" class="mt-2" /></div>
                                <div><label for="jumlah_{{ $index }}" class="block text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Jumlah</label><div class="relative mt-2"><input type="number" name="jumlah[]" id="jumlah_{{ $index }}" value="{{ old("jumlah.$index", $detail->jumlah) }}" min="1" required class="block w-full rounded-xl border-gray-300 py-3 pr-12 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white"><span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4 text-xs font-semibold text-gray-400">pcs</span></div><x-input-error :messages="$errors->get('jumlah.' . $index)" class="mt-2" /></div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        </div>

        <aside class="space-y-5 xl:sticky xl:top-6 xl:self-start">
            <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-700 p-6 text-white shadow-lg shadow-indigo-200/50 dark:shadow-none">
                <div class="absolute -right-12 -top-12 h-36 w-36 rounded-full bg-white/10"></div>
                <div class="relative">
                    <div class="flex items-start justify-between gap-4"><div><p class="text-xs font-semibold uppercase tracking-[.18em] text-indigo-200">Ringkasan Order</p><p class="mt-2 font-mono text-sm font-bold">{{ $order->kode_order ?? 'ORDER-' . $order->id }}</p></div><span class="rounded-full bg-white/15 px-3 py-1 text-xs font-bold ring-1 ring-white/20">{{ $statusBayar }}</span></div>
                    <div class="my-6 border-t border-white/20"></div>
                    <dl class="space-y-4 text-sm">
                        <div class="flex justify-between gap-4"><dt class="text-indigo-200">Pelanggan</dt><dd class="max-w-[160px] truncate font-semibold">{{ $order->nama_pelanggan }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-indigo-200">Jenis barang</dt><dd class="font-semibold">{{ $order->details->count() }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-indigo-200">Total item</dt><dd class="font-semibold">{{ number_format($jumlahItem, 0, ',', '.') }} pcs</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-indigo-200">Nilai order</dt><dd class="font-bold">Rp{{ number_format($order->harga_total ?? 0, 0, ',', '.') }}</dd></div>
                    </dl>
                </div>
            </section>
            <section class="rounded-2xl border border-amber-200 bg-amber-50 p-4 dark:border-amber-800/50 dark:bg-amber-900/20"><div class="flex gap-3"><svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-600 dark:text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg><div><p class="text-sm font-bold text-amber-900 dark:text-amber-200">Periksa sebelum menyimpan</p><p class="mt-1 text-xs leading-5 text-amber-800 dark:text-amber-300">Perubahan barang dan jumlah akan menghitung ulang nilai orderan.</p></div></div></section>
            <div class="grid grid-cols-2 gap-3"><a href="{{ route('kasir.data') }}" class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-white">Batal</a><button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700 focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>Simpan</button></div>
        </aside>
    </form>
</div>
@endsection
