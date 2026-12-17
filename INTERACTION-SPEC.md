INTERACTION SPECIFICATION


Project: Sistem Informasi Kasir dan Manajemen Sablon SFNite Industries
Version: 1.0
Status: Draft
References:
README.md — PRD v2.0
ACCEPTANCE-CRITERIA.md v1.0
Sistem yang telah berjalan pada proyek SFNite Industries
1. Interaction Overview
1.1 Objective
Dokumen ini mendefinisikan perilaku interaksi pengguna pada Sistem Informasi Kasir dan Manajemen Sablon SFNite Industries agar interaksi Admin dan Kasir konsisten, dapat diprediksi, dan mudah digunakan.
1.2 Interaction Principles
Immediate Feedback: tindakan penting memberikan respons yang jelas.
Predictability: komponen dengan fungsi serupa memiliki perilaku serupa.
Error Prevention: sistem memvalidasi data sebelum menyimpan perubahan.
User Control: pengguna dapat membatalkan tindakan yang belum disimpan.
State Consistency: perubahan data tercermin pada halaman terkait.
Persistence: data penting tersimpan pada sistem dan tetap tersedia setelah halaman dimuat ulang.
2. Global Interaction Behavior
2.1 Navigation
Saat pengguna memilih menu navigasi:
Action
Expected Behavior
Klik Dashboard
Membuka Dashboard sesuai hak akses pengguna
Klik Daftar Barang
Membuka daftar barang yang dapat dilihat pengguna
Klik Jenis Barang
Membuka pengelolaan variasi barang sesuai hak akses
Klik Barang Masuk
Membuka riwayat atau form barang masuk
Klik Transaksi Barang & Jasa
Membuka form transaksi Kasir
Klik Data Orderan
Membuka daftar order
Klik Piutang
Membuka daftar order yang belum lunas
Klik Catat Pengeluaran
Membuka form pencatatan pengeluaran
Klik Laporan
Membuka laporan sesuai hak akses
Klik Kembali
Kembali ke halaman sebelumnya atau halaman daftar yang sesuai konteks

