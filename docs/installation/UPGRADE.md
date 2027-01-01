# Pembaruan ke v2.0.0-alpha.1

> Versi ini pra-rilis. Coba dahulu pada salinan data dan jangan memasangnya pada server pelayanan.

Pembaruan dari v1.2.2 menambah tabel, kolom, modul, peran, dan izin. Tidak ada tabel atau kolom lama yang dihapus. Pada uji di Linux, basis data v1.2.2 berisi data demo dimigrasikan ke versi ini. Dari 163 tabel lama, hanya `migrations`, `modul`, `permissions`, `permission_role`, dan `roles` yang berubah. Jumlah baris dan sidik isi 158 tabel lainnya tetap sama. Uji itu dijalankan ulang pada GitHub Actions untuk MySQL 8.0 dan 8.4.

Ikuti langkah pada bagian [Langkah pembaruan](#langkah-pembaruan). Tambahkan dua pekerjaan setelah selesai, yaitu mengaktifkan verifikasi dua langkah pada akun administrator dan membuka Cadangan untuk menekan Uji pulih. Izin baru hanya ditambahkan pada peran bawaan. Peran buatan sendiri tidak berubah dan perlu diberi izin modul baru secara manual.

| Perubahan perilaku | Yang perlu dilakukan |
|---|---|
| Operator desa tidak lagi dapat mengelola akun yang izinnya lebih tinggi | Pakai Administrator Desa atau administrator kecamatan |
| Rincian API menyamarkan kontak bagi akun yang hanya boleh melihat | Beri izin ubah hanya bila integrasi memang membutuhkannya |
| Pengaturan ulang kata sandi mencabut token API | Buat ulang token untuk akun layanan |
| Akun baca OpenSID dengan hak tulis lewat peran MySQL ditolak | Buat akun baru yang hanya memiliki SELECT |
| Dokumentasi dipindah ke subfolder `docs` | Perbarui penanda halaman |

Untuk kembali ke v1.2.2, pulihkan cadangan sebelum pembaruan dengan berkas program v1.2.2.

## Pembaruan seri v1.2

Panduan ini berlaku untuk pembaruan dari v1.0.0, v1.2.0, atau v1.2.1 ke v1.2.2. Dari v1.2.0 hanya ada satu migrasi tambahan, yaitu kolom portal berita. Dari v1.2.1 tidak ada perubahan basis data. Setelah pembaruan, alamat `/` menampilkan portal berita bila ada lebih dari satu desa aktif, dan daftar desa berada di `/desa`.

Pembaruan ini hanya menambah tabel dan kolom. Tidak ada tabel atau kolom v1.0.0 yang dihapus. Pada uji pembaruan, basis data v1.0.0 berisi data demo sepuluh desa dimigrasikan ke v1.2.0. Jumlah baris pada 113 tabel lama tetap sama, kecuali lima tabel sistem yang memang bertambah, yaitu `migrations`, `modul`, `permissions`, `permission_role`, dan `roles`. Uji itu dijalankan di Linux, bukan di Windows.

## Langkah pembaruan

Buat cadangan lebih dahulu dengan `backup.bat` dan salin `.env` ke tempat lain. Jalankan `update.bat`. Skrip membuat cadangan kedua, mengaktifkan mode pemeliharaan, mengambil versi baru, menjalankan migrasi dan seeder, lalu memeriksa sistem. Bila folder bukan salinan Git, timpa berkas program dengan isi ZIP rilis tanpa menyentuh `.env` dan `storage`, kemudian jalankan `update.bat`.

Langkah manualnya adalah sebagai berikut.

```bash
php artisan sv:backup
php artisan down
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan db:seed --force
php artisan view:clear
php artisan cache:clear
php artisan up
php artisan sv:cek
```

## Yang berubah setelah pembaruan

Izin baru ditambahkan ke peran bawaan tanpa menimpa pengaturan yang sudah diubah administrator. Delapan peran baru tersedia. Tagline bawaan berganti, sedangkan nama aplikasi, logo, dan teks kaki yang sudah diatur tetap dipertahankan. Data demo modul baru tidak diisi otomatis. Pada pemasangan percobaan, data itu dapat ditambahkan dengan `php artisan db:seed --class=DemoPembangunanSeeder --force`.

Data individu OpenSID tetap tidak dibaca sampai administrator mengaktifkannya dan menuliskan dasar otorisasi.

## Kembali ke versi lama

Pulihkan cadangan yang dibuat sebelum pembaruan memakai berkas program versi yang sama. Jangan memakai `migrate:rollback` pada data sungguhan karena tabel baru akan terhapus beserta isinya.
