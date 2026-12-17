# Design System — SFNite Industries

Dokumen ini mencatat fondasi visual yang tampak pada antarmuka aplikasi saat ini. Dokumen ini menjelaskan implementasi yang ada, bukan hasil audit aksesibilitas formal.

## 1. Prinsip Visual

- Gunakan pola dan komponen Tailwind CSS yang sudah dipakai pada halaman lain.
- Utamakan label yang jelas, hierarki informasi, dan feedback yang langsung terlihat.
- Warna membantu membedakan konteks; teks status tetap ditampilkan agar makna tidak bergantung pada warna saja.
- Dukung tema terang dan gelap melalui kelas `dark:`.

## 2. Fondasi

| Elemen | Pola yang digunakan |
| --- | --- |
| Tipografi | Figtree sebagai font sans utama, dengan fallback sans-serif Tailwind. |
| Warna merek | Indigo dan violet untuk navigasi, tombol utama, tautan aktif, dan aksen. |
| Warna netral | Slate/gray untuk teks, latar, garis, dan permukaan kartu. |
| Status berhasil | Emerald/green dengan label seperti “Tersedia”, “Sesuai”, atau pesan berhasil. |
| Status perhatian | Amber untuk stok menipis dan petunjuk yang perlu diperhatikan. |
| Status gagal/bahaya | Rose/red untuk pesan error dan stok habis. |
| Latar halaman | Gray terang pada tema terang dan gray-900 pada tema gelap. |
| Bentuk | Kartu menggunakan sudut `rounded-xl` atau `rounded-2xl`; tombol dan input umumnya `rounded-lg` atau `rounded-xl`. |
| Spasi | Skala spacing standar Tailwind, dengan padding kartu yang konsisten dan jarak antarbagian yang lapang. |

Palet diterapkan melalui nama warna Tailwind, bukan token warna khusus buatan proyek. Gunakan kelas yang sudah ada sebelum menambahkan warna baru.

## 3. Komponen dan Pola

### Navigasi

- Sidebar mengelompokkan halaman berdasarkan tugas, seperti Data Barang, Kasir, Laporan, Member, Keuangan, dan Pengaturan.
- Item aktif memakai aksen indigo/violet dan perubahan latar.
- Navbar menampilkan sapaan, tema, dan akun pengguna.
- Sidebar menyediakan perilaku responsif untuk layar lebih kecil.

### Halaman dan Kartu

- Halaman fitur memakai judul dan deskripsi singkat sebelum formulir atau tabel.
- Kartu putih pada tema terang dan gray-800 pada tema gelap membungkus kelompok informasi atau input.
- Halaman inventori dan formulir memakai banner gradasi gelap indigo-violet sebagai pembuka.

### Formulir

- Label diletakkan di atas kontrol.
- Kolom wajib diberi tanda bintang.
- Petunjuk singkat ditempatkan dekat kontrol yang dijelaskan.
- Kesalahan validasi ditampilkan dekat kolom terkait.
- Fokus input memakai ring indigo atau emerald sesuai konteks fitur.

### Tombol dan Feedback

- Aksi utama memakai tombol berwarna solid; aksi kembali/batal memakai tombol netral atau outline.
- Pesan berhasil memakai emerald, pesan error memakai rose, dan peringatan memakai amber.
- Notifikasi status memakai elemen semantik `status` atau `alert` pada layout aplikasi.

### Status Stok dan Order

- Status inventori ditampilkan dengan label teks “Tersedia”, “Menipis”, atau “Habis”.
- Stok gulungan dianggap menipis saat tersisa satu gulung; satuan lain memakai ambang lima atau kurang.
- Status pembayaran order ditampilkan sebagai belum lunas, piutang/DP, atau lunas sesuai data order.

## 4. Responsif dan Tema

- Layout menggunakan breakpoint Tailwind seperti `sm`, `md`, dan `xl` untuk mengatur kolom, navigasi, dan ukuran konten.
- Komponen penting harus tetap terbaca dan dapat digunakan pada layar sempit.
- Tema gelap diterapkan melalui kelas `dark:` dan dikendalikan dari navigasi aplikasi.

## 5. Aturan Perubahan

- Pertahankan token Tailwind dan pola komponen yang sudah digunakan.
- Pastikan warna status selalu disertai teks atau ikon yang bermakna.
- Periksa tampilan terang, gelap, desktop, dan layar kecil setelah perubahan visual.
- Jangan menambahkan klaim kepatuhan WCAG tanpa audit yang sesuai.
