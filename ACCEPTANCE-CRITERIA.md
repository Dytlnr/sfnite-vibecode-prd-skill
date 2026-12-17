# ACCEPTANCE CRITERIA

**Project:** Sistem Informasi Kasir dan Manajemen Sablon SFNite Industries<br>
**Version:** 1.0<br>
**Status:** Draft — kriteria penerimaan prototipe hasil revisi<br>
**References:**

- `README.md` — PRD v2.0
- Tabel 3.2 — Rencana Skenario Pengujian pada laporan tugas akhir
- Tabel 4.3 — Hasil Black Box Testing pada laporan tugas akhir

## 1. Purpose

Dokumen ini mendefinisikan kriteria penerimaan Sistem Informasi Kasir dan Manajemen Sablon SFNite Industries. Kriteria digunakan untuk memastikan bahwa fitur sesuai dengan kebutuhan Admin dan Kasir, alur bisnis yang ditetapkan, serta hasil yang diharapkan.

Dokumen ini menjelaskan kriteria yang perlu dipenuhi. Tabel 4.3 pada `README.md` memuat 18 skenario. Skenario 1–14 berasal dari hasil pengujian yang telah dicatat, sedangkan skenario 15–18 ditambahkan berdasarkan konfirmasi pengguna dan belum dijalankan secara independen dalam sesi ini. Kriteria tambahan dalam dokumen ini tidak otomatis dianggap telah diuji.

## 2. Acceptance Criteria Convention

Setiap kriteria memiliki ID, requirement, expected result, priority, dan verification method.

### Priority

| Priority | Description |
| --- | --- |
| Must Have | Wajib terpenuhi agar fungsi utama dapat diterima. |
| Should Have | Penting, tetapi bukan penghalang utama untuk menggunakan sistem. |
| Could Have | Peningkatan yang dapat dikerjakan jika waktu memungkinkan. |

### Verification Method

- **Manual Test:** fungsi dicoba langsung melalui aplikasi.
- **Automated Test:** fungsi diperiksa menggunakan skrip pengujian.
- **Visual Inspection:** tampilan dan informasi diperiksa secara visual.
- **Integration Test:** hubungan data atau proses antarmodul diperiksa.

## 3. Functional Acceptance Criteria

### 3.1 Authentication and Access

#### AC-001 — Login Valid

**Priority:** Must Have<br>
**Verification:** Manual Test

Given pengguna berada pada halaman login, when pengguna memasukkan email dan kata sandi yang valid, then sistem harus membuat sesi login dan mengarahkan Admin ke Dashboard atau Kasir ke Data Orderan.

#### AC-002 — Login Tidak Valid

**Priority:** Must Have<br>
**Verification:** Manual Test

Given pengguna berada pada halaman login, when email atau kata sandi tidak valid, then sistem harus menolak login, menampilkan pesan kesalahan, dan tetap berada pada halaman login tanpa membuat sesi pengguna.

#### AC-003 — Pembatasan Hak Akses

**Priority:** Must Have<br>
**Verification:** Manual Test

Given pengguna login sebagai Kasir, when pengguna mencoba membuka fungsi khusus Admin seperti pengelolaan master barang atau pengguna, then sistem harus menolak akses tersebut. Kasir tetap dapat mengakses fungsi operasional yang diberikan kepadanya.

### 3.2 Barang, Variasi, and Stock

#### AC-004 — Pengelolaan Barang dan Variasi

**Priority:** Must Have<br>
**Verification:** Manual Test, Integration Test

Given Admin mengisi data barang atau variasi dengan data valid, when Admin menyimpan, mengubah, atau menghapus data, then sistem harus menerapkan perubahan dan menampilkan data terbaru pada halaman terkait.

#### AC-005 — Kasir Melihat Katalog

**Priority:** Must Have<br>
**Verification:** Manual Test

