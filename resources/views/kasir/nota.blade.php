@extends('layouts.app')

@section('content')
@php
    $rupiah = fn ($value) => 'Rp' . number_format((float) $value, 0, ',', '.');
    $isLunas = in_array(strtolower((string) $order->status_bayar), ['lunas', 'sudah'], true);
    $totalOrder = 0;
    $rincian = [];

    foreach ($order->details as $detail) {
        $hargaTinta = (float) ($detail->tinta->harga ?? 0);
        $hargaWarna = 0;
        $namaWarna = [];
        if ($detail->warna) {
            $warnaIds = array_filter(explode(',', $detail->warna));
            $hargaWarna = (float) \App\Models\Warna::whereIn('id', $warnaIds)->sum('harga');
            $namaWarna = \App\Models\Warna::whereIn('id', $warnaIds)->pluck('nama')->all();
        }
        $hargaDasar = (float) ($detail->harga_satuan ?? 0);
        $jumlah = (int) ($detail->jumlah ?? 0);
        $varianCustom = $detail->jenis_barang_variants ?? [];
        $hargaCustom = (float) collect($varianCustom)->sum('harga');
        $hargaPerItem = $hargaDasar + $hargaTinta + $hargaWarna + $hargaCustom;
        $subtotal = (float) ($detail->subtotal_kotor ?: ($hargaPerItem * $jumlah));
        $hargaPerItem = $jumlah > 0 ? $subtotal / $jumlah : 0;
        $isMakloon = (bool) $detail->nama_produk && !$detail->kd_size_dewasa && !$detail->kd_size_anak && $detail->barang?->jenis_kaos === 'Jasa';
        if ($isMakloon) {
            $jenisLayanan = 'Makloon sablon saja';
        } elseif ($detail->nama_produk || !$detail->barang) {
            $jenisLayanan = 'Jasa sablon';
        } else {
            $jenisLayanan = ($hargaTinta + $hargaWarna + (float) ($detail->jasa_sablon ?? 0)) > 0
                ? 'Barang + jasa sablon'
                : 'Barang dari stok';
        }
        $totalOrder += $subtotal;
        $rincian[] = compact('detail', 'hargaDasar', 'hargaTinta', 'hargaWarna', 'hargaCustom', 'varianCustom', 'hargaPerItem', 'jumlah', 'subtotal', 'jenisLayanan', 'namaWarna', 'isMakloon');
    }

    $diskon = (float) ($order->diskon ?? 0);
    $dp = (float) ($order->dp ?? 0);
    $setelahDiskon = max(0, $totalOrder - $diskon);
    $sisaPembayaran = $order->sisa_tagihan;
    $pembayaranLanjutan = (float) $order->pembayaran->sum('jumlah_bayar');
    $pembayaranDp = $order->pembayaran->where('jenis_pembayaran', 'dp')->first();
    $jatuhTempo = $pembayaranDp?->jatuh_tempo;
    $namaOrderan = $order->details
        ->map(fn ($detail) => $detail->nama_produk ?: ($detail->barang->nama_barang ?? null))
        ->filter()->unique()->implode(', ') ?: $order->kode_order;
    $whatsappData = [
        'nama' => $order->nama_pelanggan,
        'invoice' => 'INV-' . str_pad($order->id, 4, '0', STR_PAD_LEFT),
        'total' => $setelahDiskon,
        'diskon' => $diskon,
        'dp' => $dp,
        'sisa' => $sisaPembayaran,
        'status' => $isLunas ? 'LUNAS' : 'BELUM LUNAS',
        'jatuh_tempo' => $jatuhTempo
            ? \Carbon\Carbon::parse($jatuhTempo)->translatedFormat('d F Y')
            : '-',
    ];
    $whatsappPdfUrl = route('orders.export-pdf', $order->id);
@endphp

