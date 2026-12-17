PRODUCT REQUIREMENTS DOCUMENT (PRD)


Produk: Sistem Informasi Kasir dan Manajemen Sablon SFNite Industries
Versi: 2.0
Status: Draft — prototipe hasil revisi
Jenis Produk: Aplikasi web untuk pengelolaan kasir, stok, pesanan sablon, pembayaran, member, keuangan, dan laporan
1. Product Overview
1.1 Latar Belakang
SFNite Industries menjalankan penjualan barang konveksi dan jasa sablon custom. Sebelum sistem dikembangkan, pencatatan transaksi dan stok menggunakan spreadsheet, nota dibuat secara terpisah, serta informasi pesanan dan piutang dicari dari berkas yang berbeda. Kondisi tersebut menyulitkan pencarian informasi dan membuat pencatatan berisiko terlambat atau tidak konsisten.
Sistem informasi kasir dan manajemen sablon berbasis web dikembangkan untuk menghubungkan pengelolaan barang, transaksi, pelanggan/member, pembayaran, piutang, keuangan, dan laporan dalam satu aplikasi. Sistem digunakan oleh Admin/Pemilik dan Kasir dengan hak akses masing-masing.
Prototipe dievaluasi bersama pemilik (P1) dan pegawai kasir (K1) dalam satu iterasi pada 12 November 2026. Pengujian fungsional dilakukan pada 17 November 2026.
1.2 Product Vision
Menyediakan sistem terpusat yang membantu Admin dan Kasir SFNite Industries mengelola barang, pesanan sablon, pembayaran, pelanggan, dan keuangan dengan data yang lebih mudah dicatat dan ditemukan.
1.3 Target Pengguna
Admin/Pemilik (P1): mengelola data utama barang, variasi, pengguna, pengaturan, dan laporan.
Kasir (K1): melihat barang yang tersedia, mencatat barang masuk, membuat pesanan, mencatat pembayaran, memantau piutang, serta mencatat pengeluaran.
2. User Problem
Permasalahan yang menjadi dasar pengembangan sistem:
Data transaksi, stok, dan keuangan sebelumnya dicatat pada media yang terpisah.
Kasir membutuhkan alur untuk mencatat pesanan barang dan jasa sablon dalam satu order.
Informasi pembayaran dan sisa piutang perlu mudah ditemukan.
Nota perlu memuat total yang sesuai dengan pesanan serta rincian layanan dan item.
Pencatatan member, saldo poin, dan penukaran poin perlu mengikuti pengaturan.
Pengeluaran usaha perlu dicatat dan dapat dilengkapi dengan bukti.
Stok sistem perlu dikelola agar dapat dibandingkan dengan stok fisik.
Problem Statement
Admin dan Kasir SFNite Industries membutuhkan sistem terintegrasi untuk mengelola barang, stok, transaksi barang dan jasa sablon, pembayaran, piutang, member, serta keuangan agar informasi operasional lebih terstruktur dan mudah dicari.
3. User Persona
Persona 1 — Admin/Pemilik (P1)
Peran: Pemilik usaha dan pengelola data utama.
Goals:
Memantau pesanan, pembayaran, stok, dan laporan.
Mengatur barang, variasi, pengguna, dan aturan poin.
Memastikan data transaksi usaha tersimpan dalam sistem.
Pain Points:
Data sebelumnya tersebar pada spreadsheet dan catatan terpisah.
Stok terkadang tidak sesuai dengan kondisi gudang.
Informasi transaksi dan laporan perlu diperbarui serta dicari dari beberapa sumber.
Persona 2 — Kasir (K1)
Peran: Pegawai yang melayani pelanggan dan transaksi.
Goals:
Membuat pesanan barang dan jasa sablon dengan rincian yang benar.
Melihat total, DP, pembayaran, dan sisa tagihan.
Mencatat pembayaran dan pengeluaran.
Menemukan data order dan piutang dengan mudah.
Pain Points:
Pelayanan dan pembuatan nota dapat menyulitkan ketika kondisi ramai.
Pilihan barang atau spesifikasi yang kurang jelas dapat membingungkan.
Kasir masih melakukan sebagian pembukuan di buku dan dapat membutuhkan konfirmasi pemilik untuk harga jasa sablon manual.
4. Product Goals
Produk memiliki tujuan sebagai berikut:
Memusatkan pengelolaan barang, stok, transaksi, pembayaran, dan keuangan.
Mendukung transaksi barang serta jasa sablon dalam satu order.
Menghitung total pesanan dan DP secara otomatis.
Memperbarui status pembayaran dan sisa piutang berdasarkan pembayaran.
Mengelola member, saldo poin, dan penukaran poin.
Menyediakan nota yang memuat rincian transaksi.
Menyediakan laporan yang dapat difilter dan diekspor.
Success Metrics
Indikator
Target/Kriteria
Skenario Black Box Testing yang sesuai
Seluruh 14 skenario pada Tabel 4.3 dinyatakan sesuai
DP pesanan
Nominal dan persentase saling menyesuaikan dalam batas 60–100%
Pembayaran sebagian
Pembayaran tersimpan, sisa piutang berkurang, status tetap belum lunas
Pelunasan
Sisa piutang menjadi nol dan status menjadi Lunas
Nota
Rincian dan total nota sesuai data order
Ekspor laporan
File mengikuti filter yang dipilih pengguna

