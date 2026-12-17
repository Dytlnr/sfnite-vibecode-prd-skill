<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));

        $barangFisik = fn ($query) => $query->where(function ($query) {
            $query->whereNull('jenis_kaos')->orWhere('jenis_kaos', '!=', 'Jasa');
        });

        $barangs = Barang::where($barangFisik)->when($search, function ($query, $search) {
            return $query->where('nama_barang', 'like', '%' . $search . '%');
        })
        ->orderBy('id', 'desc')
        ->paginate(10)
        ->withQueryString();

        $barangMasukTerbaru = BarangMasuk::orderByDesc('tanggal_masuk')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        $ringkasan = [
            'jenis_barang' => Barang::where($barangFisik)->count(),
            'total_stok' => Barang::where($barangFisik)->sum('stok'),
            'stok_menipis' => Barang::where($barangFisik)->where('stok', '>', 0)->stokMenipis()->count(),
            'stok_habis' => Barang::where($barangFisik)->where('stok', '<=', 0)->count(),
        ];

        return view('barang.index', compact('barangs', 'barangMasukTerbaru', 'search', 'ringkasan'));
    }

    public function create()
    {
        $jenisKaosOptions = DB::table('kode_jenis_barang')->orderBy('nama')->pluck('nama')->all();

        // Nama yang sudah terdaftar menjadi saran, tetapi form tetap menerima nama baru.
        $namaBarangs = Barang::select('nama_barang')
                        ->where(function ($query) {
                            $query->whereNull('jenis_kaos')->orWhere('jenis_kaos', '!=', 'Jasa');
                        })
                        ->distinct()
                        ->orderBy('nama_barang', 'asc')
                        ->get();

        // Ambil semua data barang lengkap untuk autofill
        $dataBarang = \App\Models\Barang::select(
            'nama_barang',
            'warna',
            'ukuran',
            'stok',
            'satuan',
            'harga_modal',
            'harga_jual',
            'harga_diskon',
            'harga_satuan',
            'jenis_kaos',
            'lokasi'
        )
        ->where(function ($query) {
            $query->whereNull('jenis_kaos')->orWhere('jenis_kaos', '!=', 'Jasa');
        })
        ->get();

        return view('barang.create', compact('jenisKaosOptions', 'namaBarangs', 'dataBarang'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang'   => 'required',
            'satuan'        => 'required',
            'stok'          => 'required|numeric|min:1',
            'harga_modal'   => 'nullable|numeric|min:0',
            'harga_jual'    => 'required|numeric|min:0',
            'harga_diskon'  => 'nullable|numeric|min:0',
            'warna'         => 'nullable|string',
            'ukuran'        => 'nullable|string',
            'jenis_kaos'    => 'nullable|exists:kode_jenis_barang,nama',
            'lokasi'        => 'nullable|in:Gudang,Toko Pancor,Toko Produksi',
        ]);

        $validated['harga_satuan'] = max((float) $validated['harga_jual'] - (float) ($validated['harga_diskon'] ?? 0), 0);

        // Cek apakah barang sudah ada
        $existing = Barang::where('nama_barang', $request->nama_barang)
            ->where('warna', $request->warna)
            ->where('ukuran', $request->ukuran)
            ->where('jenis_kaos', $request->jenis_kaos)
            ->first();

        if ($existing) {
            // Ambil stok dari barang_masuk
            $stokMasuk = BarangMasuk::where('nama_barang', $request->nama_barang)->sum('jumlah');

            $stokBaru = $request->stok ?? $stokMasuk;
            $existing->stok += $stokBaru;

            $existing->harga_satuan = $validated['harga_satuan'];
            $existing->harga_modal  = $validated['harga_modal'] ?? null;
            $existing->harga_jual   = $validated['harga_jual'];
            $existing->harga_diskon = $validated['harga_diskon'] ?? 0;
            $existing->lokasi       = $request->lokasi;
            $existing->save();

            return redirect()->route('barang.index')->with('success', 'Stok barang diperbarui.');
        }

        // Simpan barang baru
        Barang::create([
            'kode_barang'    => 'BRG-' . mt_rand(100000, 999999),
            'nama_barang'    => $request->nama_barang,
            'satuan'         => $request->satuan,
            'stok'           => $request->stok,
            'harga_satuan'   => $validated['harga_satuan'],
            'harga_modal'    => $validated['harga_modal'] ?? null,
            'harga_jual'     => $validated['harga_jual'],
            'harga_diskon'   => $validated['harga_diskon'] ?? 0,
            'warna'          => $request->warna,
            'ukuran'         => $request->ukuran,
            'jenis_kaos'     => $request->jenis_kaos,
            'lokasi'         => $request->lokasi,
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang baru berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        $jenisKaosOptions = DB::table('kode_jenis_barang')->orderBy('nama')->pluck('nama')->all();
        return view('barang.edit', compact('barang', 'jenisKaosOptions'));
    }

    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'nama_barang' => 'required',
            'satuan'      => 'required',
            'stok'        => 'required|numeric|min:0',
            'harga_modal' => 'nullable|numeric|min:0',
            'harga_jual'  => 'required|numeric|min:0',
            'harga_diskon'=> 'nullable|numeric|min:0',
            'warna'       => 'nullable|string',
            'ukuran'      => 'nullable|string',
            'jenis_kaos'  => 'nullable|exists:kode_jenis_barang,nama',
            'lokasi'      => 'nullable|in:Gudang,Toko Pancor,Toko Produksi',
        ]);

        $validated['harga_satuan'] = max((float) $validated['harga_jual'] - (float) ($validated['harga_diskon'] ?? 0), 0);
        $barang->update($validated);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus.');
    }
}