Aturan:
Menu aktif memiliki indikator visual.
Menu yang tidak menjadi hak akses pengguna tidak dapat dibuka.
Navigasi tidak boleh menghasilkan halaman kosong.
Perubahan data yang berhasil harus tersedia saat pengguna membuka halaman terkait.
2.2 Loading and Submission
Pada operasi yang membutuhkan waktu, tombol dapat menampilkan status proses.
Hindari pengguna mengirim form berkali-kali selama proses penyimpanan.
Jangan menampilkan perubahan seolah berhasil sebelum server mengonfirmasikannya.
Jika proses gagal, tampilkan pesan yang dapat dipahami dan pertahankan isian yang masih valid.
2.3 Global Error Handling
Kesalahan harus disampaikan menggunakan bahasa yang jelas.
Contoh:
“Data barang gagal disimpan. Periksa kembali isian.”
“Stok tidak mencukupi untuk jumlah pesanan tersebut.”
“Nominal pembayaran tidak boleh melebihi sisa tagihan.”
“DP harus berada di antara 60% dan 100% dari total pesanan.”
“Bukti transaksi gagal diunggah. Periksa jenis berkas dan coba kembali.”
3. Login and Role Interaction
3.1 Login Flow
Pengguna membuka halaman login.
Pengguna mengisi email dan kata sandi.
Pengguna memilih tombol Login.
Sistem memvalidasi kredensial.
Jika valid, sistem membuat sesi dan mengarahkan pengguna sesuai perannya.
Jika tidak valid, sistem menampilkan pesan kesalahan dan tetap berada di halaman login.
3.2 Role Behavior
Admin dapat membuka fungsi pengelolaan data dan pengaturan sesuai hak akses.
Kasir dapat menggunakan fungsi operasional yang diberikan, seperti melihat barang, mencatat barang masuk, membuat order, mencatat pembayaran, dan mencatat pengeluaran.
Jika pengguna tidak memiliki hak akses ke suatu fungsi, sistem menolak akses dan tidak mengubah data.
4. Product and Stock Interaction
4.1 Product and Variant Management
Admin membuka halaman Jenis Barang atau Daftar Barang.
Sistem menampilkan daftar kategori dan variasi yang tersedia.
Admin dapat menambah, mengubah, atau menghapus item sesuai fungsi yang tersedia.
Setelah berhasil, sistem memperbarui daftar dan menampilkan notifikasi.
Jika data tidak valid atau penghapusan gagal, sistem menampilkan pesan kesalahan dan mempertahankan data.
4.2 Stock-In Interaction
Pengguna berwenang membuka form Barang Masuk.
Pengguna memilih barang dan jenis penerimaan.
Pengguna mengisi jumlah, tanggal, dan informasi lain yang diwajibkan.
Untuk penerimaan pembelian, pengguna mengisi harga modal yang sesuai.
Pengguna memilih Simpan.
Sistem memvalidasi data.
Jika valid, sistem menyimpan catatan dan menambah stok.
Jika jenis penerimaan adalah pembelian dengan harga modal, sistem juga mencatat pengeluaran pembelian.
Sistem menampilkan konfirmasi berhasil.
4.3 Stock-In Validation
Barang wajib dipilih.
Jumlah minimal satu.
Field wajib lainnya harus valid.
Jika validasi gagal, sistem menolak penyimpanan, menampilkan pesan pada field terkait, dan mempertahankan input yang sudah diisi.
5. Order Creation Interaction
5.1 Trigger
Kasir memilih menu Transaksi Barang & Jasa.
5.2 Interaction Flow
Sistem menampilkan form transaksi.
Kasir memilih barang yang tersedia.
Sistem menampilkan spesifikasi dan variasi yang dapat dipilih.
Kasir memilih ukuran dan memasukkan jumlah.
Kasir menambahkan jasa sablon jika diperlukan.
Sistem menghitung harga barang, biaya jasa, diskon, dan total pesanan.
Barang yang masuk ke keranjang mengurangi atau mereservasi stok sesuai jumlahnya.
Kasir mengisi nominal atau persentase DP.
Sistem menyesuaikan nominal dan persentase DP secara otomatis.
Kasir melengkapi data pelanggan dan menyimpan order.
Sistem memvalidasi transaksi dan menyimpan order beserta detailnya.
Sistem menampilkan konfirmasi berhasil dan memperbarui daftar order.
Jika penyimpanan gagal, sistem menampilkan pesan kesalahan dan mempertahankan data yang dapat digunakan kembali.
5.3 Order Form Interaction
Field/Control
Interaction
Barang
Mencari dan memilih barang dari katalog yang tersedia
Nama pelanggan
Mengisi atau memilih data pelanggan sesuai form
Tanggal selesai
Memilih tanggal penyelesaian order
Gramasi, bahan, tinta, warna
Memilih variasi yang tersedia
Ukuran dan jumlah
Mengisi jumlah untuk ukuran yang dipesan
Jasa sablon
Mengaktifkan dan mengisi rincian jasa bila diperlukan
Nominal DP
Input rupiah; persentase menyesuaikan
Persentase DP
Input persentase; nominal menyesuaikan
Diskon
Mengisi nilai diskon yang valid
Tambah Barang
Memasukkan item ke keranjang setelah validasi

5.4 DP Interaction and Validation
Nominal dan persentase DP saling menghitung berdasarkan total pesanan setelah diskon.
DP minimum 60% dan maksimum 100% dari total pesanan.
Sistem menolak DP di bawah 60% atau di atas 100%.
Pesan validasi menjelaskan batas DP yang harus dipenuhi.
Perhitungan yang tampil pada form harus sesuai dengan nilai yang divalidasi server.
5.5 Cart and Stock Behavior
Saat barang ditambahkan ke keranjang, sistem menyesuaikan stok berdasarkan jumlah yang dipesan.
Saat item atau jumlah diubah, sistem memperbarui penyesuaian stok.
Saat keranjang dibatalkan atau direset, reservasi stok harus dikembalikan.
Stok tidak boleh terpotong dua kali untuk item yang sama.
Jika stok tidak mencukupi, sistem menolak jumlah tersebut dan menampilkan pesan yang jelas.
5.6 Order Form States
State
Expected Behavior
Default
Form menampilkan nilai awal dan petunjuk pengisian
Focus
Field aktif menampilkan indikator fokus
Invalid
Pesan kesalahan tampil pada isian terkait
Submitting
Tombol Simpan menunjukkan proses dan mencegah submit berulang
Success
Order tersimpan, daftar diperbarui, dan notifikasi berhasil muncul
Error
Sistem menampilkan kesalahan dan mempertahankan input yang relevan

