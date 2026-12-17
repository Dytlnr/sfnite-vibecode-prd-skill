DESIGN SYSTEM

Project: Sistem Informasi Kasir dan Manajemen Sablon SFNite Industries
Version: 1.0
Status: Draft
Reference: PRD v2.0 pada README.md, ACCEPTANCE-CRITERIA.md
1. Design Direction
1.1 Design Concept
Modern Business Dashboard
Karakteristik desain:
Tampilan bersih dan profesional untuk kegiatan Admin dan Kasir.
Informasi transaksi, stok, pembayaran, dan piutang mudah ditemukan.
Hierarki informasi jelas melalui judul, kartu ringkasan, tabel, dan label status.
Warna utama ungu/indigo, dengan hijau untuk aksi berhasil atau pembayaran.
Latar belakang abu-abu muda dan permukaan kartu berwarna putih.
Layout menyesuaikan ukuran layar desktop maupun perangkat yang lebih kecil.
1.2 Design Principles
Clarity: informasi stok, total transaksi, DP, dan sisa piutang harus mudah dibaca.
Consistency: gunakan pola warna, tombol, kartu, form, tabel, modal, dan notifikasi yang sama ant halaman.
Simplicity: hindari dekorasi atau ikon besar yang tidak mendukung fungsi.
Feedback: tindakan berhasil atau gagal harus menghasilkan pesan yang jelas.
Accessibility: gunakan label field, kontras memadai, dan indikator fokus.
Scalability: gunakan kembali komponen yang tersedia sebelum membuat pola baru.
2. Color System
Warna berikut mengikuti palet Tailwind yang telah digunakan pada tampilan aplikasi. Jika nilai warna diimplementasikan sebagai token, gunakan token tersebut secara konsisten.
2.1 Primary and Accent Colors
Token
Hex
Usage
Primary
#4F46E5
Tombol utama, link, pilihan aktif, dan elemen navigasi aktif
Primary Hover
#4338CA
Hover atau penekanan tombol utama
Primary Light
#EEF2FF
Latar pilihan aktif, badge, atau highlight
Accent Purple
#9333EA
Aksen visual dan gradien pada halaman tertentu
Accent Green
#059669
Aksi simpan, pembayaran, atau transaksi berhasil

2.2 Neutral Colors
Token
Hex
Usage
Background
#F3F4F6
Latar utama halaman
Surface
#FFFFFF
Kartu, modal, tabel, dan panel
Surface Secondary
#F9FAFB
Latar sekunder atau kepala tabel
Border
#E5E7EB
Garis batas dan pembagi
Text Primary
#111827
Judul dan teks utama
Text Secondary
#6B7280
Deskripsi dan informasi pendukung
Text Muted
#9CA3AF
Placeholder dan informasi sekunder

2.3 Semantic Colors
Token
Hex
Usage
Success
#059669
Status berhasil, tersedia, atau lunas
Success Light
#ECFDF5
Latar notifikasi dan badge berhasil
Warning
#D97706
Peringatan stok menipis atau perhatian pengguna
Warning Light
#FFFBEB
Latar peringatan
Danger
#E11D48
Kesalahan, tindakan hapus, atau kondisi berbahaya
Danger Light
#FFF1F2
Latar pesan kesalahan
Info
#0284C7
Informasi dan keterangan umum
Info Light
#F0F9FF
Latar informasi

2.4 Status Colors
Status
Color
Background
Lunas / Berhasil
#059669
#ECFDF5
Belum Lunas / Piutang
#D97706
#FFFBEB
Stok menipis
#D97706
#FFFBEB
Stok habis / Error
#E11D48
#FFF1F2
Informasi
#0284C7
#F0F9FF

Warna tidak boleh menjadi satu-satunya penanda status. Sertakan teks status yang dapat dibaca, seperti “Lunas”, “Belum Lunas”, atau “Stok Menipis”.
3. Typography System
3.1 Font Family
Gunakan font sans-serif bawaan aplikasi dan Tailwind:
Primary Font: ui-sans-serif
Fallback: system-ui, sans-serif
Jangan menambahkan font eksternal tanpa kebutuhan dan persetujuan.
3.2 Typography Scale
Token
Ukuran
Weight
Usage
Display
30–36px
700
Judul utama pada banner halaman
H1
24–30px
700
Judul halaman
H2
20–24px
600–700
Judul bagian
H3
16–18px
600
Judul kartu atau panel
Body Large
16px
400
Isi utama
Body
14px
400
Teks form dan tabel
Body Small
12–13px
400
Petunjuk dan metadata
Caption
11–12px
400
Label tabel dan keterangan singkat

