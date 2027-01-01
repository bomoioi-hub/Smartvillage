# Pemasangan

Aplikasi memerlukan PHP 8.3 ke atas, MySQL 8, Apache atau Nginx, dan Composer. Python 3.10 ke atas bersifat pilihan untuk layanan analitik. MariaDB bawaan XAMPP tidak didukung. Rincian klik demi klik ada di [INSTALASI_XAMPP.md](INSTALLATION_XAMPP.md), sedangkan server Linux dijelaskan pada [DEPLOYMENT_VPS.md](../deployment/INSTALLATION_VPS.md).

Pemasangan pada Windows sungguhan dengan XAMPP belum pernah dijalankan utuh oleh pembuatnya. Langkah aplikasinya diuji di Linux, dan berkas `.bat` baru dicoba sebagian melalui Wine.

## Pemasangan baru

Salin aplikasi ke `C:\xampp\htdocs\smart-village`, lalu jalankan `install.bat`. Pemasang membuat `.env`, mengisi `APP_KEY` secara acak, membuat tabel, dan mengisi peran serta data acuan. Langkah yang sama dapat dijalankan sendiri.

```bat
cd C:\xampp\htdocs\smart-village
composer install --no-dev --optimize-autoloader
copy .env.example .env
C:\xampp\php\php.exe artisan key:generate
C:\xampp\php\php.exe artisan sv:pasang --url=http://localhost/smart-village
```

`key:generate` hanya untuk pemasangan baru. Mengganti `APP_KEY` pada pemasangan yang sudah berisi data membuat NIK, nomor KK, dan kunci API tidak dapat dibaca lagi.

Perintah `storage:link` dan tahap build frontend tidak diperlukan. Berkas unggahan dilayani melalui aplikasi, dan berkas tampilan sudah tersedia di `public/aset`.

## Virtual Host

Contoh lengkap ada di `deployment/httpd-vhosts-xampp.conf`. DocumentRoot harus mengarah ke folder `public`. Bila tidak memakai Virtual Host, pastikan `AllowOverride All` aktif supaya `.env` tidak dapat dibuka dari peramban.

## Penjadwal dan antrean

`start.bat` menjalankan `php artisan schedule:work`. Bila komputer menyala terus, Task Scheduler Windows dapat dipakai dengan pemicu setiap satu menit dan perintah berikut.

```bat
C:\xampp\php\php.exe C:\xampp\htdocs\smart-village\artisan schedule:run
```

Antrean memakai pengaturan `QUEUE_CONNECTION=sync`, sehingga pekerja antrean terpisah tidak diperlukan. Penjadwal menjalankan sinkronisasi OpenSID, sinkronisasi API, pemeriksaan harian, dan cadangan.

## Setelah masuk pertama kali

Muat referensi wilayah nasional dengan perintah berikut atau melalui menu Master Wilayah. Pada pengujian, 91.599 baris selesai dimuat dalam sekitar 8 detik.

```bat
C:\xampp\php\php.exe artisan sv:wilayah --terapkan
```

Sesudah itu daftarkan desa, buat akun petugas, atur OpenSID bila ada, dan aktifkan konektor API yang dibutuhkan. Instrumen SDGs, IDM, dan Indeks Desa sudah terisi oleh seeder. Data resmi yang berbentuk CSV atau Excel dimasukkan melalui menu API Integration Hub, Impor Data Resmi. Superadmin tambahan dibuat dengan `php artisan sv:admin namapengguna`.

## Cadangan dan pemulihan

`backup.bat` membuat ZIP terenkripsi, sedangkan `restore.bat` memulihkannya setelah konfirmasi. Simpan `.env` secara terpisah karena `APP_KEY` dan kata sandi cadangan berada di sana. Pembaruan dari versi lama dijelaskan pada [UPGRADE_V1.2.0.md](UPGRADE.md), dan galat yang umum ada di [TROUBLESHOOTING.md](TROUBLESHOOTING.md).
