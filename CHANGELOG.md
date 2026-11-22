# Changelog

Semua perubahan penting pada Sistem Informasi Kasir dan Manajemen Sablon SFNite Industries dicatat pada berkas ini.

## [2.0] — 2026-11-22

### Added

- Panduan coding AI untuk eksperimen PRD + Skill ditambahkan pada `AGENTS.md`.

- Pencatatan pengeluaran operasional oleh pengguna yang berwenang, dengan keterangan opsional dan bukti gambar/PDF.
- Pengambilan foto bukti pengeluaran menggunakan kamera perangkat yang didukung browser.
- Pengelolaan kategori jenis barang dan variasi produk.
- Filter jenis transaksi keuangan dan ekspor laporan yang mengikuti filter.
- Laporan penjualan dengan detail order, item, dan pembayaran.

### Changed

- DP dapat dimasukkan berdasarkan nominal atau persentase, dengan batas 60–100% sesuai SOP usaha.
- Nota menampilkan rincian layanan dan pesanan serta mengikuti total order.
- Penukaran poin dapat dilakukan sebagian; sisa poin tetap tersimpan.
- Poin transaksi diberikan setelah order lunas sesuai pengaturan poin.
- Alur transaksi menampilkan petunjuk pemilihan barang dan spesifikasi dengan lebih jelas.

### Fixed

- Perhitungan total nota diselaraskan dengan rincian order.
- Penyesuaian stok dilakukan saat item masuk keranjang dan dikembalikan atau diperbarui ketika keranjang diubah atau dibatalkan.
- Validasi pembayaran dan status lunas/piutang diperjelas.

## [1.0] — Prototipe awal

### Added

- Login dan hak akses Admin/Kasir.
- Pengelolaan barang, barang masuk, dan stok.
- Transaksi barang dan jasa sablon serta pencatatan order.
- Pembayaran, piutang, dan nota.
- Data member dan poin.
- Keuangan dan laporan operasional.
