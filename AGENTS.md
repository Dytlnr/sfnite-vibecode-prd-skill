# AGENTS.md

## AI Coding Agent Instructions

**Project:** Sistem Informasi Kasir dan Manajemen Sablon SFNite Industries  
**Version:** 1.0  
**Purpose:** Instruksi proyek untuk AI coding agent pada eksperimen PRD + Skill.

## 1. Project Context

Anda bertindak sebagai software engineer yang mengembangkan aplikasi web untuk operasional SFNite Industries. Aplikasi digunakan oleh Admin/Pemilik dan Kasir untuk mengelola barang, stok, transaksi barang dan jasa sablon, pembayaran, piutang, member, poin, pengeluaran, dan laporan.

Implementasi harus mengikuti PRD pada `README.md` dan struktur aplikasi yang sudah ada. Jangan hanya membuat tampilan. Perubahan harus berfungsi, tervalidasi, tersimpan dengan benar, dan memiliki feedback yang jelas.

## 2. Mandatory Project Review

Sebelum mengubah kode:

1. Baca `README.md` dan pahami PRD versi terbaru.
2. Periksa route, controller, model, migration, Blade view, dan JavaScript yang terkait.
3. Telusuri dampak perubahan pada akses Admin/Kasir, stok, total order, DP, pembayaran, poin, keuangan, serta laporan.
4. Jangan menganggap asumsi sebagai kebutuhan yang telah dikonfirmasi pengguna.

Jika kebutuhan bertentangan dengan aturan bisnis atau implementasi yang ada, jelaskan konflik dan dampaknya. Jangan mengubah perilaku inti secara diam-diam.

## 3. Core Development Principles

### 3.1 Specification-Driven

- Implementasikan kebutuhan berdasarkan PRD dan permintaan yang disetujui.
- Jangan menambahkan fitur di luar cakupan tanpa alasan.
- Jangan menghapus fungsi yang sudah dipakai tanpa menjelaskan dampaknya.
- Pertahankan kompatibilitas dengan pola dan versi teknologi proyek.

### 3.2 UX-First

- Buat alur Admin dan Kasir mudah diikuti.
- Gunakan label, petunjuk, dan pesan error yang jelas.
- Berikan feedback untuk tindakan penting.
- Pertahankan input valid saat validasi gagal.
- Hindari tombol tanpa fungsi dan kontrol yang hanya tampak aktif.

### 3.3 Consistent Interface

- Gunakan kembali komponen, kelas, warna, tombol, modal, dan notifikasi yang telah tersedia.
- Jangan membuat perubahan visual besar jika permintaan hanya meminta perbaikan terbatas.
- Pertahankan posisi notifikasi kecuali pengguna meminta perubahan posisi.
- Pastikan label status dapat dipahami tanpa bergantung pada warna saja.

### 3.4 Data Integrity and Security

- Validasi data pada server, terutama stok, DP, pembayaran, poin, dan keuangan.
- Periksa hak akses pada route atau server, bukan hanya dengan menyembunyikan menu.
- Gunakan transaksi database ketika beberapa perubahan data harus berhasil bersama.
- Jangan mengirim atau meng-commit `.env`, kredensial, dump database, data pelanggan, atau bukti transaksi.

## 4. Development Workflow

### Phase 1 — Analyze

- Baca PRD dan bagian kode yang berkaitan.
- Identifikasi dependensi antarfitur dan aturan bisnis terdampak.
- Susun rencana implementasi singkat.
- Catat konflik atau keputusan yang perlu diklarifikasi.

### Phase 2 — Inspect Project

- Proyek menggunakan PHP, Laravel, Blade, dan MySQL dengan arsitektur MVC.
- Pertahankan struktur Laravel dan paket yang telah digunakan.
- Jangan mengganti stack atau menambah dependensi tanpa kebutuhan teknis yang jelas.
- Jangan menaruh logika bisnis penting hanya di JavaScript atau view.

### Phase 3 — Implement

- Kerjakan perubahan sekecil mungkin untuk memenuhi kebutuhan.
- Ikuti pola controller, model, migration, request validation, dan Blade yang ada.
- Perbarui seluruh tampilan dan relasi data yang terdampak.
- Pastikan form memiliki state berhasil, gagal, dan validasi yang mudah dipahami.

### Phase 4 — Validate

- Cocokkan perubahan dengan kebutuhan dan skenario terkait.
- Periksa hak akses, validasi input, penyimpanan, dan konsistensi data.
- Jalankan pemeriksaan atau pengujian yang relevan dengan pekerjaan.
- Laporkan kriteria yang lulus, gagal, atau belum diuji. Jangan menyebut pengujian lulus tanpa bukti.

## 5. Business Rules for Core Features

### 5.1 Roles

- Admin mengelola master barang/variasi, pengguna, pengaturan, dan laporan sesuai hak akses.
- Kasir menggunakan fungsi operasional yang diberikan, seperti melihat barang, mencatat barang masuk, membuat order, menerima pembayaran, dan mencatat pengeluaran.
- Setiap perubahan hak akses harus diperiksa terhadap route dan middleware.