Given Kasir membuka katalog barang, when daftar barang ditampilkan, then Kasir dapat melihat dan memilih barang yang tersedia untuk transaksi tanpa memperoleh akses pengelolaan master yang hanya dimiliki Admin.

#### AC-006 — Pencatatan Barang Masuk

**Priority:** Must Have<br>
**Verification:** Manual Test, Integration Test

Given pengguna berwenang memilih barang dan mengisi jumlah minimal satu, harga modal, dan tanggal yang valid, when catatan barang masuk disimpan, then sistem harus menyimpan catatan dan menambah stok sesuai jumlah yang dicatat.

Untuk kain baru yang belum terdaftar, pengguna dapat mengetik nama kain dan memilih satuan meter, gulungan, atau kilogram (kg). Sistem membuat item inventori berjenis Kain dan mencatat stok serta harga modal per satuan yang dipilih.

#### AC-007 — Validasi Barang Masuk

**Priority:** Must Have<br>
**Verification:** Manual Test

Given form barang masuk belum lengkap atau jumlah kurang dari satu, when pengguna mencoba menyimpan, then sistem harus menolak penyimpanan, menampilkan pesan kesalahan, dan mempertahankan isian yang sudah dimasukkan.

#### AC-008 — Sinkronisasi Pembelian dengan Pengeluaran

**Priority:** Must Have<br>
**Verification:** Integration Test

Given barang masuk dicatat dengan jenis penerimaan pembelian dan harga modal valid, when catatan disimpan, then sistem harus membuat catatan pengeluaran pembelian pada keuangan dengan nilai yang sesuai tanpa mengharuskan pengguna mencatat transaksi yang sama dua kali.

### 3.3 Order and Invoice

#### AC-009 — Memilih Barang dan Spesifikasi Pesanan

**Priority:** Must Have<br>
**Verification:** Manual Test, Visual Inspection

Given Kasir membuat transaksi, when Kasir memilih barang, variasi yang tersedia, jumlah per ukuran, dan jasa sablon jika diperlukan, then form harus menampilkan pilihan serta petunjuk yang cukup jelas untuk menyelesaikan rincian pesanan.

#### AC-010 — Perhitungan Total Pesanan

**Priority:** Must Have<br>
**Verification:** Manual Test, Integration Test

Given pesanan berisi barang, jumlah, jasa, atau diskon, when rincian berubah, then sistem harus memperbarui harga barang, biaya jasa, diskon, dan total pesanan sesuai data yang dipilih.

#### AC-011 — Perhitungan DP Dua Arah

**Priority:** Must Have<br>
**Verification:** Manual Test

Given total pesanan telah dihitung, when Kasir mengubah nominal DP, then persentase DP harus menyesuaikan; when Kasir mengubah persentase DP, then nominal DP harus menyesuaikan berdasarkan total pesanan.

#### AC-012 — Batas DP sesuai SOP

**Priority:** Must Have<br>
**Verification:** Manual Test, Automated Test

Given Kasir mengisi DP, when nominal DP kurang dari 60% atau lebih dari 100% total pesanan, then sistem harus menolak penyimpanan dan memberikan pesan yang menjelaskan batas DP. Nilai DP yang diterima harus berada pada rentang 60–100% dari total pesanan setelah diskon.

#### AC-013 — Reservasi Stok pada Keranjang

**Priority:** Must Have<br>
**Verification:** Integration Test

Given barang tersedia dan ditambahkan ke keranjang, when jumlah pesanan ditetapkan, then stok harus disesuaikan sesuai jumlah tersebut. Jika keranjang direset atau jumlah pesanan diubah, sistem harus mengembalikan atau menyesuaikan reservasi stok agar jumlahnya tidak terhitung ganda.

#### AC-014 — Simpan Order

**Priority:** Must Have<br>
**Verification:** Manual Test, Integration Test

