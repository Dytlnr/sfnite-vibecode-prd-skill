# PRODUCT REQUIREMENTS DOCUMENT (PRD)

**Produk:** Sistem Informasi Kasir dan Manajemen Sablon SFNite Industries
**Versi terbaru:** 2.0
**Status:** Prototipe untuk penelitian
**Mode implementasi:** PRD + Skill
**Instruksi AI:** lihat `AGENTS.md`.
**Jenis Produk:** Aplikasi web operasional usaha konveksi dan sablon

## Riwayat Versi PRD

Dokumen ini memuat dua versi kebutuhan produk agar perbedaan antara prototipe awal dan prototipe setelah masukan pengguna terlihat jelas.

| Versi | Cakupan | Status |
| --- | --- | --- |
| **1.0 — Prototipe awal** | Kebutuhan dan fungsi inti sebelum masukan evaluasi diterapkan. | Baseline sebelum revisi |
| **2.0 — Prototipe hasil revisi** | Kebutuhan setelah perbaikan alur pesanan, DP, stok, poin, pengeluaran, dan laporan. | Versi terbaru; rinciannya ada pada PRD di bawah |

## PRD Versi 1.0 — Prototipe Awal

### Product Overview

Prototipe awal ditujukan untuk membantu SFNite Industries mengelola barang, stok, transaksi kasir, pembayaran, member, dan laporan melalui aplikasi web. Pengguna utamanya adalah Admin/Pemilik dan Kasir.

### Masalah Pengguna

- Pencatatan barang, transaksi, dan pembayaran perlu disatukan.
- Kasir membutuhkan cara untuk membuat pesanan barang atau jasa sablon dan mencatat pembayaran.
- Pemilik membutuhkan informasi stok, penjualan, dan piutang.
- Data member dan keuangan perlu dapat dikelola melalui sistem.

### Tujuan Produk

- Menyediakan katalog barang dan pencatatan barang masuk.
- Mendukung pembuatan pesanan serta pencatatan pembayaran.
- Membantu Admin memantau member, laporan penjualan, dan keuangan.

### Kebutuhan Fungsional Baseline

1. Pengguna login sebagai Admin atau Kasir dengan akses sesuai peran.
2. Admin mengelola data barang dan variasi; barang masuk dicatat agar stok bertambah.
3. Kasir membuat pesanan barang dan/atau jasa sablon, mengisi jumlah, dan menyimpan order.
4. Sistem mencatat pembayaran dan menampilkan status lunas atau belum lunas serta sisa piutang.
5. Sistem menyediakan nota pesanan, data member/poin, serta halaman laporan dan keuangan.

### Kondisi Awal yang Menjadi Masukan Revisi

Catatan evaluasi dan permintaan lanjutan menunjukkan beberapa bagian prototipe awal perlu diperjelas atau dilengkapi: rincian dan total pada nota belum selalu sesuai dengan pesanan; nota perlu mencantumkan jenis layanan dan spesifikasi; pengaturan DP awal menampilkan acuan 50%; pilihan barang dan variasinya membingungkan; pencatatan pengeluaran belum mudah ditemukan sebagai alur Kasir; dan ekspor laporan masih terlalu sederhana. Pengelolaan saldo poin yang ditukar sebagian serta informasi sisa poin juga perlu diperjelas.

Versi 1.0 adalah baseline historis sebelum masukan tersebut diterapkan. Daftar di atas tidak menyatakan bahwa semua modul inti sudah sempurna atau telah digunakan penuh dalam operasional.

## PRD Versi 2.0 — Prototipe Hasil Revisi

Versi ini mencakup kebutuhan dan perilaku prototipe setelah revisi yang dibahas bersama pengguna. Bagian 1–13 berikut adalah spesifikasi versi 2.0.

### 1. Product Overview

### 1.1 Latar Belakang

