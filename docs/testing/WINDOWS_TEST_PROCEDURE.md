# Prosedur uji pemasangan di Windows

**Keadaan: belum dijalankan.** Lingkungan pengembangan hanya memiliki Linux. Prosedur ini disusun agar orang lain dapat menguji dengan hasil yang sebanding. Jangan memakai komputer yang berisi data pelayanan.

Siapkan Windows 10 atau 11 64-bit, XAMPP dengan PHP 8.3 atau 8.4, MySQL 8.4 LTS pada porta 3307, dan ZIP rilis. Catat versi setiap bagian sebelum mulai.

| No. | Langkah | Hasil yang diharapkan | Hasil | Catatan |
|---|---|---|---|---|
| W-01 | Jalankan `php -v` dan `php -m` dari folder XAMPP | PHP 8.3 ke atas serta pdo_mysql, mbstring, zip, gd, dan intl aktif | | |
| W-02 | Ekstrak ZIP dan jalankan `install.bat` | `.env` terbentuk dan wizard terbuka | | |
| W-03 | Arahkan wizard ke MariaDB porta 3306 | Ditolak dengan pesan bahwa MySQL 8 diperlukan | | |
| W-04 | Ganti ke porta 3307 dan selesaikan sepuluh langkah dengan data demo | Halaman masuk tampil dan `/install` menjawab 404 | | |
| W-05 | Buka `http://localhost/smart-village/.env` | Ditolak | | |
| W-06 | Masuk sebagai superadmin dan buka 20 menu | Tidak ada galat | | |
| W-07 | Jalankan `start.bat`, lalu tunggu lima menit | Penjadwal serta layanan AI hidup dan terlihat pada `check-system.bat` | | |
| W-08 | Terbitkan satu surat, unduh PDF dan DOCX | Keduanya terbuka di Word dan pembaca PDF | | |
| W-09 | Jalankan `backup.bat`, lalu tekan Uji pulih | Cadangan berhasil dan jumlah baris cocok | | |
| W-10 | Hapus satu berita, lalu jalankan `restore.bat` | Berita kembali | | |
| W-11 | Pasang v1.2.2 dengan data demo, kemudian jalankan `update.bat` ke versi ini | Data lama tetap ada dan versi baru tampil | | |
| W-12 | Mulai ulang Windows, lalu jalankan `start.bat` | Aplikasi kembali berjalan | | |
| W-13 | Jalankan OpenSID pada XAMPP terpisah dan tekan Pratinjau | Kedua aplikasi berjalan bersama dan angka terbaca | | |
| W-14 | Buka dari ponsel pada jaringan yang sama | Halaman tampil dan menu dapat dipakai | | |

Lampirkan tangkapan layar W-04, W-07, dan W-09, serta isi `storage\logs` bila ada galat. Periksa dahulu agar tidak memuat data pribadi. Pemasangan dinyatakan lulus bila W-01 sampai W-12 berhasil. W-13 dan W-14 dilaporkan terpisah.
