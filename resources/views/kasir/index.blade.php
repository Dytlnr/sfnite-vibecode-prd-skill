@extends('layouts.app')

@section('content')
<div class="kasir-workspace w-full space-y-6">
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-900 via-indigo-900 to-violet-800 px-6 py-7 text-white shadow-lg sm:px-8">
        <div class="absolute -right-16 -top-20 h-56 w-56 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-20 right-32 h-44 w-44 rounded-full border border-white/10"></div>
        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-indigo-100">Kasir</span>
                <h1 class="mt-3 text-2xl font-bold sm:text-3xl">Transaksi Barang &amp; Jasa Sablon</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-indigo-100/80">Gabungkan kaos dari stok dan jasa sablon dalam satu order dan satu nota.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <div class="rounded-xl bg-white/10 px-5 py-3 backdrop-blur-sm"><p class="text-xs text-indigo-100">Item dalam Order</p><p class="mt-1 text-2xl font-bold">{{ count($keranjang) }}</p></div>
            </div>
        </div>
    </section>

    @php
        $jenisPesananAktif = $jenisPesanan;
        $barangSebelumnya = $barangs->firstWhere('id', old('barang_id'));
        $warnaSebelumnya = array_filter(explode(',', (string) old('warna', '')));
        $jumlahUkuranLama = old('jumlah_ukuran', []);
        $jumlahUkuranJasaLama = old('jumlah_ukuran_jasa', []);
        $modePesanan = old('mode_pesanan', $modePesanan);
        $jasaAktif = $modePesanan !== 'barang';
    @endphp

    <section id="pilih-mode-pesanan" data-pending-sizes='@json($jumlahUkuranJasaTertunda)' class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:p-6">
        <div class="mb-4"><p class="font-semibold text-gray-900 dark:text-white">Pilih jenis pesanan</p><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Pilih sesuai barang yang dibawa pelanggan dan layanan yang dipesan.</p></div>
        <div class="grid gap-3 md:grid-cols-3">
            <label class="cursor-pointer rounded-xl border border-gray-200 p-4 transition hover:border-indigo-300 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50 dark:border-gray-700 dark:has-[:checked]:bg-indigo-950/30">
                <input type="radio" name="mode_pesanan_ui" value="barang" class="mr-2 accent-indigo-600" @checked($modePesanan === 'barang')>
                <span class="font-semibold text-gray-900 dark:text-white">Barang dari stok</span>
                <span class="mt-1 block pl-6 text-xs text-gray-500 dark:text-gray-400">Pelanggan membeli baju/barang yang tersedia.</span>
            </label>
            <label class="cursor-pointer rounded-xl border border-gray-200 p-4 transition hover:border-indigo-300 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50 dark:border-gray-700 dark:has-[:checked]:bg-indigo-950/30">
                <input type="radio" name="mode_pesanan_ui" value="barang_sablon" class="mr-2 accent-indigo-600" @checked($modePesanan === 'barang_sablon')>
                <span class="font-semibold text-gray-900 dark:text-white">Barang + sablon</span>
                <span class="mt-1 block pl-6 text-xs text-gray-500 dark:text-gray-400">Pilih baju dari stok lalu tambahkan jasa sablon.</span>
            </label>
            <label class="cursor-pointer rounded-xl border border-gray-200 p-4 transition hover:border-indigo-300 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50 dark:border-gray-700 dark:has-[:checked]:bg-indigo-950/30">
                <input type="radio" name="mode_pesanan_ui" value="makloon" class="mr-2 accent-indigo-600" @checked($modePesanan === 'makloon')>
                <span class="font-semibold text-gray-900 dark:text-white">Makloon sablon saja</span>
                <span class="mt-1 block pl-6 text-xs text-gray-500 dark:text-gray-400">Pelanggan membawa bajunya sendiri.</span>
            </label>
        </div>
    </section>

    <div id="bagian-barang" data-kasir-panel="barang-input" class="flex items-center gap-3 {{ $modePesanan === 'makloon' ? 'hidden' : '' }}">
        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m21 8-9 5-9-5M3 8l9-5 9 5v8l-9 5-9-5ZM12 13v8"/></svg></span>
        <div><h2 class="text-xl font-bold text-gray-900 dark:text-white">Pesan kaos/barang</h2><p class="text-sm text-gray-500 dark:text-gray-400">Gunakan jika pelanggan memesan produk yang tersedia di stok.</p></div>
    </div>


    {{-- Form Tambah Barang --}}
    <div data-kasir-panel="barang-input" class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:p-6 {{ $modePesanan === 'makloon' ? 'hidden' : '' }}">
        <form action="{{ route('kasir.tambah') }}" method="POST" class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @csrf
            <input type="hidden" name="mode_pesanan" id="mode-pesanan-barang" value="{{ $modePesanan }}">
            <input type="hidden" name="include_jasa" id="include-jasa-barang" value="{{ $modePesanan === 'barang_sablon' ? 1 : 0 }}">

            <div class="md:col-span-2 lg:col-span-3 flex items-start gap-3 border-b border-gray-100 pb-3 dark:border-gray-700">
                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-200">1</span>
                <div><h3 class="text-sm font-bold text-gray-900 dark:text-white">Pilih barang dari stok</h3><p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Cari lalu pilih produk yang tersedia. Nama, warna, harga, dan stok akan terlihat pada pilihan barang.</p></div>
            </div>

            <div>
                <label for="barang_picker" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Barang dari gudang <span class="text-rose-500">*</span></label>
                <div class="relative mt-1">
                    <input type="text" id="barang_picker" list="barang_list"
                           value="{{ $barangSebelumnya ? $barangSebelumnya->lokasi.' || '.$barangSebelumnya->nama_barang.' || '.$barangSebelumnya->warna.' - Rp'.number_format($barangSebelumnya->harga_satuan).' || ('.$barangSebelumnya->stok.' '.$barangSebelumnya->satuan->label().')' : '' }}"
                           class="w-full rounded-md border-gray-300 dark:border-gray-600 bg-white text-black placeholder:text-black dark:bg-gray-700 dark:text-white dark:placeholder:text-white pr-10 appearance-none"
                           placeholder="Ketik nama barang, lalu pilih hasilnya" autocomplete="off" required aria-describedby="barang_picker_help">
                    <svg class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500 dark:text-gray-300"
                         xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6" />
                    </svg>
                </div>
                <datalist id="barang_list">
                    @foreach ($barangs as $barang)
                        <option data-id="{{ $barang->id }}"
                                data-ukuran="{{ $barang->ukuran ?? '' }}"
                                data-gramasi="{{ $barang->jenis_kaos ?? '' }}"
                                value="{{ $barang->lokasi }} || {{ $barang->nama_barang }} || {{ $barang->warna }} - Rp{{ number_format($barang->harga_satuan) }} || ({{ $barang->stok }} {{ $barang->satuan->label() }})"></option>
                    @endforeach
                </datalist>
                <input type="hidden" name="barang_id" id="barang_id" value="{{ old('barang_id') }}">
                <p id="barang_picker_help" class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">Harus memilih salah satu barang yang terdaftar.</p>
                <div id="barang_ref_info" class="mt-2 text-xs text-gray-600 dark:text-gray-300 hidden">
                    <div>Ukuran barang: <span id="barang_ref_ukuran" class="font-semibold">-</span></div>
                    <div>Gramasi barang: <span id="barang_ref_gramasi" class="font-semibold">-</span></div>
                    <div id="barang_ref_warning" class="mt-1 text-amber-600 dark:text-amber-400 hidden"></div>
                </div>
            </div>

            <div>
                <label for="nama_pelanggan_barang" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" id="nama_pelanggan_barang"
                       value="{{ old('nama_pelanggan', session('kasir_nama_pelanggan', '')) }}"
                       class="w-full mt-1 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                       placeholder="Isi sekali untuk transaksi ini" required>
            </div>

            <div>
                <label for="tanggal_selesai" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Selesai</label>
                <input type="text" name="tanggal_selesai" id="tanggal_selesai"
                       value="{{ old('tanggal_selesai', session('tanggal_selesai')) }}"
                       class="w-full mt-1 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                       placeholder="dd/mm/yyyy" required>
            </div>

            <div class="md:col-span-2 lg:col-span-3 flex items-start gap-3 border-b border-gray-100 pb-3 dark:border-gray-700">
                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-violet-100 text-xs font-bold text-violet-700 dark:bg-violet-900/50 dark:text-violet-200">2</span>
                <div><h3 class="text-sm font-bold text-gray-900 dark:text-white">Sesuaikan spesifikasi pesanan</h3><p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Pilih bahan sesuai pesanan. Jenis tinta akan muncul jika pesanan mencakup jasa sablon.</p></div>
            </div>

            @if($fixedTypes['gramasi']['aktif'])<div>
                <label for="kd_gramasi" class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ $fixedTypes['gramasi']['nama'] }} <span class="text-rose-500">*</span></label>
                <select name="kd_gramasi" id="kd_gramasi" class="w-full mt-1 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white" required>
                    <option value="" disabled {{ old('kd_gramasi') ? '' : 'selected' }}>Pilih ketebalan bahan</option>
                    @foreach ($gramasi as $item)
                        <option value="{{ $item->id }}" {{ old('kd_gramasi') == $item->id ? 'selected' : '' }}>{{ $item->nama }}</option>
                    @endforeach
                </select><p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Contoh: Cotton Combed 24s atau 30s.</p>
            </div>@endif

            @if($fixedTypes['cotton']['aktif'])<div>
                <label for="kd_cotton" class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ $fixedTypes['cotton']['nama'] }} <span class="text-rose-500">*</span></label>
                <select name="kd_cotton" id="kd_cotton" class="w-full mt-1 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white" required>
                    <option value="" disabled {{ old('kd_cotton') ? '' : 'selected' }}>Pilih jenis bahan kain</option>
                    @foreach ($cotton as $item)
                        <option value="{{ $item->id }}" {{ old('kd_cotton') == $item->id ? 'selected' : '' }}>{{ $item->nama }}</option>
                    @endforeach
                </select><p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Pilih bahan yang digunakan untuk produk ini.</p>
            </div>@endif

            @if($fixedTypes['tinta']['aktif'])<div id="jenis-tinta-field" class="{{ $modePesanan !== 'barang_sablon' ? 'hidden' : '' }}">
                <label for="kd_tinta" class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ $fixedTypes['tinta']['nama'] }} <span class="text-rose-500">*</span></label>
                <select name="kd_tinta" id="kd_tinta" class="w-full mt-1 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white" {{ $modePesanan === 'barang_sablon' ? 'required' : 'disabled' }}>
                    <option value="" disabled {{ old('kd_tinta') ? '' : 'selected' }}>Pilih tinta sablon</option>
                    @foreach ($tinta as $item)
                    <option value="{{ $item->id }}" data-harga="{{ $item->harga }}" {{ old('kd_tinta') == $item->id ? 'selected' : '' }}>{{ $item->nama }}</option>
                    @endforeach
                </select><p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Pilihan tinta dapat memengaruhi biaya pesanan.</p>
            </div>@endif

            @foreach ($customJenisBarang as $jenisCustom)
                @if ($jenisCustom->variants->isNotEmpty())
                    <div>
                        <label for="custom_variant_{{ $jenisCustom->id }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ $jenisCustom->nama }} <span class="font-normal text-gray-400">(opsional)</span></label>
                        <select name="custom_variants[{{ $jenisCustom->id }}]" id="custom_variant_{{ $jenisCustom->id }}" class="w-full mt-1 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">-- Pilih {{ $jenisCustom->nama }} (opsional) --</option>
                            @foreach ($jenisCustom->variants as $variant)
                                <option value="{{ $variant->id }}" data-harga="{{ $variant->harga ?? 0 }}" @selected(old('custom_variants.'.$jenisCustom->id) == $variant->id)>{{ $variant->nama }}{{ $variant->harga ? ' · +Rp'.number_format($variant->harga, 0, ',', '.') : '' }}</option>
                            @endforeach
                        </select>
                        @if ($jenisCustom->deskripsi)<p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $jenisCustom->deskripsi }}</p>@endif
                    </div>
                @endif
            @endforeach

            <div class="md:col-span-2 lg:col-span-3">
                <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                    <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Rincian ukuran dan jumlah</label><p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Isi jumlah pada ukuran yang dipesan; boleh pilih lebih dari satu.</p></div>
                    <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-300">Total: <span id="jumlah-ukuran-total">{{ array_sum($jumlahUkuranLama ?: []) }}</span> unit</span>
                </div>
                <input type="hidden" name="jumlah" id="jumlah-barang" value="{{ array_sum($jumlahUkuranLama ?: []) }}">
                <div class="grid gap-4 lg:grid-cols-2">
                    <section class="rounded-2xl border border-indigo-100 bg-indigo-50/50 p-4 dark:border-indigo-900/60 dark:bg-indigo-950/20">
                        <h3 class="mb-3 flex items-center gap-2 text-sm font-bold text-indigo-800 dark:text-indigo-200"><span class="flex h-7 w-7 items-center justify-center rounded-lg bg-indigo-100 text-xs dark:bg-indigo-900/60">D</span>Ukuran Dewasa</h3>
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                            @foreach ($ukuranDewasa as $item)
                                @php $keyUkuran = 'dewasa:'.$item->id; @endphp
                                <label class="rounded-xl border border-indigo-100 bg-white p-3 dark:border-gray-700 dark:bg-gray-800"><span class="mb-2 block text-xs font-semibold text-gray-600 dark:text-gray-300">{{ $item->nama }}</span><input type="number" data-size-key="{{ $keyUkuran }}" name="jumlah_ukuran[{{ $keyUkuran }}]" value="{{ $jumlahUkuranLama[$keyUkuran] ?? '' }}" min="0" step="1" placeholder="0" class="jumlah-ukuran w-full rounded-lg border-gray-300 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></label>
                            @endforeach
                        </div>
                    </section>
                    <section class="rounded-2xl border border-violet-100 bg-violet-50/50 p-4 dark:border-violet-900/60 dark:bg-violet-950/20">
                        <h3 class="mb-3 flex items-center gap-2 text-sm font-bold text-violet-800 dark:text-violet-200"><span class="flex h-7 w-7 items-center justify-center rounded-lg bg-violet-100 text-xs dark:bg-violet-900/60">A</span>Ukuran Anak</h3>
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                            @foreach ($ukuranAnak as $item)
                                @php $keyUkuran = 'anak:'.$item->id; @endphp
                                <label class="rounded-xl border border-violet-100 bg-white p-3 dark:border-gray-700 dark:bg-gray-800"><span class="mb-2 block text-xs font-semibold text-gray-600 dark:text-gray-300">{{ $item->nama }}</span><input type="number" data-size-key="{{ $keyUkuran }}" name="jumlah_ukuran[{{ $keyUkuran }}]" value="{{ $jumlahUkuranLama[$keyUkuran] ?? '' }}" min="0" step="1" placeholder="0" class="jumlah-ukuran w-full rounded-lg border-gray-300 py-2 text-sm focus:border-violet-500 focus:ring-violet-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></label>
                            @endforeach
                        </div>
                    </section>
                </div>
            </div>

            <div>
                <div class="grid gap-3 sm:grid-cols-2"><div><label for="dp" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nominal DP (Rp)</label><input type="number" name="dp" id="dp" min="1" step="1" required value="{{ old('dp') }}" placeholder="Minimal 60% dari total" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"></div><div><label for="dp_persen" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Persentase DP (%)</label><div class="relative mt-1"><input type="number" name="dp_persen" id="dp_persen" min="60" max="100" step="0.01" required value="{{ old('dp_persen', 60) }}" class="w-full rounded-md border-gray-300 pr-10 dark:border-gray-600 dark:bg-gray-700 dark:text-white"><span class="absolute inset-y-0 right-3 flex items-center text-sm text-gray-400">%</span></div></div></div>
                <p class="mt-1 text-xs font-medium text-amber-700 dark:text-amber-300">Sesuai SOP, DP minimal 60% dan maksimal 100% dari total setelah diskon. Nominal dan persentase saling menghitung.</p>
            </div>

            <div>
                <label for="diskon" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Diskon (Rp)</label>
                <input type="number" name="diskon" id="diskon" min="0"
                       value="{{ old('diskon') }}"
                       class="w-full mt-1 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
            </div>

            <div>
                <label for="total_harga" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Total Harga</label>
                <input type="hidden" name="total_harga_raw" id="total_harga_raw" value="0">
                <input type="text" id="total_harga" readonly
                       class="w-full mt-1 rounded-md border-gray-300 bg-gray-100 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                       value="Rp0">
            </div>

            @if($fixedTypes['warna']['aktif'])<div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ $fixedTypes['warna']['nama'] }}</label>
                <button type="button" onclick="openModalWarna()" class="mt-2 inline-flex items-center gap-2 rounded-lg bg-indigo-50 px-4 py-2.5 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-100 dark:bg-indigo-900/30 dark:text-indigo-300">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M8 12h8M12 8v8"/></svg> Pilih Warna
                </button>
                <input type="hidden" name="warna" id="selectedWarna" value="{{ old('warna') }}">
                <div id="warnaLabel" class="text-sm mt-1 text-gray-500 dark:text-gray-300">{{ old('warna') ? 'Pilihan warna dipertahankan.' : '' }}</div>
            </div>@endif

            <div class="flex items-end">
                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-3 font-bold text-white shadow-sm transition hover:bg-emerald-700">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3h2l2 12h10l2-8H6M9 20h.01M17 20h.01"/></svg> Tambah Barang
                </button>
            </div>

        </form>
    </div>

    <div id="bagian-jasa" data-jasa-panel class="flex items-center gap-3 pt-2 {{ !$jasaAktif ? 'hidden' : '' }}">
        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-violet-600 dark:bg-violet-900/30 dark:text-violet-300"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m14.5 4.5 5 5M3 21l3.5-1 13-13a2.12 2.12 0 0 0-3-3l-13 13L3 21ZM12 7l5 5"/></svg></span>
        <div><h2 class="text-xl font-bold text-gray-900 dark:text-white">Rincian jasa sablon</h2><p class="text-sm text-gray-500 dark:text-gray-400">Isi jasa yang dipesan. Untuk makloon, cukup catat deskripsi dan total biaya tanpa rincian baju.</p></div>
    </div>

    {{-- Form Tambah Jasa Sablon --}}
    <div data-jasa-panel class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:p-6 {{ !$jasaAktif ? 'hidden' : '' }}">
        <form action="{{ route('kasir.tambahJasaSablon') }}" method="POST" class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @csrf
            <input type="hidden" name="include_jasa" value="1">
            <input type="hidden" name="mode_pesanan" id="mode-pesanan-submit" value="{{ $modePesanan }}">

            <div>
                <label for="nama-pelanggan-input-jasa" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" id="nama-pelanggan-input-jasa" value="{{ old('nama_pelanggan', session('kasir_nama_pelanggan', '')) }}"
                    class="w-full mt-1 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="Nama yang sama dengan order barang" required>
            </div>
            <div>
                <label for="jenis_jasa" id="label-jenis-jasa" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jenis Jasa</label>
                <input type="text" name="jenis_jasa" id="jenis_jasa" value="{{ old('jenis_jasa') }}"
                    class="w-full mt-1 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                    placeholder="Contoh: Sablon Kaos, Sablon Hoodie" required>
            </div>

            <div>
                <label for="harga" id="label-harga-jasa" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Harga Satuan Jasa (Rp)</label>
                <input type="number" name="harga" id="harga" min="1" value="{{ old('harga') }}"
                    class="w-full mt-1 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                    required>
                <p id="bantuan-harga-jasa" class="mt-1 text-xs text-gray-500 dark:text-gray-400">Harga per baju untuk layanan sablon.</p>
            </div>

            <div>
                <div class="grid gap-3 sm:grid-cols-2"><div><label for="dp_jasa" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nominal DP Jasa (Rp)</label><input type="number" name="dp" id="dp_jasa" min="1" step="1" value="{{ old('dp') }}" placeholder="Minimal 60% dari total jasa" class="mt-1 w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white" required></div><div><label for="dp_jasa_persen" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Persentase DP (%)</label><div class="relative mt-1"><input type="number" name="dp_persen" id="dp_jasa_persen" min="60" max="100" step="0.01" value="{{ old('dp_persen', 60) }}" class="w-full rounded-md border-gray-300 pr-10 dark:border-gray-600 dark:bg-gray-700 dark:text-white" required><span class="absolute inset-y-0 right-3 flex items-center text-sm text-gray-400">%</span></div></div></div>
                <p class="mt-1 text-xs font-medium text-amber-700 dark:text-amber-300">Sesuai SOP, DP jasa minimal 60% dan maksimal 100% dari total jasa. Nominal dan persentase saling menghitung.</p>
            </div>

            <div>
                <label for="tanggal_selesai_jasa" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Selesai</label>
                <input type="text" name="tanggal_selesai_jasa" id="tanggal_selesai_jasa" value="{{ old('tanggal_selesai_jasa', session('tanggal_selesai')) }}"
                    class="w-full mt-1 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                    placeholder="dd/mm/yyyy" required>
            </div>

            <div id="rincian-ukuran-jasa" class="md:col-span-2 lg:col-span-3 {{ $modePesanan === 'makloon' ? 'hidden' : '' }}">
                <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                    <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Rincian ukuran dan jumlah</label><p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Untuk pesanan barang + jasa, jumlah jasa mencakup barang di keranjang dan isian barang saat ini. Jika hanya memesan jasa, isi jumlah ukuran di sini.</p></div>
                    <span class="rounded-full bg-violet-50 px-3 py-1 text-xs font-semibold text-violet-700 dark:bg-violet-900/30 dark:text-violet-300">Total: <span id="jumlah-jasa-total">{{ array_sum($jumlahUkuranJasaLama ?: []) }}</span> unit</span>
                </div>
                <input type="hidden" name="jumlah" id="jumlah-jasa" value="{{ array_sum($jumlahUkuranJasaLama ?: []) }}">
                <div class="grid gap-4 lg:grid-cols-2">
                    <section class="rounded-2xl border border-indigo-100 bg-indigo-50/50 p-4 dark:border-indigo-900/60 dark:bg-indigo-950/20">
                        <h3 class="mb-3 flex items-center gap-2 text-sm font-bold text-indigo-800 dark:text-indigo-200"><span class="flex h-7 w-7 items-center justify-center rounded-lg bg-indigo-100 text-xs dark:bg-indigo-900/60">D</span>Ukuran Dewasa</h3>
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                            @foreach ($ukuranDewasa as $item)
                                @php $keyUkuran = 'dewasa:'.$item->id; @endphp
                                <label class="rounded-xl border border-indigo-100 bg-white p-3 dark:border-gray-700 dark:bg-gray-800"><span class="mb-2 block text-xs font-semibold text-gray-600 dark:text-gray-300">{{ $item->nama }}</span><input type="number" data-size-key="{{ $keyUkuran }}" name="jumlah_ukuran_jasa[{{ $keyUkuran }}]" value="{{ $jumlahUkuranJasaLama[$keyUkuran] ?? '' }}" min="0" step="1" placeholder="0" class="jumlah-ukuran-jasa w-full rounded-lg border-gray-300 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></label>
                            @endforeach
                        </div>
                    </section>
                    <section class="rounded-2xl border border-violet-100 bg-violet-50/50 p-4 dark:border-violet-900/60 dark:bg-violet-950/20">
                        <h3 class="mb-3 flex items-center gap-2 text-sm font-bold text-violet-800 dark:text-violet-200"><span class="flex h-7 w-7 items-center justify-center rounded-lg bg-violet-100 text-xs dark:bg-violet-900/60">A</span>Ukuran Anak</h3>
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                            @foreach ($ukuranAnak as $item)
                                @php $keyUkuran = 'anak:'.$item->id; @endphp
                                <label class="rounded-xl border border-violet-100 bg-white p-3 dark:border-gray-700 dark:bg-gray-800"><span class="mb-2 block text-xs font-semibold text-gray-600 dark:text-gray-300">{{ $item->nama }}</span><input type="number" data-size-key="{{ $keyUkuran }}" name="jumlah_ukuran_jasa[{{ $keyUkuran }}]" value="{{ $jumlahUkuranJasaLama[$keyUkuran] ?? '' }}" min="0" step="1" placeholder="0" class="jumlah-ukuran-jasa w-full rounded-lg border-gray-300 py-2 text-sm focus:border-violet-500 focus:ring-violet-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></label>
                            @endforeach
                        </div>
                    </section>
                </div>
            </div>

            <div class="flex items-end lg:col-span-3">
                <button type="submit" id="tambah-jasa-button" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-violet-600 px-4 py-3 font-bold text-white shadow-sm transition hover:bg-violet-700">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg><span>Tambah Jasa</span>
                </button>
            </div>
        </form>
    </div>


    {{-- Tabel Keranjang --}}
    <div data-kasir-panel="barang" class="overflow-hidden rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:p-6">
        <div class="mb-5 flex items-center justify-between"><div><h4 class="text-lg font-bold text-gray-900 dark:text-white">Keranjang Order</h4><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Barang stok dan jasa sablon yang akan masuk ke satu order dan nota.</p></div><span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-300">{{ count($keranjang) }} baris</span></div>

        @if(count($keranjang))
        {{-- Form Simpan Transaksi --}}
        <form action="{{ route('kasir.simpan') }}" method="POST">
            @csrf

            {{-- Dropdown Member --}}
            <div class="mb-4">
                <label for="member_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Pilih Member (Opsional)</label>
                <select name="member_id" id="member_id"
                        class="select2-member w-full mt-1 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        <option value="">-- Bukan Member --</option>
                    @foreach ($members as $member)
                        <option value="{{ $member->id }}" data-nama="{{ $member->nama }}" data-telepon="{{ $member->telepon }}" data-points="{{ $member->point?->total_point ?? 0 }}" @selected((string) old('member_id', request('member_id')) === (string) $member->id)>{{ $member->nama }} - {{ $member->telepon }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4 rounded-xl border border-violet-200 bg-violet-50/70 p-4 dark:border-violet-900/60 dark:bg-violet-950/20">
                <label for="poin_ditukar" class="block text-sm font-semibold text-violet-950 dark:text-violet-100">Tukar poin menjadi diskon <span class="font-normal text-gray-500">(opsional)</span></label>
                <div class="mt-2 grid gap-3 sm:grid-cols-2">
                    <div><input type="number" name="poin_ditukar" id="poin_ditukar" min="0" step="1" value="{{ old('poin_ditukar', 0) }}" class="w-full rounded-lg border-violet-200 bg-white dark:border-gray-600 dark:bg-gray-800 dark:text-white" placeholder="Jumlah poin"><p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Saldo tersedia: <strong id="poin-tersedia">0 poin</strong></p><p class="mt-1 text-xs text-violet-700 dark:text-violet-300">Sisa setelah ditukar: <strong id="sisa-poin-checkout">0 poin</strong></p></div>
                    <div class="rounded-lg bg-white px-3 py-2 dark:bg-gray-800"><p class="text-xs text-gray-500 dark:text-gray-400">Nilai potongan</p><p id="nilai-diskon-poin" class="mt-1 font-bold text-violet-700 dark:text-violet-300">Rp0</p></div>
                </div>
                <p class="mt-2 text-xs leading-5 text-violet-800 dark:text-violet-200">{{ $nilaiPerPoin > 0 ? 'Konversi mengikuti Pengaturan Poin: 1 poin = Rp'.number_format($nilaiPerPoin, 0, ',', '.') . '. Poin baru diperoleh setelah order lunas.' : 'Pengaturan poin belum tersedia; penukaran poin belum dapat digunakan.' }}</p>
                <x-input-error :messages="$errors->get('poin_ditukar')" class="mt-2" />
            </div>

            {{-- Nama Pelanggan --}}
            <div class="mb-4">
                <label for="nama_pelanggan" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" id="nama_pelanggan"
                    value="{{ old('nama_pelanggan', session('kasir_nama_pelanggan', '')) }}"
                    class="w-full mt-1 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                    placeholder="Masukkan nama pelanggan" required>
            </div>

            <div class="mb-4">
                <label for="no_whatsapp_transaksi" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nomor WhatsApp <span class="text-red-500">*</span></label>
                <input type="tel" name="no_whatsapp" id="no_whatsapp_transaksi"
                    value="{{ old('no_whatsapp') }}"
                    class="w-full mt-1 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                    placeholder="08xxxxxxxxxx" required maxlength="30">
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Wajib diisi agar nota dapat dikirim melalui WhatsApp.</p>
            </div>


            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-300 mb-4">
                <thead class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-white">
                    <tr>
                        <th class="px-4 py-2">No</th>
                        <th class="px-4 py-2">Barang</th>
                        <th class="px-4 py-2">Jumlah</th>
                        <th class="px-4 py-2">Harga / Biaya</th>
                        <th class="px-4 py-2">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach($keranjang as $index => $item)
                        @php $total += $item['subtotal']; @endphp
                        <tr class="bg-white dark:bg-gray-800">
                            <td class="px-4 py-2 align-top">{{ $index + 1 }}</td>
                            <td class="px-4 py-2 align-top"><span class="font-semibold">{{ $item['nama'] }}</span><span class="mt-1 block text-xs {{ !empty($item['is_jasa']) ? 'text-violet-600' : 'text-gray-400' }}">{{ !empty($item['is_makloon']) ? 'Makloon sablon · baju dibawa pelanggan' : (!empty($item['is_jasa']) ? 'Jasa sablon · '.$item['ukuran'].' ('.ucfirst($item['kategori_ukuran']).')' : 'Barang dari stok · '.$item['ukuran'].' ('.ucfirst($item['kategori_ukuran']).')') }}</span></td>
                            <td class="px-4 py-2 align-top">{{ !empty($item['is_makloon']) ? '1 layanan' : $item['jumlah'] }}</td>
                            <td class="px-4 py-2 align-top">Rp{{ number_format($item['harga']) }}</td>
                            @php
                                $subtotalBersih = $item['subtotal'];
                            @endphp
                            <td class="px-4 py-2 align-top">Rp{{ number_format($subtotalBersih) }}</td>
                        <tr class="bg-gray-50 dark:bg-gray-900 text-xs text-gray-600 dark:text-gray-300">
                            <td colspan="5" class="px-4 pb-2 pt-0">
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                            @if(!empty($item['is_jasa']))
                                <div><strong>Layanan:</strong> {{ $item['nama'] }}</div>
                            @endif
                            @if(!empty($item['tinta']))
                                        <div><strong>Tinta:</strong> {{ $item['tinta'] }} (Rp{{ number_format($item['tinta_harga']) }})</div>
                                    @endif
                                    @if(!empty($item['warna']))
                                        <div><strong>Warna:</strong> {{ implode(', ', $item['warna']) }} (Rp{{ number_format($item['warna_harga']) }})</div>
                                    @endif
                                    @if(!empty($item['gramasi']))
                                        <div><strong>Gramasi:</strong> {{ $item['gramasi'] }}</div>
                                    @endif
                                    @if(!empty($item['cotton']))
                                        <div><strong>Cotton:</strong> {{ $item['cotton'] }}</div>
                                    @endif
                                    @foreach(($item['custom_variants'] ?? []) as $customVariant)
                                        <div><strong>{{ $customVariant['category_name'] }}:</strong> {{ $customVariant['variant_name'] }}@if(!empty($customVariant['harga'])) (Rp{{ number_format($customVariant['harga']) }})@endif</div>
                                    @endforeach
                                    @if(!empty($item['ukuran']))
                                        <div><strong>Ukuran:</strong> {{ $item['ukuran'] }} ({{ ucfirst($item['kategori_ukuran']) }})</div>
                                    @endif
                                    @if(!empty($item['diskon']))
                                        <div><strong>Diskon:</strong> Rp{{ number_format($item['diskon']) }}</div>
                                    @endif
                                    {{-- @if(!empty($item['dp']))
                                        <div><strong>DP:</strong> Rp{{ number_format($item['dp']) }}</div>
                                    @endif --}}
                                </div>
                            </td>
                        </tr>
                    @endforeach

                </tbody>
                <tfoot>
                    @php
                        $total = 0;
                        $totalDP = 0;
                        $totalDiskon = 0;

                        foreach ($keranjang as $item) {
                            $hargaBarang = $item['harga'] ?? 0;
                            $hargaWarna = $item['warna_harga'] ?? 0;
                            $jumlah = $item['jumlah'] ?? 0;

                            $subtotal = ($hargaBarang + ($item['tinta_harga'] ?? 0) + $hargaWarna + ($item['custom_harga'] ?? 0)) * $jumlah;
                            $total += $subtotal;

                            $totalDP += $item['dp'] ?? 0;
                            $totalDiskon += $item['diskon'] ?? 0;
                        }

                        $sisaBayar = $total - $totalDP - $totalDiskon;
                    @endphp

                    <tr class="bg-gray-100 dark:bg-gray-700 font-semibold">
                        <td colspan="4" class="px-4 py-2 text-right">Total</td>
                        <td class="px-4 py-2 text-red-600">Rp{{ number_format($total) }}</td>
                    </tr>

                    <tr class="bg-gray-100 dark:bg-gray-700 font-semibold">
                        <td colspan="4" class="px-4 py-2 text-right">Total Diskon</td>
                        <td class="px-4 py-2 text-green-600">Rp{{ number_format($totalDiskon) }}</td>
                    </tr>

                    <tr class="bg-gray-100 dark:bg-gray-700 font-semibold">
                        <td colspan="4" class="px-4 py-2 text-right">Total DP</td>
                        <td class="px-4 py-2 text-blue-600">Rp{{ number_format($totalDP) }}</td>
                    </tr>

                    <tr class="bg-gray-100 dark:bg-gray-700 font-semibold">
                        <td colspan="4" class="px-4 py-2 text-right">Sisa Bayar</td>
                        <td class="px-4 py-2 text-orange-600">
                            Rp{{ number_format($sisaBayar > 0 ? $sisaBayar : 0) }}
                        </td>
                    </tr>
                </tfoot>

            </table>

            <div class="flex flex-col md:flex-row justify-between items-center mt-4 gap-2">
                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-indigo-600 px-5 py-3 font-bold text-white shadow-sm hover:bg-indigo-700 md:w-auto">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg> Simpan Transaksi
                </button>

                {{-- Tombol Reset Keranjang (Kanan) --}}
            </form> {{-- <-- Ini penutup form kasir.simpan, letaknya harus di sini --}}

            <form action="{{ route('kasir.reset') }}" method="POST" onsubmit="return confirm('Kosongkan keranjang?')" class="w-full md:w-auto">
                @csrf
                <button type="submit" class="w-full rounded-lg border border-red-200 bg-white px-4 py-2.5 font-semibold text-red-600 hover:bg-red-50 md:w-auto dark:border-red-900 dark:bg-gray-800 dark:hover:bg-red-900/20">
                    Reset Keranjang
                </button>
            </form>
        @else
            <div class="rounded-xl border border-dashed border-gray-300 px-6 py-10 text-center dark:border-gray-600"><svg class="mx-auto h-10 w-10 text-gray-300 dark:text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 3h2l2 12h10l2-8H6M9 20h.01M17 20h.01"/></svg><p class="mt-3 font-semibold text-gray-600 dark:text-gray-300">Keranjang barang masih kosong</p><p class="mt-1 text-sm text-gray-400">Pilih barang pada formulir di atas untuk memulai.</p></div>
        @endif
    </div>


</div>

<div id="warnaModal" class="fixed inset-0 z-[1000] hidden flex items-center justify-center bg-gray-950/60 p-4 backdrop-blur-sm">
    <div class="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl dark:bg-gray-800">
        <div class="border-b border-gray-100 px-6 py-5 dark:border-gray-700"><h3 class="text-lg font-bold text-gray-900 dark:text-white">Pilih Jenis Warna</h3><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Anda dapat memilih lebih dari satu jenis warna.</p></div>
        <div class="max-h-72 space-y-2 overflow-y-auto p-6">
            @foreach($jenisWarna as $warna)
                <label class="flex cursor-pointer items-center justify-between rounded-xl border border-gray-200 p-3 transition hover:border-indigo-300 hover:bg-indigo-50/50 dark:border-gray-700 dark:hover:bg-gray-700">
                    <span class="flex items-center gap-3"><input type="checkbox" class="warna-checkbox rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" value="{{ $warna->id }}" data-nama="{{ $warna->nama }}" data-harga="{{ $warna->harga }}" {{ in_array((string) $warna->id, $warnaSebelumnya, true) ? 'checked' : '' }}><span class="text-sm font-semibold text-gray-700 dark:text-white">{{ $warna->nama }}</span></span>
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">+Rp{{ number_format($warna->harga) }}</span>
                </label>
            @endforeach
        </div>
        <div class="flex justify-end gap-3 border-t border-gray-100 px-6 py-4 dark:border-gray-700">
            <button type="button" onclick="closeModalWarna()" class="rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">Batal</button>
            <button type="button" onclick="simpanWarna()" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">Gunakan Warna</button>
        </div>
    </div>
</div>


<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<style>
    #barang_picker::-webkit-calendar-picker-indicator {
        display: none !important;
        -webkit-appearance: none;
    }

    .kasir-workspace label {
        font-weight: 600;
    }

    .kasir-workspace table {
        border-collapse: separate;
        border-spacing: 0;
        overflow: hidden;
        border: 1px solid rgb(229 231 235);
        border-radius: 0.75rem;
    }

    .dark .kasir-workspace table {
        border-color: rgb(55 65 81);
    }

    .kasir-workspace tbody > tr {
        border-color: rgb(243 244 246);
    }

    .kasir-workspace .select2-container .select2-selection--single {
        height: 42px;
        border-color: rgb(209 213 219);
        border-radius: 0.5rem;
        padding-top: 6px;
    }

    .kasir-workspace .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px;
    }

    .dark .kasir-workspace .select2-container .select2-selection--single {
        border-color: rgb(75 85 99);
        background: rgb(31 41 55);
    }

    .dark .kasir-workspace .select2-selection__rendered {
        color: white !important;
    }
