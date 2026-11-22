<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\JenisBarangController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\Member;
use App\Models\Orderan;
use App\Models\OrderanDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Carbon;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $today = now()->toDateString();
    $monthStart = now()->startOfMonth()->toDateString();
    $monthEnd = now()->endOfMonth()->toDateString();

    $summary = [
        'today_orders' => Orderan::whereDate('tanggal', $today)->count(),
        'today_revenue' => Orderan::whereDate('tanggal', $today)->sum('harga_total'),
        'monthly_revenue' => Orderan::whereBetween('tanggal', [$monthStart, $monthEnd])->sum('harga_total'),
        'unpaid_total' => Orderan::where('status_bayar', 'belum')->sum('harga_total'),
        'items_total' => Barang::count(),
        'stock_total' => Barang::sum('stok'),
        'low_stock_total' => Barang::where('stok', '<=', 5)->count(),
        'members_total' => Member::count(),
    ];

    $recentOrders = Orderan::latest()
        ->limit(5)
        ->get(['id', 'kode_order', 'nama_pelanggan', 'harga_total', 'status_bayar', 'tanggal', 'created_at']);

    $lowStockItems = Barang::where('stok', '<=', 5)
        ->orderBy('stok')
        ->limit(5)
        ->get(['id', 'kode_barang', 'nama_barang', 'stok', 'satuan', 'lokasi']);

    $topProducts = OrderanDetail::query()
        ->select('barang_id', DB::raw('SUM(jumlah) as total_jual'), DB::raw('SUM(subtotal) as total_omzet'))
        ->with('barang:id,nama_barang')
        ->groupBy('barang_id')
        ->orderByDesc('total_jual')
        ->limit(5)
        ->get();

    $chartStart = now()->startOfMonth()->subMonths(5);
    $chartOrders = Orderan::whereDate('tanggal', '>=', $chartStart->toDateString())
        ->get(['tanggal', 'harga_total']);

    $salesChart = collect(range(0, 5))->map(function ($offset) use ($chartStart, $chartOrders) {
        $month = $chartStart->copy()->addMonths($offset);
        $orders = $chartOrders->filter(fn ($order) => Carbon::parse($order->tanggal)->isSameMonth($month));

        return [
            'label' => $month->translatedFormat('M'),
            'full_label' => $month->translatedFormat('F Y'),
            'revenue' => (int) $orders->sum('harga_total'),
            'orders' => $orders->count(),
        ];
    })->values();

    $paymentChart = [
        'paid' => Orderan::whereIn('status_bayar', ['sudah', 'lunas'])->count(),
        'unpaid' => Orderan::whereNotIn('status_bayar', ['sudah', 'lunas'])->count(),
    ];

    return view('dashboard', compact('summary', 'recentOrders', 'lowStockItems', 'topProducts', 'salesChart', 'paymentChart'));
})->middleware(['auth', 'verified', 'role:admin'])->name('dashboard');

