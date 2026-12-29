# Smart Village AI

**Integrated Smart Village Artificial Intelligence Platform.** Integrasi Data, Pelayanan Cerdas, Desa Berdaya.

Smart Village AI adalah aplikasi multidesa berbasis Laravel, Bootstrap 5, dan MySQL 8 yang memakai [OpenSID](https://github.com/OpenSID/OpenSID) sebagai inti administrasi desa. Aplikasi menambahkan pertanian, ketahanan pangan, lumbung, BUMDes dan kasir, Posyandu, MBG, pendidikan, UMKM, peta, pembangunan, pengaduan, IoT, dan analitik AI. Semuanya berjalan di komputer sendiri tanpa layanan cloud berbayar.

![Dasbor operator desa](screenshots/operator_desa/01-dasbor.png)

## Memasang

Di Windows, pasang XAMPP dengan PHP 8.3 ke atas, MySQL 8, dan Composer. Salin repositori ini ke `C:\xampp\htdocs\smart-village`, jalankan `install.bat`, lalu `start.bat`. Penjelasan setiap langkah ada di [panduan pemasangan](docs/INSTALASI_XAMPP.md). Untuk server Linux, lihat [panduan server](docs/DEPLOYMENT_VPS.md).

MariaDB bawaan XAMPP tidak dapat dipakai untuk aplikasi ini. OpenSID 2607.0.1 juga memerlukan versi PHP yang berbeda. Kedua hal itu dijelaskan pada [panduan OpenSID](docs/KONFIGURASI_OPENSID.md).

## Dokumentasi

| Dokumen | Isi |
|---|---|
| [Buku panduan](docs/panduan/PANDUAN_PENGGUNA.md) | Cara memakai setiap menu untuk 24 peran, tersedia juga dalam DOCX dan PDF |
| [Arsitektur](ARCHITECTURE.md) | Susunan kode, modul, batas desa, dan alasan rancangannya |
| [Skema basis data](DATABASE_SCHEMA.md) dan [ERD](docs/ERD.md) | Semua tabel, relasi, dan indeks |
| [REST API](docs/API.md) | Alamat, contoh, dan kode jawaban |
| [Hasil pengujian](TEST_RESULTS.md) dan [masalah yang diketahui](KNOWN_ISSUES.md) | Apa yang sudah dan belum dibuktikan |
| [Pemecahan masalah](docs/TROUBLESHOOTING.md) | Galat yang umum dan penanganannya |

## Status

Aplikasi sudah lolos pengujian otomatis di Linux. Pemasangan penuh di Windows sungguhan dan sambungan ke OpenSID yang sedang dipakai desa belum diuji. Rinciannya ada di [PROJECT_STATUS.md](PROJECT_STATUS.md).

Data demo seluruhnya rekaan. Nama, nomor, dan angka di dalamnya tidak menggambarkan orang atau desa sungguhan. Hasil AI adalah bahan pertimbangan dan tidak menggantikan keputusan petugas maupun diagnosis tenaga kesehatan.

## Lisensi

GPL-3.0, lihat [LICENSE](LICENSE). Pustaka pihak ketiga tercantum di [docs/PUSTAKA.md](docs/PUSTAKA.md). Kode ini dibuat dengan bantuan AI, yaitu Claude dari Anthropic.