<div class="w-full space-y-5">
    <div class="flex flex-col gap-4 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between dark:border-gray-700 dark:bg-gray-800 print:hidden">
        <div class="flex items-center gap-3"><a href="{{ route('kasir.data') }}" class="flex h-10 w-10 items-center justify-center rounded-xl bg-gray-100 text-gray-600 transition hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg></a><div><h1 class="font-bold text-gray-900 dark:text-white">Nota INV-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</h1><p class="text-sm text-gray-500 dark:text-gray-400">Order {{ $order->kode_order }} · rincian tersinkron dari data orderan</p></div></div>
        <div class="flex flex-wrap gap-2"><button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-white"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M6 14h12v8H6z"/></svg>Cetak</button><a href="{{ route('orders.export-pdf', $order->id) }}" class="inline-flex items-center gap-2 rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-rose-700"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v12m0 0 4-4m-4 4-4-4M5 21h14"/></svg>Export PDF</a><button type="button" onclick="kirimWhatsApp()" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.7 14.9L2 22l5.25-1.38A10 10 0 1 0 12 2Zm5.78 14.15c-.24.67-1.4 1.28-1.93 1.34-.5.05-1.13.08-1.83-.14-.42-.14-.97-.32-1.67-.62-2.94-1.27-4.86-4.24-5-4.44-.15-.2-1.2-1.6-1.2-3.05s.76-2.17 1.03-2.47c.27-.3.6-.37.8-.37h.57c.18 0 .43-.07.67.51.24.58.82 2 .89 2.14.07.15.12.32.02.52-.1.2-.15.32-.3.5-.15.17-.31.38-.45.5-.15.15-.3.3-.13.6.17.3.76 1.25 1.63 2.03 1.12 1 2.06 1.31 2.36 1.46.3.15.47.12.65-.08.17-.2.74-.87.94-1.16.2-.3.4-.25.67-.15.27.1 1.73.82 2.03.97.3.15.5.22.57.34.08.13.08.72-.16 1.39Z"/></svg>Kirim WhatsApp</button></div>
    </div>

    <article class="invoice-paper mx-auto max-w-5xl overflow-hidden rounded-2xl bg-white text-slate-800 shadow-xl ring-1 ring-gray-200 print:max-w-none print:rounded-none print:shadow-none print:ring-0">
        <div class="h-2 bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-500"></div>
        <div class="p-6 sm:p-10">
            <header class="flex flex-col gap-6 border-b border-gray-200 pb-7 sm:flex-row sm:items-start sm:justify-between">
                <div class="flex items-center gap-4">
                    @if(!empty($global_pengaturan->logo))<img src="{{ asset('logo/' . $global_pengaturan->logo) }}" alt="Logo perusahaan" class="h-16 w-16 rounded-2xl object-contain ring-1 ring-gray-200">@else<span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-indigo-600 text-2xl font-bold text-white">S</span>@endif
                    <div><h2 class="text-xl font-extrabold uppercase tracking-wide text-slate-900">{{ $global_pengaturan->nama_perusahaan ?? 'Nama Perusahaan' }}</h2><p class="mt-1 text-sm text-slate-500">{{ $global_pengaturan->alamat_1 ?? '' }}</p><p class="text-sm text-slate-500">{{ $global_pengaturan->alamat_2 ?? '' }}</p></div>
                </div>
                <div class="sm:text-right"><p class="text-xs font-bold uppercase tracking-[.25em] text-indigo-600">Invoice</p><p class="mt-2 text-2xl font-extrabold text-slate-900">INV-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</p><p class="mt-1 font-mono text-xs text-slate-500">{{ $order->kode_order }}</p><span class="mt-3 inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $isLunas ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">{{ $isLunas ? 'LUNAS' : 'BELUM LUNAS' }}</span></div>
            </header>

            <section class="grid gap-4 py-7 sm:grid-cols-2 lg:grid-cols-4">
                <div><p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pelanggan</p><p class="mt-2 font-bold text-slate-900">{{ $order->nama_pelanggan }}</p><p class="mt-1 text-sm text-slate-500">{{ $namaOrderan }}</p></div>
                <div><p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tanggal order</p><p class="mt-2 font-semibold">{{ \Carbon\Carbon::parse($order->tanggal)->translatedFormat('d F Y') }}</p><p class="mt-1 text-sm text-slate-500">{{ \Carbon\Carbon::parse($order->tanggal)->translatedFormat('l') }}</p></div>
                <div><p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tanggal selesai</p><p class="mt-2 font-semibold">{{ $order->tanggal_selesai ? \Carbon\Carbon::parse($order->tanggal_selesai)->translatedFormat('d F Y') : '-' }}</p><p class="mt-1 text-sm text-slate-500">Estimasi penyelesaian</p></div>
                <div><p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Poin member</p><p class="mt-2 font-semibold text-indigo-600">{{ number_format($order->member?->point?->total_point ?? 0, 0, ',', '.') }} poin</p><p class="mt-1 text-sm text-slate-500">{{ $order->member ? 'Member terdaftar' : 'Non-member' }}</p></div>
            </section>

            <div class="overflow-hidden rounded-xl border border-gray-200">
                <div class="overflow-x-auto"><table class="w-full min-w-[680px] text-sm"><thead class="bg-slate-900 text-left text-xs uppercase tracking-wider text-white"><tr><th class="w-14 px-4 py-3 text-center">No</th><th class="px-4 py-3">Item & Detail</th><th class="w-20 px-4 py-3 text-center">Qty</th><th class="w-32 px-4 py-3 text-right">Harga</th><th class="w-36 px-4 py-3 text-right">Subtotal</th></tr></thead><tbody class="divide-y divide-gray-100">
                    @forelse($rincian as $index => $row)
                        <tr><td class="px-4 py-4 text-center text-slate-400">{{ $index + 1 }}</td><td class="px-4 py-4"><p class="font-bold text-slate-900">{{ $row['detail']->nama_produk ?: ($row['detail']->barang->nama_barang ?? 'Jasa Sablon') }}</p><p class="mt-1 text-xs font-semibold text-indigo-600">Jenis layanan: {{ $row['jenisLayanan'] }}</p><p class="mt-1 text-xs text-slate-500">@if($row['isMakloon'])Baju dibawa pelanggan; jumlah baju tidak dicatat.@else{{ $row['detail']->barang->jenis_kaos ?? 'Pesanan khusus' }} · Ukuran {{ $row['detail']->sizeDewasa->nama ?? $row['detail']->sizeAnak->nama ?? '-' }} ({{ $row['detail']->sizeDewasa ? 'Dewasa' : ($row['detail']->sizeAnak ? 'Anak' : '-') }})@if($row['detail']->gramasi?->nama) · Gramasi {{ $row['detail']->gramasi->nama }}@endif @if($row['detail']->cotton?->nama) · Cotton {{ $row['detail']->cotton->nama }}@endif @if($row['detail']->tinta?->nama) · Tinta {{ $row['detail']->tinta->nama }}@endif @if(count($row['namaWarna'])) · Warna {{ implode(', ', $row['namaWarna']) }}@endif @if($row['hargaTinta'] + $row['hargaWarna'] + $row['hargaCustom'] > 0) · Tambahan {{ $rupiah($row['hargaTinta'] + $row['hargaWarna'] + $row['hargaCustom']) }}/item @endif @endif</p>@foreach($row['varianCustom'] as $varian)<p class="mt-1 text-xs text-slate-500">{{ $varian['category_name'] }}: {{ $varian['variant_name'] }}</p>@endforeach</td><td class="px-4 py-4 text-center font-semibold">{{ $row['isMakloon'] ? '1 layanan' : $row['jumlah'] }}</td><td class="px-4 py-4 text-right">{{ $rupiah($row['hargaPerItem']) }}</td><td class="px-4 py-4 text-right font-bold text-slate-900">{{ $rupiah($row['subtotal']) }}</td></tr>
                    @empty<tr><td colspan="5" class="px-4 py-10 text-center text-slate-400">Tidak ada rincian item.</td></tr>@endforelse
                </tbody></table></div>
            </div>

            <section class="mt-7 grid gap-7 md:grid-cols-[minmax(0,1fr)_360px]">
                <div class="space-y-4">
                    <div class="rounded-xl bg-indigo-50 p-4"><div class="flex gap-3"><svg class="mt-0.5 h-5 w-5 shrink-0 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 12v7a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-7M2 7h20v5H2zM12 22V7M12 7H7.5A2.5 2.5 0 1 1 10 4.5L12 7Zm0 0h4.5A2.5 2.5 0 1 0 14 4.5L12 7Z"/></svg><div><p class="text-sm font-bold text-indigo-900">Terima kasih sudah berbelanja</p><p class="mt-1 text-xs leading-5 text-indigo-700">Setiap transaksi turut berdonasi sebesar Rp2.000. Terima kasih telah menjadi bagian dari kebaikan ini.</p></div></div></div>
                    @if(!$isLunas && $jatuhTempo)<div class="rounded-xl bg-amber-50 p-4 text-sm text-amber-800"><strong>Jatuh tempo:</strong> {{ \Carbon\Carbon::parse($jatuhTempo)->translatedFormat('d F Y') }}</div>@endif
                    <div class="flex items-center gap-4 rounded-xl border border-gray-200 p-4">@if(!empty($global_pengaturan->logo_bank))<img src="{{ asset('logo/' . $global_pengaturan->logo_bank) }}" alt="Logo bank" class="h-12 w-20 object-contain">@else<img src="{{ asset('images/bca.png') }}" alt="BCA" class="h-12 w-20 object-contain">@endif<div class="text-sm"><p class="font-bold text-slate-900">BCA · 725 506 3383</p><p class="mt-1 text-slate-500">a.n SYAHRIAL HAMDANI AULIA</p></div></div>
                </div>
                <div class="rounded-2xl bg-slate-50 p-5"><dl class="space-y-3 text-sm"><div class="flex justify-between gap-5"><dt class="text-slate-500">Total order</dt><dd class="font-semibold">{{ $rupiah($totalOrder) }}</dd></div><div class="flex justify-between gap-5"><dt class="text-slate-500">Diskon</dt><dd class="font-semibold text-rose-600">- {{ $rupiah($diskon) }}</dd></div><div class="flex justify-between gap-5"><dt class="text-slate-500">DP awal</dt><dd class="font-semibold text-indigo-600">- {{ $rupiah($dp) }}</dd></div>@if($pembayaranLanjutan > 0)<div class="flex justify-between gap-5"><dt class="text-slate-500">Pembayaran tercatat</dt><dd class="font-semibold text-indigo-600">- {{ $rupiah($pembayaranLanjutan) }}</dd></div>@endif<div class="border-t border-slate-200 pt-4"><div class="flex items-end justify-between gap-5"><dt class="font-bold text-slate-900">{{ $isLunas ? 'Total pembayaran' : 'Sisa pembayaran' }}</dt><dd class="text-xl font-extrabold {{ $isLunas ? 'text-emerald-600' : 'text-rose-600' }}">{{ $isLunas ? $rupiah($setelahDiskon) : $rupiah($sisaPembayaran) }}</dd></div><p class="mt-2 text-right text-xs font-semibold {{ $isLunas ? 'text-emerald-600' : 'text-amber-600' }}">{{ $isLunas ? 'Pembayaran telah lunas' : 'Menunggu pelunasan' }}</p></div></dl></div>
            </section>

            <footer class="mt-8 flex flex-col gap-2 border-t border-gray-200 pt-5 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between"><p>Terima kasih atas kepercayaan Anda.</p><p>Invoice dibuat pada {{ now()->translatedFormat('d F Y, H:i') }}</p></footer>
        </div>
    </article>