SFNite Industries membutuhkan pencatatan yang saling terhubung untuk barang dan stok, pesanan, pembayaran, piutang, member, serta keuangan. Pencatatan yang tersebar dapat menyulitkan kasir memeriksa ketersediaan barang, menghitung tagihan, dan mengetahui sisa pembayaran. Pemilik juga membutuhkan informasi transaksi dan laporan yang dapat ditinjau berdasarkan data pada sistem.

Prototipe ini menggabungkan alur tersebut dalam satu aplikasi web dengan akses Admin/Pemilik dan Kasir. Kebutuhan dan perilaku yang dijelaskan pada PRD ini merujuk pada fitur prototipe yang telah dibangun. Prototipe dicoba oleh P1 (pemilik) dan K1 (kasir) dalam satu iterasi evaluasi; wawancara evaluasi dilakukan pada 12 November 2026.

### 1.2 Product Vision

Menyediakan sistem terpusat yang membantu SFNite Industries mengelola stok, pesanan sablon, pembayaran, pelanggan, dan arus keuangan dengan alur yang mudah dipahami oleh Admin dan Kasir.

### 1.3 Target Pengguna

- **Admin/Pemilik (P1):** mengelola data utama usaha, pengguna, pengaturan member, pesanan, serta memantau laporan.
- **Kasir (K1):** melayani transaksi, memilih barang dan spesifikasi, mencatat pembayaran, memantau piutang, serta mencatat pengeluaran operasional.

### 2. User Problem

Kebutuhan yang ditangani sistem meliputi:

- Stok perlu dicatat agar barang masuk dan barang yang dipesan dapat dipantau.
- Kasir perlu menggabungkan barang dan jasa sablon serta melihat rincian dan total pesanan dalam satu alur.
- DP, pembayaran berikutnya, dan sisa piutang perlu dicatat agar status tagihan mudah diketahui.
- Nota perlu menampilkan jenis layanan dan rincian pesanan.
- Poin member dan penukarannya perlu mengikuti pengaturan yang berlaku.
- Pengeluaran usaha seperti pembelian bahan dan biaya operasional perlu masuk ke catatan keuangan.
- Data penjualan dan keuangan perlu dapat difilter dan diekspor untuk ditinjau.

### Problem Statement

Admin dan Kasir SFNite Industries membutuhkan aplikasi terpusat untuk mencatat stok, pesanan, pembayaran, member, dan keuangan agar proses transaksi dapat diikuti serta informasi operasional lebih mudah dipantau.

### 3. User Persona

### Persona 1 — Pemilik/Admin (P1)

**Peran:** Pemilik usaha dan pengelola sistem.
**Karakteristik:** Menentukan data barang, variasi, dan aturan operasional; memerlukan ringkasan transaksi dan laporan.
**Goals:** Mengelola data usaha, memahami penjualan dan piutang, serta memastikan aturan member dan DP diterapkan.
**Pain Points:** Informasi operasional perlu tercatat dan dapat ditinjau dari satu tempat.

### Persona 2 — Kasir (K1)

**Peran:** Pegawai yang melayani pelanggan dan transaksi.
**Karakteristik:** Memilih barang sesuai stok, mengisi spesifikasi pesanan, menerima DP atau pembayaran lanjutan, dan mencatat pengeluaran.
**Goals:** Membuat pesanan dan nota dengan benar, mengetahui sisa tagihan, serta menyelesaikan transaksi melalui langkah yang jelas.
**Pain Points:** Pilihan barang dan spesifikasi harus mudah dipahami; total pesanan dan pembayaran harus terlihat sebelum disimpan.

### 4. Product Goals

- Memusatkan pengelolaan barang, stok, pesanan, pembayaran, dan keuangan.
- Membantu Kasir membuat pesanan barang dan jasa sablon beserta nota yang rinci.
- Mencatat pembayaran bertahap dan memperbarui status piutang secara konsisten.
- Mendukung pengelolaan poin member dan penukaran poin sebagai potongan pesanan.
- Menyediakan laporan dan ekspor yang dapat disaring sesuai kebutuhan.

### Success Metrics / Indikator Penerimaan Awal

