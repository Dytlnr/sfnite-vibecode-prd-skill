# User Experience Specification (UX-SPEC)

| Informasi | Keterangan |
| --- | --- |
| **Project** | Sistem Informasi Kasir dan Manajemen Sablon SFNite Industries |
| **Versi** | 1.0 |
| **Referensi** | PRD v2.0, Design System v1.0, Interaction Specification v1.0 |
| **Status** | Draft |

## 1. UX Overview

### 1.1 UX Objective

Membantu Admin dan Kasir SFNite Industries mengelola barang, stok, pesanan, pembayaran, piutang, member, dan keuangan melalui satu aplikasi web yang terorganisasi dan mudah dipahami.

Pengguna harus dapat:

- Menemukan fungsi sesuai perannya.
- Melihat barang dan stok yang tersedia.
- Membuat order barang dan jasa sablon dengan rincian yang jelas.
- Memahami total pesanan, DP, pembayaran, dan sisa piutang.
- Mengelola member dan penukaran poin.
- Mencatat pengeluaran dan melihat riwayat keuangan.
- Menemukan serta mengekspor laporan yang tersedia.

### 1.2 UX Design Principles

| Prinsip | Penerapan |
| --- | --- |
| **Visibility** | Stok, total pesanan, DP, status, dan piutang mudah ditemukan. |
| **Simplicity** | Langkah transaksi dibuat jelas dan berurutan. |
| **Consistency** | Navigasi, form, tabel, tombol, dan notifikasi menggunakan pola konsisten. |
| **Feedback** | Tindakan berhasil atau gagal memberikan respons yang jelas. |
| **Error Prevention** | Sistem memvalidasi jumlah, DP, pembayaran, dan data wajib. |
| **Accessibility** | Informasi status tidak hanya dibedakan menggunakan warna. |
| **Role Awareness** | Menu dan tindakan mengikuti hak akses Admin atau Kasir. |

## 2. User Context

### 2.1 Primary Personas

#### Admin/Pemilik (P1)

- Mengelola barang, variasi, pengguna, dan pengaturan.
- Memantau penjualan, piutang, stok, member, dan keuangan.
- Membutuhkan informasi operasional yang terpusat.

#### Kasir (K1)

- Melayani pelanggan dan membuat order barang maupun jasa sablon.
- Memilih spesifikasi barang dan memasukkan jumlah pesanan.
- Mencatat DP, pembayaran lanjutan, serta pengeluaran.
- Membutuhkan alur transaksi yang jelas dan informasi tagihan yang mudah ditemukan.

### 2.2 User Goals

| Goal | Expected Experience |
| --- | --- |
| Menemukan fungsi sesuai tugas | Menu dan tindakan terlihat berdasarkan peran. |
| Memeriksa barang dan stok | Daftar barang menampilkan informasi dan ketersediaan. |
| Membuat pesanan | Barang, variasi, ukuran, dan jasa dapat diisi dalam satu alur. |
| Menetapkan DP | Nominal dan persentase saling menyesuaikan dalam batas SOP. |
| Memantau pembayaran | Sisa piutang dan status order mudah dipahami. |
| Mengelola poin member | Saldo, potongan, dan sisa poin ditampilkan. |
| Mencatat pengeluaran | Form singkat menyediakan keterangan dan bukti opsional. |
| Meninjau usaha | Laporan dapat difilter dan diekspor sesuai kebutuhan. |

### 2.3 Main User Scenario

Kasir membuka menu Transaksi Barang & Jasa, memilih produk dan spesifikasinya, lalu mengisi jumlah pesanan per ukuran. Kasir menambahkan jasa sablon jika diperlukan. Sistem menghitung harga dan total pesanan. Kasir mengisi nominal atau persentase DP sesuai batas SOP 60–100%, melengkapi data pelanggan, lalu menyimpan order. Setelah itu, Kasir dapat membuka detail order, mencetak nota, serta mencatat pembayaran berikutnya sampai order berstatus Lunas.

## 3. Information Architecture (IA)

### 3.1 Sitemap

```text
Sistem Informasi SFNite
├── Dashboard
├── Data Barang
│   ├── Daftar Barang
│   ├── Jenis Barang dan Variasi
│   └── Barang Masuk
├── Kasir
│   ├── Transaksi Barang dan Jasa
│   ├── Data Orderan
│   │   └── Detail Order
│   │       ├── Nota
│   │       ├── Pembayaran
│   │       └── Pengingat Piutang
│   └── Catat Pengeluaran
├── Laporan
│   ├── Rekap Penjualan
│   ├── Piutang
│   ├── Barang Terjual
│   └── Pelanggan
├── Member
│   ├── Daftar Member
│   ├── Detail Member
│   └── Riwayat Poin
├── Keuangan
│   ├── Riwayat Keuangan
│   ├── Catat Pengeluaran
│   └── Ekspor Keuangan
├── User
└── Pengaturan
```

