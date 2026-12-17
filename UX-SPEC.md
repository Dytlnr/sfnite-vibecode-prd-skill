USER EXPERIENCE SPECIFICATION (UX-SPEC)

Project: Sistem Informasi Kasir dan Manajemen Sablon SFNite Industries
Versi: 1.0
Referensi: PRD v2.0, DESIGN SYSTEM v1.0, INTERACTION SPECIFICATION v1.0
Status: Draft
1. UX Overview
1.1 UX Objective
Membantu Admin dan Kasir SFNite Industries mengelola barang, stok, pesanan, pembayaran, piutang, member, dan keuangan melalui satu aplikasi web yang terorganisasi dan mudah dipahami.
Pengguna harus dapat:
Menemukan fungsi sesuai perannya.
Melihat barang dan stok yang tersedia.
Membuat order barang dan jasa sablon dengan rincian yang jelas.
Memahami total pesanan, DP, pembayaran, dan sisa piutang.
Mengelola member dan penukaran poin.
Mencatat pengeluaran dan melihat riwayat keuangan.
Menemukan serta mengekspor laporan yang tersedia.
1.2 UX Design Principles
Visibility: stok, total pesanan, DP, status, dan piutang mudah ditemukan.
Simplicity: langkah transaksi dibuat jelas dan berurutan.
Consistency: navigasi, form, tabel, tombol, dan notifikasi menggunakan pola yang konsisten.
Feedback: tindakan berhasil atau gagal memberikan respons yang jelas.
Error Prevention: sistem memvalidasi jumlah, DP, pembayaran, dan data wajib.
Accessibility: informasi status tidak hanya dibedakan menggunakan warna.
Role Awareness: menu dan tindakan mengikuti hak akses Admin atau Kasir.
2. User Context
2.1 Primary Personas
Admin/Pemilik (P1)
Mengelola barang, variasi, pengguna, dan pengaturan.
Memantau penjualan, piutang, stok, member, dan keuangan.
Membutuhkan informasi operasional yang terpusat.
Kasir (K1)
Melayani pelanggan dan membuat order barang maupun jasa sablon.
Memilih spesifikasi barang dan memasukkan jumlah pesanan.
Mencatat DP, pembayaran lanjutan, serta pengeluaran.
Membutuhkan alur transaksi yang jelas dan informasi tagihan yang mudah ditemukan.
2.2 User Goals
Goal
Expected Experience
Menemukan fungsi sesuai tugas
Menu dan tindakan terlihat berdasarkan peran
Memeriksa barang dan stok
Daftar barang menampilkan informasi dan ketersediaan
Membuat pesanan
Barang, variasi, ukuran, dan jasa dapat diisi dalam satu alur
Menetapkan DP
Nominal dan persentase saling menyesuaikan dalam batas SOP
Memantau pembayaran
Sisa piutang dan status order mudah dipahami
Mengelola poin member
Saldo, potongan, dan sisa poin ditampilkan
Mencatat pengeluaran
Form singkat menyediakan keterangan dan bukti opsional
Meninjau usaha
Laporan dapat difilter dan diekspor sesuai kebutuhan