Hasil pengujian pada laporan penelitian mencatat 14 dari 14 skenario Black Box Testing sesuai. Efisiensi operasional dianalisis secara deskriptif dan tidak diukur dalam persentase.
5. Functional Requirements
FR-01: Login dan Hak Akses
Sistem harus menyediakan login menggunakan email dan kata sandi.
Sistem mengarahkan Admin ke Dashboard dan Kasir ke Data Orderan setelah login berhasil.
Sistem menampilkan pesan kesalahan jika kredensial tidak valid.
Sistem membatasi fungsi berdasarkan peran pengguna.
FR-02: Pengelolaan Barang dan Variasi
Admin dapat menambah, melihat, mengubah, dan menghapus data barang serta variasi yang digunakan pada transaksi.
Variasi dapat mencakup jenis barang, gramasi, bahan cotton, tinta, ukuran, warna, dan kategori variasi lain yang tersedia.
Kasir dapat melihat dan memilih barang serta variasi yang tersedia untuk transaksi.
FR-03: Barang Masuk dan Stok
Pengguna yang berwenang dapat mencatat barang masuk, jumlah, harga modal, supplier, tanggal, dan keterangan.
Jumlah barang masuk minimal satu.
Data barang masuk yang valid menambah stok.
Barang masuk berjenis pembelian dengan harga modal mencatat pengeluaran pembelian pada keuangan.
Pada transaksi pesanan, stok disesuaikan saat barang ditambahkan ke keranjang dan diperbarui kembali apabila isi keranjang diubah atau dibatalkan.
FR-04: Transaksi Barang dan Jasa Sablon
Kasir dapat memilih barang, spesifikasi, ukuran, dan jumlah pesanan.
Kasir dapat menambahkan jasa sablon jika diperlukan.
Sistem menghitung harga barang, biaya jasa sablon, diskon, dan total pesanan.
Sistem menyimpan order beserta rincian barang dan jasa.
FR-05: DP, Pembayaran, dan Piutang
Nominal DP dan persentase DP saling menghitung berdasarkan total setelah diskon.
DP harus berada pada rentang 60–100% dari total pesanan sesuai SOP usaha.
Sistem mendukung pembayaran sebagian maupun pelunasan.
Pembayaran tidak boleh melebihi sisa tagihan.
Pembayaran sebagian memperbarui sisa piutang dan status tetap Belum Lunas.
Pelunasan membuat sisa piutang menjadi nol dan status order menjadi Lunas.
Order lunas tetap tersimpan dalam riwayat transaksi.
FR-06: Nota
Nota harus memuat jenis layanan dan rincian pesanan.
Rincian dapat memuat nama item, spesifikasi yang tersedia, ukuran, kuantitas, serta biaya.
Total nota harus sesuai dengan total order yang tersimpan.
Nota order dapat dibuka atau diunduh sebagai PDF.
FR-07: Member dan Poin
Sistem menyimpan data member dan saldo poin.
Admin dapat mengelola pengaturan poin.
Kasir dapat menghubungkan member ke order dan menukarkan poin sesuai hak akses.
Penukaran sebagian poin mengurangi poin yang digunakan dan mempertahankan sisa saldo.
Nilai potongan mengikuti pengaturan konversi poin.
Poin transaksi ditambahkan setelah order lunas sesuai aturan poin yang aktif.
Sistem menyediakan riwayat perolehan dan penukaran poin.
FR-08: Keuangan dan Pengeluaran
Admin dan Kasir yang berwenang dapat melihat catatan keuangan dan mencatat pengeluaran.
Pengeluaran memiliki nominal dan tanggal serta dapat dilengkapi keterangan opsional.
Pengguna dapat mengunggah bukti berupa gambar atau PDF.
Pengguna dapat mengambil foto melalui kamera jika perangkat, browser, dan izin mendukung.
Pengeluaran pembelian yang berasal dari barang masuk tercatat otomatis.
Riwayat keuangan dapat dicari dan difilter berdasarkan jenis transaksi.
Ekspor keuangan mengikuti filter aktif sehingga pemasukan dan pengeluaran dapat diekspor secara terpisah.
FR-09: Laporan Operasional
Sistem menyediakan rekap penjualan yang dapat difilter berdasarkan periode, pelanggan, jenis pesanan, status pembayaran, dan metode pembayaran.
Ringkasan dapat memuat jumlah order, jumlah item, omzet, diskon, DP, dan piutang.
Sistem menyediakan informasi barang terjual, pelanggan, dan piutang.
Laporan penjualan dapat diekspor ke Excel dan PDF.
Ekspor Excel laporan penjualan dapat memuat ringkasan order, detail item, dan detail pembayaran pada lembar terpisah.
6. Non-Functional Requirements
NFR-01: Usability
Label dan petunjuk form harus mudah dipahami oleh Admin dan Kasir.
Total pesanan, DP, pembayaran, dan sisa piutang harus terlihat jelas.
Sistem menampilkan pesan berhasil atau gagal setelah tindakan penting.
NFR-02: Responsive
Sistem dapat digunakan melalui browser pada desktop dan layar yang lebih kecil.
Form, tombol, tabel, dan modal harus tetap terbaca serta dapat digunakan.
Tabel dapat digulir pada layar kecil jika seluruh kolom tidak muat.
NFR-03: Reliability and Data Integrity
Data penting harus tersimpan secara persisten.
Stok, total order, DP, pembayaran, piutang, dan poin harus mengikuti data transaksi yang tersimpan.
Validasi penting dilakukan pada antarmuka dan server.
NFR-04: Security
Sistem mewajibkan autentikasi untuk akses aplikasi.
Hak akses Admin dan Kasir diperiksa pada server.
Bukti pengeluaran hanya dapat diakses melalui aplikasi oleh pengguna yang berwenang.
Kredensial dan data sensitif tidak dicantumkan pada source code.
7. Business Rules
Pengguna harus login sebelum mengakses fitur aplikasi.
Pengelolaan master barang dan variasi mengikuti hak akses Admin; Kasir memilih data yang tersedia.
Jumlah barang masuk minimal satu.
Jumlah order tidak boleh melebihi stok yang tersedia.
Stok disesuaikan saat barang ditambahkan ke keranjang dan dikembalikan atau diperbarui saat keranjang diubah atau dibatalkan.
DP harus berada di antara 60–100% dari total pesanan setelah diskon.
Nominal pembayaran tidak boleh melebihi sisa tagihan.
Jika sisa tagihan masih ada, status pembayaran tetap Belum Lunas; jika nol, status menjadi Lunas.
Poin transaksi ditambahkan setelah order lunas sesuai pengaturan poin.
Poin yang ditukar tidak boleh melebihi saldo member.
Sisa poin setelah penukaran tetap menjadi saldo member.
Pengeluaran operasional dapat dicatat dengan keterangan dan bukti opsional.
Pembelian barang yang dicatat melalui Barang Masuk disinkronkan sebagai pengeluaran.
Ekspor laporan harus mengikuti filter yang dipilih.
8. User Stories
US-01 — Mencatat Barang Masuk: Sebagai pengguna berwenang, saya ingin mencatat barang masuk agar stok bertambah sesuai penerimaan.
US-02 — Membuat Pesanan: Sebagai Kasir, saya ingin memilih barang, ukuran, jumlah, dan jasa sablon agar pesanan pelanggan tersimpan lengkap.
US-03 — Mengatur DP: Sebagai Kasir, saya ingin memasukkan nominal atau persentase DP dan melihat nilai lainnya dihitung otomatis sesuai batas SOP.
US-04 — Mencatat Pembayaran: Sebagai Kasir, saya ingin mencatat pembayaran sebagian atau pelunasan agar sisa piutang dan status order diperbarui.
US-05 — Mencetak Nota: Sebagai Kasir, saya ingin nota mencantumkan rincian dan total order agar pelanggan menerima bukti transaksi yang sesuai.
US-06 — Mengelola Poin: Sebagai Kasir, saya ingin menukarkan sebagian poin member agar potongan diterapkan dan sisa poin tetap tersedia.
US-07 — Mencatat Pengeluaran: Sebagai Kasir, saya ingin mencatat pengeluaran dan melampirkan bukti agar biaya usaha terdokumentasi.
US-08 — Melihat Laporan: Sebagai Admin, saya ingin memfilter dan mengekspor laporan agar dapat meninjau data sesuai kebutuhan.
9. Scope
In Scope
Login dan hak akses Admin/Kasir.
Pengelolaan barang, variasi, barang masuk, dan stok.
Transaksi barang dan jasa sablon.
Perhitungan DP 60–100%, pembayaran bertahap, pelunasan, dan piutang.
Nota pesanan.
Data member, poin, dan penukaran poin.
Pencatatan pemasukan dan pengeluaran beserta bukti opsional.
Filter dan ekspor laporan.
Out of Scope
Aplikasi mobile native.
Integrasi marketplace.
Integrasi payment gateway.
Pengelolaan proses produksi secara rinci.
Pengiriman pengingat WhatsApp otomatis tanpa tindakan pengguna.
Rekonsiliasi otomatis seluruh stok sistem dengan stok fisik.
10. Assumptions & Dependencies
Assumptions
Admin menyiapkan barang dan variasi yang digunakan Kasir.
Aturan DP 60–100% mengikuti SOP yang disampaikan pemilik.
Poin diperoleh setelah order lunas sesuai pengaturan.
Sistem belum sepenuhnya digunakan dalam operasional harian.
Data stok awal belum seluruhnya direkonsiliasi dengan stok fisik.
Dependencies
PHP dan Laravel untuk menjalankan aplikasi.
MySQL untuk penyimpanan data.
Penyimpanan Laravel untuk bukti pengeluaran.
Browser dan izin perangkat untuk penggunaan kamera.
Paket ekspor Excel dan PDF yang digunakan oleh proyek.
11. Expected Deliverables
Implementasi sistem menghasilkan:
Halaman login dengan akses Admin dan Kasir.
Halaman pengelolaan barang, variasi, barang masuk, dan stok.
Form transaksi barang dan jasa sablon.
Penyimpanan order, detail order, dan nota.
Fitur DP, pembayaran, pelunasan, dan pemantauan piutang.
Halaman member, saldo poin, dan riwayat poin.
Fitur pencatatan pengeluaran dan bukti transaksi.
Halaman keuangan dan laporan yang dapat difilter serta diekspor.
12. Product Acceptance Criteria
Sistem memenuhi kebutuhan fungsional prototipe apabila:
Admin dan Kasir dapat login dan mengakses fungsi sesuai hak masing-masing.
Barang masuk valid menambah stok.
Kasir dapat membuat order barang dan/atau jasa sablon dengan total yang dihitung sistem.
Nominal dan persentase DP saling menyesuaikan dengan batas 60–100%.
Stok disesuaikan sesuai barang yang dimasukkan ke keranjang dan tidak terpotong ganda.
Order dan detailnya tersimpan serta nota menampilkan rincian dan total yang sesuai.
Pembayaran sebagian memperbarui piutang dan status tetap Belum Lunas.
Pelunasan membuat sisa piutang nol dan status order menjadi Lunas.
Penukaran poin mengurangi poin yang digunakan dan mempertahankan sisa saldo.
Poin order diberikan setelah pesanan lunas sesuai pengaturan.
Pengeluaran dapat dicatat dengan keterangan dan bukti opsional.
Filter dan ekspor menampilkan data sesuai pilihan pengguna.
Empat belas skenario Black Box Testing yang dilaporkan dinyatakan sesuai; kriteria lain harus tetap diuji sebelum dinyatakan lulus.
End of PRD v2.0

