# Changelog

Catatan perubahan aplikasi ini disusun dari riwayat commit Git lokal. Tanggal dan jam di bawah adalah waktu commit (WIB), sehingga menunjukkan kapan kelompok perubahan dicatat, bukan waktu persis setiap perubahan kecil dibuat.

## 17 Desember 2026 — Kelengkapan PRD + UX Skill

### Perapian dokumen UX

- `UX-SPEC.md` ditata ulang dengan heading bertingkat, tabel, daftar, dan diagram alur dalam code block agar nyaman dibaca di GitHub.

### Dokumentasi dari spesifikasi final

- Isi `README.md`, `ACCEPTANCE-CRITERIA.md`, `AGENTS.md`, `DESIGN-SYSTEM.md`, `INTERACTION-SPEC.md`, dan `UX-SPEC.md` diperbarui menggunakan dokumen spesifikasi lengkap yang disediakan penulis.
- README mempertahankan tautan website, source project, migrasi database, dan repo PRD-only pembanding.

### Ditambahkan

- `DESIGN-SYSTEM.md`, `INTERACTION-SPEC.md`, dan `UX-SPEC.md` untuk mendokumentasikan pola visual, perilaku interaksi, dan kebutuhan pengalaman pengguna berdasarkan aplikasi.
- `COMPARISON.md` untuk membandingkan artefak repo PRD-only dan repo PRD + UX Skill tanpa mengklaim hasil pengujian UX yang belum dilakukan.
- `ACCEPTANCE-CRITERIA.md` disertakan bersama PRD dan panduan coding.

### Diubah

- README menautkan semua dokumen UX, link website, repo PRD-only, source code, dan lokasi migrasi database.
- Source aplikasi diselaraskan dengan versi proyek terbaru.

## 22 November 2026 — 14:23 WIB (`d2a4744`)

### Ditambahkan

- `AGENTS.md` sebagai panduan coding AI untuk versi PRD + Skill di Repo 2.
- Pencatatan pengeluaran operasional dengan keterangan opsional dan lampiran bukti.
- Ekspor laporan keuangan yang dapat difilter berdasarkan jenis transaksi.
- Rincian laporan penjualan untuk order, item, dan pembayaran.
- Pengelolaan jenis barang dan variannya melalui kategori yang dapat diatur.

### Diubah

- Form transaksi kasir diperjelas dengan petunjuk pemilihan barang dan spesifikasi.
- Nota dan total pesanan diselaraskan dengan rincian order.
- Pengelolaan DP mendukung input nominal maupun persentase. Batas minimal 60% dan maksimal 100% mengikuti SOP yang disampaikan pemilik.
- Penukaran poin dapat dilakukan sebagian dan sisa poin tetap tersimpan.
- Poin transaksi dan riwayat poin dihubungkan dengan pembayaran order sesuai aturan program member.
- Stok disesuaikan dengan perubahan item pada keranjang dan order.

## 11 Oktober 2026 — 10:45–14:03 WIB (`a383464`, `f389417`, `0f2c6a8`)

### Ditambahkan

- Hak akses Kasir dan pembatasan akses berdasarkan peran pengguna.
- Tampilan data piutang untuk membantu kasir meninjau order yang belum lunas.
- Pengingat pembayaran melalui WhatsApp.
- Dukungan lokasi barang sebagai teks yang dapat diatur.

### Diubah

- Alur transaksi kasir dan barang masuk diperbarui agar perubahan jumlah tercermin pada stok.
- Transaksi dapat menggabungkan barang dan jasa sablon dalam satu order.
- Rincian order menyimpan nama produk untuk ditampilkan pada data pesanan dan nota.
- Rekap penjualan dan nota diperbarui, termasuk dukungan nomor WhatsApp pelanggan.

## 10 Oktober 2026 — 22:51 WIB (`72c87db`)

### Diubah

- Antarmuka utama dan halaman dashboard diperbarui.
- Alur transaksi, pengelolaan barang, jenis barang, barang masuk, dan keuangan disempurnakan.
- Halaman laporan penjualan, piutang, pelanggan, dan barang terjual diperbarui.
- Pengelolaan member, penukaran poin, pengaturan poin, pengguna, dan login disesuaikan.
- Data demo dan seeder diperbarui untuk mendukung pengembangan serta pemeriksaan alur aplikasi.

## 21 April 2026 — Proyek SFNite dicatat (`aa2b57a`)

- Proyek Sistem Informasi Kasir dan Manajemen Sablon SFNite Industries mulai dicatat dalam riwayat Git.
- Fitur yang sudah ada pada versi awal menjadi dasar pengembangan berikutnya.

## 4 Februari 2026 — Riwayat repositori awal (`c699999f`)

- Riwayat Git lokal dimulai. Commit ini mendahului commit proyek SFNite Industries.
