# Interaction Specification — SFNite Industries

Dokumen ini merangkum perilaku interaksi aplikasi yang terlihat pada source code saat ini. Untuk aturan bisnis dan prioritas fitur, rujuk `README.md` dan `ACCEPTANCE-CRITERIA.md`.

## 1. Pola Umum

- Menu mengarahkan Admin dan Kasir ke fungsi sesuai hak akses masing-masing.
- Setelah aksi berhasil, aplikasi menampilkan notifikasi berhasil. Error bisnis dan validasi ditampilkan sebagai notifikasi atau pesan di dekat kolom terkait.
- Isian formulir dipertahankan saat validasi gagal melalui mekanisme old input Laravel.
- Kontrol interaktif menyediakan label, fokus, dan feedback yang terlihat; pesan penting memakai region status/alert.

## 2. Barang dan Persediaan

### Tambah dan Edit Barang

- Nama barang dapat diketik manual atau dipilih dari saran yang sudah ada.
- Jika nama sudah terdaftar, data terkait dapat terisi otomatis; kombinasi variasi yang sama menambah stok item yang cocok.
- Jenis barang dipilih dari daftar master yang dikelola Admin.
- Satuan barang dipilih dari daftar satuan, termasuk meter, gulungan, dan kg.
- Harga dasar, harga jual, dan diskon menerima input dengan pemisah ribuan. Harga satuan dihitung sebagai harga jual dikurangi diskon.
- Label stok mengikuti satuan: satu gulung atau kurang untuk “Menipis”; lima atau kurang untuk satuan lain. Stok nol atau kurang berstatus “Habis”.

### Barang Masuk

- Pengguna dapat memilih barang yang telah terdaftar.
- Untuk kain baru, pengguna dapat mengetik nama kain dan memilih meter, gulungan, atau kg.
- Form menampilkan satuan pada jumlah dan harga modal serta ringkasan nilai barang.
- Jenis penerimaan membedakan pembelian yang dicatat sebagai pengeluaran dari hasil produksi yang hanya menambah stok.
- Setelah data valid disimpan, stok dan riwayat barang masuk diperbarui.

## 3. Transaksi Kasir

### Memilih Jenis Pesanan

- Mode “Barang dari stok” menampilkan input barang inventori.
- Mode “Barang + sablon” memungkinkan barang dan jasa sablon berada dalam satu order.
- Mode “Makloon sablon saja” digunakan ketika pelanggan membawa barangnya sendiri; mode ini disimpan terpisah dari barang stok dan jasa sablon berdasarkan ukuran.
- Jenis tinta ditampilkan dan diwajibkan ketika transaksi menyertakan jasa sablon.

### Mengisi Keranjang

- Barang dipilih dari katalog yang menampilkan nama, variasi, harga, dan stok.
- Pilihan warna dapat dilakukan lebih dari satu melalui modal; nama dan biaya pilihan ditampilkan sebelum digunakan.
- Perubahan jumlah, warna, jasa, atau diskon memperbarui rincian dan total sesuai logika aplikasi.
- Stok dikurangi saat barang ditambahkan ke keranjang dan dikembalikan ketika item dihapus atau keranjang direset.
- DP dapat diisi sebagai nominal atau persentase. Sistem menghitung nilai pasangannya dan membatasi DP pada 60–100% dari total setelah diskon.
- Poin dapat ditukar sebagai diskon untuk member yang dipilih; saldo poin yang tersisa tetap disimpan.

### Menyimpan dan Membayar Order

- Saat order disimpan, sistem merekam order, rincian item, DP, member opsional, dan sisa kewajiban.
- Pembayaran sebagian mengurangi piutang dan mempertahankan status belum lunas/piutang.
- Pelunasan mengubah status menjadi lunas. Poin order diberikan setelah order lunas sesuai pengaturan poin.
- Nota merangkum pelanggan, rincian barang/jasa, pembayaran, dan sisa tagihan.

## 4. Keuangan, Member, dan Laporan

- Kasir dapat mencatat pengeluaran operasional; bukti dan keterangan mengikuti aturan pada formulir.
- Pembelian stok dari Barang Masuk dapat tercatat otomatis sebagai pengeluaran agar tidak perlu dicatat dua kali.
- Halaman keuangan dan laporan menyediakan filter atau ekspor sesuai hak akses.
- Admin mengelola data member dan aturan poin; Kasir dapat melihat dan menambahkan member untuk mendukung transaksi.

## 5. Kondisi yang Harus Ditangani

- Input wajib kosong atau tidak valid: tampilkan kesalahan dan pertahankan isian yang masih valid.
- Stok tidak cukup: tolak penambahan atau penyimpanan yang melampaui stok dan tampilkan jumlah tersedia.
- Pembayaran melebihi sisa tagihan: tolak dan tampilkan pesan kesalahan.
- Kasir membuka fungsi Admin: tolak akses di sisi server.
- Data daftar kosong: tampilkan keterangan kosong dan aksi yang relevan jika tersedia.
