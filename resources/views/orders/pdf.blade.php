<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Order - {{ $order->kode_order }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #111;
            font-size: 12px;
        }
        .container {
            width: 100%;
            margin: auto;
        }
        .header, .footer {
            text-align: center;
        }
        .header img {
            height: 70px;
        }
        .info {
            margin-top: 10px;
        }
        .info table {
            width: 100%;
            font-size: 12px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .table th, .table td {
            border: 1px solid black;
            padding: 6px;
            text-align: left;
        }
        .table th {
            background-color: #f0f8ff;
        }
        .right {
            text-align: right;
        }
        .center {
            text-align: center;
        }
        .text-green {
            color: green;
        }
        .text-red {
            color: red;
        }
        .footer {
            margin-top: 20px;
            font-size: 11px;
        }
    </style>
</head>
<body>
<div class="container">

    <!-- Header -->
    <div class="header">
        <table width="100%">
            <tr>
                <td width="25%" class="center">
                    @if (!empty($global_pengaturan->logo))
                        <img src="{{ public_path('logo/' . $global_pengaturan->logo) }}" alt="Logo">
                    @endif
                </td>
                <td width="50%" class="center">
                    <h2 style="margin:0;">{{ strtoupper($global_pengaturan->nama_perusahaan ?? 'Nama Perusahaan') }}</h2>
                    <p style="margin:0;">{{ $global_pengaturan->alamat_1 ?? '' }}</p>
                    <p style="margin:0;">{{ $global_pengaturan->alamat_2 ?? '' }}</p>
                </td>
                <td width="25%" class="center">
                    @if (!empty($global_pengaturan->logo))
                        <img src="{{ public_path('logo/' . $global_pengaturan->logo) }}" alt="Logo">
                    @endif
                </td>
            </tr>
        </table>
        <hr>
    </div>

    <!-- Info Order -->
    <div class="info">
        <table>
            <tr><td><strong>No. Invoice</strong></td><td>: INV-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td></tr>
            <tr><td><strong>Kode Order</strong></td><td>: {{ $order->kode_order }}</td></tr>
            <tr><td><strong>Tanggal</strong></td><td>: {{ \Carbon\Carbon::parse($order->tanggal)->translatedFormat('l, d F Y') }}</td></tr>
            <tr><td><strong>Nama Pelanggan</strong></td><td>: {{ $order->nama_pelanggan }}</td></tr>
            <tr><td><strong>Tanggal Selesai</strong></td><td>: {{ \Carbon\Carbon::parse($order->tanggal_selesai)->translatedFormat('d F Y') }}</td></tr>
            <tr><td><strong>Status Bayar</strong></td>
                <td>:
                    <strong class="{{ $order->status_bayar === 'lunas' ? 'text-green' : 'text-red' }}">
                        {{ strtoupper($order->status_bayar) }}
                    </strong>
                </td>
            </tr>
            @if($order->status_bayar === 'piutang' && $order->pembayaran->where('jenis_pembayaran', 'dp')->first())
                <tr><td><strong>Jatuh Tempo</strong></td>
                    <td>: {{ \Carbon\Carbon::parse($order->pembayaran->where('jenis_pembayaran', 'dp')->first()->jatuh_tempo)->translatedFormat('d F Y') }}</td>
                </tr>
            @endif
            @if ($order->member)
                <tr><td><strong>Poin Member</strong></td><td>: {{ $order->member->point->total_point ?? 0 }}</td></tr>
            @endif
        </table>
    </div>

    <!-- Detail Order -->
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Item</th>
                <th class="center">Qty</th>
                <th class="right">Harga</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalOrder = 0;
                $no = 1;
            @endphp

            <!-- Barang -->
            @foreach ($order->details as $detail)
                @php
                    $hargaTinta = $detail->tinta->harga ?? 0;
                    $hargaWarna = $detail->warna
                        ? \App\Models\Warna::whereIn('id', array_filter(explode(',', $detail->warna)))->sum('harga')
                        : 0;
                    $namaWarna = $detail->warna
                        ? \App\Models\Warna::whereIn('id', array_filter(explode(',', $detail->warna)))->pluck('nama')->implode(', ')
                        : '';
                    $varianCustom = $detail->jenis_barang_variants ?? [];
                    $hargaCustom = (float) collect($varianCustom)->sum('harga');
                    $subtotalBarang = (float) ($detail->subtotal_kotor ?: (($detail->harga_satuan + $hargaTinta + $hargaWarna + $hargaCustom) * $detail->jumlah));
                    $hargaPerItem = $detail->jumlah > 0 ? $subtotalBarang / $detail->jumlah : 0;
                    $isMakloon = (bool) $detail->nama_produk && !$detail->kd_size_dewasa && !$detail->kd_size_anak && $detail->barang?->jenis_kaos === 'Jasa';
                    $jenisLayanan = $isMakloon
                        ? 'Makloon sablon saja'
                        : ($detail->nama_produk || !$detail->barang
                            ? 'Jasa sablon'
                            : (($hargaTinta + $hargaWarna + (float) ($detail->jasa_sablon ?? 0)) > 0 ? 'Barang + jasa sablon' : 'Barang dari stok'));
                    $totalOrder += $subtotalBarang;
                @endphp
                <tr>
                    <td class="center">{{ $no++ }}</td>
                    <td>
                        <strong>{{ $detail->nama_produk ?: ($detail->barang->nama_barang ?? '-') }}</strong><br>
                        <small>Jenis layanan: {{ $jenisLayanan }}@if($isMakloon) · Baju dibawa pelanggan; jumlah baju tidak dicatat.@else · {{ $detail->barang->jenis_kaos ?? 'Pesanan khusus' }} · Ukuran {{ $detail->sizeDewasa->nama ?? $detail->sizeAnak->nama ?? '-' }} ({{ $detail->sizeDewasa ? 'Dewasa' : ($detail->sizeAnak ? 'Anak' : '-') }})@if($detail->gramasi?->nama) · Gramasi {{ $detail->gramasi->nama }}@endif @if($detail->cotton?->nama) · Cotton {{ $detail->cotton->nama }}@endif @if($detail->tinta?->nama) · Tinta {{ $detail->tinta->nama }}@endif @if($namaWarna) · Warna {{ $namaWarna }}@endif @endif</small>
                        @foreach($varianCustom as $varian)<br><small>{{ $varian['category_name'] }}: {{ $varian['variant_name'] }}</small>@endforeach
                    </td>
                    <td class="center">{{ $isMakloon ? '1 layanan' : $detail->jumlah }}</td>
                    <td class="right">Rp{{ number_format($hargaPerItem, 0, ',', '.') }}</td>
                    <td class="right">Rp{{ number_format($subtotalBarang, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="right"><strong>TOTAL ORDER</strong></td>
                <td class="right"><strong>Rp{{ number_format($totalOrder, 0, ',', '.') }}</strong></td>
            </tr>

            @if($order->diskon > 0)
                <tr>
                    <td colspan="4" class="right">DISKON</td>
                    <td class="right text-red">- Rp{{ number_format($order->diskon, 0, ',', '.') }}</td>
                </tr>
            @endif

            <tr>
                <td colspan="4" class="right">TOTAL SETELAH DISKON</td>
                <td class="right">Rp{{ number_format($totalOrder - $order->diskon, 0, ',', '.') }}</td>
            </tr>

            <tr>
                <td colspan="4" class="right">TOTAL DP</td>
                <td class="right">- Rp{{ number_format($order->dp, 0, ',', '.') }}</td>
            </tr>
            @if($order->pembayaran->sum('jumlah_bayar') > 0)
                <tr>
                    <td colspan="4" class="right">PEMBAYARAN TERCATAT</td>
                    <td class="right">- Rp{{ number_format($order->pembayaran->sum('jumlah_bayar'), 0, ',', '.') }}</td>
                </tr>
            @endif

            @if(strtolower($order->status_bayar) === 'lunas')
                <tr style="background-color:#d4edda;">
                    <td colspan="4" class="right"><strong>PEMBAYARAN (LUNAS)</strong></td>
                    <td class="right text-green"><strong>Rp{{ number_format($totalOrder - $order->diskon, 0, ',', '.') }}</strong></td>
                </tr>
            @else
                <tr style="background-color:#fff3cd;">
                    <td colspan="4" class="right"><strong>SISA PEMBAYARAN (BELUM LUNAS)</strong></td>
                    <td class="right text-red"><strong>Rp{{ number_format($sisaPembayaran, 0, ',', '.') }}</strong></td>
                </tr>
            @endif
        </tfoot>
    </table>

    <!-- Catatan -->
    <p style="margin-top: 15px; color: red;">
        <strong>NB:</strong>
        @if($order->status_bayar === 'piutang')
            Pembayaran selanjutnya jatuh tempo pada
            {{ $order->pembayaran->where('jenis_pembayaran', 'dp')->first()?->jatuh_tempo ? \Carbon\Carbon::parse($order->pembayaran->where('jenis_pembayaran', 'dp')->first()->jatuh_tempo)->translatedFormat('d F Y') : 'sesuai kesepakatan' }}.
        @else
            Terima kasih telah melakukan pembayaran lunas.
        @endif
    </p>

    <!-- Info Bank -->
    <div class="footer">
        <p><strong>Terima kasih telah berbelanja di {{ $global_pengaturan->nama_perusahaan ?? 'SFINATE INDUSTRIES' }}</strong></p>
        <p>Anda sudah ikut berdonasi sebesar Rp2.000!</p>
        <br>
        <img src="{{ public_path('images/bca.png') }}" alt="BCA" height="50">
        <p><strong>BCA</strong> - 725 506 3383 a.n SYAHRIAL HAMDANI AULIA</p>
    </div>
</div>
</body>
</html>
