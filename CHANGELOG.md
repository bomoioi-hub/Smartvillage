# Catatan Perubahan

Format mengikuti [Keep a Changelog](https://keepachangelog.com/id/1.1.0/) dan nomor versi mengikuti [Semantic Versioning](https://semver.org/lang/id/).

## [1.2.2] - 2026-12-31

### Changed

- Portal Berita Desa menjadi halaman utama pembaca bila ada lebih dari satu desa aktif. Daftar desa pindah ke `/desa`.
- Tampilan dasbor, portal, dan halaman masuk: satu warna aksen, satu grafik utama per bagian, serta diagram donat diganti daftar batang.
- README, tangkapan layar, dan buku panduan mengikuti tampilan terbaru.

### Fixed

- Teks tombol dan sel tabel tidak lagi terpotong di tengah kata.
- Alur rilis GitHub melampirkan ZIP pemasangan pada Release yang dibuat lewat situs GitHub. Pada v1.2.0 dan v1.2.1 langkah ini gagal sehingga kedua Release itu tidak memuat ZIP.
- Nomor versi di dalam aplikasi kembali sesuai dengan tag. Rilis v1.2.1 masih menampilkan versi 1.2.0.

## [1.2.1] - 2026-12-30

### Added

- Portal Berita Desa yang menggabungkan berita semua desa, dengan kategori, berita utama, pencarian, dan RSS.

## [1.2.0] - 2026-12-30

### Added

- Identitas Universitas Sumatera Utara sebagai institusi penggagas, halaman tentang, dan pengelolaan profil inisiator.
- Master wilayah nasional berversi, registrasi desa, dan delapan peran baru.
- Data penduduk, keluarga, dokumen, riwayat, impor, serta retensi berkas.
- Community Data Quality dengan enam dimensi mutu, dugaan duplikat, dan manajemen kasus.
- SDGs Desa instrumen 2020 dan kerangka 2025, IDM historis, Indeks Desa 2024, dan pemeringkatan.
- AI Village Advisor berbasis aturan dan simulasi pembangunan.
- API Integration Hub dengan konektor BMKG dan BPS serta impor data resmi.
- Rekonsiliasi data perorangan OpenSID yang memerlukan izin dan dasar otorisasi.
- Dasbor kinerja, peta status desa, dan 13 laporan gabungan.

### Improved

- Laporan memuat kode Kemendagri, sumber, metodologi, dan status verifikasi.
- Pilihan kecamatan pada formulir pengguna dibatasi pada wilayah yang memiliki desa terdaftar.
- Data demo dan berkas SQL mencakup seluruh modul baru.
- Rilis GitHub memakai judul dan catatan rilis khusus.

### Fixed

- Skrip penyiapan uji OpenSID sekarang berjalan di MySQL 8.
- Pilihan panjang tidak lagi melebar keluar layar ponsel.

### Security

- NIK dan nomor KK dienkripsi, disamarkan, dan pembukaannya diaudit.
- Konektor API dibatasi pada HTTPS dan alamat publik, dan kuncinya disimpan terenkripsi.
- Verifikasi dan persetujuan koreksi memerlukan dua orang berbeda.

## [1.0.0] - 2026-12-29

### Added

- Platform multidesa dengan 24 peran, dua basis data MySQL 8, dan integrasi OpenSID baca saja.
- Modul tata kelola, pertanian, ketahanan pangan, lumbung, BUMDes, kasir, kesehatan, Posyandu, MBG, pendidikan, UMKM, peta, pembangunan, pengaduan, IoT, dan AI.
- Portal publik, REST API, laporan PDF, Excel, dan CSV, notifikasi, serta cadangan terenkripsi.
- Wizard sepuluh langkah, tujuh berkas pengelola Windows, simulator IoT, dan data demo rekaan.