Halaman dan tindakan menyesuaikan hak akses. Kasir dapat menggunakan fungsi operasional yang diberikan, sedangkan fungsi pengelolaan Admin dibatasi.

### 3.2 Primary Navigation

Navigasi utama dapat mencakup Dashboard, Data Barang, Kasir, Laporan, Member, Keuangan, User, dan Pengaturan. Detail order dapat diakses melalui Data Orderan atau Piutang. Catat Pengeluaran dapat diakses melalui menu yang tersedia untuk Kasir dan Admin sesuai hak akses.

## 4. Page Specification

Setiap spesifikasi halaman mencantumkan tujuan, informasi, tindakan pengguna, dan hasil yang diharapkan.

### PAGE-01: Dashboard

- **Purpose:** Memberikan ringkasan aktivitas usaha kepada pengguna sesuai perannya.
- **Information components:** Sapaan dan informasi pengguna; ringkasan transaksi atau aktivitas; informasi yang relevan dengan hak akses.
- **User actions:** Membuka menu operasional; membuka halaman laporan atau ringkasan yang tersedia.
- **Expected outcome:** Pengguna memahami kondisi umum sistem dan menemukan fungsi yang dibutuhkan.

### PAGE-02: Daftar Barang

- **Purpose:** Menampilkan katalog barang dan informasi stok.
- **Information components:** Nama dan kode barang; variasi seperti warna dan ukuran; lokasi dan jumlah stok; status ketersediaan; pencarian; aksi sesuai hak akses.
- **User actions:** Mencari atau membuka detail barang; menambah, mengubah, atau menghapus barang jika berwenang; membuka form barang masuk.
- **Expected outcome:** Admin mengelola data barang dan Kasir menemukan serta memilih barang untuk transaksi.

### PAGE-03: Jenis Barang dan Variasi

- **Purpose:** Mengelola kategori dan pilihan variasi yang digunakan pada katalog serta transaksi.
- **Information components:** Jenis barang, kategori variasi, varian seperti gramasi, bahan cotton, tinta, ukuran, dan warna; form penambahan/pengubahan; aksi edit/hapus sesuai hak akses.
- **User actions:** Menambahkan jenis atau variasi; mengubah informasi; menghapus data yang tidak digunakan jika diizinkan.
- **Expected outcome:** Pilihan yang dikelola dapat digunakan pada form transaksi.

### PAGE-04: Barang Masuk

- **Purpose:** Mencatat barang yang diterima agar stok dapat diperbarui.
- **Information components:** Pilihan barang; jenis penerimaan (pembelian atau hasil produksi); jumlah dan harga modal; supplier, tanggal, keterangan; ringkasan nilai penerimaan.
- **User actions:** Memilih barang dan jenis penerimaan; mengisi jumlah serta informasi yang diperlukan; menyimpan catatan.
- **Expected outcome:** Catatan tersimpan dan stok bertambah. Pembelian dengan harga modal tercatat sebagai pengeluaran sesuai aturan sistem.

### PAGE-05: Transaksi Barang dan Jasa

- **Purpose:** Membantu Kasir membuat order barang dan jasa sablon.
- **Information components:** Barang tersedia; data pelanggan dan tanggal selesai; spesifikasi barang; ukuran dan jumlah; jasa sablon; diskon, nominal/persentase DP, total, dan ringkasan keranjang.
- **User actions:** Memilih barang dan variasi; mengisi kuantitas per ukuran; menambahkan jasa sablon jika perlu; mengisi DP; menambah atau mengubah item; melengkapi data pelanggan dan menyimpan order.
- **Expected outcome:** Kasir memeriksa rincian dan nilai sebelum menyimpan. Nominal serta persentase DP saling menyesuaikan dalam batas 60–100%.

### PAGE-06: Data dan Detail Orderan

- **Purpose:** Menampilkan daftar order dan informasi lengkap untuk order tertentu.
- **Information components:** Kode/tanggal order; pelanggan; status pembayaran; total, DP, pembayaran, sisa piutang; rincian barang, spesifikasi, jasa; tindakan sesuai hak akses.
- **User actions:** Mencari dan membuka order; melihat atau mencetak nota; membuka form pembayaran; mengirim pengingat piutang jika tersedia; mengubah atau menghapus order jika berwenang.
- **Expected outcome:** Pengguna menemukan informasi order, memeriksa tagihan, dan menjalankan tindakan yang diperlukan.

### PAGE-07: Pembayaran dan Piutang

- **Purpose:** Mencatat pembayaran dan memantau sisa tagihan.
- **Information components:** Total order dan pembayaran; sisa tagihan; status pembayaran; nominal; metode pembayaran dan keterangan.
- **User actions:** Memasukkan nominal; memilih metode; mencatat pembayaran sebagian atau pelunasan; membuka detail piutang; memulai pengiriman pengingat.
- **Expected outcome:** Pembayaran tersimpan dan sisa piutang serta status order diperbarui.

