<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\JenisBarangCategory;
use App\Models\JenisBarangVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JenisBarangController extends Controller
{
    public function index()
    {
        $gramasi    = DB::table('kode_gramasi')->get();
        $tinta      = DB::table('kode_tinta_sablon')->get();
        $cotton     = DB::table('kode_jenis_cotton')->orderBy('nama')->get()
            ->map(function ($item) { $item->jenis = 'cotton'; return $item; });
        $sizeDewasa = DB::table('kode_size_dewasa')->get()->map(function ($item) { $item->jenis = 'size_dewasa'; $item->kategori = 'Dewasa'; return $item; });
        $sizeAnak   = DB::table('kode_size_anak')->get()->map(function ($item) { $item->jenis = 'size_anak'; $item->kategori = 'Anak'; return $item; });
        $ukuran = $sizeDewasa->concat($sizeAnak)->sortBy('nama')->values();
        $warna      = DB::table('kode_jenis_warna')->get();
        $jenisBarang = DB::table('kode_jenis_barang')->orderBy('nama')->get()
            ->map(function ($item) { $item->jenis = 'jenis_barang'; return $item; });
        $customCategories = JenisBarangCategory::with('variants')->orderBy('nama')->get();
        $fixedGroups = collect($this->fixedGroupDefaults())->map(function ($group, $key) {
            $saved = DB::table('fixed_jenis_barang_groups')->where('category_key', $key)->first();
            return array_merge($group, [
                'nama' => $saved?->nama ?? $group['nama'],
                'deskripsi' => $saved?->deskripsi ?? $group['deskripsi'],
                'aktif' => (bool) ($saved?->aktif ?? true),
            ]);
        });
        return view('jenis_barang.index', compact(
            'gramasi', 'tinta', 'cotton', 'ukuran', 'warna', 'jenisBarang', 'customCategories', 'fixedGroups'));
    }

    private function fixedGroupDefaults(): array
    {
        return [
            'jenis_barang' => ['nama' => 'Jenis Barang', 'deskripsi' => 'Tambahkan model barang yang dipakai pada katalog dan transaksi.'],
            'gramasi' => ['nama' => 'Jenis Gramasi', 'deskripsi' => 'Klasifikasi ketebalan dan berat bahan.'],
            'tinta' => ['nama' => 'Jenis Tinta', 'deskripsi' => 'Pilihan tinta dan biaya tambahannya.'],
            'cotton' => ['nama' => 'Jenis Cotton', 'deskripsi' => 'Pilihan bahan cotton untuk rincian pesanan.'],
            'ukuran' => ['nama' => 'Ukuran Kaos', 'deskripsi' => 'Daftar ukuran dewasa dan anak dalam satu tempat.'],
            'warna' => ['nama' => 'Jenis Warna', 'deskripsi' => 'Jumlah kombinasi warna dan biaya cetak.'],
        ];
    }

    public function updateFixedGroup(Request $request, string $key)
    {
        abort_unless(array_key_exists($key, $this->fixedGroupDefaults()), 404);
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:255',
        ]);
        DB::table('fixed_jenis_barang_groups')->updateOrInsert(
            ['category_key' => $key],
            ['nama' => $validated['nama'], 'deskripsi' => $validated['deskripsi'] ?? null, 'aktif' => true, 'updated_at' => now(), 'created_at' => now()]
        );

        return back()->with('success', 'Nama dan keterangan kategori berhasil diperbarui.');
    }

    public function destroyFixedGroup(string $key)
    {
        abort_unless(array_key_exists($key, $this->fixedGroupDefaults()), 404);
        if (in_array($key, ['jenis_barang', 'ukuran'], true)) {
            return back()->with('error', 'Kategori ini dibutuhkan oleh alur katalog dan ukuran, jadi tidak dapat dihapus.');
        }
        $defaults = $this->fixedGroupDefaults()[$key];
        DB::table('fixed_jenis_barang_groups')->updateOrInsert(
            ['category_key' => $key],
            ['nama' => $defaults['nama'], 'deskripsi' => $defaults['deskripsi'], 'aktif' => false, 'updated_at' => now(), 'created_at' => now()]
        );

        return back()->with('success', 'Kategori disembunyikan dari form transaksi baru. Data kategori dan order lama tetap tersimpan.');
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100|unique:jenis_barang_categories,nama',
            'deskripsi' => 'nullable|string|max:255',
        ]);

        JenisBarangCategory::create($validated);

        return back()->with('success', 'Jenis barang baru berhasil ditambahkan. Sekarang tambahkan variannya pada kartu jenis tersebut.');
    }

    public function updateCategory(Request $request, JenisBarangCategory $category)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100|unique:jenis_barang_categories,nama,' . $category->id,
            'deskripsi' => 'nullable|string|max:255',
        ]);
        $category->update($validated);

        return back()->with('success', 'Nama jenis barang berhasil diperbarui.');
    }

    public function destroyCategory(JenisBarangCategory $category)
    {
        $category->delete();

        return back()->with('success', 'Jenis barang dan seluruh variannya berhasil dihapus.');
    }

    public function storeVariant(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:jenis_barang_categories,id',
            'kode' => 'required|string|max:20',
            'nama' => 'required|string|max:255',
            'harga' => 'nullable|numeric|min:0',
        ]);
        $duplicate = JenisBarangVariant::where('category_id', $validated['category_id'])
            ->where(fn ($query) => $query->where('kode', $validated['kode'])->orWhere('nama', $validated['nama']))
            ->exists();
        if ($duplicate) {
            return back()->withErrors(['kode' => 'Kode atau nama varian sudah digunakan pada jenis barang ini.'])->withInput();
        }
        JenisBarangVariant::create($validated);

        return back()->with('success', 'Varian berhasil ditambahkan.');
    }

    public function updateVariant(Request $request, JenisBarangVariant $variant)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:20',
            'nama' => 'required|string|max:255',
            'harga' => 'nullable|numeric|min:0',
        ]);
        $duplicate = JenisBarangVariant::where('category_id', $variant->category_id)
            ->where('id', '!=', $variant->id)
            ->where(fn ($query) => $query->where('kode', $validated['kode'])->orWhere('nama', $validated['nama']))
            ->exists();
        if ($duplicate) {
            return back()->withErrors(['kode' => 'Kode atau nama varian sudah digunakan pada jenis barang ini.'])->withInput();
        }
        $variant->update($validated);

        return back()->with('success', 'Varian berhasil diperbarui.');
    }

    public function destroyVariant(JenisBarangVariant $variant)
    {
        $variant->delete();

        return back()->with('success', 'Varian berhasil dihapus.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis' => 'required|in:gramasi,tinta,cotton,size_dewasa,size_anak,warna,jenis_barang',
            'kode' => 'required|string|max:20|unique:' . $this->getTableName($request->jenis) . ',kode',
            'nama' => 'required|string|max:255|unique:' . $this->getTableName($request->jenis) . ',nama',
        ]);

        $data = [
            'kode' => $request->kode,
            'nama' => $request->nama,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if (in_array($request->jenis, ['tinta', 'warna'])) {
            $request->validate([
                'harga' => 'required|numeric|min:0',
            ]);
            $data['harga'] = $request->harga;
        }

        DB::table($this->getTableName($request->jenis))->insert($data);

        return back()->with('success', 'Data berhasil ditambahkan.');
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'jenis' => 'required|in:gramasi,tinta,cotton,size_dewasa,size_anak,warna,jenis_barang',
            'id' => 'required|integer',
        ]);

        $table = $this->getTableName($request->jenis);
        $record = DB::table($table)->where('id', $request->id)->first();
        if (!$record) {
            return back()->with('error', 'Data jenis tidak ditemukan.');
        }
        if ($request->jenis === 'jenis_barang' && Barang::where('jenis_kaos', $record->nama)->exists()) {
            return back()->with('error', 'Jenis barang sedang dipakai pada data barang dan tidak bisa dihapus.');
        }
        if ($request->jenis === 'cotton' && DB::table('orderan_details')->where('kd_cotton', $record->id)->exists()) {
            return back()->with('error', 'Jenis cotton sedang dipakai pada rincian order dan tidak bisa dihapus.');
        }

        DB::table($table)->where('id', $request->id)->delete();

        return back()->with('success', 'Data berhasil dihapus.');
    }

    private function getTableName($jenis)
    {
        return match ($jenis) {
            'gramasi'       => 'kode_gramasi',
            'tinta'         => 'kode_tinta_sablon',
            'size_dewasa'   => 'kode_size_dewasa',
            'size_anak'     => 'kode_size_anak',
            'warna'         => 'kode_jenis_warna',
            'cotton'        => 'kode_jenis_cotton',
            'jenis_barang'  => 'kode_jenis_barang',
            default         => abort(400, 'Jenis tidak valid.'),
        };
    }

    public function update(Request $request)
    {
        $request->validate([
            'jenis' => 'required|in:gramasi,tinta,cotton,size_dewasa,size_anak,warna,jenis_barang',
            'id' => 'required|integer',
            'kode' => 'required|string|max:20',
            'nama' => 'required|string|max:255',
        ]);

        $table = $this->getTableName($request->jenis);

        $exists = DB::table($table)
                    ->where('kode', $request->kode)
                    ->where('id', '!=', $request->id)
                    ->exists();
        if ($exists) {
            return back()->withErrors(['kode' => 'Kode sudah dipakai.']);
        }

        $namaDipakai = DB::table($table)
            ->where('nama', $request->nama)
            ->where('id', '!=', $request->id)
            ->exists();
        if ($namaDipakai) {
            return back()->withErrors(['nama' => 'Nama jenis sudah terdaftar.']);
        }

        $record = DB::table($table)->where('id', $request->id)->first();
        if (!$record) {
            return back()->with('error', 'Data jenis tidak ditemukan.');
        }

        $data = [
            'kode' => $request->kode,
            'nama' => $request->nama,
            'updated_at' => now(),
        ];

        if (in_array($request->jenis, ['tinta', 'warna'])) {
            $request->validate([
                'harga' => 'required|numeric|min:0',
            ]);
            $data['harga'] = $request->harga;
        }

        DB::table($table)
        ->where('id', $request->id)
        ->update($data);

        if ($request->jenis === 'jenis_barang') {
            Barang::where('jenis_kaos', $record->nama)->update(['jenis_kaos' => $request->nama]);
        }

        return back()->with('success', 'Data berhasil diperbarui.');
    }
}