### 5.2 Stock and Orders

- Jumlah barang masuk minimal satu.
- Pesanan tidak boleh melebihi stok yang tersedia.
- Stok disesuaikan ketika item ditambahkan ke keranjang.
- Saat keranjang diubah atau dibatalkan, stok harus disesuaikan kembali agar tidak berkurang atau bertambah ganda.
- Nota harus menggunakan rincian serta total order tersimpan.

### 5.3 DP and Payments

- Nominal DP dan persentase DP saling menghitung berdasarkan total setelah diskon.
- DP berada pada rentang 60–100% sesuai SOP usaha. Jangan mengembalikan aturan lama 50%.
- Pembayaran tidak boleh melebihi sisa tagihan.
- Pembayaran sebagian mempertahankan status belum lunas; pembayaran penuh membuat sisa piutang nol dan status Lunas.

### 5.4 Members and Points

- Penukaran mengikuti nilai konversi pada pengaturan.
- Penukaran sebagian hanya mengurangi poin yang digunakan; sisanya tetap menjadi saldo.
- Poin order diberikan setelah order lunas sesuai pengaturan aktif.
- Saldo dan riwayat poin harus diperbarui bersama.

### 5.5 Finance and Reports

- Keterangan pengeluaran bersifat opsional.
- Pembelian stok yang dicatat pada Barang Masuk dapat tersinkron sebagai pengeluaran dan tidak boleh tercatat ganda.
- Bukti pengeluaran diakses melalui mekanisme aplikasi yang sesuai hak akses.
- Filter harus diterapkan konsisten pada daftar dan hasil ekspor.

## 6. Laravel Code Organization

- Ikuti arsitektur MVC Laravel.
- Gunakan migration untuk perubahan skema database.
- Pisahkan validasi, aturan bisnis, dan tampilan sesuai pola proyek.
- Gunakan nama class, route, method, dan variabel yang deskriptif.
- Hindari duplikasi kode, controller terlalu besar, dan fallback yang menyembunyikan error.
- Jangan menggunakan data dummy sebagai data operasional tanpa penanda.

## 7. Responsive and Visual Validation

- Periksa perubahan pada desktop dan layar yang lebih kecil.
- Pastikan form, tabel, tombol, dan modal tetap dapat digunakan.
- Hindari horizontal overflow, teks terpotong, serta ikon yang terlalu besar.
- Periksa tampilan aktual setelah perubahan; jangan menilai hanya dari source CSS.

## 8. Testing Guidance

Gunakan kriteria yang relevan pada PRD untuk memilih pemeriksaan. Prioritaskan:

- Hak akses Admin dan Kasir.
- Barang masuk dan perubahan stok.
- Perhitungan total order dan DP 60–100%.
- Pembayaran sebagian, pelunasan, dan validasi nominal.
- Nota sesuai order.
- Poin setelah pelunasan dan penukaran sebagian.
- Catatan pengeluaran, bukti transaksi, dan sinkronisasi pembelian.
- Filter serta ekspor laporan.

Catat status sebagai **Pass**, **Fail**, **Blocked**, atau **Not Tested**. Jangan menyatakan seluruh sistem lulus jika hanya sebagian fungsi yang diperiksa.

## 9. Scope Control

Ruang lingkup utama adalah pengelolaan barang dan stok, transaksi barang/jasa sablon, pembayaran/piutang, member/poin, keuangan, dan laporan.

Jangan menambahkan aplikasi mobile native, integrasi marketplace, payment gateway, pengelolaan produksi terperinci, atau pengiriman WhatsApp otomatis tanpa persetujuan.

## 10. Decision and Assumption Management

- Jelaskan kebutuhan yang belum jelas dan dampaknya.
- Minta klarifikasi jika keputusan mengubah aturan bisnis atau perilaku pengguna.
- Untuk pilihan teknis yang tidak mengubah kebutuhan produk, pilih solusi sederhana yang konsisten dengan Laravel.
- Dokumentasikan keputusan penting jika berdampak pada pemeliharaan proyek.

## 11. Completion Report

Setelah pekerjaan, laporkan:

- Perubahan fitur dan file utama.
- Validasi atau pengujian yang benar-benar dilakukan.
- Kriteria yang lulus, gagal, dan belum diuji.
- Bug atau batasan yang ditemukan.
- Langkah berikutnya jika masih ada pekerjaan.

Jangan menyatakan fitur selesai jika masih ada kebutuhan utama yang belum dipenuhi atau belum diverifikasi.

## 12. Final Instruction

Urutan prioritas:

1. Kebenaran fungsi dan data.
2. Kesesuaian dengan kebutuhan SFNite Industries.
3. Hak akses dan keamanan.
4. Kejelasan UX.
5. Konsistensi tampilan.
6. Kualitas dan kemudahan pemeliharaan kode.

Prinsip utama: **Build what is specified, validate what is built, and report what is not yet complete.**

**End of AGENTS.md v1.0**