| Indikator | Target awal |
| --- | --- |
| Pesanan tersimpan dengan total dan rincian yang dapat ditampilkan pada nota | Seluruh pesanan baru |
| Pembayaran sebagian memperbarui sisa piutang | Seluruh transaksi pembayaran valid |
| Pembayaran pelunasan mengubah status menjadi Lunas | Seluruh transaksi pelunasan valid |
| Ekspor laporan mengikuti filter yang dipilih | Seluruh ekspor dengan filter aktif |
| Pengguna dapat menyelesaikan alur utama berdasarkan hak akses | Admin dan Kasir sesuai peran |

Indikator tersebut merupakan kriteria fungsional prototipe, bukan hasil pengukuran penggunaan jangka panjang. Pengujian fungsional yang dicatat dalam penelitian dilakukan pada 17 November 2026.

### 5. Functional Requirements

### FR-01: Login dan Hak Akses

- Sistem mewajibkan pengguna login menggunakan email dan kata sandi.
- Jika kredensial tidak valid, sistem menampilkan pesan kesalahan dan tetap berada pada halaman login.
- Sistem mengarahkan Admin dan Kasir ke halaman awal sesuai perannya.
- Sistem membatasi akses pengelolaan data dan pengaturan berdasarkan peran.

### FR-02: Pengelolaan Barang dan Variasi

- Admin dapat menambah, melihat, mengubah, dan menghapus data barang serta data variasi.
- Variasi yang tersedia mencakup jenis barang, gramasi, bahan cotton, tinta, ukuran, dan warna; kategori variasi tambahan dapat dikelola melalui master data yang disediakan aplikasi.
- Kasir memilih barang dan pilihan spesifikasi yang telah disiapkan pada sistem.

### FR-03: Barang Masuk dan Stok

- Pengguna dengan akses dapat mencatat barang masuk beserta barang, jumlah, harga modal, tanggal, dan keterangan yang diperlukan.
- Data barang masuk yang valid menambah stok barang.
- Penerimaan yang dicatat sebagai pembelian dan memiliki nilai biaya membuat catatan pengeluaran pembelian pada keuangan secara otomatis.
- Pada transaksi pesanan, stok dikurangi saat barang ditambahkan ke keranjang. Perubahan atau reset keranjang menyesuaikan kembali reservasi stok. Setelah pesanan disimpan, stok tetap berkurang sesuai barang yang dipesan.

### FR-04: Transaksi Pesanan dan Nota

- Kasir dapat membuat pesanan dari barang yang tersedia di stok dan menambahkan jasa sablon bila diperlukan.
- Rincian barang mendukung kuantitas per ukuran serta pilihan spesifikasi yang tersedia.
- Sistem menghitung harga barang, biaya jasa, diskon, dan total pesanan.
- Nota menampilkan jenis layanan, nama item, spesifikasi pesanan yang tersedia, kuantitas, serta ringkasan nilai transaksi dan pembayaran.
- Pesanan baru disimpan dengan status pembayaran yang sesuai.

### FR-05: DP, Pembayaran, dan Piutang

- Nominal DP dan persentase DP saling menghitung berdasarkan total setelah diskon.
- DP harus minimal 60% dan maksimal 100% dari total pesanan, mengikuti SOP yang disampaikan pemilik.
- Kasir dapat mencatat pembayaran sebagian maupun pelunasan.
- Nominal pembayaran harus valid dan tidak boleh melebihi sisa tagihan.
- Pembayaran sebagian memperbarui sisa piutang dan status tetap Belum Lunas. Jika sisa tagihan menjadi nol, status berubah menjadi Lunas.
- Pesanan lunas tetap tersimpan pada riwayat order; daftar piutang berisi pesanan dengan sisa tagihan.
- Kasir dapat memulai pengiriman pengingat piutang melalui WhatsApp dengan nomor tujuan. Pengiriman memerlukan tindakan pengguna.

### FR-06: Member dan Poin

