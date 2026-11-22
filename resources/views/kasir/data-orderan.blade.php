@extends('layouts.app')

@section('content')
<div class="w-full space-y-6">
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-700 via-indigo-700 to-violet-700 px-6 py-7 text-white shadow-lg sm:px-8">
        <div class="absolute -right-16 -top-20 h-56 w-56 rounded-full bg-white/10"></div>
        <div class="absolute -bottom-20 right-32 h-44 w-44 rounded-full border border-white/10"></div>
        <div class="relative flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
            <div><span class="inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-blue-100">Manajemen Pesanan</span><h1 class="mt-3 text-2xl font-bold sm:text-3xl">Pantau setiap orderan dalam satu layar</h1><p class="mt-2 max-w-2xl text-sm leading-6 text-blue-100/80">Periksa detail pesanan, status pembayaran, jatuh tempo, dan selesaikan transaksi pelanggan.</p></div>
            <a href="{{ route('kasir.index') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-indigo-700 shadow-md transition hover:-translate-y-0.5 hover:bg-blue-50"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg> Transaksi Baru</a>
        </div>
    </section>

    <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach([
            ['label' => 'Total Order', 'value' => $ringkasan['total'], 'class' => 'bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-300'],
            ['label' => 'Belum Dibayar', 'value' => $ringkasan['belum'], 'class' => 'bg-amber-50 text-amber-600 dark:bg-amber-900/30 dark:text-amber-300'],
            ['label' => 'Piutang', 'value' => $ringkasan['piutang'], 'class' => 'bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-300'],
            ['label' => 'Sudah Lunas', 'value' => $ringkasan['lunas'], 'class' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-300'],
        ] as $item)
            <article class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5 dark:border-gray-700 dark:bg-gray-800"><div class="flex items-center justify-between"><div><p class="text-xs font-medium text-gray-500 sm:text-sm dark:text-gray-400">{{ $item['label'] }}</p><p class="mt-2 text-2xl font-bold text-gray-900 sm:text-3xl dark:text-white">{{ number_format($item['value'], 0, ',', '.') }}</p></div><span class="flex h-10 w-10 items-center justify-center rounded-xl {{ $item['class'] }}"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></span></div></article>
        @endforeach
    </section>

    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800">
        <form action="{{ route('kasir.data') }}" method="GET" class="flex flex-col gap-3 md:flex-row">
            <div class="relative flex-1"><svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari kode order, nama pelanggan, no invoice, nama orderan..."
                   class="w-full rounded-lg border-gray-300 py-3 pl-12 pr-4 dark:border-gray-600 dark:bg-gray-900 dark:text-white"></div>
            <div class="flex gap-2">
                <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-3 font-semibold text-white hover:bg-indigo-700">Cari Order</button>
                @if(request('search'))
                    <a href="{{ route('kasir.data') }}" class="inline-flex items-center rounded-lg border border-gray-200 px-4 py-3 font-semibold text-gray-600 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">Reset</a>
                @endif
            </div>
        </form>
    </div>
    @if(session('poin_didapat'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
            🎉 Anda mendapatkan <strong>{{ session('poin_didapat') }}</strong> poin dari transaksi ini!
        </div>
    @endif
    @forelse ($orderans as $order)
        @php
            $isLunas = in_array($order->status_bayar, ['lunas', 'sudah'], true);
            $labelStatusBayar = $isLunas ? 'Lunas' : ($order->status_bayar === 'belum' ? 'Belum Lunas' : ucfirst($order->status_bayar));
        @endphp
        <article class="overflow-hidden rounded-xl border border-gray-200 bg-white text-gray-700 shadow-sm dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
            <div class="flex flex-col gap-4 border-b border-gray-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6 dark:border-gray-700">
                <div>
                    <div class="flex flex-wrap items-center gap-2"><p class="text-lg font-bold text-gray-900 dark:text-white">{{ $order->nama_pelanggan }}</p><span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $isLunas ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300' : ($order->status_bayar === 'piutang' ? 'bg-red-50 text-red-700 dark:bg-red-900/30 dark:text-red-300' : 'bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300') }}">{{ $labelStatusBayar }}</span></div>
                    <p class="mt-1 font-mono text-xs font-semibold text-indigo-600 dark:text-indigo-400">{{ $order->kode_order }}</p>
                    <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs text-gray-500 dark:text-gray-400"><span>Dibuat: {{ \Carbon\Carbon::parse($order->tanggal)->format('d/m/Y') }}</span><span>Selesai: {{ \Carbon\Carbon::parse($order->tanggal_selesai)->format('d/m/Y') }}</span></div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    {{-- Tombol Ubah --}}
                    {{-- <a href="{{ route('kasir.edit', $order->id) }}" class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 text-sm">
                        ✏️ Ubah
                    </a> --}}
                    @php
                        $totalKotor = $order->details->sum('subtotal_kotor');
                        $totalDiskon = $order->details->sum('diskon');
                        $totalDp = $order->details->sum('dp');
                        $totalSetelahDiskon = $totalKotor - $totalDiskon;
                        $sisaBayar = $order->sisa_tagihan;
                        $daftarTinta = \DB::table('kode_tinta_sablon')->select('id', 'nama', 'harga')->get()->keyBy('id');
                        $daftarWarna = \DB::table('kode_jenis_warna')->select('id', 'nama', 'harga')->get()->keyBy('id');
                    @endphp

                    @if(!$isLunas && auth()->user()->role === 'admin')
                        <a href="{{ route('kasir.edit', $order->id) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-amber-50 px-3 py-2 text-xs font-bold text-amber-700 transition hover:bg-amber-100 dark:bg-amber-900/25 dark:text-amber-300">
                            ✏️ Ubah
                        </a>
                    @endif

                    @if(!$isLunas)
                        @php $nomorPengingat = $order->no_whatsapp ?: $order->pembayaran->last()?->no_telepon; @endphp
                        <button type="button" onclick="kirimPengingatPiutang(this)" data-nama="{{ $order->nama_pelanggan }}" data-kode="{{ $order->kode_order }}" data-sisa="{{ $sisaBayar }}" data-nomor="{{ $nomorPengingat }}" data-tenggat="{{ $order->tanggal_selesai ? \Carbon\Carbon::parse($order->tanggal_selesai)->format('d/m/Y') : '' }}" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 px-3 py-2 text-xs font-bold text-emerald-700 transition hover:bg-emerald-100 dark:bg-emerald-900/25 dark:text-emerald-300">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.7 14.9L2 22l5.25-1.38A10 10 0 1 0 12 2Zm5.78 14.15c-.24.67-1.4 1.28-1.93 1.34-.5.05-1.13.08-1.83-.14-.42-.14-.97-.32-1.67-.62-2.94-1.27-4.86-4.24-5-4.44-.15-.2-1.2-1.6-1.2-3.05s.76-2.17 1.03-2.47c.27-.3.6-.37.8-.37h.57c.18 0 .43-.07.67.51.24.58.82 2 .89 2.14.07.15.12.32.02.52-.1.2-.15.32-.3.5-.15.17-.31.38-.45.5-.15.15-.3.3-.13.6.17.3.76 1.25 1.63 2.03 1.12 1 2.06 1.31 2.36 1.46.3.15.47.12.65-.08.17-.2.74-.87.94-1.16.2-.3.4-.25.67-.15.27.1 1.73.82 2.03.97.3.15.5.22.57.34.08.13.08.72-.16 1.39Z"/></svg>
                            Kirim Pengingat
                        </button>
                    @endif

                    {{-- Tombol Bayar (modal trigger) --}}
                    @if(!$isLunas)
                    <button onclick="openModal(
                        '{{ $order->id }}',
                        '{{ $totalKotor }}',
                        '{{ $totalDiskon }}',
                        '{{ $totalDp }}',
                        '{{ $sisaBayar }}'
                    )" class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-3 py-2 text-xs font-bold text-white transition hover:bg-indigo-700">
                        💰 Bayar
                    </button>
                    @endif

                    {{-- Tombol Hapus (hanya admin) --}}
                    @if(auth()->user()->role === 'admin')
                    <form action="{{ route('kasir.hapus', $order->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus orderan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-white px-3 py-2 text-xs font-bold text-red-600 transition hover:bg-red-50 dark:border-red-900 dark:bg-gray-800 dark:hover:bg-red-900/20">
                            🗑️ Hapus
                        </button>
                    </form>
                    @endif

                    {{-- Tombol Cetak Nota --}}
                    <a href="{{ route('kasir.nota', $order->id) }}" target="_blank"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-gray-900 px-3 py-2 text-xs font-bold text-white transition hover:bg-gray-700 dark:bg-gray-700 dark:hover:bg-gray-600">
                        🧾 Nota
                    </a>
                </div>
            </div>

            {{-- Rincian dibuat ringkas: nilai item dan spesifikasi mudah dibaca per baris. --}}
            <div class="p-5 sm:p-6">
                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700">
                    <table class="w-full min-w-[760px] text-left text-sm text-gray-600 dark:text-gray-300">
                        <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500 dark:bg-gray-700 dark:text-gray-300">
                            <tr><th class="px-5 py-3">Barang & spesifikasi</th><th class="px-4 py-3 text-center">Jumlah</th><th class="px-4 py-3 text-right">Harga satuan</th><th class="px-5 py-3 text-right">Total item</th></tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach ($order->details as $detail)
                                @php
                                    $hargaWarna = 0;
                                    $listWarna = [];
                                    foreach (explode(',', $detail->warna ?? '') as $idWarna) {
                                        $idWarna = trim($idWarna);
                                        if ($idWarna !== '' && isset($daftarWarna[$idWarna])) {
                                            $warna = $daftarWarna[$idWarna];
                                            $hargaWarna += $warna->harga;
                                            $listWarna[] = $warna->nama;
                                        }
                                    }
                                    $hargaTinta = $detail->tinta->harga ?? ($daftarTinta[$detail->kode_tinta]->harga ?? 0);
                                    $namaTinta = $detail->tinta->nama ?? ($daftarTinta[$detail->kode_tinta]->nama ?? null);
                                    $totalItem = $detail->subtotal + $hargaTinta + ($hargaWarna * $detail->jumlah);
                                    $namaUkuran = $detail->sizeDewasa->nama ?? $detail->sizeAnak->nama ?? null;
                                @endphp
                                <tr class="align-top">
                                    <td class="px-5 py-4"><p class="font-bold text-gray-900 dark:text-white">{{ $detail->nama_produk ?: ($detail->barang->nama_barang ?? 'Jasa Sablon') }}</p><div class="mt-2 flex flex-wrap gap-1.5 text-xs">
                                        @if($detail->gramasi)<span class="rounded-full bg-gray-100 px-2.5 py-1 text-gray-600 dark:bg-gray-700 dark:text-gray-300">Gramasi: {{ $detail->gramasi->nama }}</span>@endif
                                        @if($detail->cotton)<span class="rounded-full bg-emerald-50 px-2.5 py-1 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">Cotton: {{ $detail->cotton->nama }}</span>@endif
                                        @if($namaUkuran)<span class="rounded-full bg-indigo-50 px-2.5 py-1 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-300">Ukuran: {{ $namaUkuran }}</span>@endif
                                        @if($namaTinta)<span class="rounded-full bg-amber-50 px-2.5 py-1 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300">Tinta: {{ $namaTinta }}</span>@endif
                                        @if($listWarna)<span class="rounded-full bg-pink-50 px-2.5 py-1 text-pink-700 dark:bg-pink-900/30 dark:text-pink-300">Warna: {{ implode(', ', $listWarna) }}</span>@endif
                                        @if(!$detail->gramasi && !$detail->cotton && !$namaUkuran && !$namaTinta && !$listWarna)<span class="text-gray-400">Tidak ada spesifikasi tambahan</span>@endif
                                    </div></td>
                                    <td class="px-4 py-4 text-center font-semibold">{{ number_format($detail->jumlah, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-right">Rp{{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right font-bold text-gray-900 dark:text-white">Rp{{ number_format($totalItem, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-5 flex justify-end">
                    <div class="w-full rounded-xl border border-gray-200 bg-gray-50 p-4 sm:max-w-sm dark:border-gray-700 dark:bg-gray-900/50">
                        <h3 class="mb-3 text-xs font-bold uppercase tracking-wide text-gray-500 dark:text-gray-400">Ringkasan pembayaran</h3>
                        <dl class="space-y-2 text-sm">
                            <div class="flex justify-between gap-4"><dt class="text-gray-500 dark:text-gray-400">Total barang</dt><dd class="font-semibold text-gray-800 dark:text-gray-200">Rp{{ number_format($totalKotor, 0, ',', '.') }}</dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-gray-500 dark:text-gray-400">Diskon</dt><dd class="font-semibold text-emerald-600">− Rp{{ number_format($totalDiskon, 0, ',', '.') }}</dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-gray-500 dark:text-gray-400">DP</dt><dd class="font-semibold text-blue-600">− Rp{{ number_format($totalDp, 0, ',', '.') }}</dd></div>
                        </dl>
                        <div class="mt-3 flex items-center justify-between gap-4 border-t border-gray-200 pt-3 dark:border-gray-700"><span class="text-sm font-bold text-gray-700 dark:text-gray-200">{{ $isLunas ? 'Status pembayaran' : 'Sisa pembayaran' }}</span><span class="text-base font-extrabold {{ $isLunas ? 'text-emerald-600' : 'text-rose-600' }}">{{ $isLunas ? 'Lunas' : 'Rp'.number_format(max($sisaBayar, 0), 0, ',', '.') }}</span></div>
                    </div>
                </div>
            </div>
        </article>
    @empty
        <div class="rounded-xl border border-dashed border-gray-300 bg-white px-6 py-14 text-center dark:border-gray-700 dark:bg-gray-800"><svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 11l3 3L22 4M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg><p class="mt-4 font-semibold text-gray-700 dark:text-gray-200">Data orderan tidak ditemukan</p><p class="mt-1 text-sm text-gray-400">Coba ubah kata pencarian atau buat transaksi baru.</p>
        </div>
    @endforelse

    <div class="mt-4">
        {{ $orderans->links('vendor.pagination.tailwind') }}
    </div>
</div>

{{-- Modal Popup Pembayaran --}}
<div id="modalBayar"
     class="fixed inset-0 z-[1000] hidden flex items-center justify-center overflow-y-auto bg-gray-950/60 p-4 backdrop-blur-sm">
    <div class="relative my-8 w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl dark:bg-gray-800">
        <button type="button" onclick="closeModal()"
                class="absolute right-4 top-4 rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-300">
            ✖
        </button>
        <div class="border-b border-gray-100 px-6 py-5 dark:border-gray-700"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-300">💵</span><h3 class="mt-3 text-lg font-bold text-gray-900 dark:text-gray-100">Pembayaran Order</h3><p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Periksa ringkasan dan metode pembayaran.</p></div>

        <form id="formBayar" method="POST" class="p-6">
            @csrf
            <input type="hidden" name="orderan_id" id="modal_orderan_id">

            <!-- Payment Summary -->
            <div class="mb-5 space-y-2 rounded-xl bg-gray-50 p-4 dark:bg-gray-700">
                <div class="flex justify-between">
                    <span class="text-gray-600 dark:text-gray-300">Total Barang:</span>
                    <span class="font-medium text-gray-700 dark:text-gray-200" id="modal_total_kotor"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600 dark:text-gray-300">Total Diskon:</span>
                    <span class="font-medium text-green-600 dark:text-green-400" id="modal_total_diskon"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600 dark:text-gray-300">Total DP:</span>
                    <span class="font-medium text-blue-600 dark:text-blue-400" id="modal_total_dp"></span>
                </div>
                <div class="flex justify-between border-t border-gray-200 dark:border-gray-600 pt-2 mt-2">
                    <span class="text-gray-800 dark:text-gray-100 font-semibold">Total Harus Dibayar:</span>
                    <span class="font-bold text-lg text-gray-900 dark:text-white" id="modal_total_harga"></span>
                </div>
            </div>

            <!-- Payment Form -->
            <div class="space-y-4 max-h-[70vh] overflow-y-auto pr-2">
                <div>
                    <label for="modal_jumlah_bayar" class="block text-sm text-gray-700 dark:text-gray-300 mb-1">Jumlah Bayar</label>
                    <div class="relative mt-1"><span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm font-semibold text-gray-500 dark:text-gray-400">Rp</span><input type="text" id="modal_jumlah_bayar" inputmode="numeric" autocomplete="off"
                        class="w-full border rounded-lg mt-1 py-2 pl-10 pr-3 focus:border-emerald-500 focus:ring-emerald-500 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600"
                        oninput="formatNominalBayar(this)" required></div>
                    <input type="hidden" name="jumlah_bayar" id="modal_jumlah_bayar_value">
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Bisa diisi sebagian. Maksimal sesuai sisa tagihan.</p>
                </div>

                <div>
                    <label class="block text-sm text-gray-700 dark:text-gray-300 mb-1">Metode</label>
                    <select name="metode"
                        class="w-full border rounded-lg mt-1 p-2 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600" required>
                        <option value="cash">Cash</option>
                        <option value="transfer">Transfer</option>
                        <option value="qris">QRIS</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm text-gray-700 dark:text-gray-300 mb-1">Keterangan</label>
                    <input type="text" name="keterangan"
                        class="w-full border rounded-lg mt-1 p-2 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600">
                </div>

                <div>
                    <label class="block text-sm text-gray-700 dark:text-gray-300 mb-1">No WhatsApp</label>
                    <input type="text" name="no_whatsapp" id="no_whatsapp"
                        placeholder="08xxxxxxxxxx (opsional)"
                        class="w-full border rounded-lg mt-1 p-2 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600"
                    >
                </div>

                <div>
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="is_dp" id="is_dp" value="1" class="rounded"
                               onchange="toggleJatuhTempo()">
                        <span class="text-sm text-gray-700 dark:text-gray-300">Pembayaran DP</span>
                    </label>
                </div>

                <div class="hidden" id="jatuh_tempo_container">
                    <label class="block text-sm text-gray-700 dark:text-gray-300 mb-1">Jatuh Tempo</label>
                    <input type="date" name="jatuh_tempo"
                           class="w-full border rounded-lg mt-1 p-2 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600">
                </div>
            </div>

            <!-- Footer Buttons -->
            <div class="flex justify-end space-x-2 mt-6 border-t pt-3">
                <button type="button" onclick="closeModal()"
                        class="rounded-lg border border-gray-200 px-4 py-2.5 font-semibold text-gray-600 transition hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
                    Batal
                </button>
                <button type="submit"
                        class="rounded-lg bg-emerald-600 px-5 py-2.5 font-bold text-white transition hover:bg-emerald-700">
                    Proses Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>


<script>
    function kirimPengingatPiutang(button) {
        let nomor = String(button.dataset.nomor || '').replace(/\D/g, '');
        if (!nomor) {
            nomor = String(prompt('Nomor WhatsApp pelanggan (contoh: 08xxxxxxxxxx):') || '').replace(/\D/g, '');
        }
        if (!nomor) return;
        if (nomor.startsWith('0')) nomor = '62' + nomor.slice(1);
        else if (nomor.startsWith('8')) nomor = '62' + nomor;

        const nama = button.dataset.nama || 'Pelanggan';
        const kode = button.dataset.kode || '-';
        const sisa = new Intl.NumberFormat('id-ID').format(Number(button.dataset.sisa) || 0);
        const tenggat = button.dataset.tenggat;
        let pesan = `Halo ${nama}, kami ingin mengingatkan bahwa pesanan ${kode} masih memiliki sisa tagihan sebesar Rp${sisa}.`;
        if (tenggat) pesan += ` Tenggat pesanan: ${tenggat}.`;
        pesan += ' Mohon konfirmasi atau lakukan pembayaran. Terima kasih.';
        window.open(`https://wa.me/${nomor}?text=${encodeURIComponent(pesan)}`, '_blank', 'noopener');
    }

    function openModal(orderanId, totalKotor, totalDiskon, totalDp, sisaBayar) {
        document.getElementById('modal_orderan_id').value = orderanId;
        document.getElementById('formBayar').setAttribute('action', '{{ url('/bayar') }}/' + orderanId);

        document.getElementById('modal_total_kotor').textContent = 'Rp' + Number(totalKotor).toLocaleString('id-ID');
        document.getElementById('modal_total_diskon').textContent = '- Rp' + Number(totalDiskon).toLocaleString('id-ID');
        document.getElementById('modal_total_dp').textContent = '- Rp' + Number(totalDp).toLocaleString('id-ID');
        document.getElementById('modal_total_harga').textContent = 'Rp' + Number(sisaBayar).toLocaleString('id-ID');

        const sisa = Number(sisaBayar) || 0;
        const inputJumlahBayar = document.getElementById('modal_jumlah_bayar');
        inputJumlahBayar.dataset.max = sisa;
        inputJumlahBayar.value = sisa > 0 ? sisa.toLocaleString('id-ID') : '';
        document.getElementById('modal_jumlah_bayar_value').value = sisa > 0 ? sisa : '';
        document.getElementById('no_whatsapp').value = '';
        document.getElementById('is_dp').checked = false;
        document.getElementById('jatuh_tempo_container').classList.add('hidden');
        document.querySelector('input[name="jatuh_tempo"]').value = '';

        document.getElementById('modalBayar').classList.remove('hidden');
    }

    function formatNominalBayar(input) {
        const digits = input.value.replace(/\D/g, '');
        const nominal = digits ? Number(digits) : 0;
        const batas = Number(input.dataset.max) || 0;
        input.value = digits ? nominal.toLocaleString('id-ID') : '';
        document.getElementById('modal_jumlah_bayar_value').value = digits;
        input.setCustomValidity(nominal > batas ? 'Nominal tidak boleh melebihi sisa tagihan.' : '');
    }

    function closeModal() {
        document.getElementById('modalBayar').classList.add('hidden');
    }

    function toggleJatuhTempo() {
        const checkbox = document.getElementById('is_dp');
        const container = document.getElementById('jatuh_tempo_container');

        if (checkbox.checked) {
            container.classList.remove('hidden');
            // Set default jatuh tempo 7 hari dari sekarang
            const today = new Date();
            today.setDate(today.getDate() + 7);
            document.querySelector('input[name="jatuh_tempo"]').valueAsDate = today;
        } else {
            container.classList.add('hidden');
        }
    }
</script>
@endsection