2.3 Main User Scenario
Kasir membuka menu Transaksi Barang & Jasa, memilih produk dan spesifikasinya, lalu mengisi jumlah pesanan per ukuran. Kasir menambahkan jasa sablon jika diperlukan. Sistem menghitung harga dan total pesanan. Kasir mengisi nominal atau persentase DP sesuai batas SOP 60–100%, melengkapi data pelanggan, lalu menyimpan order. Setelah itu, Kasir dapat membuka detail order, mencetak nota, serta mencatat pembayaran berikutnya sampai order berstatus Lunas.
3. Information Architecture (IA)
3.1 Sitemap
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
Halaman dan tindakan yang ditampilkan menyesuaikan hak akses pengguna. Kasir dapat menggunakan fungsi operasional yang diberikan, sedangkan fungsi pengelolaan Admin dibatasi.
3.2 Primary Navigation
Navigasi utama dapat mencakup:
Dashboard.
Data Barang.
Kasir.
Laporan.
Member.
Keuangan.
User.
Pengaturan.
Detail order dapat diakses melalui Data Orderan atau Piutang. Catat Pengeluaran dapat diakses melalui menu yang tersedia untuk Kasir dan Admin sesuai hak akses.
4. Page Specification
PAGE-01: Dashboard
Purpose
Memberikan ringkasan aktivitas usaha kepada pengguna sesuai perannya.
Information Components
Sapaan dan informasi pengguna.
Ringkasan transaksi atau aktivitas.
Informasi yang relevan dengan hak akses pengguna.
User Actions
Membuka menu operasional.
Membuka halaman laporan atau ringkasan yang tersedia.
Expected Outcome
Pengguna dapat memahami kondisi umum sistem dan menemukan fungsi yang dibutuhkan.
PAGE-02: Daftar Barang
Purpose
Menampilkan katalog barang dan informasi stok.
Information Components
Nama dan kode barang.
Variasi seperti warna dan ukuran yang tersedia.
Lokasi dan jumlah stok.
Status ketersediaan.
Pencarian barang.
Aksi yang sesuai hak akses.
User Actions
Mencari barang.
Membuka detail barang.
Menambah, mengubah, atau menghapus barang jika pengguna berwenang.
Membuka form barang masuk.
Expected Outcome
Admin dapat mengelola data barang, sedangkan Kasir dapat menemukan dan memilih barang untuk transaksi.
PAGE-03: Jenis Barang dan Variasi
Purpose
Mengelola kategori dan pilihan variasi yang digunakan pada katalog serta transaksi.
Information Components
Daftar jenis barang dan kategori variasi.
Daftar varian seperti gramasi, bahan cotton, tinta, ukuran, dan warna.
Form penambahan dan pengubahan.
Aksi edit atau hapus sesuai hak akses.
User Actions
Menambahkan jenis atau variasi.
Mengubah informasi variasi.
Menghapus data yang tidak digunakan jika diizinkan.
Expected Outcome
Pilihan yang dikelola dapat digunakan pada form transaksi.
PAGE-04: Barang Masuk
Purpose
Mencatat barang yang diterima agar stok dapat diperbarui.
Information Components
Pilihan barang.
Jenis penerimaan, seperti pembelian atau hasil produksi.
Jumlah dan harga modal.
Supplier, tanggal, dan keterangan.
Ringkasan nilai penerimaan.
User Actions
Memilih barang dan jenis penerimaan.
Mengisi jumlah dan informasi yang diperlukan.
Menyimpan catatan barang masuk.
Expected Outcome
Catatan tersimpan dan stok bertambah. Pembelian dengan harga modal tercatat sebagai pengeluaran sesuai aturan sistem.
PAGE-05: Transaksi Barang dan Jasa
Purpose
Membantu Kasir membuat order barang dan jasa sablon.
Information Components
Pilihan barang yang tersedia.
Data pelanggan dan tanggal selesai.
Pilihan spesifikasi barang yang tersedia.
Rincian ukuran dan jumlah.
Pilihan jasa sablon.
Diskon, nominal DP, persentase DP, dan total harga.
Ringkasan item dalam keranjang.
User Actions
Memilih barang dan variasi.
Mengisi kuantitas per ukuran.
Menambahkan jasa sablon jika diperlukan.
Mengisi DP atau persentase DP.
Menambahkan atau mengubah item dalam keranjang.
Melengkapi pelanggan dan menyimpan order.
Expected Outcome
Kasir dapat memeriksa rincian dan nilai pesanan sebelum menyimpan. Nominal serta persentase DP saling menyesuaikan dalam batas 60–100%.
PAGE-06: Data dan Detail Orderan
Purpose
Menampilkan daftar order dan informasi lengkap untuk order tertentu.
Information Components
Kode dan tanggal order.
Nama pelanggan.
Status pembayaran.
Total, DP, pembayaran yang tercatat, dan sisa piutang.
Rincian barang, spesifikasi, dan jasa.
Tindakan yang tersedia sesuai hak akses.
User Actions
Mencari order.
Membuka detail order.
Membuka atau mencetak nota.
Membuka form pembayaran.
Mengirim pengingat piutang jika tersedia.
Mengubah atau menghapus order jika pengguna berwenang.
Expected Outcome
Pengguna dapat menemukan informasi order, memeriksa status tagihan, dan menjalankan tindakan yang diperlukan.
PAGE-07: Pembayaran dan Piutang
Purpose
Mencatat pembayaran dan memantau sisa tagihan.
Information Components
Total order.
Total pembayaran.
Sisa tagihan.
Status pembayaran.
Nominal yang akan dibayar.
Metode pembayaran dan keterangan.
User Actions
Memasukkan nominal pembayaran.
Memilih metode pembayaran.
Mencatat pembayaran sebagian atau pelunasan.
Membuka detail piutang.
Memulai pengiriman pengingat.
Expected Outcome
Pembayaran tersimpan dan sisa piutang serta status order diperbarui.
PAGE-08: Nota
Purpose
Menyediakan bukti transaksi yang sesuai dengan data order.
Information Components
Informasi usaha dan pelanggan.
Jenis layanan.
Nama item dan spesifikasi yang tersedia.
Kuantitas dan rincian harga.
Diskon, DP, pembayaran, dan sisa tagihan.
Total yang sesuai dengan order.
User Actions
Melihat nota.
Mengunduh atau mencetak nota.
Expected Outcome
Nota dapat digunakan sebagai bukti transaksi dan menampilkan data order yang tersimpan.
PAGE-09: Member dan Poin
Purpose
Mengelola informasi member dan aktivitas poin.
Information Components
Data member.
Saldo poin saat ini.
Riwayat perolehan dan penukaran.
Nilai potongan sesuai pengaturan poin.
User Actions
Melihat atau mengelola member sesuai hak akses.
Menghubungkan member ke pesanan.
Menukarkan sebagian poin.
Melihat sisa poin setelah penukaran.
Expected Outcome
Saldo dan riwayat poin mencerminkan aktivitas member. Poin transaksi diberikan setelah order lunas sesuai pengaturan.
PAGE-10: Keuangan dan Catat Pengeluaran
Purpose
Mencatat dan memantau arus pemasukan serta pengeluaran usaha.
Information Components
Daftar transaksi masuk dan keluar.
Tanggal, keterangan, sumber, dan nominal.
Filter jenis transaksi dan pencarian.
Form pengeluaran.
Kontrol unggah bukti atau ambil foto jika didukung perangkat.
User Actions
Mencatat pengeluaran dengan keterangan opsional.
Mengunggah bukti gambar atau PDF.
Mengambil foto menggunakan kamera jika tersedia.
Memfilter dan mengekspor transaksi keuangan.
Expected Outcome
Pengeluaran tersimpan dan dapat ditemukan kembali. Ekspor mengikuti filter yang dipilih.
PAGE-11: Laporan
Purpose
Menyajikan ringkasan penjualan dan informasi operasional.
Information Components
Ringkasan jumlah order, item, omzet, diskon, DP, dan piutang.
Filter periode, pelanggan, jenis order, status pembayaran, dan metode pembayaran.
Rekap penjualan, barang terjual, pelanggan, dan piutang.
Tombol ekspor sesuai fitur yang tersedia.
User Actions
Mengatur filter.
Membaca ringkasan dan daftar laporan.
Mengekspor laporan.
Expected Outcome
Pengguna yang berwenang dapat meninjau laporan berdasarkan data tersimpan dan mengunduh laporan penjualan pada format yang tersedia.
5. User Flow
5.1 Flow: Membuat Order
Transaksi Barang dan Jasa
        |
        v