- Pengguna dengan hak akses dapat melihat dan mengelola data member sesuai perannya.
- Admin dapat mengatur ketentuan perolehan dan konversi poin.
- Poin dapat ditukarkan sebagian sebagai potongan pada pesanan; sisa poin tetap tersimpan untuk penukaran selanjutnya.
- Sistem menambahkan poin transaksi secara otomatis ketika pesanan lunas sesuai aturan poin yang aktif.
- Riwayat poin mencatat aktivitas perolehan dan penukaran.

### FR-07: Keuangan dan Bukti Pengeluaran

- Admin dan Kasir berwenang dapat mencatat pemasukan dan pengeluaran.
- Catatan pengeluaran memiliki nominal dan tanggal serta mendukung keterangan opsional.
- Pengguna dapat melampirkan bukti berupa gambar atau PDF, atau mengambil gambar melalui kamera perangkat yang didukung browser.
- Bukti transaksi diakses melalui aplikasi oleh pengguna yang berwenang.
- Pengguna dapat mencari dan memfilter catatan berdasarkan jenis pemasukan atau pengeluaran.
- Ekspor Excel keuangan mengikuti filter yang aktif sehingga data pemasukan dan pengeluaran dapat diekspor terpisah.

### FR-08: Laporan Operasional

- Sistem menyediakan rekap penjualan dengan filter periode tanggal, pelanggan, jenis pesanan, status pembayaran, dan metode pembayaran.
- Ringkasan menampilkan jumlah order, kuantitas, omzet, diskon, DP, dan piutang.
- Sistem menyediakan informasi pendukung seperti piutang, barang terjual, dan pelanggan.
- Ekspor Excel berisi lembar ringkasan pesanan, detail item, dan detail pembayaran. Laporan juga dapat diunduh sebagai PDF.

### 6. Non-Functional Requirements

### NFR-01: Usability

- Label dan petunjuk form menggunakan istilah yang dikenal Admin dan Kasir.
- Total, DP, diskon, pembayaran, dan sisa tagihan harus mudah dikenali pada alur transaksi.
- Nominal rupiah ditampilkan dengan pemisah ribuan pada antarmuka yang mendukung format tersebut.

### NFR-02: Responsive

- Halaman dapat digunakan pada desktop dan menyesuaikan tampilan pada perangkat dengan layar lebih kecil.
- Pengambilan foto bergantung pada dukungan kamera, izin perangkat, dan browser.

### NFR-03: Reliability dan Data Integrity

- Data transaksi disimpan secara persisten.
- Perubahan stok, validasi pembayaran, batas DP, dan status piutang diproses dengan validasi sisi server.
- Kegagalan validasi harus mempertahankan data form yang relevan agar dapat diperbaiki pengguna.

### NFR-04: Security

- Akses ke halaman dan tindakan dibatasi melalui autentikasi dan peran pengguna.
- Bukti pengeluaran disimpan sebagai berkas privat dan ditampilkan melalui endpoint aplikasi yang memerlukan akses.
- Kredensial dan data sensitif tidak boleh dicantumkan di repositori.

### 7. Business Rules

1. Pengguna harus login sebelum mengakses fungsi aplikasi.
2. Data master barang dan variasi dikelola Admin; Kasir memilih data yang tersedia.
3. Jumlah barang masuk harus valid dan minimal satu unit.
4. Barang pesanan harus tersedia pada katalog/stok dan jumlah pesanan tidak boleh melebihi stok yang tersedia.
5. Stok direservasi ketika barang ditambahkan ke keranjang dan disesuaikan saat keranjang diubah atau dibatalkan.
6. DP harus berada pada rentang 60–100% dari total setelah diskon.
7. Pembayaran lanjutan tidak boleh melebihi sisa tagihan.
8. Status pesanan menjadi Lunas jika seluruh tagihan telah dibayar; jika masih ada sisa, status tetap Belum Lunas.
9. Poin transaksi diberikan setelah pesanan lunas dan mengikuti konfigurasi poin yang aktif.
10. Penukaran poin tidak boleh melebihi saldo member; sisa poin tetap menjadi saldo.
11. Catatan pengeluaran dapat menyertakan keterangan dan bukti secara opsional.
12. Pengeluaran pembelian yang berasal dari barang masuk disinkronkan ke catatan keuangan agar tidak perlu dicatat ulang.
13. Ekspor keuangan dan laporan menggunakan kriteria filter yang dipilih pengguna.