</style>

<script>
    const formTambahBarang = document.querySelector('form[action="{{ route('kasir.tambah') }}"]');
    const barangPickerInput = document.getElementById('barang_picker');
    const barangOptions = Array.from(document.querySelectorAll('#barang_list option'));
    const barangSelect = document.getElementById('barang_id');
    const gramasiSelect = document.getElementById('kd_gramasi');
    const barangRefInfo = document.getElementById('barang_ref_info');
    const barangRefUkuran = document.getElementById('barang_ref_ukuran');
    const barangRefGramasi = document.getElementById('barang_ref_gramasi');
    const barangRefWarning = document.getElementById('barang_ref_warning');
    const jumlahInput = document.getElementById('jumlah-barang');
    const totalHargaInput = document.getElementById('total_harga');
    const tintaSelect = document.getElementById('kd_tinta');
    const tintaField = document.getElementById('jenis-tinta-field');
    const customVariantSelects = Array.from(document.querySelectorAll('select[name^="custom_variants["]'));
    const diskonInput = document.getElementById('diskon');
    const dpInput = document.getElementById('dp');
    const dpPersenInput = document.getElementById('dp_persen');
    let dpMode = @json(old('dp') !== null && old('dp') !== '' ? 'rupiah' : 'persen');

    // Data dari Blade ke JS
    const barangHarga = {
        @foreach ($barangs as $barang)
            "{{ $barang->id }}": {{ $barang->harga_satuan }},
        @endforeach
    };

    const tintaHarga = {
        @foreach ($tinta as $item)
            "{{ $item->id }}": {{ $item->harga }},
        @endforeach
    };

    const warnaHarga = {
        @foreach ($jenisWarna as $item)
            "{{ $item->id }}": {{ $item->harga }},
        @endforeach
    };

    function updateTotalHarga() {
        const barangId = barangSelect.value;
        const jumlah = parseInt(jumlahInput.value) || 0;
        const hargaBarang = barangHarga[barangId] || 0;
        const hargaTinta = tintaHarga[tintaSelect?.value] || 0;

        const warnaTerpilih = document.getElementById('selectedWarna').value.split(',').filter(id => id !== '');
        let totalWarna = 0;

        warnaTerpilih.forEach(id => {
            totalWarna += (warnaHarga[id] || 0) * jumlah; // dikali jumlah
        });

        const hargaCustom = customVariantSelects.reduce((total, select) => {
            const option = select.selectedOptions[0];
            return total + (Number(option?.dataset.harga) || 0) * jumlah;
        }, 0);

        const total = ((hargaBarang + hargaTinta) * jumlah) + totalWarna + hargaCustom;

        const diskon = Number(diskonInput?.value) || 0;
        const totalSetelahDiskon = Math.max(0, total - diskon);
        let dpNominal = Number(dpInput?.value) || 0;
        if (dpMode === 'persen') {
            const persen = Number(dpPersenInput?.value) || 0;
            dpNominal = Math.round(totalSetelahDiskon * persen / 100);
            if (dpInput) dpInput.value = dpNominal || '';
        } else {
            if (dpNominal > totalSetelahDiskon) {
                dpNominal = Math.floor(totalSetelahDiskon);
                if (dpInput) dpInput.value = dpNominal || '';
            }
            if (dpPersenInput) dpPersenInput.value = totalSetelahDiskon > 0 && dpNominal > 0
                ? ((dpNominal / totalSetelahDiskon) * 100).toFixed(2).replace(/\.00$/, '')
                : '';
        }

        totalHargaInput.value = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR'
        }).format(total);

        const rawInput = document.getElementById('total_harga_raw');
        if (rawInput) rawInput.value = total;
    }

    function normalizeText(value) {
        return (value || '').toString().trim().toLowerCase();
    }

    function findOptionByText(selectEl, text) {
        if (!selectEl || !text) return null;
        const target = normalizeText(text);
        return Array.from(selectEl.options).find(opt => normalizeText(opt.textContent) === target);
    }

    function updateBarangRefWarning() {
        if (!barangRefWarning || !barangRefInfo || barangRefInfo.classList.contains('hidden')) return;

        const refUkuran = normalizeText(barangRefUkuran?.textContent === '-' ? '' : barangRefUkuran?.textContent);
        const refGramasi = normalizeText(barangRefGramasi?.textContent === '-' ? '' : barangRefGramasi?.textContent);
        const inputGramasi = normalizeText(
            gramasiSelect?.selectedOptions?.[0]?.textContent && gramasiSelect.value
                ? gramasiSelect.selectedOptions[0].textContent
                : ''
        );

        const warnings = [];
        if (refGramasi && inputGramasi && refGramasi !== inputGramasi) {
            warnings.push('Gramasi input berbeda dengan gramasi barang.');
        }

        if (warnings.length) {
            barangRefWarning.textContent = warnings.join(' ');
            barangRefWarning.classList.remove('hidden');
        } else {
            barangRefWarning.textContent = '';
            barangRefWarning.classList.add('hidden');
        }
    }

    function applyBarangReference(selectedOption) {
        if (!selectedOption) {
            barangRefInfo?.classList.add('hidden');
            if (barangRefUkuran) barangRefUkuran.textContent = '-';
            if (barangRefGramasi) barangRefGramasi.textContent = '-';
            if (barangRefWarning) {
                barangRefWarning.textContent = '';
                barangRefWarning.classList.add('hidden');
            }
            return;
        }

        const refUkuran = selectedOption.dataset.ukuran || '-';
        const refGramasi = selectedOption.dataset.gramasi || '-';
        if (barangRefUkuran) barangRefUkuran.textContent = refUkuran;
        if (barangRefGramasi) barangRefGramasi.textContent = refGramasi;
        barangRefInfo?.classList.remove('hidden');

        const matchGramasi = findOptionByText(gramasiSelect, refGramasi);
        if (matchGramasi) {
            gramasiSelect.value = matchGramasi.value;
        }

        updateBarangRefWarning();
    }

    function syncBarangIdFromPicker() {
        if (!barangPickerInput || !barangSelect) return;

        const selected = barangOptions.find(option => option.value === barangPickerInput.value);
        barangSelect.value = selected ? selected.dataset.id : '';
        applyBarangReference(selected || null);
        updateTotalHarga();
    }

    // Perbarui jumlah dan estimasi berdasarkan seluruh ukuran yang diisi.
    const jumlahUkuranInputs = Array.from(document.querySelectorAll('.jumlah-ukuran'));
    const jumlahUkuranTotal = document.getElementById('jumlah-ukuran-total');
    const modePesananRadios = Array.from(document.querySelectorAll('input[name="mode_pesanan_ui"]'));
    const barangInputPanels = Array.from(document.querySelectorAll('[data-kasir-panel="barang-input"]'));
    const formBarang = document.querySelector('form[action="{{ route('kasir.tambah') }}"]');
    const jasaPanelElements = Array.from(document.querySelectorAll('[data-jasa-panel]'));
    const jasaForm = document.querySelector('form[action="{{ route('kasir.tambahJasaSablon') }}"]');
    const includeJasaBarangInput = document.getElementById('include-jasa-barang');
    const modePesananBarangInput = document.getElementById('mode-pesanan-barang');
    const modePesananSubmit = document.getElementById('mode-pesanan-submit');
    const rincianUkuranJasa = document.getElementById('rincian-ukuran-jasa');
    const labelHargaJasa = document.getElementById('label-harga-jasa');
    const bantuanHargaJasa = document.getElementById('bantuan-harga-jasa');
    const labelJenisJasa = document.getElementById('label-jenis-jasa');
    const namaPelangganJasa = document.getElementById('nama-pelanggan-input-jasa');
    const jenisJasaInput = document.getElementById('jenis_jasa');
    const tambahJasaButton = document.querySelector('#tambah-jasa-button span');
    let currentOrderMode = @json($modePesanan);
    const jumlahJasaTertunda = @json($jumlahUkuranJasaTertunda);
    function hitungJumlahUkuran() {
        const total = jumlahUkuranInputs.reduce((sum, input) => sum + (parseInt(input.value, 10) || 0), 0);
        jumlahInput.value = total;
        if (jumlahUkuranTotal) jumlahUkuranTotal.textContent = total;
        updateTotalHarga();
        syncJasaSizes();
    }
    jumlahUkuranInputs.forEach(input => input.addEventListener('input', hitungJumlahUkuran));
    const jumlahUkuranJasaInputs = Array.from(document.querySelectorAll('.jumlah-ukuran-jasa'));
    const jumlahJasaInput = document.getElementById('jumlah-jasa');
    const jumlahJasaTotal = document.getElementById('jumlah-jasa-total');
    const hargaJasaInput = document.getElementById('harga');
    const dpJasaInput = document.getElementById('dp_jasa');
    const dpJasaPersenInput = document.getElementById('dp_jasa_persen');
    let dpJasaMode = @json(old('dp') !== null && old('dp') !== '' ? 'rupiah' : 'persen');
    function updateDpJasa() {
        const jumlah = currentOrderMode === 'makloon'
            ? 1
            : jumlahUkuranJasaInputs.reduce((sum, input) => sum + (parseInt(input.value, 10) || 0), 0);
        const totalJasa = jumlah * (Number(hargaJasaInput?.value) || 0);
        let dpNominal = Number(dpJasaInput?.value) || 0;
        if (dpJasaMode === 'persen') {
            const persen = Number(dpJasaPersenInput?.value) || 0;
            dpNominal = Math.round(totalJasa * persen / 100);
            if (dpJasaInput) dpJasaInput.value = dpNominal || '';
        } else {
            if (dpNominal > totalJasa) {
                dpNominal = Math.floor(totalJasa);
                if (dpJasaInput) dpJasaInput.value = dpNominal || '';
            }
            if (dpJasaPersenInput) dpJasaPersenInput.value = totalJasa > 0 && dpNominal > 0
                ? ((dpNominal / totalJasa) * 100).toFixed(2).replace(/\.00$/, '')
                : '';
        }
    }
    function hitungJumlahUkuranJasa() {
        const total = jumlahUkuranJasaInputs.reduce((sum, input) => sum + (parseInt(input.value, 10) || 0), 0);
        if (jumlahJasaInput) jumlahJasaInput.value = total;
        if (jumlahJasaTotal) jumlahJasaTotal.textContent = total;
        updateDpJasa();
    }
    function syncJasaSizes() {
        if (currentOrderMode !== 'barang_sablon') return;
        const jumlahBarangBaru = {};
        jumlahUkuranInputs.forEach(input => {
            const key = input.dataset.sizeKey;
            jumlahBarangBaru[key] = (jumlahBarangBaru[key] || 0) + (parseInt(input.value, 10) || 0);
        });
        const adaUkuranBarang = Object.values(jumlahJasaTertunda).some(jumlah => Number(jumlah) > 0)
            || Object.values(jumlahBarangBaru).some(jumlah => jumlah > 0);

        jumlahUkuranJasaInputs.forEach(input => {
            const key = input.dataset.sizeKey;
            if (adaUkuranBarang) {
                input.value = (Number(jumlahJasaTertunda[key]) || 0) + (jumlahBarangBaru[key] || 0);
                input.readOnly = true;
                input.classList.add('bg-gray-100', 'dark:bg-gray-700');
            } else {
                input.readOnly = false;
                input.classList.remove('bg-gray-100', 'dark:bg-gray-700');
            }
        });
        hitungJumlahUkuranJasa();
    }
    function setModePesanan(mode) {
        currentOrderMode = mode;
        const makloon = mode === 'makloon';
        const barangSablon = mode === 'barang_sablon';
        const jasaAktif = barangSablon || makloon;

        barangInputPanels.forEach(panel => panel.classList.toggle('hidden', makloon));
        formBarang?.querySelectorAll('input, select, textarea, button').forEach(control => {
            control.disabled = makloon;
        });
        jasaPanelElements.forEach(panel => panel.classList.toggle('hidden', !jasaAktif));
        if (rincianUkuranJasa) rincianUkuranJasa.classList.toggle('hidden', makloon);
        if (modePesananSubmit) modePesananSubmit.value = mode;
        if (modePesananBarangInput) modePesananBarangInput.value = mode;
        if (includeJasaBarangInput) includeJasaBarangInput.value = barangSablon ? '1' : '0';
        modePesananRadios.forEach(radio => { radio.checked = radio.value === mode; });

        if (tintaField) tintaField.classList.toggle('hidden', !barangSablon);
        if (tintaSelect) {
            tintaSelect.disabled = !barangSablon;
            tintaSelect.required = barangSablon;
            if (!barangSablon) tintaSelect.value = '';
        }
        jasaForm?.querySelectorAll('input, select, textarea, button').forEach(control => {
            if (control.type !== 'hidden') control.disabled = !jasaAktif;
        });
        jumlahUkuranJasaInputs.forEach(input => {
            input.disabled = !jasaAktif || makloon;
        });

        if (labelHargaJasa) labelHargaJasa.textContent = makloon ? 'Total Biaya Makloon (Rp)' : 'Harga Satuan Jasa (Rp)';
        if (bantuanHargaJasa) bantuanHargaJasa.textContent = makloon
            ? 'Masukkan total biaya sablon untuk seluruh baju yang dibawa pelanggan.'
            : 'Harga per baju untuk layanan sablon.';
        if (labelJenisJasa) labelJenisJasa.textContent = makloon ? 'Deskripsi Layanan Makloon' : 'Jenis Jasa';
        if (hargaJasaInput) hargaJasaInput.placeholder = makloon ? 'Total biaya makloon' : 'Harga per baju';
        if (namaPelangganJasa) namaPelangganJasa.placeholder = makloon ? 'Nama pelanggan' : 'Nama yang sama dengan order barang';
        if (jenisJasaInput) jenisJasaInput.placeholder = makloon ? 'Contoh: Makloon sablon plastisol' : 'Contoh: Sablon Kaos, Sablon Hoodie';
        if (tambahJasaButton) tambahJasaButton.textContent = makloon ? 'Tambah Makloon ke Keranjang' : 'Tambah Jasa';
        if (jumlahJasaInput) jumlahJasaInput.value = makloon ? 1 : '';
        if (makloon) {
            jumlahUkuranJasaInputs.forEach(input => {
                input.readOnly = false;
                input.classList.remove('bg-gray-100', 'dark:bg-gray-700');
            });
        }
        if (barangSablon) syncJasaSizes();
        updateTotalHarga();
        updateDpJasa();
    }
    jumlahUkuranJasaInputs.forEach(input => input.addEventListener('input', hitungJumlahUkuranJasa));
    if (hargaJasaInput) hargaJasaInput.addEventListener('input', updateDpJasa);
    if (dpJasaInput) dpJasaInput.addEventListener('input', () => { dpJasaMode = 'rupiah'; updateDpJasa(); });
    if (dpJasaPersenInput) dpJasaPersenInput.addEventListener('input', () => { dpJasaMode = 'persen'; updateDpJasa(); });
    [dpPersenInput, dpJasaPersenInput].filter(Boolean).forEach(input => {
        input.addEventListener('input', () => input.setCustomValidity(''));
        input.addEventListener('invalid', () => {
            input.setCustomValidity('DP harus berada di antara 60% dan 100% sesuai SOP.');
        });
    });
    modePesananRadios.forEach(radio => radio.addEventListener('change', () => setModePesanan(radio.value)));
    setModePesanan(currentOrderMode);
    hitungJumlahUkuranJasa();

    // Event listener
    tintaSelect?.addEventListener('change', updateTotalHarga);
    customVariantSelects.forEach(select => select.addEventListener('change', updateTotalHarga));
    if (diskonInput) diskonInput.addEventListener('input', updateTotalHarga);
    if (dpInput) dpInput.addEventListener('input', () => { dpMode = 'rupiah'; updateTotalHarga(); });
    if (dpPersenInput) dpPersenInput.addEventListener('input', () => { dpMode = 'persen'; updateTotalHarga(); });
    if (barangPickerInput) {
        barangPickerInput.addEventListener('change', syncBarangIdFromPicker);
        barangPickerInput.addEventListener('input', function () {
            barangPickerInput.setCustomValidity('');
            syncBarangIdFromPicker();
        });
        barangPickerInput.addEventListener('invalid', function () {
            if (!barangSelect.value) {
                barangPickerInput.setCustomValidity('Pilih barang yang tersedia dari daftar, bukan hanya mengetik namanya.');
            }
        });
        barangPickerInput.addEventListener('focus', function () {
            barangPickerInput.placeholder = 'Ketik nama/lokasi/warna barang...';
        });
        barangPickerInput.addEventListener('blur', function () {
            if (!barangPickerInput.value.trim()) {
                barangPickerInput.placeholder = '-- Pilih Barang --';
            }
        });
    }
    if (gramasiSelect) gramasiSelect.addEventListener('change', updateBarangRefWarning);
    if (formTambahBarang) {
        formTambahBarang.addEventListener('submit', function (e) {
            syncBarangIdFromPicker();
            if (!barangSelect.value) {
                e.preventDefault();
                alert('Barang belum valid. Pilih barang dari daftar yang muncul.');
                barangPickerInput.focus();
            }
        });
    }

    // Pulihkan pilihan form setelah server menolak input, misalnya DP kurang dari batas minimum.
    if (barangSelect?.value) {
        const barangLama = barangOptions.find(option => option.dataset.id === barangSelect.value);
        if (barangLama) {
            barangPickerInput.value = barangLama.value;
            applyBarangReference(barangLama);
            if (gramasiSelect) gramasiSelect.value = @json(old('kd_gramasi', '')) || gramasiSelect.value;
        }
    }
    const warnaTerpilihAwal = Array.from(document.querySelectorAll('.warna-checkbox:checked'));
    if (warnaTerpilihAwal.length) {
        document.getElementById('warnaLabel').innerText = 'Warna dipilih: ' + warnaTerpilihAwal.map(input => input.dataset.nama).join(', ');
    }
    hitungJumlahUkuran();

    // Flatpickr
    flatpickr("#tanggal_selesai", {
        dateFormat: "d/m/Y",
        defaultDate: @json(old('tanggal_selesai')) || new Date(),
    });

    flatpickr("#tanggal_selesai_jasa", {
        dateFormat: "d/m/Y",
        defaultDate: @json(old('tanggal_selesai_jasa', session('tanggal_selesai'))) || new Date(),
    });

    // Select2 & Member autofill
    document.addEventListener('DOMContentLoaded', function () {
        // Inisialisasi select2
        $('.select2-member').select2({
            placeholder: "-- Pilih Member --",
            allowClear: true,
            width: '100%'
        });

        // Ketika member dipilih, isi otomatis nama pelanggan
        $('#member_id').on('change', function () {
            updateNamaPelanggan();
        });

    });

    document.addEventListener('DOMContentLoaded', function () {
        const memberSelect = document.getElementById('member_id');
        const namaInput = document.getElementById('nama_pelanggan');
        const whatsappInput = document.getElementById('no_whatsapp_transaksi');
        const poinInput = document.getElementById('poin_ditukar');
        const poinTersediaLabel = document.getElementById('poin-tersedia');
        const sisaPoinLabel = document.getElementById('sisa-poin-checkout');
        const diskonPoinLabel = document.getElementById('nilai-diskon-poin');
        const nilaiPerPoin = Number(@json($nilaiPerPoin));
        let whatsappDiubahManual = @json(old('no_whatsapp') !== null && old('no_whatsapp') !== '');
        if (!memberSelect || !namaInput) return;
        whatsappInput?.addEventListener('input', () => { whatsappDiubahManual = true; });

        function updateTampilanPoin() {
            const option = memberSelect.options[memberSelect.selectedIndex];
            const tersedia = Number.parseInt(option?.dataset.points || '0', 10) || 0;
            const ditukar = Math.max(0, Number.parseInt(poinInput?.value || '0', 10) || 0);
            if (poinInput) poinInput.max = tersedia;
            poinTersediaLabel.textContent = new Intl.NumberFormat('id-ID').format(tersedia) + ' poin';
            sisaPoinLabel.textContent = new Intl.NumberFormat('id-ID').format(Math.max(0, tersedia - ditukar)) + ' poin';
            diskonPoinLabel.textContent = 'Rp' + new Intl.NumberFormat('id-ID').format(Math.round(ditukar * nilaiPerPoin));
        }

        function updateNamaPelanggan() {
            const selectedOption = memberSelect.options[memberSelect.selectedIndex];
            const nama = selectedOption.getAttribute('data-nama');
            const telepon = selectedOption.getAttribute('data-telepon');

            if (memberSelect.value !== "") {
                namaInput.value = nama || "";
                namaInput.readOnly = true;
                if (whatsappInput && !whatsappDiubahManual) whatsappInput.value = telepon || "";
            } else {
                namaInput.readOnly = false;
            }
        }

        memberSelect.addEventListener('change', updateNamaPelanggan);
        memberSelect.addEventListener('change', updateTampilanPoin);
        poinInput?.addEventListener('input', updateTampilanPoin);
        updateNamaPelanggan(); // Panggil saat pertama kali halaman load
        updateTampilanPoin();
    });

    // Modal Warna
    function openModalWarna() {
        document.getElementById('warnaModal').classList.remove('hidden');
    }

    function closeModalWarna() {
        document.getElementById('warnaModal').classList.add('hidden');
    }

    function simpanWarna() {
        const checkboxes = document.querySelectorAll('.warna-checkbox:checked');
        const ids = [];
        const labels = [];

        checkboxes.forEach(cb => {
            ids.push(cb.value);
            labels.push(cb.dataset.nama);
        });

        document.getElementById('selectedWarna').value = ids.join(',');
        document.getElementById('warnaLabel').innerText = 'Warna Dipilih: ' + labels.join(', ');
        closeModalWarna();
        updateTotalHarga();
    }
</script>



@endsection