</div>

<style>@media print { body { background:#fff !important; } aside, nav, footer, .print\:hidden { display:none !important; } main { padding:0 !important; } .invoice-paper { width:100% !important; } }</style>
<script>
function kirimWhatsApp() {
    const nomor = @json($order->pembayaran->last()?->no_telepon ?: ($order->no_whatsapp ?? ''));
    const noWa = String(nomor).replace(/\D/g, '').replace(/^0/, '62');
    if (!noWa) { alert('Nomor WhatsApp tidak tersedia.'); return; }
    const data = @json($whatsappData);
    const format = value => new Intl.NumberFormat('id-ID').format(Number(value) || 0);
    let pesan = `Halo *${data.nama}*,\nBerikut rincian pesanan Anda:\n\n`;
    pesan += `*No. Invoice:* ${data.invoice}\n*Total Belanja:* Rp${format(data.total)}\n*Diskon:* Rp${format(data.diskon)}\n*DP:* Rp${format(data.dp)}\n*Sisa Tagihan:* Rp${format(data.sisa)}\n*Status:* ${data.status}\n`;
    if (data.jatuh_tempo !== '-') pesan += `*Jatuh Tempo:* ${data.jatuh_tempo}\n`;
    const pdfUrl = @json($whatsappPdfUrl);
    pesan += `\nTerima kasih telah berbelanja di *SFINATE INDUSTRIES*.\n\nNota PDF: ${pdfUrl}`;
    window.open(`https://wa.me/${noWa}?text=${encodeURIComponent(pesan)}`, '_blank', 'noopener');
}
</script>
@endsection