Pilih barang dan spesifikasi
        |
        v
Isi jumlah per ukuran
        |
        v
Tambah jasa sablon jika diperlukan
        |
        v
Sistem menghitung subtotal dan total
        |
        v
Isi nominal atau persentase DP
        |
        v
Validasi data dan batas DP 60–100%
        |
        +---- Tidak valid
        |        |
        |        v
        |   Tampilkan pesan error
        |        |
        |        v
        |   Perbaiki input
        |
        +---- Valid
                 |
                 v
         Lengkapi data pelanggan
                 |
                 v
             Simpan order
                 |
                 v
         Tampilkan konfirmasi
                 |
                 v
      Buka detail order atau nota
5.2 Flow: Mencatat Pembayaran Piutang
Data Orderan atau Piutang
        |
        v
Pilih order belum lunas
        |
        v
Lihat total dan sisa tagihan
        |
        v
Masukkan nominal dan metode bayar
        |
        v
Validasi pembayaran
        |
        +---- Tidak valid atau melebihi sisa
        |        |
        |        v
        |   Tampilkan pesan error
        |
        +---- Valid
                 |
                 v
          Simpan pembayaran
                 |
                 v
       Hitung ulang sisa piutang
                 |
         +-------+-------+
         |               |
     Masih ada sisa    Sisa nol
         |               |
         v               v
 Status Belum Lunas   Status Lunas
5.3 Flow: Mencatat Pengeluaran
Catat Pengeluaran
        |
        v
Isi nominal dan tanggal
        |
        v
Isi keterangan jika diperlukan
        |
        v
Unggah bukti atau ambil foto jika ada
        |
        v
Validasi form dan berkas
        |
        +---- Tidak valid
        |        |
        |        v
        |   Tampilkan pesan error
        |
        +---- Valid
                 |
                 v
        Simpan pengeluaran
                 |
                 v
      Perbarui riwayat keuangan
5.4 Flow: Menukarkan Poin
Pilih atau hubungkan member ke order
        |
        v
Lihat saldo poin
        |
        v
Masukkan poin yang ingin ditukar
        |
        v
Sistem menghitung nilai potongan
        |
        v
Tampilkan sisa poin
        |
        v
Simpan order dan penukaran
        |
        v
