# UX Specification — SFNite Industries

## 1. Tujuan

Mendokumentasikan siapa yang menggunakan aplikasi, tugas yang ingin diselesaikan, dan alur utama yang perlu didukung. Spesifikasi ini disusun dari PRD, source aplikasi, serta masukan evaluasi yang tercatat; dokumen ini tidak menyatakan bahwa telah dilakukan usability testing formal.

## 2. Pengguna Utama

### Admin/Pemilik (P1)

- Mengelola barang, jenis barang, pengguna, member, poin, dan pengaturan.
- Memantau transaksi, piutang, stok, arus keuangan, serta laporan.
- Membutuhkan ringkasan dan data yang konsisten dengan transaksi tersimpan.

### Kasir (K1)

- Memilih barang, membuat pesanan barang atau jasa sablon, dan menerima pembayaran.
- Mencatat barang masuk, melihat piutang, menambah member, serta mencatat pengeluaran operasional.
- Membutuhkan formulir dengan petunjuk jelas, perhitungan yang terlihat, dan respons kesalahan yang mudah dipahami.

## 3. Kebutuhan UX

- Pengguna dapat menemukan fungsi melalui navigasi yang dikelompokkan menurut tugas.
- Sistem membedakan fungsi Admin dan Kasir tanpa menyembunyikan alasan ketika akses dibatasi.
- Data barang, variasi, jumlah, harga, DP, dan pembayaran ditampilkan sebelum disimpan.
- Perubahan stok, status pembayaran, diskon poin, dan sisa piutang mengikuti nilai transaksi.
- Istilah dan pesan antarmuka menggunakan bahasa Indonesia yang ringkas.
- Formulir memberi petunjuk dekat dengan input yang membutuhkan keputusan.
- Kesalahan tidak menghilangkan isian valid yang sudah diketik pengguna.

## 4. Alur Utama

### A. Mencatat Barang atau Kain Masuk

1. Pengguna membuka Barang Masuk.
2. Pengguna memilih item terdaftar atau mengetik nama kain baru.
3. Untuk kain baru, pengguna memilih satuan meter, gulungan, atau kg.
4. Pengguna mengisi jumlah, harga modal, tanggal, dan jenis penerimaan.
5. Sistem menampilkan ringkasan jumlah dan nilai, lalu menyimpan catatan serta memperbarui stok.

### B. Membuat Order

1. Kasir memilih mode barang stok, barang dengan jasa sablon, atau Makloon saja.
2. Kasir mengisi data pelanggan dan memilih item/spesifikasi.
3. Sistem menampilkan rincian, harga, biaya tambahan, diskon, serta total.
4. Kasir dapat memilih member, menukar poin, dan mengisi DP dalam batas yang berlaku.
5. Kasir meninjau keranjang lalu menyimpan order.
6. Sistem menyimpan order dan menampilkan feedback serta nota.

### C. Mencatat Pembayaran

1. Kasir membuka order atau daftar piutang.
2. Sistem menampilkan total, pembayaran yang telah diterima, dan sisa tagihan.
3. Kasir memasukkan pembayaran berikutnya.
4. Sistem memperbarui pembayaran dan status; jika sisa menjadi nol, order berstatus lunas.

### D. Mengelola Data dan Meninjau Laporan

1. Admin mengelola data master, akun, member, poin, dan pengaturan.
2. Admin membuka laporan atau keuangan, menerapkan filter, lalu meninjau atau mengekspor data.
3. Kasir hanya membuka ringkasan operasional yang sesuai dengan hak aksesnya, termasuk data piutang dan keuangan yang diizinkan.

## 5. Prinsip Pengalaman

- **Jelas sebelum simpan:** tampilkan rincian dan nilai yang akan disimpan.
- **Feedback langsung:** tampilkan status berhasil, gagal, atau validasi di dekat konteksnya.
- **Konsisten:** gunakan istilah, komponen, dan pola form yang sama pada modul terkait.
- **Aman untuk data:** cek hak akses dan validasi di server.
- **Responsif:** formulir dan navigasi tetap dapat digunakan pada layar kecil.
- **Tidak bergantung pada warna saja:** status menggunakan teks yang terbaca.

## 6. Batas Bukti

Dokumen ini adalah spesifikasi pengalaman yang diharapkan dari produk dan ringkasan alur yang diimplementasikan. Perbandingan usability sebelum dan sesudah penerapan Skill memerlukan skenario serta pengukuran pengguna yang sama; dokumen ini tidak menyatakan adanya peningkatan terukur.
