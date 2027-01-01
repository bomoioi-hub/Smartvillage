# Mengelola Basis Data dengan phpMyAdmin

phpMyAdmin bawaan XAMPP hanya terhubung ke MariaDB pada porta 3306. Tambahkan MySQL 8 sebagai server kedua. Buka `C:\xampp\phpMyAdmin\config.inc.php`, simpan salinannya, lalu tambahkan baris berikut tepat sebelum bagian penutup berkas.

```php
$i++;
$cfg['Servers'][$i]['verbose'] = 'MySQL 8 Smart Village';
$cfg['Servers'][$i]['host'] = '127.0.0.1';
$cfg['Servers'][$i]['port'] = '3307';
$cfg['Servers'][$i]['auth_type'] = 'cookie';
$cfg['Servers'][$i]['AllowNoPassword'] = false;
```

Isi `auth_type` dengan `cookie` supaya kata sandi MySQL diketik saat masuk dan tidak tertulis di berkas. Buka `http://localhost/phpmyadmin`, pilih server MySQL 8 Smart Village, lalu masuk.

## Mengimpor berkas SQL

Folder `database/sql` menyediakan dua berkas. `skema.sql` berisi struktur, peran, dan data acuan. `demo.sql` berisi semuanya ditambah data rekaan sepuluh desa. Impor salah satu saja lewat tab Import tanpa memilih basis data lebih dahulu, karena berkas itu membuat `smart_village_master` dan `smart_village_operations` sendiri. Bila tabelnya sudah ada, impor berhenti dan data lama tidak ditimpa.

Setelah mengimpor, jalankan `install.bat` atau wizard. Langkah itu mengenkripsi kolom sensitif pada data demo dengan kunci milik komputer Anda dan membuat kata sandi akun demo. Akun pada `demo.sql` belum dapat dipakai sebelum langkah tersebut.

## Batasan

Data operasional sebaiknya diubah lewat aplikasi. Perubahan langsung lewat phpMyAdmin tidak tercatat di audit log, tidak memperbarui stok dan jurnal, dan tidak dapat mengisi kolom terenkripsi dengan benar.