## Repository, Website, dan Dokumen Pendukung

Website aplikasi: [https://sfinate.umadev.online](https://sfinate.umadev.online)

Repository ini memuat source project Laravel/PHP. File aplikasi berada di `app/`, tampilan Blade di `resources/views/`, route di `routes/`, dan skema serta data awal database di `database/migrations/` dan `database/seeders/`.

Dokumen pendukung:

- [CHANGELOG.md](CHANGELOG.md) — riwayat perubahan.
- [ACCEPTANCE-CRITERIA.md](ACCEPTANCE-CRITERIA.md) — kriteria penerimaan dan status pengujian.
- [AGENTS.md](AGENTS.md) — panduan untuk coding agent.
- [DESIGN-SYSTEM.md](DESIGN-SYSTEM.md) — spesifikasi sistem visual.
- [INTERACTION-SPEC.md](INTERACTION-SPEC.md) — spesifikasi perilaku interaksi.
- [UX-SPEC.md](UX-SPEC.md) — spesifikasi pengalaman pengguna.
- [COMPARISON.md](COMPARISON.md) — perbandingan artefak repo PRD-only dan PRD + UX Skill.

Repo PRD-only pembanding: [Dytlnr/sfnite-vibecode-prd-only](https://github.com/Dytlnr/sfnite-vibecode-prd-only).