### PAGE-08: Nota

- **Purpose:** Menyediakan bukti transaksi yang sesuai dengan data order.
- **Information components:** Informasi usaha/pelanggan; jenis layanan; nama item dan spesifikasi; kuantitas dan rincian harga; diskon, DP, pembayaran, sisa tagihan, dan total.
- **User actions:** Melihat, mengunduh, atau mencetak nota.
- **Expected outcome:** Nota dapat digunakan sebagai bukti transaksi dan menampilkan data order yang tersimpan.

### PAGE-09: Member dan Poin

- **Purpose:** Mengelola informasi member dan aktivitas poin.
- **Information components:** Data member; saldo saat ini; riwayat perolehan/penukaran; nilai potongan sesuai pengaturan.
- **User actions:** Melihat atau mengelola member sesuai hak akses; menghubungkan member ke pesanan; menukarkan sebagian poin; melihat sisa poin.
- **Expected outcome:** Saldo dan riwayat mencerminkan aktivitas member. Poin transaksi diberikan setelah order lunas sesuai pengaturan.

### PAGE-10: Keuangan dan Catat Pengeluaran

- **Purpose:** Mencatat dan memantau arus pemasukan serta pengeluaran usaha.
- **Information components:** Daftar transaksi masuk/keluar; tanggal, keterangan, sumber, nominal; filter dan pencarian; form pengeluaran; kontrol unggah bukti atau ambil foto jika didukung perangkat.
- **User actions:** Mencatat pengeluaran dengan keterangan opsional; mengunggah gambar/PDF; mengambil foto jika tersedia; memfilter dan mengekspor transaksi.
- **Expected outcome:** Pengeluaran tersimpan dan dapat ditemukan kembali. Ekspor mengikuti filter yang dipilih.

### PAGE-11: Laporan

- **Purpose:** Menyajikan ringkasan penjualan dan informasi operasional.
- **Information components:** Ringkasan order, item, omzet, diskon, DP, piutang; filter periode, pelanggan, jenis order, status dan metode pembayaran; rekap penjualan, barang terjual, pelanggan, piutang; tombol ekspor yang tersedia.
- **User actions:** Mengatur filter; membaca ringkasan dan daftar; mengekspor laporan.
- **Expected outcome:** Pengguna berwenang meninjau data dan mengunduh laporan pada format yang tersedia.

## 5. User Flow

### 5.1 Membuat Order

```text
Transaksi Barang dan Jasa
        ↓
Pilih barang dan spesifikasi → Isi jumlah per ukuran
        ↓
Tambah jasa sablon jika diperlukan
        ↓
Sistem menghitung subtotal dan total
        ↓
Isi nominal atau persentase DP
        ↓
Validasi data dan batas DP 60–100%
   ┌────┴─────┐
Tidak valid  Valid
    ↓          ↓
Tampilkan   Lengkapi data pelanggan
pesan error       ↓
    ↓         Simpan order
Perbaiki input    ↓
             Tampilkan konfirmasi
                  ↓
          Buka detail order atau nota
```

### 5.2 Mencatat Pembayaran Piutang

```text
Data Orderan atau Piutang → Pilih order belum lunas
        ↓
Lihat total dan sisa tagihan
        ↓
Masukkan nominal dan metode bayar → Validasi pembayaran
   ┌────┴─────┐
Tidak valid  Valid
    ↓          ↓
Tampilkan   Simpan pembayaran
pesan error       ↓
             Hitung ulang sisa piutang
                ┌─┴────────┐
             Masih ada    Sisa nol
                ↓            ↓
          Belum Lunas      Lunas
```

### 5.3 Mencatat Pengeluaran

```text
Catat Pengeluaran → Isi nominal dan tanggal
        ↓
Isi keterangan jika diperlukan
        ↓
Unggah bukti atau ambil foto jika ada
        ↓
Validasi form dan berkas
   ┌────┴─────┐
Tidak valid  Valid
    ↓          ↓
Tampilkan   Simpan pengeluaran
pesan error       ↓
             Perbarui riwayat keuangan
```

### 5.4 Menukarkan Poin

```text
Pilih atau hubungkan member ke order
        ↓
Lihat saldo → Masukkan poin yang ingin ditukar
        ↓
Sistem menghitung nilai potongan dan sisa poin
        ↓
Simpan order dan penukaran
        ↓
Perbarui saldo serta riwayat poin
```

## 6. User Interaction Requirements

### 6.1 Form Transaksi

