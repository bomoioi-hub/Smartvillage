# Hasil pengujian v1.2.0

Dijalankan 30 Desember 2026 di Ubuntu Linux dengan PHP 8.3, MySQL 8.0.46, dan Python 3. Semua data rekaan.

| Pengujian | Hasil |
|---|---|
| PHPUnit | 165 tes lolos, 0 gagal. 162 berjalan bersama basis data OpenSID tiruan, dan 3 tes layanan AI dijalankan terpisah dengan layanan Python menyala |
| pytest layanan AI | 6 tes lolos |
| Pembaruan dari v1.0.0 | Delapan migrasi berhasil. Jumlah baris 113 tabel lama diperiksa, dan hanya lima tabel sistem yang bertambah |
| Impor `demo.sql` | Berhasil pada basis data kosong. Enkripsi ulang dan sidik NIK sesuai kunci setempat |
| Referensi wilayah | 91.599 baris dimuat dalam sekitar 8 detik |
| Tampilan | 27 halaman dibuka di Chromium tanpa galat HTTP dan JavaScript. Sepuluh halaman diperiksa pada lebar 390 piksel |
| `composer audit` | Tidak ada celah yang diketahui |

## Bug yang ditemukan dan diperbaiki

Tes nilai batas menemukan bahwa MySQL mengubah urutan kunci JSON sehingga ambang status dapat dievaluasi terbalik. Ambang sekarang diurutkan sebelum dipakai. Pemeriksaan manual juga menemukan sidik NIK pada `demo.sql` tidak cocok setelah berpindah pemasangan, jumlah desa referensi yang tersimpan kosong di cache, dan nomor kode desa rekaan yang kelebihan satu angka. Semuanya sudah diperbaiki.

## Belum diuji

Pemasangan di Windows dengan XAMPP, OpenSID yang sedang dipakai desa, koneksi langsung ke BMKG dan BPS, perangkat IoT fisik, beban banyak pengguna, dan uji penetrasi belum dilakukan.
