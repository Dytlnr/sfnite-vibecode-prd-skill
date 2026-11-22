@extends('layouts.app')

@section('content')
@php
    $rupiah = fn ($value) => 'Rp' . number_format((float) $value, 0, ',', '.');
    $number = fn ($value) => number_format((float) $value, 0, ',', '.');

    $primaryStats = [
        [
            'label' => 'Order Hari Ini',
            'value' => $number($summary['today_orders']),
            'caption' => 'Transaksi masuk per hari ini',
            'icon_class' => 'bg-indigo-50 text-indigo-600 dark:bg-indigo-900/20 dark:text-indigo-300',
            'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
        ],
        [
            'label' => 'Omzet Hari Ini',
            'value' => $rupiah($summary['today_revenue']),
            'caption' => 'Total nilai order tanggal ini',
            'icon_class' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/20 dark:text-emerald-300',
            'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 4c-1.11 0-2.08.402-2.599 1M12 4v16m8-8a8 8 0 11-16 0 8 8 0 0116 0z',
        ],
        [
            'label' => 'Omzet Bulan Ini',
            'value' => $rupiah($summary['monthly_revenue']),
            'caption' => 'Akumulasi order bulan berjalan',
            'icon_class' => 'bg-sky-50 text-sky-600 dark:bg-sky-900/20 dark:text-sky-300',
            'icon' => 'M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z',
        ],
        [
            'label' => 'Piutang Aktif',
            'value' => $rupiah($summary['unpaid_total']),
            'caption' => 'Order dengan status belum lunas',
            'icon_class' => 'bg-rose-50 text-rose-600 dark:bg-rose-900/20 dark:text-rose-300',
            'icon' => 'M12 8v4m0 4h.01M21 12A9 9 0 113 12a9 9 0 0118 0z',
        ],
    ];

    $inventoryStats = [
        ['label' => 'Jenis Barang', 'value' => $number($summary['items_total'])],
        ['label' => 'Total Stok', 'value' => $number($summary['stock_total'])],
        ['label' => 'Stok Rendah', 'value' => $number($summary['low_stock_total'])],
        ['label' => 'Member', 'value' => $number($summary['members_total'])],
    ];
@endphp