Given rincian order dan data pelanggan valid, when Kasir menyimpan order, then sistem harus menyimpan order beserta detailnya, menghubungkannya dengan data yang relevan, dan menampilkan status pembayaran Belum Lunas jika tagihan belum dibayar penuh.

#### AC-015 — Nota Sesuai dengan Order

**Priority:** Must Have<br>
**Verification:** Manual Test, Visual Inspection

Given order tersimpan, when nota dibuka atau dicetak, then nota harus menampilkan jenis layanan, nama item, rincian spesifikasi yang tersedia, kuantitas, serta total yang sesuai dengan rincian order dan ringkasan pembayaran.

### 3.4 Payment and Receivables

#### AC-016 — Pembayaran Sebagian

**Priority:** Must Have<br>
**Verification:** Manual Test, Integration Test

Given order memiliki sisa tagihan, when Kasir memasukkan pembayaran valid yang lebih kecil daripada sisa tagihan, then sistem harus menyimpan pembayaran, mengurangi sisa piutang, dan mempertahankan status Belum Lunas.

#### AC-017 — Pelunasan

**Priority:** Must Have<br>
**Verification:** Manual Test, Integration Test

Given order memiliki sisa tagihan, when Kasir membayar sisa tagihan secara penuh, then sistem harus menyimpan pembayaran, menetapkan sisa piutang menjadi nol, dan mengubah status order menjadi Lunas.

#### AC-018 — Validasi Pembayaran

**Priority:** Must Have<br>
**Verification:** Manual Test, Automated Test

Given nominal pembayaran kosong, tidak valid, atau melebihi sisa tagihan, when Kasir mengirim pembayaran, then sistem harus menolak pembayaran, menampilkan pesan kesalahan, dan tidak mengubah catatan pembayaran atau sisa piutang.

#### AC-019 — Riwayat dan Pengingat Piutang

**Priority:** Should Have<br>
**Verification:** Manual Test

Given order belum lunas, when pengguna membuka data piutang dan memilih tindakan pengingat, then sistem harus menampilkan order serta sisa tagihannya dan menyediakan alur pengiriman pengingat WhatsApp dengan nomor tujuan. Pengingat tidak boleh diklaim terkirim otomatis tanpa tindakan pengguna.

### 3.5 Member and Points

#### AC-020 — Data dan Riwayat Poin Member

**Priority:** Must Have<br>
**Verification:** Manual Test, Integration Test

Given member memiliki atau memperoleh poin, when saldo atau riwayat poin dibuka, then sistem harus menampilkan saldo terkini dan catatan perolehan atau penukaran yang tersimpan.

#### AC-021 — Penukaran Sebagian Poin

**Priority:** Must Have<br>
**Verification:** Manual Test, Integration Test

Given member memiliki saldo poin yang cukup, when Kasir menukarkan sebagian poin pada pesanan, then sistem harus menghitung nilai potongan mengikuti pengaturan poin, mengurangi poin yang ditukar, dan mempertahankan sisa poin untuk penukaran berikutnya.

#### AC-022 — Penambahan Poin Setelah Order Lunas

**Priority:** Must Have<br>
**Verification:** Integration Test

Given order terhubung dengan member, when seluruh tagihan order telah dibayar, then sistem harus menambahkan poin sesuai aturan yang dikonfigurasi dan mencatatnya pada riwayat poin. Pembayaran DP saja tidak boleh dianggap sebagai pelunasan.

### 3.6 Finance and Reports

#### AC-023 — Catat Pengeluaran

**Priority:** Must Have<br>
**Verification:** Manual Test, Integration Test

Given Admin atau Kasir berwenang mengisi nominal dan tanggal pengeluaran yang valid, when catatan disimpan, then sistem harus menyimpan transaksi sebagai jenis Keluar dan menampilkannya pada riwayat keuangan. Keterangan boleh dikosongkan.

#### AC-024 — Unggah Bukti Pengeluaran

**Priority:** Should Have<br>
**Verification:** Manual Test

