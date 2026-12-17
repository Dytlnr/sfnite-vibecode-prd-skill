<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Member;
use App\Models\Orderan;
use App\Models\OrderanDetail;
use App\Models\Pembayaran;
use App\Models\PointMember;
use App\Models\PointSetting;
use App\Models\RiwayatPoin;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use App\Models\Keuangan;
use Auth;
use PDF;

class KasirController extends Controller
{
    private function fixedTypeActive(string $key): bool
    {
        $active = DB::table('fixed_jenis_barang_groups')->where('category_key', $key)->value('aktif');
        return $active === null ? true : (bool) $active;
    }

    public function index()
    {
        return redirect()->route('kasir.transaksi.barang');
    }

    public function transaksiBarang()
    {
        return $this->tampilkanFormTransaksi('barang');
    }

    public function transaksiJasaSablon()
    {
        return redirect()->route('kasir.transaksi.barang');
    }

    private function tampilkanFormTransaksi(string $jenisPesanan)
    {
        $keranjang = Session::get('keranjang', []);
        $jumlahBarangDalamKeranjang = [];
        $jumlahJasaDalamKeranjang = [];
        foreach ($keranjang as $baris) {
            $kategori = $baris['kategori_ukuran'] ?? null;
            $ukuranId = $kategori === 'dewasa'
                ? ($baris['size_dewasa_id'] ?? null)
                : ($kategori === 'anak' ? ($baris['size_anak_id'] ?? null) : null);
            if (!$kategori || !$ukuranId) continue;

            $key = $kategori . ':' . $ukuranId;
            if (!empty($baris['is_jasa'])) {
                $jumlahJasaDalamKeranjang[$key] = ($jumlahJasaDalamKeranjang[$key] ?? 0) + (int) $baris['jumlah'];
            } else {
                $jumlahBarangDalamKeranjang[$key] = ($jumlahBarangDalamKeranjang[$key] ?? 0) + (int) $baris['jumlah'];
            }
        }
        $jumlahUkuranJasaTertunda = [];
        foreach ($jumlahBarangDalamKeranjang as $key => $jumlah) {
            $jumlahUkuranJasaTertunda[$key] = max(0, $jumlah - ($jumlahJasaDalamKeranjang[$key] ?? 0));
        }
        $modePesanan = Session::get('kasir_mode_pesanan', Session::get('kasir_jasa_aktif', false) ? 'barang_sablon' : 'barang');
        $jasaAktif = $modePesanan !== 'barang';
        $barangs = Barang::where(function ($query) {
            $query->whereNull('jenis_kaos')->orWhere('jenis_kaos', '!=', 'Jasa');
        })->get();
        $gramasi = DB::table('kode_gramasi')->get();
        $tinta = DB::table('kode_tinta_sablon')->get();
        $cotton = DB::table('kode_jenis_cotton')->orderBy('nama')->get();
        $ukuranDewasa = DB::table('kode_size_dewasa')->get();
        $ukuranAnak = DB::table('kode_size_anak')->get();
        $members = Member::with('point')->get();
        $pointSetting = PointSetting::first() ?? new PointSetting(['nominal' => 10000, 'point' => 1]);
        $nilaiPerPoin = $pointSetting && (int) $pointSetting->point > 0
            ? (int) $pointSetting->nominal / (int) $pointSetting->point
            : 0;
        $jenisWarna = DB::table('kode_jenis_warna')->get();
        $customJenisBarang = \App\Models\JenisBarangCategory::with('variants')->orderBy('nama')->get();
        $fixedTypeDefaults = ['gramasi' => 'Jenis Gramasi', 'tinta' => 'Jenis Tinta', 'cotton' => 'Jenis Cotton', 'warna' => 'Jenis Warna'];
        $savedFixedTypes = DB::table('fixed_jenis_barang_groups')->whereIn('category_key', array_keys($fixedTypeDefaults))->get()->keyBy('category_key');
        $fixedTypes = collect($fixedTypeDefaults)->mapWithKeys(function ($defaultName, $key) use ($savedFixedTypes) {
            $saved = $savedFixedTypes->get($key);
            return [$key => ['nama' => $saved?->nama ?? $defaultName, 'aktif' => (bool) ($saved?->aktif ?? true)]];
        });

        return view('kasir.index', compact(
            'keranjang', 'barangs', 'gramasi', 'tinta', 'cotton', 'ukuranDewasa', 'ukuranAnak', 'members', 'jenisWarna', 'customJenisBarang', 'fixedTypes', 'jenisPesanan', 'jasaAktif', 'modePesanan', 'jumlahUkuranJasaTertunda', 'pointSetting', 'nilaiPerPoin'
        ));
    }