Line height:
Heading: 1.2–1.4
Body: 1.5
Caption: 1.4
4. Spacing System
Gunakan kelipatan 4px dan utamakan skala spacing yang tersedia pada Tailwind.
Token
Value
Usage
space-1
4px
Jarak ikon dengan teks
space-2
8px
Jarak antar elemen ringkas
space-3
12px
Jarak field dan label
space-4
16px
Padding standar komponen
space-5
20px
Jarak dalam kartu
space-6
24px
Jarak antar kartu atau bagian
space-8
32px
Padding halaman
space-10
40px
Jarak antar bagian besar

5. Layout System
5.1 Main Layout
Desktop:
Sidebar navigasi berada di sisi kiri dengan lebar sekitar 288px.
Header aplikasi berada di bagian atas area konten.
Area utama menggunakan sisa lebar layar.
Konten menggunakan grid yang dapat menyesuaikan jumlah kolom.
Kartu ringkasan, tabel, dan form memiliki jarak yang konsisten.
Tablet:
Sidebar dapat menyesuaikan atau disembunyikan sesuai pola layout aplikasi.
Grid kartu berubah menjadi lebih sedikit kolom.
Form tetap terbaca dan dapat digunakan.
Mobile:
Konten berubah menjadi satu kolom.
Tabel dapat digulir secara horizontal bila diperlukan.
Tombol aksi utama tetap mudah dijangkau.
Sidebar dan navigasi tidak boleh menutupi konten utama.
5.2 Responsive Breakpoints
Breakpoint
Width
Layout
Mobile
< 640px
Satu kolom, konten ditumpuk
Tablet
640–1023px
Layout adaptif, grid dikurangi
Desktop
≥ 1024px
Sidebar dan konten utama
Wide Desktop
≥ 1440px
Area konten lebar dengan grid penuh