Route::middleware(['auth', 'role:admin,kasir'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Kasir may view the catalog; only admin can change catalog items or types.
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::middleware('role:admin')->group(function () {
        Route::resource('barang', BarangController::class)
            ->only(['create', 'store', 'edit', 'update', 'destroy']);

        Route::get('/jenis-barang', [JenisBarangController::class, 'index'])->name('jenis-barang.index');
        Route::post('/jenis-barang/store', [JenisBarangController::class, 'store'])->name('jenis-barang.store');
        Route::post('/jenis-barang/delete', [JenisBarangController::class, 'destroy'])->name('jenis-barang.delete');
        Route::post('/jenis-barang/update', [JenisBarangController::class, 'update'])->name('jenis-barang.update');
        Route::post('/jenis-barang/categories', [JenisBarangController::class, 'storeCategory'])->name('jenis-barang.categories.store');
        Route::post('/jenis-barang/categories/{category}/update', [JenisBarangController::class, 'updateCategory'])->name('jenis-barang.categories.update');
        Route::post('/jenis-barang/categories/{category}/delete', [JenisBarangController::class, 'destroyCategory'])->name('jenis-barang.categories.delete');
        Route::post('/jenis-barang/fixed-groups/{key}/update', [JenisBarangController::class, 'updateFixedGroup'])->name('jenis-barang.fixed-groups.update');
        Route::post('/jenis-barang/fixed-groups/{key}/delete', [JenisBarangController::class, 'destroyFixedGroup'])->name('jenis-barang.fixed-groups.delete');
        Route::post('/jenis-barang/variants', [JenisBarangController::class, 'storeVariant'])->name('jenis-barang.variants.store');
        Route::post('/jenis-barang/variants/{variant}/update', [JenisBarangController::class, 'updateVariant'])->name('jenis-barang.variants.update');
        Route::post('/jenis-barang/variants/{variant}/delete', [JenisBarangController::class, 'destroyVariant'])->name('jenis-barang.variants.delete');
    });

    // Kasir may record incoming stock; edits and deletions stay with admin.
    Route::resource('barang-masuk', BarangMasukController::class)
        ->only(['index', 'create', 'store'])
        ->names([
            'index'   => 'barang_masuk.index',
            'create'  => 'barang_masuk.create',
            'store'   => 'barang_masuk.store',
        ]);
    Route::middleware('role:admin')->resource('barang-masuk', BarangMasukController::class)
        ->only(['edit', 'update', 'destroy'])
        ->names([
            'edit'    => 'barang_masuk.edit',
            'update'  => 'barang_masuk.update',
            'destroy' => 'barang_masuk.destroy',
        ]);


    // Menu 2. Kasir
    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::get('/kasir/transaksi/barang', [KasirController::class, 'transaksiBarang'])->name('kasir.transaksi.barang');
    Route::get('/kasir/transaksi/jasa-sablon', [KasirController::class, 'transaksiJasaSablon'])->name('kasir.transaksi.jasa');
    Route::post('/kasir/tambah', [KasirController::class, 'tambahBarang'])->name('kasir.tambah');
    Route::post('/kasir/simpan', [KasirController::class, 'simpanTransaksi'])->name('kasir.simpan');
    Route::post('/kasir/reset', [KasirController::class, 'resetKeranjang'])->name('kasir.reset');
    Route::get('/data-orderan', [KasirController::class, 'dataOrderan'])->name('kasir.data-orderan');
    // Route::post('/bayar/{id}', [KasirController::class, 'bayarOrderan'])->name('kasir.bayar');
    Route::get('/kasir/data', [KasirController::class, 'dataOrderan'])->name('kasir.data');
    // Route::post('/kasir/bayar', [KasirController::class, 'bayar'])->name('kasir.bayar');
    Route::delete('/kasir/hapus/{id}', [KasirController::class, 'hapus'])->middleware('role:admin')->name('kasir.hapus');
    Route::get('/kasir/edit/{id}', [KasirController::class, 'edit'])->middleware('role:admin')->name('kasir.edit');
    Route::put('/kasir/update/{id}', [KasirController::class, 'update'])->middleware('role:admin')->name('kasir.update');
    Route::post('/bayar/{id}', [KasirController::class, 'bayarOrderan'])->name('kasir.bayar');
    // Kasir boleh melihat daftar piutang dan mencatat pelunasan tanpa akses ke laporan lain.
    Route::get('/laporan/piutang', [LaporanController::class, 'piutang'])->middleware('role:admin,kasir')->name('laporan.piutang');

    Route::get('/kasir/nota/{id}', [KasirController::class, 'notaPembayaran'])->name('kasir.nota');
    Route::get('/orders/{order}/export-pdf', [KasirController::class, 'exportPdf'])->name('orders.export-pdf');
    // Route::get('/orders/{order}/generate-pdf', [KasirController::class, 'generatePdf'])->name('orders.generate-pdf');

    Route::post('/kasir/tambah-jasa-sablon', [KasirController::class, 'tambahJasaSablon'])->name('kasir.tambahJasaSablon');
    Route::post('/kasir/simpan-jasa-sablon', [KasirController::class, 'simpanJasaSablon'])->name('kasir.simpanJasaSablon');
    Route::post('/kasir/reset-keranjang-jasa', [KasirController::class, 'resetKeranjangJasa'])->name('kasir.resetKeranjangJasa');







    // Cashier can view the member list and add members; other member/point changes are admin-only.
    Route::get('/members', [MemberController::class, 'index'])->middleware('role:admin,kasir')->name('members.index');
    Route::get('/members/create', [MemberController::class, 'create'])->middleware('role:admin,kasir')->name('members.create');
    Route::post('/members', [MemberController::class, 'store'])->middleware('role:admin,kasir')->name('members.store');

    Route::middleware('role:admin')->group(function () {
        Route::resource('user', UserController::class);

        Route::resource('members', MemberController::class)->only(['edit', 'update', 'destroy']);
        Route::get('/member/{id}/tukar-poin', [MemberController::class, 'formTukarPoin'])->name('member.tukar.form');
        Route::post('/member/{id}/tukar-poin', [MemberController::class, 'tukarPoin'])->name('member.tukar.proses');
        Route::get('/member/{id}/riwayat-poin', [MemberController::class, 'riwayatPoin'])->name('member.poin.riwayat');

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::match(['get', 'post'], '/filter', [LaporanController::class, 'filter'])->name('laporan.filter');
        Route::get('/laporan/export/excel', [LaporanController::class, 'exportExcel'])->name('laporan.export.excel');
        Route::get('/laporan/export/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export.pdf');
        Route::get('/laporan/barang-terjual', [LaporanController::class, 'barangTerjual'])->name('laporan.barang');
        Route::get('/laporan/pelanggan', [LaporanController::class, 'pelanggan'])->name('laporan.pelanggan');

        Route::get('pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::post('pengaturan/simpan', [PengaturanController::class, 'simpan'])->name('pengaturan.simpan');
        Route::get('/poin', [PengaturanController::class, 'poin'])->name('pengaturan.poin.index');
        Route::get('/poin/create', [PengaturanController::class, 'createPoin'])->name('poin.create');
        Route::post('/poin', [PengaturanController::class, 'storePoin'])->name('poin.store');
        Route::post('/poin/update', [PengaturanController::class, 'updatePoin'])->name('pengaturan.poin.update');
        Route::get('/pengaturan/umum', [PengaturanController::class, 'umum'])->name('pengaturan.umum.index');
        Route::post('/pengaturan/umum', [PengaturanController::class, 'simpanUmum'])->name('pengaturan.umum.simpan');
    });

    Route::middleware('role:admin,kasir')->group(function () {
        Route::get('keuangan', [KeuanganController::class, 'index'])->name('keuangan.index');
        Route::get('keuangan/create', [KeuanganController::class, 'create'])->name('keuangan.create');
        Route::get('keuangan/export/excel', [KeuanganController::class, 'exportExcel'])->name('keuangan.export.excel');
        Route::post('keuangan', [KeuanganController::class, 'store'])->name('keuangan.store');
        Route::get('keuangan/{keuangan}/bukti', [KeuanganController::class, 'bukti'])->name('keuangan.bukti');
    });




});

require __DIR__.'/auth.php';
