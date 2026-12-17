<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\Keuangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BarangMasukController extends Controller
{
    public function index()
    {
        $barangMasuks = BarangMasuk::with('barang')->latest()->get();
        return view('barang_masuk.index', compact('barangMasuks'));
    }

    public function create()
    {
        $barangs = Barang::orderBy('nama_barang')->get();
        return view('barang_masuk.create', compact('barangs'));
    }

    public function edit(BarangMasuk $barangMasuk)
    {
        $barangs = Barang::orderBy('nama_barang')->get();
        return view('barang_masuk.edit', compact('barangMasuk', 'barangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_id'      => 'nullable|integer|exists:barangs,id',
            'nama_barang'    => 'required|string|max:255',
            'satuan_baru'    => 'nullable|in:meter,gulung,kg',
            'jenis_penerimaan' => 'required|in:pembelian,produksi',
            'jumlah'         => 'required|integer|min:1',
            'harga_modal'    => 'nullable|numeric|min:0',
            'supplier'       => 'nullable|string|max:255',
            'tanggal_masuk'  => 'required|date',
            'keterangan'     => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            if (!empty($validated['barang_id'])) {
                $barang = Barang::whereKey($validated['barang_id'])->lockForUpdate()->firstOrFail();
            } else {
                $satuanBaru = $validated['satuan_baru'] ?? 'meter';
                $barang = Barang::where('nama_barang', $validated['nama_barang'])
                    ->where('jenis_kaos', 'Kain')
                    ->where('satuan', $satuanBaru)
                    ->lockForUpdate()
                    ->first();

                if (!$barang) {
                    $barang = Barang::create([
                        'kode_barang' => 'KAIN-' . strtoupper(\Illuminate\Support\Str::random(8)),
                        'nama_barang' => $validated['nama_barang'],
                        'jenis_kaos' => 'Kain',
                        'satuan' => $satuanBaru,
                        'stok' => 0,
                        'harga_satuan' => 0,
                        'harga_jual' => 0,
                        'harga_modal' => $validated['harga_modal'] ?? null,
                    ]);
                }
            }

            $barangMasuk = BarangMasuk::create([
                'barang_id' => $barang->id,
                'kode_masuk' => 'BM-' . strtoupper(\Illuminate\Support\Str::random(8)),
                'nama_barang' => $barang->nama_barang,
                'jenis_penerimaan' => $validated['jenis_penerimaan'],
                'jumlah' => $validated['jumlah'],
                'harga_modal' => $validated['harga_modal'] ?? null,
                'supplier' => $validated['supplier'] ?? null,
                'tanggal_masuk' => $validated['tanggal_masuk'],
                'keterangan' => $validated['keterangan'] ?? null,
                'stok_diterapkan' => true,
            ]);

            $barang->increment('stok', $validated['jumlah']);
            $this->syncPengeluaran($barangMasuk);
        });

        return redirect()->route('barang.index')->with('success', 'Barang masuk berhasil dicatat, stok bertambah, dan daftar barang sudah diperbarui.');
    }

    public function destroy($id)
    {
        $barangMasuk = BarangMasuk::findOrFail($id);

        try {
            DB::transaction(function () use ($barangMasuk) {
                $barangMasuk = BarangMasuk::whereKey($barangMasuk->id)->lockForUpdate()->firstOrFail();
                if ($barangMasuk->stok_diterapkan && $barangMasuk->barang_id) {
                    $barang = Barang::whereKey($barangMasuk->barang_id)->lockForUpdate()->first();
                    if ($barang && (int) $barang->stok < (int) $barangMasuk->jumlah) {
                        throw ValidationException::withMessages(['jumlah' => 'Catatan tidak dapat dihapus karena sebagian stok sudah terpakai.']);
                    }
                    if ($barang) {
                        $barang->decrement('stok', $barangMasuk->jumlah);
                    }
                }
                Keuangan::where('sumber', 'barang_masuk')->where('sumber_id', $barangMasuk->id)->delete();
                $barangMasuk->delete();
            });
        } catch (ValidationException $exception) {
            return back()->withErrors($exception->errors());
        }

        return redirect()->route('barang.index')->with('success', 'Catatan barang masuk dihapus dan stok pada daftar barang sudah disesuaikan.');
    }

    public function update(Request $request, BarangMasuk $barangMasuk)
    {
        $validated = $request->validate([
            'jenis_penerimaan' => 'required|in:pembelian,produksi',
            'jumlah' => 'required|integer|min:1',
            'harga_modal' => 'nullable|numeric|min:0',
            'supplier' => 'nullable|string|max:255',
            'tanggal_masuk' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        try {
            DB::transaction(function () use ($barangMasuk, $validated) {
                $record = BarangMasuk::whereKey($barangMasuk->id)->lockForUpdate()->firstOrFail();
                if ($record->stok_diterapkan && $record->barang_id) {
                    $barang = Barang::whereKey($record->barang_id)->lockForUpdate()->first();
                    $selisih = (int) $validated['jumlah'] - (int) $record->jumlah;
                    if ($barang && $selisih < 0 && (int) $barang->stok < abs($selisih)) {
                        throw ValidationException::withMessages(['jumlah' => 'Jumlah tidak dapat dikurangi karena sebagian stok sudah terpakai.']);
                    }
                    if ($barang && $selisih !== 0) {
                        $barang->increment('stok', $selisih);
                    }
                }

                $record->update([
                    'jenis_penerimaan' => $validated['jenis_penerimaan'],
                    'jumlah' => $validated['jumlah'],
                    'harga_modal' => $validated['harga_modal'] ?? null,
                    'supplier' => $validated['supplier'] ?? null,
                    'tanggal_masuk' => $validated['tanggal_masuk'],
                    'keterangan' => $validated['keterangan'] ?? null,
                ]);
                $this->syncPengeluaran($record);
            });
        } catch (ValidationException $exception) {
            return back()->withInput()->withErrors($exception->errors());
        }

        return redirect()->route('barang.index')->with('success', 'Catatan barang masuk diperbarui dan stok pada daftar barang sudah disesuaikan.');
    }

    private function syncPengeluaran(BarangMasuk $barangMasuk): void
    {
        $jumlah = (int) round((float) $barangMasuk->harga_modal * (int) $barangMasuk->jumlah);
        $query = Keuangan::where('sumber', 'barang_masuk')->where('sumber_id', $barangMasuk->id);

        if ($barangMasuk->jenis_penerimaan !== 'pembelian' || $jumlah < 1) {
            $query->delete();
            return;
        }

        $supplier = $barangMasuk->supplier ? ' · ' . $barangMasuk->supplier : '';
        Keuangan::updateOrCreate(
            ['sumber' => 'barang_masuk', 'sumber_id' => $barangMasuk->id],
            [
                'tanggal' => $barangMasuk->tanggal_masuk,
                'keterangan' => 'Pembelian stok: ' . $barangMasuk->nama_barang . $supplier,
                'jenis' => 'keluar',
                'jumlah' => $jumlah,
            ]
        );
    }
}