<div class="w-full space-y-6">
    <header class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-950 via-indigo-950 to-violet-800 px-6 py-7 text-white shadow-lg sm:px-8">
        <div class="absolute -right-14 -top-20 h-64 w-64 rounded-full bg-white/10"></div>
        <div class="absolute bottom-0 right-1/3 h-28 w-28 translate-y-1/2 rounded-full border border-white/10"></div>
        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-semibold text-indigo-200">{{ now()->translatedFormat('l, d F Y') }}</p>
                <h1 class="mt-2 text-2xl font-bold sm:text-3xl">Selamat datang, {{ auth()->user()->name ?? 'Admin' }}!</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-indigo-100">Pantau denyut bisnis hari ini dan lanjutkan pekerjaan penting dari satu tempat.</p>
            </div>
            <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap">
            <a href="{{ route('kasir.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-indigo-700 shadow-sm transition hover:bg-indigo-50">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h.01M11 15h2M5 7h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V9a2 2 0 012-2z"/>
                </svg>
                Kasir
            </a>
            <a href="{{ route('barang.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold text-white ring-1 ring-white/20 transition hover:bg-white/20">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Barang
            </a>
            <a href="{{ route('kasir.data') }}" class="col-span-2 inline-flex items-center justify-center gap-2 rounded-xl bg-white/10 px-4 py-2.5 text-sm font-semibold text-white ring-1 ring-white/20 transition hover:bg-white/20">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h10M4 18h8"/>
                </svg>
                Orderan
            </a>
            </div>
        </div>
    </header>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
        @foreach ($primaryStats as $stat)
            <div class="group relative overflow-hidden rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-md dark:border-gray-700 dark:bg-gray-800">
                <div class="absolute inset-x-0 top-0 h-1 {{ $loop->iteration === 1 ? 'bg-indigo-500' : ($loop->iteration === 2 ? 'bg-emerald-500' : ($loop->iteration === 3 ? 'bg-sky-500' : 'bg-rose-500')) }}"></div>
                <div class="flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $stat['label'] }}</p>
                        <p class="mt-2 truncate text-2xl font-bold text-gray-900 dark:text-white">{{ $stat['value'] }}</p>
                    </div>
                    <div class="rounded-xl p-3 transition group-hover:scale-105 {{ $stat['icon_class'] }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $stat['icon'] }}"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-4 text-xs text-gray-500 dark:text-gray-400">{{ $stat['caption'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ($inventoryStats as $item)
            <div class="flex items-center gap-4 rounded-2xl border border-gray-100 bg-white px-4 py-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gray-100 text-sm font-bold text-indigo-600 dark:bg-gray-700 dark:text-indigo-300">{{ $loop->iteration }}</span>
                <div><p class="text-xs font-semibold uppercase tracking-wide text-gray-400 dark:text-gray-500">{{ $item['label'] }}</p><p class="mt-1 text-xl font-bold text-gray-900 dark:text-white">{{ $item['value'] }}</p></div>
            </div>
        @endforeach
    </div>

    @php
        $chartMax = max(1, (int) $salesChart->max('revenue'));
        $paymentTotal = max(1, $paymentChart['paid'] + $paymentChart['unpaid']);
        $paidPercent = round(($paymentChart['paid'] / $paymentTotal) * 100);
    @endphp
    <div class="grid gap-6 xl:grid-cols-[minmax(0,2fr)_minmax(300px,1fr)]">
        <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="flex flex-col gap-3 border-b border-gray-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between dark:border-gray-700">
                <div>
                    <div class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-indigo-500"></span><h2 class="font-semibold text-gray-900 dark:text-white">Tren Penjualan</h2></div>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Performa omzet dan order selama 6 bulan terakhir.</p>
                </div>
                <div class="flex items-center gap-4 text-xs font-medium text-gray-500 dark:text-gray-400"><span class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-sm bg-gradient-to-t from-indigo-600 to-violet-400"></span>Omzet</span><span>Total {{ $number($salesChart->sum('orders')) }} order</span></div>
            </div>
            <div class="p-5 sm:p-6">
                <div class="flex h-64 items-end gap-3 sm:gap-5">
                    @foreach($salesChart as $point)
                        @php($height = $point['revenue'] > 0 ? max(8, round(($point['revenue'] / $chartMax) * 100)) : 2)
                        <div class="group flex h-full min-w-0 flex-1 flex-col justify-end">
                            <div class="mb-2 text-center opacity-0 transition group-hover:opacity-100">
                                <p class="whitespace-nowrap text-[10px] font-bold text-indigo-600 dark:text-indigo-300">{{ $rupiah($point['revenue']) }}</p>
                                <p class="text-[10px] text-gray-400">{{ $point['orders'] }} order</p>
                            </div>
                            <div class="relative flex flex-1 items-end rounded-xl bg-gray-50 px-1.5 dark:bg-gray-900/40">
                                <div title="{{ $point['full_label'] }}: {{ $rupiah($point['revenue']) }}" class="w-full rounded-t-lg bg-gradient-to-t from-indigo-600 to-violet-400 shadow-sm transition-all duration-300 group-hover:from-indigo-500 group-hover:to-fuchsia-400" style="height: {{ $height }}%"></div>
                            </div>
                            <p class="mt-3 text-center text-xs font-semibold text-gray-500 dark:text-gray-400">{{ $point['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <h2 class="font-semibold text-gray-900 dark:text-white">Status Pembayaran</h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Komposisi seluruh transaksi tercatat.</p>
            <div class="mt-6 flex flex-col items-center">
                <div class="relative flex h-40 w-40 items-center justify-center rounded-full" style="background: conic-gradient(rgb(16 185 129) 0 {{ $paidPercent }}%, rgb(245 158 11) {{ $paidPercent }}% 100%)">
                    <div class="flex h-28 w-28 flex-col items-center justify-center rounded-full bg-white shadow-inner dark:bg-gray-800">
                        <span class="text-3xl font-bold text-gray-900 dark:text-white">{{ $paidPercent }}%</span>
                        <span class="text-xs text-gray-500 dark:text-gray-400">sudah lunas</span>
                    </div>
                </div>
                <div class="mt-6 grid w-full grid-cols-2 gap-3">
                    <div class="rounded-xl bg-emerald-50 p-3 dark:bg-emerald-900/20"><p class="text-xs font-medium text-emerald-700 dark:text-emerald-300">Lunas</p><p class="mt-1 text-xl font-bold text-emerald-800 dark:text-emerald-200">{{ $number($paymentChart['paid']) }}</p></div>
                    <div class="rounded-xl bg-amber-50 p-3 dark:bg-amber-900/20"><p class="text-xs font-medium text-amber-700 dark:text-amber-300">Belum lunas</p><p class="mt-1 text-xl font-bold text-amber-800 dark:text-amber-200">{{ $number($paymentChart['unpaid']) }}</p></div>
                </div>
            </div>
        </section>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800 xl:col-span-2">
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4 dark:border-gray-700">
                <div>
                    <h2 class="text-base font-semibold text-gray-900 dark:text-white">Order Terbaru</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Lima transaksi terakhir yang masuk.</p>
                </div>
                <a href="{{ route('kasir.data') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">
                    Lihat semua
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:bg-gray-900/40 dark:text-gray-400">
                        <tr>
                            <th class="px-5 py-3">Kode</th>
                            <th class="px-5 py-3">Pelanggan</th>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3 text-right">Total</th>
                            <th class="px-5 py-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse ($recentOrders as $order)
                            <tr class="text-gray-700 transition hover:bg-gray-50/80 dark:text-gray-200 dark:hover:bg-gray-700/30">
                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-indigo-600 dark:text-indigo-400">{{ $order->kode_order ?? '-' }}</td>
                                <td class="px-5 py-4"><div class="flex items-center gap-2"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-xs font-bold text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300">{{ mb_strtoupper(mb_substr($order->nama_pelanggan ?? '?', 0, 1)) }}</span><span>{{ $order->nama_pelanggan ?? '-' }}</span></div></td>
                                <td class="whitespace-nowrap px-5 py-4">{{ \Carbon\Carbon::parse($order->tanggal)->format('d/m/Y') }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-right font-semibold">{{ $rupiah($order->harga_total) }}</td>
                                <td class="px-5 py-4 text-center">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $order->status_bayar === 'sudah' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300' : 'bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300' }}">
                                        {{ $order->status_bayar === 'sudah' ? 'Lunas' : 'Belum' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-gray-500 dark:text-gray-400">
                                    Belum ada order yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="border-b border-gray-100 px-5 py-4 dark:border-gray-700">
                <h2 class="text-base font-semibold text-gray-900 dark:text-white">Stok Rendah</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Prioritas restock terdekat.</p>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse ($lowStockItems as $item)
                    <div class="flex items-center justify-between gap-4 px-5 py-4 transition hover:bg-gray-50/80 dark:hover:bg-gray-700/30">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-gray-900 dark:text-white">{{ $item->nama_barang }}</p>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $item->kode_barang }} {{ $item->lokasi ? '· ' . $item->lokasi : '' }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold {{ $item->stok <= 2 ? 'text-rose-600 dark:text-rose-400' : 'text-amber-600 dark:text-amber-400' }}">
                                {{ $number($item->stok) }}
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $item->satuan->label() }}</p>
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                        Stok rendah belum terdeteksi.
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="border-b border-gray-100 px-5 py-4 dark:border-gray-700">
                <h2 class="text-base font-semibold text-gray-900 dark:text-white">Barang Terlaris</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Diurutkan dari jumlah terjual terbanyak.</p>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse ($topProducts as $product)
                    <div class="px-5 py-4">
                        <div class="flex items-center justify-between gap-4">
                            <p class="min-w-0 truncate text-sm font-semibold text-gray-900 dark:text-white">
                                {{ $product->barang->nama_barang ?? 'Barang tidak tersedia' }}
                            </p>
                            <p class="whitespace-nowrap text-sm font-bold text-gray-900 dark:text-white">
                                {{ $number($product->total_jual) }} item
                            </p>
                        </div>
                        <div class="mt-2 h-2 rounded-full bg-gray-100 dark:bg-gray-700">
                            <div class="h-2 rounded-full bg-indigo-600" style="width: {{ min(100, max(8, (int) $product->total_jual * 10)) }}%"></div>
                        </div>
                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Omzet {{ $rupiah($product->total_omzet) }}</p>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                        Data penjualan barang belum tersedia.
                    </div>
                @endforelse
            </div>
        </section>

        <section class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <h2 class="text-base font-semibold text-gray-900 dark:text-white">Alur Kerja Cepat</h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Akses halaman yang paling sering dipakai.</p>

            <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                <a href="{{ route('barang_masuk.create') }}" class="group rounded-xl border border-gray-200 p-4 transition hover:-translate-y-0.5 hover:border-indigo-200 hover:bg-indigo-50 hover:shadow-sm dark:border-gray-700 dark:hover:border-indigo-500/50 dark:hover:bg-indigo-900/20">
                    <p class="text-sm font-semibold text-gray-900 dark:text-white">Input Barang Masuk</p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Tambah stok dari pembelian atau produksi.</p>
                </a>
                <a href="{{ route('laporan.index') }}" class="group rounded-xl border border-gray-200 p-4 transition hover:-translate-y-0.5 hover:border-indigo-200 hover:bg-indigo-50 hover:shadow-sm dark:border-gray-700 dark:hover:border-indigo-500/50 dark:hover:bg-indigo-900/20">
                    <p class="text-sm font-semibold text-gray-900 dark:text-white">Rekap Penjualan</p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Pantau omzet, diskon, dan transaksi.</p>
                </a>
                <a href="{{ route('laporan.piutang') }}" class="group rounded-xl border border-gray-200 p-4 transition hover:-translate-y-0.5 hover:border-indigo-200 hover:bg-indigo-50 hover:shadow-sm dark:border-gray-700 dark:hover:border-indigo-500/50 dark:hover:bg-indigo-900/20">
                    <p class="text-sm font-semibold text-gray-900 dark:text-white">Cek Piutang</p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Lihat order yang belum lunas.</p>
                </a>
                <a href="{{ route('members.index') }}" class="group rounded-xl border border-gray-200 p-4 transition hover:-translate-y-0.5 hover:border-indigo-200 hover:bg-indigo-50 hover:shadow-sm dark:border-gray-700 dark:hover:border-indigo-500/50 dark:hover:bg-indigo-900/20">
                    <p class="text-sm font-semibold text-gray-900 dark:text-white">Data Member</p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Kelola pelanggan dan poin member.</p>
                </a>
            </div>
        </section>
    </div>
</div>
@endsection