### 8. User Stories

- **US-01 — Mencatat barang masuk:** Sebagai Admin atau Kasir berwenang, saya ingin mencatat barang masuk agar stok bertambah sesuai penerimaan.
- **US-02 — Membuat pesanan:** Sebagai Kasir, saya ingin memilih barang, spesifikasi, ukuran, jumlah, dan jasa sablon agar pesanan pelanggan tercatat lengkap.
- **US-03 — Menentukan DP:** Sebagai Kasir, saya ingin mengisi nominal atau persentase DP agar nilai lainnya dihitung otomatis sesuai SOP.
- **US-04 — Mencatat pembayaran:** Sebagai Kasir, saya ingin menerima pembayaran sebagian atau pelunasan agar sisa piutang dan status order diperbarui.
- **US-05 — Mencetak nota:** Sebagai Kasir, saya ingin nota memuat jenis layanan dan rincian pesanan agar pelanggan memperoleh bukti transaksi yang jelas.
- **US-06 — Menukar poin:** Sebagai Kasir, saya ingin menukarkan sebagian poin member agar potongan diterapkan dan saldo sisanya tetap tersedia.
- **US-07 — Mencatat pengeluaran:** Sebagai Kasir, saya ingin mencatat pengeluaran dan melampirkan bukti agar biaya usaha terdokumentasi.
- **US-08 — Meninjau laporan:** Sebagai Admin, saya ingin memfilter dan mengekspor laporan agar dapat meninjau transaksi sesuai periode atau jenis data.

### 9. Scope

### In Scope

- Login dan hak akses Admin/Kasir.
- Pengelolaan barang dan master variasi.
- Pencatatan barang masuk dan perubahan stok.
- Transaksi barang dan jasa sablon, perhitungan total, DP, serta pembuatan nota.
- Pembayaran bertahap, pelunasan, dan pemantauan piutang.
- Data member, saldo dan riwayat poin, serta penukaran poin sebagai potongan.
- Pencatatan pemasukan dan pengeluaran beserta bukti opsional.
- Filter dan ekspor laporan keuangan serta penjualan.

### Out of Scope

- Integrasi otomatis dengan sistem akuntansi atau perbankan.
- Pengiriman pengingat WhatsApp otomatis tanpa tindakan pengguna.
- Rekonsiliasi otomatis stok sistem dengan stok fisik.
- Aplikasi native Android/iOS.
- Integrasi otomatis dengan marketplace atau layanan eksternal lain.

### 10. Assumptions & Dependencies

### Assumptions

- Admin menyiapkan katalog dan variasi yang digunakan Kasir.
- Kasir memasukkan data pelanggan dan spesifikasi pesanan berdasarkan informasi yang diterima.
- Pengguna memiliki perangkat dan koneksi yang dapat mengakses aplikasi web.
- Aturan DP 60–100% mengikuti SOP usaha yang disampaikan pemilik.
- Poin transaksi mengikuti pengaturan yang tersimpan dan baru ditambahkan setelah pesanan lunas.
- Stok pada sistem belum sepenuhnya sama dengan kondisi fisik karena rekonsiliasi stok awal belum dilakukan untuk seluruh barang.

### Dependencies

- PHP dan Laravel untuk menjalankan aplikasi.
- MySQL untuk menyimpan data transaksi dan master.
- Penyimpanan privat Laravel untuk bukti pengeluaran.
- Browser yang mendukung akses kamera dan izin perangkat jika pengguna ingin mengambil foto bukti langsung.
- Paket ekspor Excel dan PDF yang tercantum pada dependensi proyek.

### 11. Expected Deliverables