- Tombol tambah barang dan simpan order mudah ditemukan.
- Field wajib diberi label yang jelas dan petunjuk membantu pemilihan spesifikasi.
- Total harga terlihat sebelum order disimpan.
- Nominal dan persentase DP saling menyesuaikan.
- Error ditampilkan dekat field terkait; input valid dipertahankan saat validasi gagal.

### 6.2 Payment Interaction

- Sisa tagihan ditampilkan sebelum pembayaran dicatat.
- Nominal dapat diedit, tetapi tidak boleh melebihi sisa tagihan.
- Pembayaran sebagian dan pelunasan menghasilkan status yang sesuai.
- Sistem memberikan feedback setelah pembayaran disimpan.

### 6.3 Stock Interaction

- Informasi stok tersedia sebelum barang dipilih.
- Sistem menolak jumlah pesanan yang melebihi ketersediaan.
- Stok menyesuaikan ketika barang dimasukkan ke keranjang.
- Stok dikembalikan atau dihitung ulang jika item diubah atau keranjang dibatalkan.

### 6.4 Member and Point Interaction

- Saldo poin terlihat saat member dipilih.
- Nilai potongan dihitung berdasarkan pengaturan poin dan sisa saldo ditampilkan.
- Poin transaksi diberikan setelah order lunas.

### 6.5 Finance and Report Interaction

- Keterangan pengeluaran ditandai sebagai opsional.
- Tombol ambil foto dibedakan dari tombol unggah berkas.
- Filter pemasukan/pengeluaran mudah ditemukan dan ekspor mengikuti filter aktif.
- Sistem memberikan feedback ketika penyimpanan atau ekspor berhasil maupun gagal.

## 7. Responsive Experience

| Perangkat | Kebutuhan pengalaman |
| --- | --- |
| **Desktop** | Navigasi utama menggunakan sidebar; form dapat memakai beberapa kolom; tabel menampilkan kolom utama; modal berada di tengah layar. |
| **Tablet** | Grid form dan kartu menyesuaikan lebar; navigasi menyesuaikan ruang; tabel dapat digulir horizontal; informasi penting tetap terlihat. |
| **Mobile** | Form satu kolom; tombol utama mudah dijangkau; tabel dapat digulir tanpa menghilangkan fungsi; modal dapat digulir; nominal, status, dan sisa tagihan tetap terbaca. |

## 8. Empty States

| Halaman | Kondisi | Pesan/Aksi |
| --- | --- | --- |
| Daftar Barang | Belum ada barang | Informasikan barang belum tersedia dan tampilkan aksi sesuai hak akses. |
| Data Orderan | Belum ada order | Informasikan bahwa belum ada order. |
| Piutang | Tidak ada order belum lunas | Informasikan bahwa tidak ada piutang aktif. |
| Member | Belum ada member | Informasikan member belum tersedia dan tampilkan aksi sesuai hak akses. |
| Keuangan | Belum ada catatan | Informasikan belum ada transaksi keuangan. |
| Laporan | Filter tidak menghasilkan data | Tampilkan pesan hasil kosong dan opsi mengubah filter. |

## 9. UX Error Prevention

- Field wajib dan format data ditandai dengan jelas.
- Jumlah barang masuk minimal satu.
- Stok tidak mencukupi menghasilkan pesan yang jelas.
- DP di luar rentang 60–100% ditolak dengan penjelasan batas.
- Pembayaran tidak valid atau melebihi sisa tagihan ditolak.
- Penghapusan data penting meminta konfirmasi.
- Kesalahan input ditampilkan dekat field terkait.
- Jika penyimpanan gagal, input yang masih valid dipertahankan.
- Pengguna diberi informasi jika kamera tidak tersedia atau unggahan bukti gagal.

## 10. UX Deliverables

Dokumen UX ini menjadi acuan untuk menghasilkan:

- Struktur navigasi dan sitemap.
- User flow untuk order, pembayaran, pengeluaran, dan poin.
- Spesifikasi halaman Admin dan Kasir.
- Wireframe dan rancangan antarmuka.
- Tampilan responsif.
- Pola interaksi, validasi, dan notifikasi.
- Acuan pemeriksaan terhadap acceptance criteria.

## 11. UX Design Constraints

- Seluruh halaman mendukung kebutuhan Admin dan Kasir sesuai hak akses.
- Alur transaksi menampilkan rincian, total, DP, dan sisa tagihan dengan jelas.
- Data stok, order, pembayaran, dan poin konsisten antarhalaman.
- Tidak boleh ada navigasi atau tombol yang tidak memiliki fungsi.
- Gunakan pola visual dan komponen yang konsisten dengan Design System.
- Fitur di luar ruang lingkup PRD tidak ditambahkan tanpa persetujuan.
- Rekonsiliasi stok sistem dengan seluruh stok fisik belum dilakukan; tampilan stok tidak boleh menyiratkan bahwa semua jumlah sudah diverifikasi.

---

*UX-SPEC v1.0 · Status: Draft*