Given pengguna melampirkan bukti, when berkas berupa gambar atau PDF yang memenuhi batas ukuran aplikasi diunggah, then sistem harus menyimpan bukti dan memungkinkan pengguna berwenang melihatnya. Pengguna juga dapat mengambil foto melalui kamera apabila perangkat, browser, dan izin kamera mendukungnya.

#### AC-025 — Filter dan Ekspor Keuangan

**Priority:** Must Have<br>
**Verification:** Manual Test, Integration Test

Given riwayat keuangan berisi pemasukan dan pengeluaran, when pengguna memilih jenis transaksi dan mengekspor Excel, then file harus mengikuti filter aktif sehingga jenis yang tidak dipilih tidak ikut tercampur dalam hasil ekspor.

#### AC-026 — Filter Laporan Penjualan

**Priority:** Must Have<br>
**Verification:** Manual Test, Integration Test

Given data pesanan tersedia, when pengguna menerapkan filter periode, pelanggan, jenis order, status pembayaran, atau metode pembayaran, then ringkasan dan daftar laporan harus menampilkan data yang sesuai dengan filter tersebut.

#### AC-027 — Ekspor Laporan

**Priority:** Must Have<br>
**Verification:** Manual Test

Given laporan ditampilkan dengan filter tertentu, when pengguna mengekspor laporan, then file yang dihasilkan harus memuat data sesuai filter. Ekspor Excel laporan penjualan memuat ringkasan order, detail item, dan detail pembayaran pada lembar yang terpisah; laporan penjualan juga tersedia dalam PDF.

## 4. User Experience Acceptance Criteria

#### AC-028 — Feedback dan Pemulihan Form

**Priority:** Must Have<br>
**Verification:** Manual Test

Given pengguna melakukan tindakan berhasil atau mengirim data tidak valid, when sistem memproses tindakan, then sistem harus menampilkan umpan balik yang mudah dipahami. Isian lain yang valid harus dipertahankan ketika form perlu diperbaiki.

#### AC-029 — Tampilan Nominal Rupiah

**Priority:** Should Have<br>
**Verification:** Visual Inspection, Manual Test

Given nominal rupiah ditampilkan atau dimasukkan pada form yang mendukung pemformatan, when nilainya memiliki beberapa digit, then pemisah ribuan harus membantu pengguna membaca nominal tanpa mengubah nilai angka yang disimpan.

#### AC-030 — Navigasi dan Layout Responsif

**Priority:** Should Have<br>
**Verification:** Visual Inspection, Manual Test

Given pengguna mengakses halaman melalui desktop atau layar yang lebih kecil, when halaman ditampilkan, then menu, form, tabel, dan tombol utama harus tetap terbaca serta dapat digunakan tanpa tumpang tindih yang menghalangi pekerjaan.

## 5. Non-Functional Acceptance Criteria

#### AC-031 — Persistensi Data

**Priority:** Must Have<br>
**Verification:** Integration Test

Given transaksi telah berhasil disimpan, when pengguna memuat ulang halaman atau membuka kembali data, then data transaksi tetap tersedia dan nilainya konsisten.

#### AC-032 — Validasi Sisi Server dan Hak Akses

**Priority:** Must Have<br>
**Verification:** Security Test, Manual Test

Given pengguna mengirim permintaan langsung ke fungsi yang tidak menjadi haknya atau mengirim nilai yang melanggar aturan bisnis, when server memproses permintaan, then sistem harus menolak operasi tersebut dan menjaga data tetap konsisten.

## 6. Business Rules