6. Order, Detail, and Invoice Interaction
Kasir atau Admin membuka order dari halaman Data Orderan.
Sistem menampilkan ringkasan pelanggan, status pembayaran, total, dan sisa tagihan.
Pengguna membuka detail untuk melihat item dan spesifikasi order.
Saat nota dibuka atau dicetak, isi nota mengikuti data order yang tersimpan.
Nota menampilkan jenis layanan, rincian item, spesifikasi yang tersedia, jumlah, total, DP, pembayaran, dan sisa tagihan.
Total pada nota harus sama dengan total pesanan pada sistem.
Jika nota gagal dibuat, order tetap tersimpan dan sistem menampilkan pesan kesalahan yang sesuai.
7. Payment and Receivables Interaction
7.1 Payment Flow
Pengguna membuka order yang belum lunas atau daftar Piutang.
Sistem menampilkan total pesanan dan sisa tagihan.
Pengguna memasukkan nominal pembayaran.
Pengguna memilih metode pembayaran dan mengisi keterangan bila diperlukan.
Sistem memvalidasi nominal terhadap sisa tagihan.
Jika valid, sistem menyimpan pembayaran dan menghitung ulang sisa piutang.
Jika sisa tagihan nol, status order menjadi Lunas.
Jika masih ada sisa tagihan, status tetap Belum Lunas.
Sistem menampilkan hasil pembayaran dan memperbarui data terkait.
7.2 Payment Validation
Nominal pembayaran harus valid dan lebih besar dari nol.
Nominal tidak boleh melebihi sisa tagihan.
Jika nominal tidak valid, sistem menolak pembayaran dan tidak mengubah data pembayaran.
Pesan kesalahan ditampilkan agar pengguna dapat memperbaiki nominal.
7.3 Receivables
Halaman Piutang menampilkan order yang masih memiliki sisa tagihan.
Informasi sisa piutang harus mengikuti total order dan seluruh pembayaran yang tercatat.
Order lunas tidak ditampilkan sebagai piutang aktif, tetapi tetap tersedia pada riwayat order.
Pengguna dapat membuka detail order dari daftar piutang.
7.4 WhatsApp Reminder
Pengguna memilih tindakan Kirim Pengingat pada order yang belum lunas.
Sistem menggunakan nomor WhatsApp pelanggan yang tersedia atau meminta nomor tujuan jika belum tersedia.
Pengguna dapat memeriksa pesan sebelum melanjutkan pengiriman.
Sistem tidak boleh menyatakan pengingat sudah terkirim jika pengguna belum melanjutkan pengiriman melalui WhatsApp.
8. Member and Points Interaction
8.1 Member Interaction
Pengguna membuka daftar member.
Pengguna dapat melihat saldo poin dan informasi member sesuai hak akses.
Admin dapat mengelola data member dan pengaturan poin sesuai izin.
Setelah perubahan berhasil, sistem memperbarui data dan menampilkan notifikasi.
8.2 Point Redemption
Kasir memilih atau menghubungkan member ke order.
Sistem menampilkan saldo poin yang tersedia.
Kasir memasukkan jumlah poin yang ingin ditukar.
Sistem menghitung potongan berdasarkan pengaturan konversi.
Sistem menampilkan sisa poin setelah penukaran.
Sistem menolak jumlah penukaran yang melebihi saldo atau batas yang berlaku.
Setelah order diproses, saldo dan riwayat poin diperbarui.
8.3 Point Accrual
Poin order diberikan setelah order berstatus lunas.
Jumlah poin mengikuti pengaturan poin yang aktif.
Pembayaran DP atau sebagian tidak dianggap sebagai pelunasan.
Sistem mencatat perolehan poin pada riwayat member.
Poin yang belum ditukar tetap tersedia pada saldo member.
9. Finance and Expense Interaction
9.1 Record Expense
Admin atau Kasir yang berwenang membuka menu Catat Pengeluaran.
Pengguna mengisi nominal dan tanggal.
Pengguna dapat mengisi keterangan atau catatan secara opsional.
Pengguna dapat melampirkan bukti berupa gambar atau PDF, atau mengambil foto melalui kamera jika didukung perangkat dan browser.
Pengguna memilih Simpan.
Sistem memvalidasi isian dan berkas.
Jika valid, sistem menyimpan pengeluaran dan memperbarui riwayat keuangan.
Jika gagal, sistem menampilkan pesan kesalahan serta mempertahankan isian yang relevan.
9.2 Camera and File Upload
Tombol Ambil Foto membuka akses kamera perangkat apabila browser mendukung dan izin diberikan.
Tombol Unggah Berkas membuka pemilih berkas.
Jika kamera tidak tersedia atau izin ditolak, pengguna dapat mengunggah gambar dari berkas.
Sistem menolak jenis atau ukuran berkas yang tidak memenuhi validasi.
Bukti yang tersimpan hanya dapat dibuka oleh pengguna yang berwenang.
9.3 Finance Filter and Export
Pengguna memilih filter jenis transaksi, seperti pemasukan atau pengeluaran.
Sistem memperbarui daftar sesuai filter yang dipilih.
Ekspor Excel mengikuti filter aktif.
Jika filter pengeluaran dipilih, hasil ekspor tidak mencampurkan transaksi pemasukan.
Pengeluaran pembelian dari Barang Masuk tidak dibuat ulang sebagai catatan manual untuk transaksi yang sama.
10. Report Interaction
Pengguna yang memiliki akses membuka halaman laporan.
Pengguna dapat mengisi filter yang tersedia, seperti periode, pelanggan, jenis order, status pembayaran, atau metode pembayaran.
Saat filter diterapkan, ringkasan dan daftar laporan menampilkan hasil yang sesuai.
Pengguna dapat mengekspor laporan ke format yang tersedia.
Ekspor harus mengikuti filter aktif.
Jika filter menghasilkan data kosong, sistem menampilkan informasi bahwa tidak ada data yang sesuai.
11. Feedback and Empty States
11.1 Feedback
Setiap tindakan penting harus menghasilkan respons yang sesuai:
Simpan berhasil: tampilkan konfirmasi dan data terbaru.
Validasi gagal: tampilkan pesan dekat field yang perlu diperbaiki.
Hapus berhasil: tampilkan konfirmasi dan hilangkan data dari daftar yang relevan.
Operasi gagal: tampilkan pesan yang mudah dipahami dan jangan mengubah data seolah berhasil.
Proses lama: tampilkan indikator proses agar pengguna tidak mengirim ulang.
11.2 Empty States
Page
Condition
Message/Action
Daftar Barang
Belum ada barang
Tampilkan informasi data kosong dan tindakan sesuai hak akses
Data Orderan
Belum ada order
Tampilkan informasi belum ada order
Piutang
Tidak ada piutang
Tampilkan bahwa semua tagihan telah lunas atau belum ada piutang
Keuangan
Belum ada catatan
Tampilkan informasi belum ada transaksi keuangan
Laporan
Filter tidak menghasilkan data
Tampilkan pesan dan sediakan tindakan untuk mengubah atau mereset filter
Member
Belum ada member
Tampilkan informasi data kosong dan tindakan sesuai hak akses