- Aplikasi web dengan halaman login dan navigasi sesuai peran.
- Halaman pengelolaan barang, variasi, barang masuk, dan stok.
- Form transaksi pesanan dan nota.
- Alur DP, pembayaran, pelunasan, serta pemantauan piutang.
- Halaman member, pengaturan poin, dan riwayat poin.
- Form dan riwayat keuangan dengan unggah bukti pengeluaran.
- Halaman laporan serta fitur ekspor Excel/PDF.
- Kode sumber, migrasi database, dan dokumentasi proyek.

### 12. Product Acceptance Criteria

Produk memenuhi kebutuhan fungsional prototipe apabila:

- Admin dan Kasir dapat login, dan akses menu mengikuti perannya.
- Barang dan variasi yang disiapkan Admin dapat dipilih pada transaksi.
- Barang masuk valid menambah stok; barang pesanan mengurangi stok sesuai jumlah yang direservasi.
- Total pesanan dihitung dari rincian barang, jasa, dan diskon.
- Nominal DP dan persentasenya saling menyesuaikan serta dibatasi pada 60–100% dari total.
- Nota menampilkan jenis layanan, rincian barang/spesifikasi, dan ringkasan pembayaran.
- Pembayaran sebagian memperbarui piutang tanpa mengubah status menjadi Lunas; pembayaran penuh mengubah status menjadi Lunas.
- Poin dapat diperoleh setelah pesanan lunas dan ditukar sebagian sesuai pengaturan.
- Catatan pengeluaran dapat disimpan dengan keterangan dan bukti opsional.
- Filter laporan diterapkan pada data yang ditampilkan dan pada ekspor.

Pada pengujian fungsional yang dicatat, 14 skenario dinyatakan sesuai kebutuhan. Evaluasi pengguna prototipe dilakukan dalam satu iterasi bersama P1 dan K1 pada 12 November 2026. Prototipe belum sepenuhnya dipakai untuk operasional harian; data stok perlu direkonsiliasi dengan persediaan fisik sebelum dijadikan acuan penuh.

### 13. Teknologi dan Menjalankan Aplikasi

Lingkungan pengembangan/pengujian yang digunakan: PHP 8.5.3, Laravel 12.19.3, dan MySQL 8.0.40. Composer mendeklarasikan kompatibilitas PHP `^8.2` dan Laravel `^12.0`.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Atur koneksi MySQL pada `.env`, lalu jalankan migrasi dan server lokal:

```bash
php artisan migrate
php artisan serve
```

Pastikan penyimpanan Laravel telah dikonfigurasi untuk fitur unggah bukti. Jangan memasukkan kredensial, kata sandi, atau bukti transaksi pelanggan ke repositori.

### 14. UX Skill, Website, dan Isi Repository

Website prototipe: [https://sfinate.umadev.online](https://sfinate.umadev.online).

Repository ini memuat PRD, kriteria penerimaan, panduan coding AI, spesifikasi UX, serta source code PHP/Laravel. Skema dan perubahan database tersedia pada `database/migrations/`, sedangkan data awal tersedia pada `database/seeders/`.

Dokumen pendukung:

- [AGENTS.md](AGENTS.md) — instruksi kerja dan aturan implementasi untuk coding agent.
- [ACCEPTANCE-CRITERIA.md](ACCEPTANCE-CRITERIA.md) — kriteria penerimaan fungsi.
- [DESIGN-SYSTEM.md](DESIGN-SYSTEM.md) — fondasi visual dan pola komponen yang digunakan.
- [INTERACTION-SPEC.md](INTERACTION-SPEC.md) — perilaku kontrol, formulir, feedback, dan alur interaksi.
- [UX-SPEC.md](UX-SPEC.md) — pengguna, kebutuhan, dan alur utama.
- [COMPARISON.md](COMPARISON.md) — perbandingan isi repo PRD-only dan repo PRD + UX Skill.

Repo pembanding PRD-only: [sfnite-vibecode-prd-only](https://github.com/Dytlnr/sfnite-vibecode-prd-only).

**End of PRD v2.0**
