@extends('layouts.app')

@section('content')
<div class="w-full space-y-6">
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-700 via-teal-700 to-cyan-800 px-6 py-7 text-white shadow-lg sm:px-8">
        <div class="absolute -right-16 -top-20 h-56 w-56 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-20 right-32 h-44 w-44 rounded-full border border-white/10"></div>
        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <span class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-emerald-100">Analitik Penjualan</span>
                <h1 class="mt-3 text-2xl font-bold sm:text-3xl">Rekap Penjualan</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-emerald-100/80">Pantau volume barang, omzet, pembayaran, dan piutang berdasarkan periode yang Anda tentukan.</p>
            </div>
            <a href="{{ route('laporan.export.excel', request()->query()) }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-emerald-800 shadow-md transition hover:-translate-y-0.5 hover:bg-emerald-50">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M8 13l3 3 5-5M11 16V9"/></svg>
                Export Excel
            </a>
        </div>
    </section>

    <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach([
            ['label' => 'Total Order', 'value' => number_format($rekap['total_order'], 0, ',', '.'), 'note' => 'pesanan tercatat', 'class' => 'bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300'],
            ['label' => request('jenis_pesanan') === 'jasa' ? 'Jasa Terjual' : (request('jenis_pesanan') === 'barang' ? 'Barang Terjual' : 'Total Item'), 'value' => number_format($rekap['total_qty'], 0, ',', '.'), 'note' => 'total kuantitas', 'class' => 'bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-300'],
            ['label' => 'Total Omzet', 'value' => 'Rp'.number_format($rekap['total_omzet'], 0, ',', '.'), 'note' => 'sebelum potongan', 'class' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-300'],
            ['label' => 'Total Piutang', 'value' => 'Rp'.number_format($rekap['total_piutang'], 0, ',', '.'), 'note' => 'perlu ditagihkan', 'class' => 'bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-300'],
        ] as $item)
            <article class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5 dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-start justify-between gap-3"><div class="min-w-0"><p class="text-xs font-medium text-gray-500 sm:text-sm dark:text-gray-400">{{ $item['label'] }}</p><p class="mt-2 truncate text-xl font-bold text-gray-900 sm:text-2xl dark:text-white" title="{{ $item['value'] }}">{{ $item['value'] }}</p><p class="mt-1 hidden text-xs text-gray-400 sm:block">{{ $item['note'] }}</p></div><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $item['class'] }}"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19V9M10 19V5M16 19v-7M22 19V2"/></svg></span></div>
            </article>
        @endforeach
    </section>

    <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="mb-4 flex items-center justify-between"><div><h2 class="font-bold text-gray-900 dark:text-white">Filter Laporan</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Saring laporan berdasarkan periode dan transaksi.</p></div><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-300"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16l-6 7v6l-4 3v-9Z"/></svg></span></div>
        <form action="{{ route('laporan.filter') }}" method="GET" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-2"><label for="start_date" class="block text-xs font-semibold text-gray-600 dark:text-gray-300">Tanggal awal</label><input type="text" name="start_date" id="start_date" value="{{ request('start_date') }}" placeholder="Pilih tanggal" class="mt-2 w-full rounded-lg border-gray-300 px-3 py-2.5 text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div>
            <div class="lg:col-span-2"><label for="end_date" class="block text-xs font-semibold text-gray-600 dark:text-gray-300">Tanggal akhir</label><input type="text" name="end_date" id="end_date" value="{{ request('end_date') }}" placeholder="Pilih tanggal" class="mt-2 w-full rounded-lg border-gray-300 px-3 py-2.5 text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div>
            <div class="lg:col-span-2"><label for="nama_pelanggan" class="block text-xs font-semibold text-gray-600 dark:text-gray-300">Nama pelanggan</label><input type="text" name="nama_pelanggan" id="nama_pelanggan" value="{{ request('nama_pelanggan') }}" placeholder="Cari pelanggan..." class="mt-2 w-full rounded-lg border-gray-300 px-3 py-2.5 text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div>
            <div class="lg:col-span-2"><label for="jenis_pesanan" class="block text-xs font-semibold text-gray-600 dark:text-gray-300">Jenis pesanan</label><select name="jenis_pesanan" id="jenis_pesanan" class="mt-2 w-full rounded-lg border-gray-300 px-3 py-2.5 text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white"><option value="" @selected(request('jenis_pesanan') === null || request('jenis_pesanan') === '')>Semua jenis</option><option value="barang" @selected(request('jenis_pesanan') === 'barang')>Barang</option><option value="jasa" @selected(request('jenis_pesanan') === 'jasa')>Jasa sablon</option></select></div>
            <div class="lg:col-span-2"><label for="status_bayar" class="block text-xs font-semibold text-gray-600 dark:text-gray-300">Status bayar</label><select name="status_bayar" id="status_bayar" class="mt-2 w-full rounded-lg border-gray-300 px-3 py-2.5 text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white"><option value="">Semua status</option><option value="lunas" @selected(request('status_bayar') === 'lunas')>Lunas</option><option value="belum" @selected(request('status_bayar') === 'belum')>Belum lunas</option><option value="piutang" @selected(request('status_bayar') === 'piutang')>Piutang</option></select></div>
            <div class="lg:col-span-1"><label for="metode" class="block text-xs font-semibold text-gray-600 dark:text-gray-300">Metode bayar</label><select name="metode" id="metode" class="mt-2 w-full rounded-lg border-gray-300 px-3 py-2.5 text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white"><option value="">Semua</option><option value="cash" @selected(request('metode') === 'cash')>Cash</option><option value="transfer" @selected(request('metode') === 'transfer')>Transfer</option><option value="qris" @selected(request('metode') === 'qris')>QRIS</option></select></div>
            <div class="flex items-end gap-2 lg:col-span-1"><button type="submit" class="inline-flex w-full items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-700">Filter</button></div>
        </form>
        @if(request()->hasAny(['start_date', 'end_date', 'nama_pelanggan', 'status_bayar', 'metode', 'jenis_pesanan']))
            <div class="mt-3 text-right"><a href="{{ route('laporan.index') }}" class="text-xs font-semibold text-gray-500 hover:text-red-600 dark:text-gray-400">Hapus semua filter</a></div>
        @endif
    </section>

    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <div class="flex items-center justify-between border-b border-gray-100 px-6 py-5 dark:border-gray-700"><div><h2 class="font-bold text-gray-900 dark:text-white">Ringkasan Order</h2><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Setiap order ditampilkan satu kali, dengan ringkasan semua barang dan jasa di dalamnya.</p></div><div class="hidden gap-2 sm:flex"><span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-900/25 dark:text-emerald-300">Diskon Rp{{ number_format($rekap['total_diskon'], 0, ',', '.') }}</span><span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 dark:bg-blue-900/25 dark:text-blue-300">DP Rp{{ number_format($rekap['total_dp'], 0, ',', '.') }}</span></div></div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:bg-gray-900/40 dark:text-gray-400"><tr><th class="px-6 py-3.5">Tanggal</th><th class="px-6 py-3.5">Pelanggan</th><th class="px-6 py-3.5">Jenis</th><th class="px-6 py-3.5">Ringkasan Barang / Jasa</th><th class="px-6 py-3.5 text-center">Total Qty</th><th class="px-6 py-3.5 text-right">Total Order</th><th class="px-6 py-3.5 text-center">Status</th></tr></thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($data as $order)
                        @php
                            $isLunas = in_array($order->status_bayar, ['lunas', 'sudah'], true);
                            $produkOrder = $order->details->groupBy(fn ($detail) => $detail->nama_produk ?: ($detail->barang->nama_barang ?? 'Barang dihapus'));
                            $totalQtyOrder = $order->details->sum('jumlah');
                            $totalNilaiOrder = $order->details->sum('subtotal');
                            $adaBarang = $order->details->contains(fn ($detail) => empty($detail->nama_produk));
                            $adaJasa = $order->details->contains(fn ($detail) => filled($detail->nama_produk));
                            $labelJenis = $adaBarang && $adaJasa ? 'Barang & Jasa' : ($adaJasa ? 'Jasa sablon' : 'Barang');
                        @endphp
                        <tr class="align-top text-gray-600 transition hover:bg-emerald-50/30 dark:text-gray-300 dark:hover:bg-gray-700/30">
                            <td class="whitespace-nowrap px-6 py-4">{{ \Carbon\Carbon::parse($order->tanggal)->format('d/m/Y') }}</td>
                            <td class="px-6 py-4"><p class="font-semibold text-gray-900 dark:text-white">{{ $order->nama_pelanggan }}</p><p class="mt-0.5 font-mono text-xs text-gray-400">{{ $order->kode_order }}</p></td>
                            <td class="px-6 py-4"><span class="inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-semibold {{ $adaJasa ? 'bg-violet-50 text-violet-700 dark:bg-violet-900/30 dark:text-violet-300' : 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-300' }}">{{ $labelJenis }}</span></td>
                            <td class="px-6 py-4"><div class="space-y-1.5">@foreach($produkOrder as $namaProduk => $detailProduk)<p><span class="font-medium text-gray-800 dark:text-gray-100">{{ $namaProduk }}</span><span class="ml-1 text-xs text-gray-500">{{ number_format($detailProduk->sum('jumlah'), 0, ',', '.') }} pcs</span></p>@endforeach</div></td>
                            <td class="px-6 py-4 text-center font-semibold">{{ number_format($totalQtyOrder, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-right font-bold text-gray-900 dark:text-white">Rp{{ number_format($totalNilaiOrder, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-center"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $isLunas ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/25 dark:text-emerald-300' : ($order->status_bayar === 'piutang' ? 'bg-red-50 text-red-700 dark:bg-red-900/25 dark:text-red-300' : 'bg-amber-50 text-amber-700 dark:bg-amber-900/25 dark:text-amber-300') }}">{{ $isLunas ? 'Lunas' : ucfirst($order->status_bayar) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-14 text-center"><svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 19V9M10 19V5M16 19v-7M22 19V2"/></svg><p class="mt-4 font-semibold text-gray-600 dark:text-gray-300">Belum ada data penjualan</p><p class="mt-1 text-sm text-gray-400">Coba gunakan periode atau filter yang berbeda.</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($data->hasPages())<div class="border-t border-gray-100 px-6 py-4 dark:border-gray-700">{{ $data->links() }}</div>@endif
    </section>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    flatpickr('#start_date', { dateFormat: 'd/m/Y', allowInput: true });
    flatpickr('#end_date', { dateFormat: 'd/m/Y', allowInput: true });
</script>
@endsection