6. Component Design Specifications
6.1 Buttons
Jenis tombol:
Primary Button: aksi utama, seperti Simpan atau Proses Pembayaran.
Secondary Button: aksi alternatif.
Outline Button: aksi sekunder dengan batas garis.
Ghost Button: aksi ringan, seperti navigasi kembali.
Danger Button: hapus atau tindakan berisiko.
Icon Button: aksi ikon seperti Edit atau Tutup; harus memiliki label aksesibel.
Spesifikasi:
Tinggi standar sekitar 40px.
Padding horizontal sekitar 16px.
Border radius sekitar 8–12px.
Ukuran ikon standar 16–20px.
Ukuran ikon tidak boleh mendominasi tombol.
Berikan state hover, focus, disabled, dan loading jika proses memerlukan waktu.
6.2 Input Fields
Jenis input:
Text Input
Textarea
Date Input
Select
Search Input
Number atau Currency Input
File Upload
Spesifikasi:
Tinggi standar sekitar 40–48px.
Label selalu terlihat dan menjelaskan field.
Batas input dan state focus harus mudah dikenali.
Pesan error ditampilkan dekat field terkait.
Nominal rupiah menggunakan pemisah ribuan pada field yang mendukung pemformatan.
Input nominal yang diformat tetap harus menyimpan nilai angka yang benar.
6.3 Cards
Spesifikasi:
Background putih.
Border abu-abu muda.
Border radius sekitar 12–16px.
Shadow tipis.
Padding sekitar 16–24px.
Jarak antar kartu sekitar 16–24px.
Jenis kartu:
Summary Card
Form Card
Table Card
Order Summary Card
Finance Summary Card
6.4 Status Badge
Spesifikasi:
Bentuk kapsul atau rounded.
Padding sekitar 4–8px secara vertikal dan 8–12px secara horizontal.
Font size sekitar 12–13px.
Teks status harus terlihat jelas.
Gunakan warna status yang konsisten dengan tabel Color System.
6.5 Navigation
Desktop:
Sidebar menampilkan ikon dan label menu.
Menu aktif menggunakan latar indigo muda dan teks indigo.
Menu hanya ditampilkan sesuai hak akses pengguna.
Mobile dan tablet:
Navigasi menyesuaikan lebar layar.
Label menu tetap mudah dipahami.
Navigasi tidak menutupi form atau tombol utama.
6.6 Modal
Penggunaan:
Konfirmasi hapus.
Form pembayaran.
Detail tindakan penting.
Spesifikasi:
Background putih dengan overlay gelap transparan.
Border radius sekitar 12–16px.
Lebar menyesuaikan isi dan layar.
Tombol tutup tidak boleh bertabrakan dengan judul.
Modal dengan isi panjang harus dapat digulir.
6.7 Notification and Feedback
Jenis:
Success
Error
Warning
Information
Aturan:
Pertahankan posisi notifikasi yang sudah digunakan pada aplikasi.
Perbaiki tampilan notifikasi tanpa memindahkan posisi kemunculannya kecuali diminta.
Gunakan ikon, warna, judul singkat, dan pesan yang jelas.
Notifikasi penting tidak boleh hilang sebelum pengguna sempat membacanya.
Pesan error harus menjelaskan tindakan yang perlu diperbaiki.
6.8 Hero Banner
Digunakan sebagai pengantar halaman utama modul, bukan untuk setiap bagian kecil.
Judul dan deskripsi harus memiliki kontras yang cukup.
Tombol pada banner berukuran wajar dan tidak mengalahkan isi halaman.
Gradien dapat memakai warna modul yang sudah ada, seperti ungu untuk inventori dan hijau/teal untuk laporan.
Elemen dekoratif dibatasi agar teks tetap menjadi fokus.
7. Product-Specific Components
7.1 Order Form
Susun pilihan barang, pelanggan, tanggal selesai, bahan, tinta, ukuran, warna, DP, diskon, dan total secara berurutan.
Berikan label serta petunjuk singkat untuk pilihan yang berpotensi membingungkan.
Tampilkan jumlah barang yang dipilih dan total secara jelas.
Nominal DP dan persentase DP harus tampak saling terhubung.
Tampilkan batas DP 60–100% sesuai SOP.
7.2 Payment and Receivables
Tampilkan ringkasan total, diskon, DP, sisa tagihan, dan nominal yang akan dibayar.
Gunakan label status yang jelas untuk Belum Lunas dan Lunas.
Field jumlah bayar mudah diedit dan menggunakan format rupiah yang mudah dibaca.
Tampilkan pesan jika nominal pembayaran tidak valid atau melebihi sisa tagihan.
7.3 Finance and Expense
Bedakan tampilan pemasukan dan pengeluaran melalui label serta warna status.
Form pengeluaran menampilkan keterangan opsional dan kontrol unggah bukti.
Tombol mengambil foto dan memilih berkas harus dibedakan dengan jelas.
Filter jenis transaksi dan tombol ekspor harus mudah ditemukan.
7.4 Data Tables
Gunakan kepala tabel yang mudah dibedakan dari isi data.
Jaga jarak dan alignment kolom agar angka serta nominal mudah dibandingkan.
Aksi Edit dan Hapus menggunakan ikon berukuran konsisten dan label aksesibel.
Pada layar kecil, tabel dapat digulir tanpa membuat halaman rusak.
8. Iconography
Gunakan ikon SVG atau keluarga ikon yang sudah tersedia pada aplikasi.
Jangan mencampur banyak gaya ikon.
Ukuran kecil: 16px.
Ukuran standar: 20px.
Ukuran besar: 24px.
Gunakan ikon yang mudah dikenali.
Tombol yang hanya menampilkan ikon harus memiliki aria-label atau keterangan aksesibel.
Hindari emoji sebagai pengganti ikon aksi utama.
9. Design Tokens
Gunakan nilai berikut sebagai acuan token yang dapat dipetakan ke kelas Tailwind yang sudah tersedia.
{
  "color": {
    "primary": "#4F46E5",
    "primaryHover": "#4338CA",
    "primaryLight": "#EEF2FF",
    "accentPurple": "#9333EA",
    "success": "#059669",
    "successLight": "#ECFDF5",
    "warning": "#D97706",
    "warningLight": "#FFFBEB",
    "danger": "#E11D48",
    "dangerLight": "#FFF1F2",
    "info": "#0284C7",
    "background": "#F3F4F6",
    "surface": "#FFFFFF",
    "border": "#E5E7EB",
    "textPrimary": "#111827",
    "textSecondary": "#6B7280",
    "textMuted": "#9CA3AF"
  },
  "radius": {
    "sm": "6px",
    "md": "8px",
    "lg": "12px",
    "xl": "16px",
    "full": "999px"
  },
  "spacing": {
    "xs": "4px",
    "sm": "8px",
    "md": "16px",
    "lg": "24px",
    "xl": "32px"
  },
  "icon": {
    "small": "16px",
    "standard": "20px",
    "large": "24px"
  }
}
Gunakan token yang sudah ada sebelum memperkenalkan nilai visual baru.
10. Accessibility Guidelines
Pastikan kontras teks dan latar memadai.
Jangan menyampaikan status hanya dengan warna.
Setiap input memiliki label yang terlihat.
Tombol ikon memiliki label aksesibel.
Fokus keyboard harus terlihat.
Pesan error harus dapat dikenali dan dikaitkan dengan field terkait.
Pastikan informasi tetap terbaca pada layar kecil.
Gunakan teks yang jelas dan hindari label yang hanya dipahami oleh pengembang.
11. Design Consistency Rules
Gunakan kembali komponen sebelum membuat komponen baru.
Pertahankan warna, tipografi, spacing, radius, dan ukuran ikon secara konsisten.
Jangan menggunakan ikon berukuran besar tanpa kebutuhan.
Jangan memindahkan posisi notifikasi jika permintaan hanya mengubah tampilannya.
Jangan menambahkan gradien atau dekorasi pada setiap panel.
Gunakan warna khusus untuk status dan aksi sesuai maknanya.
Komponen baru harus mengikuti pola visual aplikasi.
Periksa hasil tampilan aktual setelah perubahan.
End of DESIGN-SYSTEM v1.0