Perbarui saldo serta riwayat poin
6. User Interaction Requirements
6.1 Form Transaksi
Tombol tambah barang dan simpan order mudah ditemukan.
Field wajib diberi label yang jelas.
Petunjuk membantu Kasir memilih barang dan spesifikasi.
Total harga terlihat sebelum order disimpan.
Nominal dan persentase DP saling menyesuaikan.
Error ditampilkan dekat field terkait.
Input yang valid dipertahankan saat validasi gagal.
6.2 Payment Interaction
Sisa tagihan ditampilkan sebelum pembayaran dicatat.
Nominal pembayaran dapat diedit.
Nominal tidak boleh melebihi sisa tagihan.
Pembayaran sebagian dan pelunasan menghasilkan status yang sesuai.
Sistem memberikan feedback setelah pembayaran disimpan.
6.3 Stock Interaction
Informasi stok tersedia sebelum barang dipilih.
Sistem menolak jumlah pesanan yang melebihi ketersediaan.
Stok menyesuaikan ketika barang dimasukkan ke keranjang.
Stok dikembalikan atau dihitung ulang jika item diubah atau keranjang dibatalkan.
6.4 Member and Point Interaction
Saldo poin terlihat saat member dipilih.
Nilai potongan dihitung berdasarkan pengaturan poin.
Sistem menampilkan sisa poin setelah penukaran.
Poin transaksi diberikan setelah order lunas.
6.5 Finance and Report Interaction
Keterangan pengeluaran ditandai sebagai opsional.
Tombol ambil foto dibedakan dari tombol unggah berkas.
Filter pemasukan dan pengeluaran mudah ditemukan.
Ekspor mengikuti filter yang aktif.
Sistem memberikan feedback ketika penyimpanan atau ekspor berhasil maupun gagal.
7. Responsive Experience
Desktop
Navigasi utama menggunakan sidebar.
Form dapat menggunakan beberapa kolom jika ruang mencukupi.
Tabel menampilkan kolom utama dengan jelas.
Modal berada di tengah layar.
Tablet
Grid form dan kartu menyesuaikan lebar layar.
Navigasi dapat menyesuaikan ruang.
Tabel dapat digulir secara horizontal jika diperlukan.
Informasi penting tetap terlihat.
Mobile
Form menggunakan satu kolom.
Tombol aksi utama mudah dijangkau.
Tabel dapat digulir tanpa memotong fungsi.
Modal dapat digulir dan tidak menutupi tombol penting.
Informasi nominal, status, serta sisa tagihan tetap mudah dibaca.
8. Empty States
Halaman
Kondisi
Pesan/Aksi
Daftar Barang
Belum ada barang
Tampilkan informasi belum ada barang dan aksi sesuai hak akses
Data Orderan
Belum ada order
Tampilkan informasi belum ada order
Piutang
Tidak ada order belum lunas
Tampilkan informasi tidak ada piutang aktif
Member
Belum ada member
Tampilkan informasi belum ada member dan aksi sesuai hak akses
Keuangan
Belum ada catatan
Tampilkan informasi belum ada transaksi keuangan
Laporan
Filter tidak menghasilkan data
Tampilkan pesan hasil kosong dan opsi mengubah filter

9. UX Error Prevention
Field wajib dan format data ditandai dengan jelas.
Jumlah barang masuk minimal satu.
Stok yang tidak mencukupi harus menghasilkan pesan yang jelas.
DP di luar rentang 60–100% ditolak dengan penjelasan batas.
Pembayaran yang tidak valid atau melebihi sisa tagihan ditolak.
Penghapusan data penting meminta konfirmasi.
Kesalahan input ditampilkan dekat dengan field terkait.
Jika penyimpanan gagal, input yang masih valid dipertahankan.
Pengguna menerima informasi jika kamera tidak tersedia atau unggahan bukti gagal.
10. UX Deliverables
Dokumen UX ini menjadi acuan untuk menghasilkan:
Struktur navigasi dan sitemap.
User flow untuk order, pembayaran, pengeluaran, dan poin.
Spesifikasi halaman Admin dan Kasir.
Wireframe dan rancangan antarmuka.
Tampilan responsif.
Pola interaksi, validasi, dan notifikasi.
Acuan pemeriksaan terhadap acceptance criteria.
11. UX Design Constraints
Seluruh halaman harus mendukung kebutuhan Admin dan Kasir sesuai hak akses.
Alur transaksi harus menampilkan rincian, total, DP, dan sisa tagihan dengan jelas.
Data stok, order, pembayaran, dan poin harus konsisten antarhalaman.
Tidak boleh ada navigasi atau tombol yang tidak memiliki fungsi.
Gunakan pola visual dan komponen yang konsisten dengan Design System.
Fitur di luar ruang lingkup PRD tidak ditambahkan tanpa persetujuan.
Rekonsiliasi stok sistem dengan seluruh stok fisik belum dilakukan; tampilan stok tidak boleh menyiratkan bahwa semua jumlah sudah diverifikasi.
End of UX-SPEC v1.0