1. Pengguna harus login untuk mengakses sistem.
2. Pengelolaan master barang dan variasi dibatasi sesuai hak akses; Kasir memilih pilihan yang disiapkan pada sistem.
3. Jumlah barang masuk minimal satu unit.
4. Jumlah pesanan harus tersedia pada stok dan tidak boleh menyebabkan stok terjual lebih dari jumlah yang tersedia.
5. Stok disesuaikan ketika barang ditambahkan ke keranjang dan harus dikembalikan atau diperbarui saat keranjang dibatalkan atau diubah.
6. DP berada pada rentang 60–100% dari total pesanan setelah diskon.
7. Pembayaran tidak boleh melebihi sisa tagihan.
8. Order berstatus Lunas jika sisa tagihan nol; jika masih ada sisa, order tetap Belum Lunas.
9. Poin order ditambahkan setelah order lunas sesuai aturan poin aktif.
10. Poin yang ditukar tidak boleh melebihi saldo member; sisa saldo tetap dapat digunakan.
11. Pengeluaran operasional dapat dicatat dengan keterangan dan bukti opsional.
12. Barang masuk berjenis pembelian dengan harga modal dicatat sebagai pengeluaran pembelian secara otomatis.
13. Ekspor laporan harus mengikuti filter yang diterapkan pengguna.

## 7. Scope

### In Scope

- Login dan pemisahan hak akses Admin/Kasir.
- Pengelolaan barang, variasi, barang masuk, dan stok.
- Transaksi barang dan jasa sablon, DP, order, dan nota.
- Pembayaran sebagian, pelunasan, dan piutang.
- Member, poin, serta penukaran poin.
- Pencatatan pemasukan/pengeluaran dan bukti pengeluaran.
- Filter serta ekspor laporan penjualan dan keuangan.

### Out of Scope

- Aplikasi mobile native.
- Integrasi marketplace atau payment gateway.
- Pengelolaan proses produksi secara rinci.
- Pengiriman pengingat WhatsApp otomatis tanpa tindakan pengguna.
- Rekonsiliasi otomatis seluruh stok sistem dengan kondisi fisik gudang.

## 8. Release Acceptance

Prototipe dapat dinyatakan memenuhi kebutuhan fungsional versi ini apabila:

- Seluruh kriteria Must Have telah diuji dan lulus.
- Tidak terdapat masalah kritis yang menghalangi login, transaksi, pembayaran, atau pencatatan data.
- Stok, total order, DP, pembayaran, dan piutang konsisten berdasarkan data yang diuji.
- Admin dan Kasir hanya dapat mengakses fungsi sesuai haknya.
- Hasil ekspor mengikuti data dan filter yang dipilih.
- Kriteria yang belum diuji dicatat sebagai Not Tested dan tidak dinyatakan lulus tanpa bukti.

## 9. Test Execution Report

Isi hasil untuk setiap kriteria yang benar-benar diuji. Kriteria di luar skenario pengujian harus tetap berstatus **Not Tested** sampai ada bukti pengujian.

| Criteria ID | Test Status | Test Evidence | Bug Reference | Notes |
| --- | --- | --- | --- | --- |
| AC-___ | Pass / Fail / Blocked / Not Tested | Screenshot, log, atau tabel uji | ID bug jika ada | Catatan |

### Test Status Convention

- **Pass:** hasil aktual memenuhi expected result.
- **Fail:** hasil aktual tidak memenuhi expected result.
- **Blocked:** pengujian tertahan oleh dependensi atau kondisi lingkungan.
- **Not Tested:** kriteria belum diuji.

### Existing Black Box Test Summary

Menurut laporan tugas akhir, Black Box Testing yang dilaksanakan pada 17 November 2026 mencakup 14 skenario dan mencatat 14 skenario berhasil serta 0 skenario tidak sesuai. Tabel 4.3 pada `README.md` kini memuat 18 skenario; empat skenario tambahan dicatat berdasarkan konfirmasi pengguna dan belum diuji secara independen dalam sesi ini. Ringkasan pengujian 17 November hanya merujuk pada 14 skenario saat pengujian tersebut dilakukan dan bukan bukti bahwa seluruh 32 acceptance criteria di dokumen ini telah diuji.

**End of ACCEPTANCE-CRITERIA v1.0**