12. Responsive Interaction
Desktop
Sidebar navigasi tersedia.
Form dan kartu ditampilkan dalam beberapa kolom bila ruang mencukupi.
Modal tampil terpusat dan tetap dapat digunakan.
Tablet
Grid form dan kartu menyesuaikan lebar layar.
Tabel dapat digulir bila seluruh kolom tidak muat.
Modal menyesuaikan ukuran layar.
Mobile
Form menggunakan susunan satu kolom.
Tombol aksi utama mudah ditemukan dan digunakan.
Tabel dapat digulir tanpa merusak layout halaman.
Modal dapat digulir dan tidak menutupi tombol penting.
Form nominal, pembayaran, dan pengeluaran tetap dapat digunakan.
13. Data Consistency
Perubahan pada satu proses harus tercermin pada halaman terkait:
Stok barang dan riwayat barang masuk.
Order, detail order, dan nota.
Total pembayaran dan sisa piutang.
Status order dan daftar Piutang.
Saldo poin serta riwayat poin.
Pemasukan dan pengeluaran pada Keuangan.
Ringkasan dan hasil ekspor laporan.
Sistem tidak boleh menampilkan status, jumlah stok, poin, atau sisa tagihan yang berbeda untuk data transaksi yang sama.
14. Interaction Completion Rules
Sebuah interaksi dinyatakan selesai apabila:
Aksi pengguna telah diproses.
Data tersimpan atau diperbarui jika diperlukan.
Tampilan menunjukkan kondisi terbaru.
Pengguna menerima umpan balik yang jelas.
Sistem mencegah submit atau pencatatan ganda.
Kesalahan dapat dipahami dan diperbaiki pengguna.
Perubahan stok, pembayaran, poin, dan laporan tetap konsisten.
End of INTERACTION-SPEC v1.0
