# Rencana implementasi v1

Dokumen ini mencatat rencana seri v1. Rencana yang berlaku sekarang ada di [IMPROVEMENT_ROADMAP.md](docs/IMPROVEMENT_ROADMAP.md).

Pembangunan dibagi menjadi tujuh fase. Setiap fase harus dapat dijalankan dan diuji sebelum fase berikutnya dimulai. Keadaan sekarang ada di [PROJECT_STATUS.md](PROJECT_STATUS.md).

| Fase | Isi | Keadaan |
|---|---|---|
| 1 | Audit OpenSID, arsitektur, basis data, autentikasi, peran, multi-desa, wizard | Selesai, diuji di Linux |
| 2 | Tata kelola, sinkronisasi OpenSID, portal publik, dasbor | Selesai, diuji terhadap skema asli OpenSID 2607.0.1 |
| 3 | Pertanian, ketahanan pangan, lumbung, BUMDes, kasir | Selesai, diuji di Linux |
| 4 | Posyandu, kesehatan, MBG, pendidikan, UMKM | Selesai, diuji di Linux |
| 5 | GIS, pembangunan, pengaduan, IoT | Selesai, diuji dengan simulator |
| 6 | AI, asisten, pemberitahuan, laporan | Selesai, diuji dengan data demo |
| 7 | Pemasang, cadangan, dokumentasi, rilis | Selesai di Linux, menunggu uji Windows |

## Langkah berikutnya

Pemasangan penuh perlu dicoba di Windows 10 atau 11 dengan XAMPP. Hasil pada `check-system.bat` dan sepuluh langkah wizard menjadi syarat rilis 1.0.0.

Setelah itu, sambungan OpenSID perlu dicoba pada salinan basis data desa dengan akun baca saja, disertai perbandingan jumlah penduduk dan keluarga antara kedua aplikasi.

Aturan pangan, penapisan pertumbuhan anak, dan susunan akun BUMDes perlu ditinjau oleh orang yang berwenang di bidangnya sebelum dipakai untuk keputusan. Uji coba terbatas di satu desa dengan data sungguhan menyusul setelah ketiganya selesai.