    public function tambahBarang(Request $request)
    {
        $validated = $request->validate([
            'mode_pesanan' => 'required|in:barang,barang_sablon',
            'barang_id' => 'required|integer',
            'nama_pelanggan' => 'required|string|max:255',
            'jumlah_ukuran' => 'required|array',
            'jumlah_ukuran.*' => 'nullable|integer|min:0',
            'tanggal_selesai' => 'required|string',
            'kd_gramasi' => $this->fixedTypeActive('gramasi') ? 'required|exists:kode_gramasi,id' : 'nullable|exists:kode_gramasi,id',
            'kd_cotton' => $this->fixedTypeActive('cotton') ? 'required|exists:kode_jenis_cotton,id' : 'nullable|exists:kode_jenis_cotton,id',
            'kd_tinta' => $this->fixedTypeActive('tinta') && $request->input('mode_pesanan') === 'barang_sablon'
                ? 'required|exists:kode_tinta_sablon,id'
                : 'nullable|exists:kode_tinta_sablon,id',
            'dp' => 'required|integer|min:1',
            'dp_persen' => 'required|numeric|min:60|max:100',
            'diskon' => 'nullable|numeric|min:0',
            'warna' => 'nullable|string',
            'custom_variants' => 'nullable|array',
            'custom_variants.*' => 'nullable|integer|exists:jenis_barang_variants,id',
            'include_jasa' => 'nullable|boolean',
        ], [
            'dp.required' => 'Nominal DP wajib diisi.',
            'dp.min' => 'Nominal DP minimal Rp1.',
            'dp_persen.min' => 'DP minimal 60% sesuai SOP.',
            'dp_persen.max' => 'DP maksimal 100% dari total pesanan.',
            'jumlah_ukuran.required' => 'Isi jumlah untuk minimal satu ukuran.',
        ]);

        if (collect(Session::get('keranjang', []))->contains(fn ($item) => !empty($item['is_makloon']))) {
            return back()->withInput()->with('error', 'Keranjang berisi pesanan makloon saja. Selesaikan atau kosongkan keranjang sebelum menambahkan barang dari stok.');
        }
        Session::put('kasir_jasa_aktif', $request->input('mode_pesanan') === 'barang_sablon');
        Session::put('kasir_mode_pesanan', $request->input('mode_pesanan'));

        $namaPelanggan = trim((string) $request->input('nama_pelanggan', ''));
        if ($namaPelanggan !== '') {
            Session::put('kasir_nama_pelanggan', $namaPelanggan);
        }

        if (empty(Session::get('kasir_nama_pelanggan'))) {
            return back()->withInput()->with('error', 'Isi nama pelanggan sekali dulu sebelum tambah barang.');
        }

        $barang = Barang::find($request->barang_id);
        if (!$barang) {
            return back()->withInput()->with('error', 'Barang tidak ditemukan.');
        }

        $pilihanUkuran = [];
        foreach ($request->input('jumlah_ukuran', []) as $key => $jumlahUkuran) {
            if ((int) $jumlahUkuran < 1) {
                continue;
            }

            if (!preg_match('/^(dewasa|anak):(\d+)$/', (string) $key, $matches)) {
                return back()->withInput()->with('error', 'Pilihan ukuran tidak valid. Silakan periksa kembali rincian ukuran.');
            }

            $kategoriUkuran = $matches[1];
            $ukuranId = (int) $matches[2];
            $tabelUkuran = $kategoriUkuran === 'dewasa' ? 'kode_size_dewasa' : 'kode_size_anak';
            $ukuranTerpilih = DB::table($tabelUkuran)->find($ukuranId);

            if (!$ukuranTerpilih) {
                return back()->withInput()->with('error', 'Ukuran yang dipilih tidak ditemukan.');
            }

            $pilihanUkuran[] = [
                'kategori' => $kategoriUkuran,
                'id' => $ukuranId,
                'nama' => $ukuranTerpilih->nama,
                'jumlah' => (int) $jumlahUkuran,
            ];
        }

        $jumlahTotal = collect($pilihanUkuran)->sum('jumlah');
        if ($jumlahTotal < 1) {
            return back()->withInput()->with('error', 'Isi jumlah untuk minimal satu ukuran.');
        }

        if ($jumlahTotal > $barang->stok) {
            return back()->withInput()->with('error', 'Total pesanan melebihi stok tersedia: ' . $barang->stok);
        }

        $tinta = $this->fixedTypeActive('tinta') && $request->input('mode_pesanan') === 'barang_sablon'
            ? DB::table('kode_tinta_sablon')->find($request->kd_tinta)
            : null;
        $hargaTinta = $tinta ? $tinta->harga : 0;
        $cotton = $this->fixedTypeActive('cotton') ? DB::table('kode_jenis_cotton')->find($request->kd_cotton) : null;
        if ($this->fixedTypeActive('cotton') && !$cotton) {
            return back()->withInput()->with('error', 'Jenis cotton yang dipilih tidak ditemukan.');
        }

        $warnaIds = [];
        if ($this->fixedTypeActive('warna') && $request->filled('warna')) {
            $warnaInput = $request->input('warna');
            if (is_string($warnaInput)) {
                $warnaIds = explode(',', $warnaInput);
            } elseif (is_array($warnaInput)) {
                $warnaIds = $warnaInput;
            }
        }

        $warnaData = DB::table('kode_jenis_warna')
            ->whereIn('id', $warnaIds)
            ->get();

        $warnaIds = $warnaData->pluck('id')->map(fn ($id) => (int) $id)->all();
        $hargaWarna = $warnaData->sum('harga');
        $selectedCustomVariants = $request->input('custom_variants', []);
        $customVariantIds = collect($selectedCustomVariants)->filter()->map(fn ($id) => (int) $id)->values();
        $customVariants = \App\Models\JenisBarangVariant::with('category')
            ->whereIn('id', $customVariantIds)
            ->get();
        if ($customVariants->count() !== $customVariantIds->count()) {
            return back()->withInput()->with('error', 'Varian jenis barang tidak ditemukan.');
        }
        foreach ($customVariants as $variant) {
            if ((int) ($selectedCustomVariants[$variant->category_id] ?? 0) !== (int) $variant->id) {
                return back()->withInput()->with('error', 'Varian yang dipilih tidak sesuai dengan jenis barangnya.');
            }
        }
        $hargaCustom = (int) $customVariants->sum(fn ($variant) => (int) ($variant->harga ?? 0));
        $customVariantSnapshot = $customVariants->map(fn ($variant) => [
            'category_id' => $variant->category_id,
            'category_name' => $variant->category->nama,
            'variant_id' => $variant->id,
            'variant_code' => $variant->kode,
            'variant_name' => $variant->nama,
            'harga' => (int) ($variant->harga ?? 0),
        ])->values()->all();
        $diskonTotal = (float) ($validated['diskon'] ?? 0);
        $totalKotor = ($barang->harga_satuan + $hargaTinta + $hargaWarna + $hargaCustom) * $jumlahTotal;
        if ($diskonTotal > $totalKotor) {
            return back()->withInput()->with('error', 'Diskon tidak boleh melebihi total harga pesanan.');
        }

        $nilaiItem = $totalKotor - $diskonTotal;
        $dpTotal = (int) $validated['dp'];
        $minimalDp = (int) ceil($nilaiItem * 0.6);
        if ($dpTotal < $minimalDp) {
            return back()->withInput()->with('error', 'DP minimal 60% dari total setelah diskon, yaitu Rp' . number_format($minimalDp, 0, ',', '.') . '.');
        }
        if ($dpTotal > max(0, $nilaiItem)) {
            return back()->withInput()->with('error', 'Nominal DP tidak boleh melebihi total pesanan setelah diskon.');
        }

        $keranjang = Session::get('keranjang', []);
        $dpTersalur = 0;
        $diskonTersalur = 0;
        foreach ($pilihanUkuran as $index => $ukuran) {
            $isTerakhir = $index === array_key_last($pilihanUkuran);
            $dpItem = $isTerakhir ? $dpTotal - $dpTersalur : round($dpTotal * $ukuran['jumlah'] / $jumlahTotal);
            $diskonItem = $isTerakhir ? $diskonTotal - $diskonTersalur : round($diskonTotal * $ukuran['jumlah'] / $jumlahTotal);
            $dpTersalur += $dpItem;
            $diskonTersalur += $diskonItem;
            $subtotal = ($barang->harga_satuan + $hargaTinta + $hargaWarna + $hargaCustom) * $ukuran['jumlah'];

            $barisBaru = [
                'id' => $barang->id,
                'nama' => $barang->nama_barang,
                'jumlah' => $ukuran['jumlah'],
                'harga' => $barang->harga_satuan,
                'subtotal' => $subtotal,
                'tinta' => $tinta ? $tinta->nama : null,
                'tinta_id' => $tinta ? $tinta->id : null,
                'tinta_harga' => $hargaTinta,
                'warna' => $warnaData->pluck('nama')->toArray(),
                'warna_ids' => $warnaData->pluck('id')->toArray(),
                'warna_harga' => $hargaWarna,
                'custom_variants' => $customVariantSnapshot,
                'custom_harga' => $hargaCustom,
                'gramasi' => $this->fixedTypeActive('gramasi') ? DB::table('kode_gramasi')->where('id', $request->kd_gramasi)->value('nama') : null,
                'gramasi_id' => $this->fixedTypeActive('gramasi') ? $request->kd_gramasi : null,
                'cotton' => $cotton->nama,
                'cotton_id' => $cotton->id,
                'ukuran' => $ukuran['nama'],
                'kategori_ukuran' => $ukuran['kategori'],
                'size_dewasa_id' => $ukuran['kategori'] === 'dewasa' ? $ukuran['id'] : null,
                'size_anak_id' => $ukuran['kategori'] === 'anak' ? $ukuran['id'] : null,
                'dp' => $dpItem,
                'diskon' => $diskonItem,
            ];

            $keranjangIndex = null;
            foreach ($keranjang as $cartIndex => $cartItem) {
                if (
                    $cartItem['id'] == $barisBaru['id']
                    && ($cartItem['size_dewasa_id'] ?? null) == $barisBaru['size_dewasa_id']
                    && ($cartItem['size_anak_id'] ?? null) == $barisBaru['size_anak_id']
                    && ($cartItem['gramasi_id'] ?? null) == $barisBaru['gramasi_id']
                    && ($cartItem['cotton_id'] ?? null) == $barisBaru['cotton_id']
                    && ($cartItem['tinta_id'] ?? null) == $barisBaru['tinta_id']
                    && ($cartItem['warna_ids'] ?? []) === $barisBaru['warna_ids']
                    && ($cartItem['custom_variants'] ?? []) === $barisBaru['custom_variants']
                ) {
                    $keranjangIndex = $cartIndex;
                    break;
                }
            }

            if ($keranjangIndex !== null) {
                $keranjang[$keranjangIndex]['jumlah'] += $barisBaru['jumlah'];
                $keranjang[$keranjangIndex]['subtotal'] += $barisBaru['subtotal'];
                $keranjang[$keranjangIndex]['dp'] += $barisBaru['dp'];
                $keranjang[$keranjangIndex]['diskon'] += $barisBaru['diskon'];
            } else {
                $keranjang[] = $barisBaru;
            }
        }

        Session::put('keranjang', $keranjang);
        Session::put('tanggal_selesai', $request->tanggal_selesai);

        $barang->stok -= $jumlahTotal;
        $barang->stok = max(0, $barang->stok);
        $barang->save();

        return back()->with('success', 'Barang ditambahkan ke keranjang.');
    }


