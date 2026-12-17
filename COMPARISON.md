# Perbandingan Repo PRD-only dan PRD + UX Skill

## 1. Tujuan Perbandingan

Dokumen ini membandingkan artefak yang disediakan oleh dua repo SFNite Industries. Perbandingan bersifat deskriptif berdasarkan isi repo; ini bukan hasil eksperimen usability dan tidak membuktikan bahwa salah satu pendekatan menghasilkan UX yang lebih baik.

## 2. Repo yang Dibandingkan

| Repo | Link |
| --- | --- |
| PRD-only | [Dytlnr/sfnite-vibecode-prd-only](https://github.com/Dytlnr/sfnite-vibecode-prd-only) |
| PRD + UX Skill | [Dytlnr/sfnite-vibecode-prd-skill](https://github.com/Dytlnr/sfnite-vibecode-prd-skill) |
| Website aplikasi | [sfinate.umadev.online](https://sfinate.umadev.online) |

Kedua repo ditujukan pada aplikasi SFNite Industries yang sama. Perbedaan utamanya adalah kelengkapan panduan dan spesifikasi UX dalam repo PRD + UX Skill.

## 3. Perbandingan Artefak

| Aspek | PRD-only | PRD + UX Skill |
| --- | --- | --- |
| Kebutuhan produk | PRD tersedia pada README. | PRD tersedia pada README. |
| Perubahan produk | `CHANGELOG.md`. | `CHANGELOG.md`. |
| Kriteria penerimaan | `ACCEPTANCE-CRITERIA.md`. | `ACCEPTANCE-CRITERIA.md`. |
| Instruksi implementasi untuk coding agent | Tidak menyertakan panduan UX Skill khusus di `AGENTS.md`. | `AGENTS.md` memuat konteks proyek, aturan bisnis, keamanan, dan alur kerja agent. |
| Fondasi visual | Tidak memiliki dokumen desain visual terpisah. | `DESIGN-SYSTEM.md` merangkum palet, tipografi, komponen, status, tema, dan responsivitas yang digunakan. |
| Perilaku kontrol dan feedback | Interaksi dijelaskan melalui PRD dan source aplikasi. | `INTERACTION-SPEC.md` merangkum perilaku form, validasi, keranjang, pembayaran, dan navigasi. |
| Alur dan kebutuhan pengalaman pengguna | Kebutuhan pengguna dijelaskan di PRD. | `UX-SPEC.md` menambahkan persona, alur tugas, prinsip, dan batas bukti evaluasi. |
| Source aplikasi dan database | Source PHP/Laravel, migrasi, dan seeder tersedia. | Source PHP/Laravel, migrasi, dan seeder tersedia. |
| Link aplikasi | Website tersedia pada README. | Website tersedia pada README. |
| Perbandingan dokumentasi | Tidak ada dokumen perbandingan khusus. | Dokumen ini menjelaskan perbedaan artefak kedua repo. |

## 4. Ringkasan

Repo PRD-only menyediakan kebutuhan produk, kriteria penerimaan, changelog, source aplikasi, struktur database, dan link website. Repo PRD + UX Skill memuat artefak tersebut serta menambahkan panduan kerja agent dan dokumen terpisah untuk sistem visual, interaksi, dan alur pengalaman pengguna.

Perbedaan ini menunjukkan keluasan dokumentasi dan panduan implementasi. Untuk menyimpulkan dampak pada kecepatan pengembangan, jumlah revisi, tingkat keberhasilan tugas, atau kepuasan pengguna, perlu dilakukan evaluasi dengan metode dan skenario yang sama pada kedua pendekatan.
