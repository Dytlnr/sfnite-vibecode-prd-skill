<?php

namespace App\Http\Controllers;

use App\Exports\LaporanExport;
use App\Models\Orderan;
use Carbon\Carbon;
use DB;
use Excel;
use Illuminate\Http\Request;
use PDF;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->terapkanFilter($request, Orderan::with('details.barang'))
            ->orderBy('tanggal', 'desc');
        $rekap = $this->buatRekap((clone $query)->get());
        $data = $query->paginate(10)->withQueryString();

        return view('laporan.index', compact('data', 'rekap'));
    }

    public function filter(Request $request)
    {
        $query = $this->terapkanFilter($request, Orderan::with(['details.barang']));

        $rekap = $this->buatRekap((clone $query)->get());
        $data = $query->orderBy('tanggal', 'desc')->paginate(10)->withQueryString();

        return view('laporan.index', compact('data', 'rekap'));
    }

    private function terapkanFilter(Request $request, $query)
    {
        $start = $request->start_date ? Carbon::createFromFormat('d/m/Y', $request->start_date)->format('Y-m-d') : null;
        $end = $request->end_date ? Carbon::createFromFormat('d/m/Y', $request->end_date)->format('Y-m-d') : null;

        if ($start && $end) {
            $query->whereBetween('tanggal', [$start, $end]);
        }

        if ($request->filled('nama_pelanggan')) {
            $query->where('nama_pelanggan', 'like', '%' . $request->nama_pelanggan . '%');
        }

        if ($request->filled('status_bayar')) {
            $request->status_bayar === 'lunas'
                ? $query->whereIn('status_bayar', ['lunas', 'sudah'])
                : $query->where('status_bayar', $request->status_bayar);
        }

        if ($request->filled('metode')) {
            $query->whereHas('pembayaran', fn ($pembayaran) => $pembayaran->where('metode', $request->metode));
        }

        if ($request->input('jenis_pesanan') === 'barang') {
            $query->where('is_jasa', false);
        } elseif ($request->input('jenis_pesanan') === 'jasa') {
            $query->where('is_jasa', true);
        }

        return $query;
    }

    private function buatRekap($orderans): array
    {
        return [
            'total_order' => $orderans->count(),
            'total_qty' => $orderans->pluck('details')->flatten()->sum('jumlah'),
            'total_omzet' => $orderans->pluck('details')->flatten()->sum('subtotal'),
            'total_diskon' => $orderans->sum('diskon'),
            'total_dp' => $orderans->sum('dp'),
            'total_piutang' => $orderans->whereIn('status_bayar', ['belum', 'piutang'])->sum('harga_total'),
        ];
    }

    public function exportExcel(Request $request)
    {
        $orders = $this->terapkanFilter($request, Orderan::with([
            'details.barang',
            'details.gramasi',
            'details.cotton',
            'details.tinta',
            'details.sizeDewasa',
            'details.sizeAnak',
            'pembayaran',
        ]))->orderByDesc('tanggal')->get();

        return Excel::download(
            new LaporanExport($orders),
            'laporan_penjualan_' . now()->format('Ymd_His') . '.xlsx'
        );
    }

    public function exportPDF(Request $request)
    {
        $data = Orderan::with('details.barang')
            ->filterByRequest($request)
            ->when($request->input('jenis_pesanan') === 'barang', fn ($query) => $query->where('is_jasa', false))
            ->when($request->input('jenis_pesanan') === 'jasa', fn ($query) => $query->where('is_jasa', true))
            ->get();

        $pdf = PDF::loadView('laporan.export-pdf', compact('data'));
        return $pdf->download('laporan_penjualan.pdf');
    }

    public function piutang(Request $request)
    {
        $pencarian = trim((string) $request->query('cari'));

        $query = Orderan::with('pembayaran')
            ->whereIn('status_bayar', ['belum', 'piutang'])
            ->when($pencarian !== '', function ($query) use ($pencarian) {
                $query->where(function ($query) use ($pencarian) {
                    $query->where('nama_pelanggan', 'like', "%{$pencarian}%")
                        ->orWhere('kode_order', 'like', "%{$pencarian}%");
                });
            });

        $semuaPiutang = (clone $query)->get()->map(function ($order) {
            $order->sisa_piutang = $order->sisa_tagihan;
            return $order;
        });

        $ringkasan = [
            'total_piutang' => $semuaPiutang->sum('sisa_piutang'),
            'jumlah_tagihan' => $semuaPiutang->count(),
            'jatuh_tempo' => $semuaPiutang->filter(fn ($order) => $order->tanggal_selesai && Carbon::parse($order->tanggal_selesai)->lt(today()))->count(),
            'pelanggan' => $semuaPiutang->pluck('nama_pelanggan')->unique()->count(),
        ];

        $data = $query
            ->orderBy('tanggal', 'desc')
            ->paginate(10)
            ->withQueryString();

        $data->getCollection()->transform(function ($order) {
            $order->sisa_piutang = $order->sisa_tagihan;
            return $order;
        });

        return view('laporan.piutang', compact('data', 'ringkasan', 'pencarian'));
    }
    public function barangTerjual(Request $request)
    {
        $start = $request->start_date ? Carbon::createFromFormat('d/m/Y', $request->start_date)->format('Y-m-d') : null;
        $end   = $request->end_date ? Carbon::createFromFormat('d/m/Y', $request->end_date)->format('Y-m-d') : null;

        $query = DB::table('orderan_details')
            ->join('orderans', 'orderans.id', '=', 'orderan_details.orderan_id')
            ->join('barangs', 'barangs.id', '=', 'orderan_details.barang_id')
            ->select('barangs.nama_barang', DB::raw('SUM(orderan_details.jumlah) as total_jumlah'), DB::raw('SUM(orderan_details.subtotal) as total_omzet'))
            ->groupBy('barangs.nama_barang')
            ->orderBy('total_jumlah', 'desc');

        if ($start && $end) {
            $query->whereBetween('orderans.tanggal', [$start, $end]);
        }

        if ($request->filled('cari')) {
            $query->where('barangs.nama_barang', 'like', '%' . trim($request->cari) . '%');
        }

        $semuaData = (clone $query)->get();
        $ringkasan = [
            'jenis_terjual' => $semuaData->count(),
            'total_jumlah' => $semuaData->sum('total_jumlah'),
            'total_omzet' => $semuaData->sum('total_omzet'),
            'produk_terlaris' => $semuaData->first()->nama_barang ?? '-',
            'jumlah_tertinggi' => (int) ($semuaData->max('total_jumlah') ?? 0),
        ];

        $data = $query->paginate(10)->withQueryString();

        return view('laporan.barang-terjual', compact('data', 'ringkasan'));
    }

    public function pelanggan(Request $request)
    {
        $start = $request->start_date ? Carbon::createFromFormat('d/m/Y', $request->start_date)->format('Y-m-d') : null;
        $end   = $request->end_date ? Carbon::createFromFormat('d/m/Y', $request->end_date)->format('Y-m-d') : null;

        $query = DB::table('orderans')
            ->join('orderan_details', 'orderans.id', '=', 'orderan_details.orderan_id')
            ->leftJoin('members', 'orderans.member_id', '=', 'members.id')
            ->leftJoin('point_members', 'members.id', '=', 'point_members.member_id')
            ->select(
                'orderans.nama_pelanggan',
                'orderans.member_id',
                DB::raw('COALESCE(point_members.total_point, 0) as total_point'),
                DB::raw('COUNT(DISTINCT orderans.id) as total_order'),
                DB::raw('SUM(orderan_details.jumlah) as total_barang'),
                DB::raw('SUM(orderan_details.subtotal) as total_omzet')
            )
            ->groupBy('orderans.nama_pelanggan', 'orderans.member_id', 'point_members.total_point')
            ->orderByDesc('total_omzet');

        if ($start && $end) {
            $query->whereBetween('orderans.tanggal', [$start, $end]);
        }

        if ($request->filled('cari')) {
            $query->where('orderans.nama_pelanggan', 'like', '%' . trim($request->cari) . '%');
        }

        $semuaData = (clone $query)->get();
        $ringkasan = [
            'total_pelanggan' => $semuaData->count(),
            'total_member' => $semuaData->whereNotNull('member_id')->count(),
            'total_order' => $semuaData->sum('total_order'),
            'total_omzet' => $semuaData->sum('total_omzet'),
            'pelanggan_terbaik' => $semuaData->first()->nama_pelanggan ?? '-',
            'omzet_tertinggi' => (float) ($semuaData->max('total_omzet') ?? 0),
        ];

        $data = $query->paginate(10)->withQueryString();

        return view('laporan.pelanggan', compact('data', 'ringkasan'));
    }

}