    public function simpanTransaksi(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'nullable|exists:members,id',
            'no_whatsapp' => 'required|string|max:30',
            'poin_ditukar' => 'nullable|integer|min:0',
        ]);

        $keranjang = Session::get('keranjang', []);
        if (empty($keranjang)) {
            return back()->with('error', 'Keranjang kosong.');
        }
        foreach ($keranjang as $item) {
            if ((float) ($item['dp'] ?? 0) < 1) {
                return back()->with('error', 'DP wajib dibayar sebagai jaminan untuk setiap pesanan. Silakan isi DP sebelum menyimpan transaksi.');
            }
        }

        $namaPelanggan = trim((string) $request->input('nama_pelanggan', Session::get('kasir_nama_pelanggan', '')));
        if ($namaPelanggan === '') {
            return back()->with('error', 'Nama pelanggan wajib diisi.');
        }
        Session::put('kasir_nama_pelanggan', $namaPelanggan);

        $tanggalSelesaiRaw = Session::get('tanggal_selesai');
        if (!$tanggalSelesaiRaw) {
            return back()->with('error', 'Tanggal selesai tidak tersedia. Silakan isi ulang.');
        }

        try {
            $tanggalSelesai = Carbon::createFromFormat('d/m/Y', $tanggalSelesaiRaw)->format('Y-m-d');
        } catch (\Exception $e) {
            return back()->with('error', 'Format tanggal selesai tidak valid.');
        }

        $totalKotor = collect($keranjang)->sum(function($item) {
            $harga = $item['harga'] ?? 0;
            $tinta = $item['tinta_harga'] ?? 0;
            $warna = $item['warna_harga'] ?? 0;
            $jumlah = $item['jumlah'] ?? 0;

            return ($harga + $tinta + $warna) * $jumlah;
        });

        $totalDiskon = collect($keranjang)->sum('diskon');
        $totalDP = collect($keranjang)->sum('dp');
        $poinDitukar = (int) ($validated['poin_ditukar'] ?? 0);
        $memberId = $validated['member_id'] ?? null;
        $pointSetting = PointSetting::first();
        $nominalPoin = max(1, (int) ($pointSetting->nominal ?? 10000));
        $jumlahPoinPerNominal = max(1, (int) ($pointSetting->point ?? 1));
        $nilaiDiskonPoin = (int) round($poinDitukar * $nominalPoin / $jumlahPoinPerNominal);
        $nilaiSetelahDiskonKeranjang = max(0, $totalKotor - $totalDiskon);
        $maksDiskonPoin = max(0, $nilaiSetelahDiskonKeranjang - $totalDP);

        $minimalDpOrder = (int) ceil($nilaiSetelahDiskonKeranjang * 0.6);
        if ($totalDP < $minimalDpOrder) {
            return back()->withInput()->with('error', 'Total DP order minimal 60% dari nilai pesanan setelah diskon, yaitu Rp' . number_format($minimalDpOrder, 0, ',', '.') . '.');
        }
        if ($totalDP > $nilaiSetelahDiskonKeranjang) {
            return back()->withInput()->with('error', 'Total DP tidak boleh melebihi nilai pesanan setelah diskon.');
        }
        if ($poinDitukar > 0 && !$memberId) {
            return back()->withInput()->with('error', 'Pilih member terlebih dahulu untuk menukarkan poin.');
        }
        if ($nilaiDiskonPoin > $maksDiskonPoin) {
            return back()->withInput()->with('error', 'Nilai diskon dari poin melebihi sisa pembayaran pesanan. Kurangi poin yang ditukar.');
        }

        $nilaiOrderBersih = $nilaiSetelahDiskonKeranjang - $nilaiDiskonPoin;
        $totalDiskonFinal = $totalDiskon + $nilaiDiskonPoin;
        $order = DB::transaction(function () use ($keranjang, $namaPelanggan, $request, $memberId, $poinDitukar, $nilaiDiskonPoin, $nilaiOrderBersih, $totalDiskonFinal, $totalDP, $tanggalSelesai) {
            $point = null;
            if ($poinDitukar > 0) {
                $point = PointMember::where('member_id', $memberId)->lockForUpdate()->first();
                if (!$point || (int) $point->total_point < $poinDitukar) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'poin_ditukar' => 'Saldo poin member tidak mencukupi. Perbarui saldo lalu coba lagi.',
                    ]);
                }
            }

            $order = Orderan::create([
                'kode_order' => 'ORD-' . strtoupper(Str::random(6)),
                'nama_pelanggan' => $namaPelanggan,
                'no_whatsapp' => trim((string) $request->no_whatsapp),
                'member_id' => $memberId,
                'harga_total' => max(0, $nilaiOrderBersih - $totalDP),
                'diskon' => $totalDiskonFinal,
                'dp' => $totalDP,
                'status_bayar' => 'belum',
                'tanggal' => now(),
                'tanggal_selesai' => $tanggalSelesai,
            ]);

            $barisBersih = collect($keranjang)->map(function ($item) {
            $subtotalKotor = (($item['harga'] ?? 0) + ($item['tinta_harga'] ?? 0) + ($item['warna_harga'] ?? 0) + ($item['custom_harga'] ?? 0)) * ($item['jumlah'] ?? 0);
                $diskonLama = min((float) ($item['diskon'] ?? 0), $subtotalKotor);
                return ['item' => $item, 'subtotal_kotor' => $subtotalKotor, 'diskon_lama' => $diskonLama, 'bersih' => max(0, $subtotalKotor - $diskonLama)];
            })->values();
            $basisAlokasiPoin = (float) $barisBersih->sum('bersih');
            $alokasiDiskonPoin = $barisBersih->map(function ($baris) use ($nilaiDiskonPoin, $basisAlokasiPoin) {
                return $basisAlokasiPoin > 0
                    ? min((int) $baris['bersih'], (int) floor($nilaiDiskonPoin * $baris['bersih'] / $basisAlokasiPoin))
                    : 0;
            })->all();
            $sisaAlokasiPoin = $nilaiDiskonPoin - array_sum($alokasiDiskonPoin);
            foreach ($barisBersih as $index => $baris) {
                if ($sisaAlokasiPoin <= 0) break;
                $tambahan = min($sisaAlokasiPoin, max(0, (int) $baris['bersih'] - $alokasiDiskonPoin[$index]));
                $alokasiDiskonPoin[$index] += $tambahan;
                $sisaAlokasiPoin -= $tambahan;
            }

            foreach ($barisBersih as $index => $baris) {
                $alokasiPoin = $alokasiDiskonPoin[$index] ?? 0;
                $item = $baris['item'];
                OrderanDetail::create([
                    'orderan_id' => $order->id,
                    'barang_id' => $item['id'],
                    'nama_produk' => !empty($item['is_jasa']) ? $item['nama'] : null,
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga'],
                    'subtotal_kotor' => $baris['subtotal_kotor'],
                    'subtotal' => max(0, $baris['bersih'] - $alokasiPoin),
                    'dp' => $item['dp'] ?? 0,
                    'diskon' => $baris['diskon_lama'] + $alokasiPoin,
                    'kd_gramasi' => $item['gramasi_id'] ?? null,
                    'kd_cotton' => $item['cotton_id'] ?? null,
                    'kd_tinta' => $item['tinta_id'] ?? null,
                    'kd_size_dewasa' => $item['size_dewasa_id'] ?? null,
                    'kd_size_anak' => $item['size_anak_id'] ?? null,
                    'warna' => implode(',', $item['warna_ids'] ?? []),
                    'harga_tinta' => $item['tinta_harga'] ?? 0,
                    'harga_warna' => $item['warna_harga'] ?? 0,
                    'jenis_barang_variants' => $item['custom_variants'] ?? [],
                ]);
            }

            if ($poinDitukar > 0 && $point) {
                $point->total_point -= $poinDitukar;
                $point->save();
                RiwayatPoin::create([
                    'member_id' => $memberId,
                    'orderan_id' => $order->id,
                    'poin' => $poinDitukar,
                    'nilai_rupiah' => $nilaiDiskonPoin,
                    'tipe' => 'kurang',
                    'keterangan' => 'Diskon penukaran poin untuk order ' . $order->kode_order,
                ]);
            }

            return $order;
        });

        // Bersihkan session
        Session::forget(['keranjang', 'tanggal_selesai', 'kasir_nama_pelanggan', 'kasir_jasa_aktif', 'kasir_mode_pesanan']);

        $pesanSimpan = 'Transaksi berhasil disimpan.';
        if ($poinDitukar > 0) {
            $pesanSimpan .= ' ' . number_format($poinDitukar, 0, ',', '.') . ' poin ditukar menjadi diskon Rp' . number_format($nilaiDiskonPoin, 0, ',', '.') . '.';
        }

        return redirect()->route('kasir.transaksi.barang')->with('success', $pesanSimpan);
    }


    public function resetKeranjang()
    {
        $keranjang = Session::get('keranjang', []);

        foreach ($keranjang as $item) {
            if (!empty($item['is_jasa'])) {
                continue;
            }
            $barang = Barang::find($item['id']);

            if ($barang) {
                $barang->stok += $item['jumlah'];
                $barang->stok = max(0, $barang->stok);
                $barang->save();
            }
        }

        Session::forget(['keranjang', 'kasir_nama_pelanggan', 'kasir_jasa_aktif', 'kasir_mode_pesanan']);

        return back()->with('success', 'Keranjang dikosongkan.');
    }

    public function dataOrderan(Request $request)
    {
        $search = trim((string) $request->input('search'));

        $orderans = Orderan::with([
            'details.barang',
            'details.tinta',    // ← tambahkan ini
            'details.gramasi',  // (opsional jika ingin tampil)
            'details.cotton',
            'pembayaran',
        ])
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('kode_order', 'like', '%' . $search . '%')
                    ->orWhere('nama_pelanggan', 'like', '%' . $search . '%')
                    ->orWhere('status_bayar', 'like', '%' . $search . '%')
                    ->orWhereHas('pembayaran', function ($p) use ($search) {
                        $p->where('no_nota', 'like', '%' . $search . '%')
                            ->orWhere('nama_orderan', 'like', '%' . $search . '%')
                            ->orWhere('no_telepon', 'like', '%' . $search . '%');
                    });
            });
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        $ringkasan = [
            'total' => Orderan::count(),
            'belum' => Orderan::where('status_bayar', 'belum')->count(),
            'piutang' => Orderan::where('status_bayar', 'piutang')->count(),
            'lunas' => Orderan::whereIn('status_bayar', ['lunas', 'sudah'])->count(),
        ];

        return view('kasir.data-orderan', compact('orderans', 'ringkasan', 'search'));
    }

    public function bayarOrderan(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $order = Orderan::with(['member', 'details', 'pembayaran'])->findOrFail($id);

            $request->validate([
                'jumlah_bayar' => 'required|numeric|min:1',
                'metode' => 'required|string|in:cash,transfer,qris',
                'keterangan' => 'nullable|string',
                'is_dp' => 'nullable|in:0,1',
                'jatuh_tempo' => 'nullable|date|required_if:is_dp,1',
                'no_whatsapp' => 'nullable|string',
            ]);

            $isDp = $request->boolean('is_dp');

            // Gunakan perhitungan yang sama dengan halaman piutang.
            $sisaBayar = $order->sisa_tagihan;

            if ($sisaBayar <= 0) {
                DB::rollBack();
                return back()->with('success', 'Order ini sudah lunas, tidak ada sisa pembayaran.');
            }

            if ((float) $request->jumlah_bayar > $sisaBayar) {
                throw new \Exception('Jumlah pembayaran melebihi sisa tagihan.');
            }

            // Validasi jumlah pembayaran
            if ($request->jumlah_bayar <= 0) {
                throw new \Exception('Jumlah pembayaran harus lebih dari 0');
            }

            // Tentukan jenis pembayaran
            // Jika user centang DP tapi nominal sudah menutup sisa bayar, anggap lunas.
            if ($isDp && $request->jumlah_bayar >= $sisaBayar) {
                $isDp = false;
            }
            $isPelunasan = !$isDp && ($request->jumlah_bayar >= $sisaBayar);

            // Validasi untuk DP
            if ($isDp && empty($request->jatuh_tempo)) {
                throw new \Exception('Jatuh tempo harus diisi untuk pembayaran DP');
            }

            // Simpan pembayaran
            $pembayaran = Pembayaran::create([
                'orderan_id' => $order->id,
                'no_nota' => 'INV-' . strtoupper(Str::random(6)),
                'jumlah_bayar' => $request->jumlah_bayar,
                'jenis_pembayaran' => $isDp ? 'dp' : ($isPelunasan ? 'lunas' : 'dp'),
                'tanggal_pembayaran' => now(),
                'jatuh_tempo' => $isDp ? $request->jatuh_tempo : null,
                'metode' => $request->metode,
                'keterangan' => $request->keterangan,
                'no_telepon' => $request->filled('no_whatsapp') ? $request->no_whatsapp : null,
                'nama_orderan' => $order->details()->with('barang')->get()
                    ->map(fn ($detail) => $detail->nama_produk ?: $detail->barang?->nama_barang)
                    ->filter()->unique()->implode(', '),
            ]);

            if ($request->filled('no_whatsapp')) {
                $order->update(['no_whatsapp' => trim((string) $request->no_whatsapp)]);
            }

            // Catat keuangan
            Keuangan::create([
                'tanggal' => now(),
                'keterangan' => ($isPelunasan ? 'Pelunasan ' : ($isDp ? 'DP ' : 'Pembayaran ')) . $order->nama_pelanggan,
                'jenis' => 'masuk',
                'jumlah' => $request->jumlah_bayar,
                'sumber' => 'orderan',
                'sumber_id' => $order->id,
            ]);

            // Update status order
            $statusMessage = '';
            if ($isPelunasan) {
                $order->update(['status_bayar' => 'lunas']);
                $statusMessage = 'Pembayaran lunas berhasil dicatat';
            } else {
                $order->update(['status_bayar' => 'piutang']);
                $statusMessage = 'Pembayaran DP berhasil dicatat';
            }

            // Hitung poin member jika pelunasan
            $poinMessage = '';
            if ($isPelunasan && $order->member_id) {
                $setting = PointSetting::first() ?? new PointSetting(['nominal' => 10000, 'point' => 1]);
                $nominalPenghasilPoin = max(1, (int) $setting->nominal);
                $poinPerNominal = max(0, (int) $setting->point);
                $nilaiBelanjaBersih = (float) $order->details->sum('subtotal');
                if ($nilaiBelanjaBersih > 0 && $poinPerNominal > 0) {
                    $poinDidapat = (int) floor($nilaiBelanjaBersih / $nominalPenghasilPoin) * $poinPerNominal;
                    if ($poinDidapat > 0) {
                        $point = PointMember::where('member_id', $order->member_id)->lockForUpdate()->first()
                            ?? new PointMember(['member_id' => $order->member_id, 'total_point' => 0]);
                        $point->total_point = ($point->total_point ?? 0) + $poinDidapat;
                        $point->save();
                        RiwayatPoin::create([
                            'member_id' => $order->member_id,
                            'orderan_id' => $order->id,
                            'poin' => $poinDidapat,
                            'nilai_rupiah' => (int) $nilaiBelanjaBersih,
                            'tipe' => 'tambah',
                            'keterangan' => 'Poin dari transaksi lunas ' . $order->kode_order,
                        ]);
                        $poinMessage = ' dan mendapatkan ' . $poinDidapat . ' poin';
                    }
                }
            }

            DB::commit();

            return back()
                ->with('success', $statusMessage . $poinMessage)
                ->with('poin_didapat', $poinMessage ? $poinDidapat : null);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan pembayaran: ' . $e->getMessage());
        }
    }


    public function hapus($id)
    {
        $order = Orderan::with('details.barang')->findOrFail($id);

        if (Auth::user()->role !== 'admin') {
            abort(403, 'Hanya admin yang bisa menghapus orderan.');
        }

        try {
            DB::transaction(function () use ($order) {
                $riwayatOrder = RiwayatPoin::where('orderan_id', $order->id)->get();
                foreach ($riwayatOrder->groupBy('member_id') as $memberId => $riwayatMember) {
                    $point = PointMember::where('member_id', $memberId)->lockForUpdate()->first();
                    if (!$point) continue;

                    $perubahan = $riwayatMember->sum(fn ($riwayat) => $riwayat->tipe === 'kurang' ? $riwayat->poin : -$riwayat->poin);
                    if ((int) $point->total_point + $perubahan < 0) {
                        throw new \RuntimeException('Poin dari order ini sudah digunakan. Pulihkan saldo poin member sebelum menghapus order.');
                    }
                    $point->total_point += $perubahan;
                    $point->save();
                }

                $riwayatOrder->each->delete();

                foreach ($order->details as $detail) {
                    if ($detail->barang) {
                        $detail->barang->increment('stok', $detail->jumlah);
                    }
                }

                $order->details()->delete();
                $order->pembayaran()->delete();
                $order->delete();
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Orderan dihapus, stok dikembalikan, dan saldo poin disesuaikan.');
    }

    public function edit($id)
    {
        $order = Orderan::with('details')->findOrFail($id);
        // (opsional: logika edit)
        return view('kasir.edit-orderan', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_whatsapp' => 'required|string|max:30',
            'tanggal_selesai' => 'required|date',
            'barang_id' => 'required|array|min:1',
            'barang_id.*' => 'required|exists:barangs,id',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|integer|min:1',
        ]);

        if (count($validated['barang_id']) !== count($validated['jumlah'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'jumlah' => 'Jumlah barang harus sesuai dengan rincian order.',
            ]);
        }

        DB::transaction(function () use ($validated, $request, $id) {
            $order = Orderan::whereKey($id)->lockForUpdate()->firstOrFail();
            $detailLama = $order->details()->lockForUpdate()->get();
            $barangIds = collect($validated['barang_id'])
                ->merge($detailLama->pluck('barang_id'))
                ->filter()
                ->unique()
                ->sort()
                ->values();
            $barangs = Barang::whereIn('id', $barangIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            // Lepaskan stok yang sebelumnya dipesan, lalu hitung kebutuhan baru.
            if (!$order->is_jasa) {
                foreach ($detailLama->groupBy('barang_id') as $barangId => $details) {
                    if ($barang = $barangs->get($barangId)) {
                        $barang->stok += (int) $details->sum('jumlah');
                    }
                }

                $jumlahBaruPerBarang = [];
                foreach ($validated['barang_id'] as $index => $barangId) {
                    $jumlahBaruPerBarang[(int) $barangId] = ($jumlahBaruPerBarang[(int) $barangId] ?? 0)
                        + (int) $validated['jumlah'][$index];
                }

                foreach ($jumlahBaruPerBarang as $barangId => $jumlahBaru) {
                    $barang = $barangs->get($barangId);
                    if (!$barang || $barang->stok < $jumlahBaru) {
                        $namaBarang = $barang?->nama_barang ?? 'Barang';
                        $stokTersedia = $barang?->stok ?? 0;
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'jumlah' => "Stok {$namaBarang} tidak mencukupi. Tersedia {$stokTersedia} pcs setelah stok order lama dikembalikan.",
                        ]);
                    }
                    $barang->stok -= $jumlahBaru;
                }
            }

            foreach ($barangs as $barang) {
                $barang->save();
            }

            $order->update([
                'nama_pelanggan' => $validated['nama_pelanggan'],
                'no_whatsapp' => trim((string) $validated['no_whatsapp']),
                'tanggal_selesai' => $validated['tanggal_selesai'],
            ]);
            $order->details()->delete();

            $total = 0;
            foreach ($validated['barang_id'] as $index => $barangId) {
                $barang = $barangs->get((int) $barangId) ?? Barang::findOrFail($barangId);
                $jumlah = (int) $validated['jumlah'][$index];
                $hargaSatuan = $barang->harga_satuan;
                $varianCustom = $detailLama->values()->get($index)?->jenis_barang_variants ?? [];
                $hargaCustom = (float) collect($varianCustom)->sum('harga');
                $dp = $request->input("dp.{$index}", 0);
                $diskon = $request->input("diskon.{$index}", 0);
                $subtotalKotor = ($hargaSatuan + $hargaCustom) * $jumlah;
                $subtotal = $subtotalKotor - $diskon;

                OrderanDetail::create([
                    'orderan_id' => $order->id,
                    'barang_id' => $barangId,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $hargaSatuan,
                    'subtotal_kotor' => $subtotalKotor,
                    'subtotal' => $subtotal,
                    'dp' => $dp,
                    'diskon' => $diskon,
                    'jenis_barang_variants' => $varianCustom,
                ]);
                $total += $subtotal;
            }

            $order->update(['harga_total' => $total]);
        });

        return redirect()->route('kasir.data')->with('success', 'Orderan berhasil diperbarui dan stok gudang sudah disesuaikan.');
    }

    public function notaPembayaran($id)
    {
        $order = Orderan::with([
            'details.barang',
            'details.gramasi',
            'details.cotton',
            'details.tinta',
            'details.sizeDewasa',
            'details.sizeAnak',
            'pembayaran',
            'member.point', // ← tambah ini
        ])->findOrFail($id);

        $global_pengaturan = \App\Models\Pengaturan::first();

        return view('kasir.nota', compact('order', 'global_pengaturan'));
    }

    public function exportPdf($id)
    {
        $order = Orderan::with([
            'details.barang',
            'details.gramasi',
            'details.cotton',
            'details.tinta',
            'details.sizeDewasa',
            'details.sizeAnak',
            'pembayaran',
            'member.point'
        ])->findOrFail($id);

        $global_pengaturan = \App\Models\Pengaturan::first();

        $totalOrder = $order->details->sum(function ($detail) {
            if ((float) $detail->subtotal_kotor > 0) {
                return (float) $detail->subtotal_kotor;
            }

            $hargaWarna = $detail->warna
                ? (float) \App\Models\Warna::whereIn('id', array_filter(explode(',', $detail->warna)))->sum('harga')
                : 0;
            return ((float) $detail->harga_satuan + (float) ($detail->tinta->harga ?? 0) + $hargaWarna) * (int) $detail->jumlah;
        });

        $subtotal = max(0, $totalOrder - (float) $order->diskon);
        $sisaPembayaran = $order->sisa_tagihan;

        // ✅ kirim variabel tambahan ke view
        $pdf = \PDF::loadView('orders.pdf', compact(
            'order',
            'global_pengaturan',
            'totalOrder',
            'subtotal',
            'sisaPembayaran'
        ))->setPaper('a4', 'portrait');

        return $pdf->stream('invoice-' . $order->id . '.pdf');
    }

    public function tambahJasaSablon(Request $request)
    {
        $modePesanan = $request->input('mode_pesanan', 'barang_sablon');
        $isMakloon = $modePesanan === 'makloon';
        $validated = $request->validate([
            'mode_pesanan' => 'required|in:barang_sablon,makloon',
            'jenis_jasa' => 'required|string|max:255',
            'nama_pelanggan' => 'required|string|max:255',
            'jumlah_ukuran_jasa' => $isMakloon ? 'nullable|array' : 'required|array',
            'jumlah_ukuran_jasa.*' => 'nullable|integer|min:0',
            'harga' => 'required|integer|min:1',
            'dp' => 'required|integer|min:1',
            'dp_persen' => 'required|numeric|min:60|max:100',
            'tanggal_selesai_jasa' => 'required|string',
        ], [
            'dp_persen.min' => 'DP jasa minimal 60% sesuai SOP.',
            'dp_persen.max' => 'DP jasa maksimal 100% dari total jasa.',
        ]);

        $pilihanUkuran = [];
        if (!$isMakloon) {
            foreach ($request->input('jumlah_ukuran_jasa', []) as $key => $jumlahUkuran) {
                if ((int) $jumlahUkuran < 1) continue;

                if (!preg_match('/^(dewasa|anak):(\d+)$/', (string) $key, $matches)) {
                    return back()->withInput()->with('error', 'Pilihan ukuran tidak valid. Silakan periksa kembali rincian ukuran.');
                }

                $kategoriUkuran = $matches[1];
                $ukuranId = (int) $matches[2];
                $tabelUkuran = $kategoriUkuran === 'dewasa' ? 'kode_size_dewasa' : 'kode_size_anak';
                $ukuranTerpilih = DB::table($tabelUkuran)->find($ukuranId);
                if (!$ukuranTerpilih) {
                    return back()->withInput()->with('error', 'Ukuran yang dipilih tidak ditemukan.');
                }

                $pilihanUkuran[] = [
                    'kategori' => $kategoriUkuran,
                    'id' => $ukuranId,
                    'nama' => $ukuranTerpilih->nama,
                    'jumlah' => (int) $jumlahUkuran,
                ];
            }

            if (empty($pilihanUkuran)) {
                return back()->withInput()->with('error', 'Isi jumlah untuk minimal satu ukuran.');
            }
        }

        $jumlahTotal = $isMakloon ? 1 : collect($pilihanUkuran)->sum('jumlah');
        $totalJasa = (int) $validated['harga'] * $jumlahTotal;
        $dpTotalJasa = (int) $validated['dp'];
        $minimalDpJasa = (int) ceil($totalJasa * 0.6);
        if ($dpTotalJasa < $minimalDpJasa) {
            return back()->withInput()->with('error', 'DP jasa minimal 60% dari total jasa, yaitu Rp' . number_format($minimalDpJasa, 0, ',', '.') . '.');
        }
        if ($dpTotalJasa > $totalJasa) {
            return back()->withInput()->with('error', 'Nominal DP tidak boleh melebihi total biaya jasa.');
        }

        $keranjang = Session::get('keranjang', []);
        $adaMakloon = collect($keranjang)->contains(fn ($item) => !empty($item['is_makloon']));
        if (($isMakloon && count($keranjang) > 0 && !$adaMakloon) || (!$isMakloon && $adaMakloon)) {
            return back()->withInput()->with('error', 'Pesanan makloon saja harus berada di keranjang terpisah dari barang stok atau jasa sablon ukuran. Kosongkan keranjang terlebih dahulu.');
        }

        $jasaBarang = Barang::where('jenis_kaos', 'Jasa')->first();
        if (!$jasaBarang) {
            return back()->withInput()->with('error', 'Data layanan jasa sablon belum tersedia.');
        }

        Session::put('kasir_nama_pelanggan', trim($validated['nama_pelanggan']));
        Session::put('kasir_jasa_aktif', true);
        Session::put('kasir_mode_pesanan', $modePesanan);
        $dpTersalur = 0;
        if ($isMakloon) {
            $keranjang[] = [
                'id' => $jasaBarang->id,
                'nama' => trim($validated['jenis_jasa']),
                'is_jasa' => true,
                'is_makloon' => true,
                'ukuran' => null,
                'kategori_ukuran' => null,
                'size_dewasa_id' => null,
                'size_anak_id' => null,
                'jumlah' => 1,
                'harga' => $request->harga,
                'subtotal' => $totalJasa,
                'dp' => $dpTotalJasa,
                'diskon' => 0,
            ];
        } else {
            foreach ($pilihanUkuran as $index => $ukuran) {
                $dpItem = $index === array_key_last($pilihanUkuran)
                    ? $dpTotalJasa - $dpTersalur
                    : round($dpTotalJasa * $ukuran['jumlah'] / $jumlahTotal);
                $dpTersalur += $dpItem;
                $subtotal = (int) $validated['harga'] * $ukuran['jumlah'];
                $keranjang[] = [
                    'id' => $jasaBarang->id,
                    'nama' => $request->jenis_jasa,
                    'is_jasa' => true,
                    'ukuran' => $ukuran['nama'],
                    'kategori_ukuran' => $ukuran['kategori'],
                    'size_dewasa_id' => $ukuran['kategori'] === 'dewasa' ? $ukuran['id'] : null,
                    'size_anak_id' => $ukuran['kategori'] === 'anak' ? $ukuran['id'] : null,
                    'jumlah' => $ukuran['jumlah'],
                    'harga' => $request->harga,
                    'subtotal' => $subtotal,
                    'dp' => $dpItem,
                    'diskon' => 0,
                ];
            }
        }

        Session::put('keranjang', $keranjang);
        Session::put('tanggal_selesai', $request->tanggal_selesai_jasa);

        return back()->with('success', $isMakloon
            ? 'Pesanan makloon sablon ditambahkan ke keranjang.'
            : 'Jasa sablon ditambahkan ke keranjang order yang sama.');
    }

    public function simpanJasaSablon(Request $request)
    {
        return $this->simpanTransaksi($request);
    }

    public function resetKeranjangJasa()
    {
        return $this->resetKeranjang();
    }

}
