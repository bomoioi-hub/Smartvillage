# Panduan Pemasangan di Windows dengan XAMPP

Panduan ini memasang Smart Village AI di `C:\xampp\htdocs\smart-village` dan membukanya di `http://localhost/smart-village`. Seluruh langkah berjalan tanpa layanan berbayar. Internet hanya diperlukan untuk mengunduh program dan pustaka.

Langkah aplikasinya sudah dijalankan utuh di Linux dengan Apache, PHP 8.3, serta MySQL 8.0 dan 8.4. Berkas `.bat` baru dicoba sebagian pada peniru Windows (Wine). Pemasangan lengkap pada Windows sungguhan belum pernah dijalankan oleh pembuatnya, jadi catat dan laporkan bila ada langkah yang hasilnya berbeda.

## Hal yang perlu diketahui lebih dahulu

XAMPP membawa MariaDB, bukan MySQL. Smart Village AI memakai MySQL 8 karena itulah yang ditetapkan untuk proyek ini, dan wizard menolak MariaDB. MySQL 8 dipasang terpisah pada porta 3307, sehingga MariaDB bawaan XAMPP pada porta 3306 tetap dapat dipakai OpenSID.

OpenSID 2607.0.1 membatasi PHP sampai 8.2 dan menolak MySQL 8, sedangkan Smart Village AI memerlukan PHP 8.3 ke atas. Satu Apache XAMPP hanya memuat satu versi PHP. Bila OpenSID dan Smart Village AI harus berada pada satu komputer, pasang dua XAMPP di folder dan porta berbeda seperti dijelaskan pada [panduan OpenSID](../opensid/KONFIGURASI_OPENSID.md).

## 1. Memasang XAMPP

Unduh XAMPP yang memuat PHP 8.3 atau lebih baru dari [apachefriends.org](https://www.apachefriends.org/download.html), lalu pasang di `C:\xampp`. Rilis 18 Desember 2026 menyediakan [PHP 8.2 sampai 8.6](https://www.apachefriends.org/blog/new_xampp_20261218.html). Pilih 8.3 atau 8.4 karena aplikasi ini diuji pada PHP 8.3.

## 2. Mengaktifkan Apache

Buka XAMPP Control Panel, lalu tekan Start di sebelah Apache. Buka `http://localhost`. Bila Apache gagal menyala, biasanya porta 80 dipakai program lain; caranya ada di bagian Pemecahan masalah.

Pastikan berkas `.htaccess` dibaca Apache. Buka `C:\xampp\apache\conf\httpd.conf`, cari blok `<Directory "C:/xampp/htdocs">`, dan pastikan tertulis `AllowOverride All`. Baris `LoadModule rewrite_module modules/mod_rewrite.so` juga tidak boleh diawali tanda pagar. Tanpa pengaturan ini berkas `.env` yang berisi kata sandi dapat dibuka orang lain dari peramban. Wizard memeriksa hal ini pada langkah pertama dan berhenti bila ditemukan.

## 3. Memeriksa PHP

Buka Command Prompt dan jalankan perintah berikut. Versinya harus 8.3 atau lebih baru.

```bat
C:\xampp\php\php.exe -v
```

Buka `C:\xampp\php\php.ini`, lalu hapus titik koma di depan `extension=zip`, `extension=gd`, dan `extension=intl` bila masih ada. Nilai `memory_limit` sebaiknya 512M, `upload_max_filesize` 64M, dan `post_max_size` 64M. Mulai ulang Apache sesudahnya. `install.bat` juga menawarkan pengaktifan ekstensi yang kurang dan menyimpan salinan `php.ini` sebelum mengubahnya.

## 4. Memasang MySQL 8

Unduh paket MSI MySQL Community Server 8.4 LTS dari [dev.mysql.com](https://dev.mysql.com/downloads/mysql/). Sejak versi 8.1, MySQL dipasang langsung dari [paket MSI yang memuat MySQL Configurator](https://dev.mysql.com/doc/refman/8.4/en/windows-choosing-package.html), bukan lagi dari MySQL Installer. Pada MySQL Configurator, isi porta 3307, buat kata sandi root yang kuat, dan jalankan MySQL sebagai layanan Windows supaya menyala sendiri.

Porta X Protocol bawaannya 33060 dan tidak bentrok dengan XAMPP. Catat kata sandi root. Kata sandi itu hanya dipakai sekali untuk membuat akun aplikasi.

## 5. Mengatur phpMyAdmin

phpMyAdmin bawaan XAMPP terhubung ke MariaDB pada porta 3306. Untuk membuka MySQL 8, tambahkan server kedua seperti dijelaskan pada [panduan phpMyAdmin](PHPMYADMIN.md).

## 6. Memasang Composer

Unduh Composer dari [getcomposer.org](https://getcomposer.org/download/) dan pilih `C:\xampp\php\php.exe` ketika pemasang menanyakan lokasi PHP. Tutup lalu buka kembali Command Prompt, kemudian periksa dengan `composer --version`.

## 7. Node.js

Node.js tidak diperlukan untuk menjalankan aplikasi. Bootstrap, Chart.js, Leaflet, dan pustaka tampilan lain sudah disimpan di `public/aset/vendor`, sehingga aplikasi juga tampil utuh tanpa internet. Pasang Node.js hanya bila Anda ingin menulis tes peramban dengan Playwright.

## 8. Memasang Python

Python dipakai modul AI dan simulator IoT. Unduh Python 3.10 atau lebih baru dari [python.org](https://www.python.org/downloads/windows/) dan centang Add python.exe to PATH. Tanpa Python, modul lain tetap bekerja, sedangkan halaman AI menampilkan pesan bahwa layanannya belum berjalan.

## 9. Menyalin aplikasi

Bila Git terpasang, jalankan perintah berikut. Bila tidak, unduh ZIP dari GitHub dan ekstrak ke folder yang sama sehingga `install.bat` berada tepat di dalam `C:\xampp\htdocs\smart-village`.

```bat
cd C:\xampp\htdocs
git clone https://github.com/bomoioi-hub/Smartvillage.git smart-village
```

## 10. Menjalankan pemasang

Klik dua kali `install.bat`. Pemasang memeriksa PHP dan ekstensinya, mengunduh pustaka PHP dengan Composer, membuat `.env` dengan kunci enkripsi acak, menanyakan basis data, membuat tabel dan peran, menanyakan identitas desa dan superadmin, menawarkan data demo, menguji hasilnya, lalu menampilkan alamat aplikasi.

Cara kedua adalah wizard di peramban. Jalankan `composer install --no-dev` di folder aplikasi, buka `http://localhost/smart-village`, dan ikuti sepuluh langkahnya. Kedua cara memberi hasil yang sama. Setelah selesai, wizard terkunci oleh berkas `storage\app\installed.lock`.

## 11. Berkas .env

Berkas `.env` dibuat otomatis dan berisi kunci enkripsi `APP_KEY`, akun basis data, token layanan AI, serta kata sandi cadangan. Simpan salinannya di tempat aman di luar komputer ini. Tanpa `APP_KEY`, data kesehatan dan NIK tidak dapat dibaca lagi. Tanpa `BACKUP_PASSWORD`, cadangan tidak dapat dibuka.

## 12. Basis data

Pemasang dapat membuat dua basis data dan satu akun terbatas untuk Anda bila diberi akun admin MySQL. Bila ingin membuatnya sendiri, jalankan perintah berikut lewat phpMyAdmin atau MySQL Shell dan ganti kata sandinya.

```sql
CREATE DATABASE smart_village_master CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE smart_village_operations CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'smart_village'@'127.0.0.1' IDENTIFIED BY 'GANTI_DENGAN_KATA_SANDI_KUAT';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, DROP, INDEX, REFERENCES, LOCK TABLES, TRIGGER, CREATE VIEW, SHOW VIEW
  ON `smart\_village\_master`.* TO 'smart_village'@'127.0.0.1';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, DROP, INDEX, REFERENCES, LOCK TABLES, TRIGGER, CREATE VIEW, SHOW VIEW
  ON `smart\_village\_operations`.* TO 'smart_village'@'127.0.0.1';
```

## 13. Migrasi tabel

Pemasang menjalankan migrasi otomatis. Untuk menjalankannya sendiri, buka Command Prompt di folder aplikasi.

```bat
C:\xampp\php\php.exe artisan migrate --force
```

## 14. Peran dan data demo

Peran, izin, dan data acuan diisi oleh `artisan db:seed --force`. Data demo berisi sepuluh desa rekaan dan hanya diisi bila Anda memilihnya. Untuk mengisinya kemudian, jalankan perintah berikut. Kata sandi akun demo dibuat acak dan ditampilkan sekali. Jangan mengisi data demo pada pemasangan yang sudah memuat data desa sungguhan.

```bat
C:\xampp\php\php.exe artisan db:seed --class=DemoSeeder --force
```

## 15. Folder penyimpanan

`php artisan storage:link` tidak diperlukan. Tautan simbolik di Windows memerlukan hak administrator, sehingga berkas unggahan dilayani lewat aplikasi, yang sekaligus memeriksa hak aksesnya. Pastikan folder `storage` dan `bootstrap\cache` tidak ditandai Read-only.

## 16. Tampilan

Tidak ada tahap build frontend karena berkas CSS dan JavaScript sudah siap pakai di `public\aset`.

## 17. Virtual Host

Virtual Host bersifat pilihan dan membuat alamatnya menjadi `http://smart-village.local`. Tambahkan blok berikut di akhir `C:\xampp\apache\conf\extra\httpd-vhosts.conf`. Contoh lengkapnya ada di `deployment\httpd-vhosts-xampp.conf`.

```apache
<VirtualHost *:80>
    ServerName localhost
    DocumentRoot "C:/xampp/htdocs"
</VirtualHost>
<VirtualHost *:80>
    ServerName smart-village.local
    DocumentRoot "C:/xampp/htdocs/smart-village/public"
    <Directory "C:/xampp/htdocs/smart-village/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Pastikan baris `Include conf/extra/httpd-vhosts.conf` di `httpd.conf` aktif, lalu ubah `APP_URL` di `.env` menjadi `http://smart-village.local`.

## 18. Berkas hosts Windows

Buka Notepad dengan Run as administrator, buka `C:\Windows\System32\drivers\etc\hosts`, tambahkan baris berikut, lalu mulai ulang Apache.

```text
127.0.0.1    smart-village.local
```

## 19. Menjalankan dan memeriksa

Klik dua kali `start.bat` setiap kali komputer menyala. Skrip ini menyalakan penjadwal untuk sinkronisasi, notifikasi, dan cadangan harian, menyalakan layanan AI bila terpasang, lalu membuka aplikasi. `stop.bat` hanya menghentikan proses yang dinyalakan `start.bat`. Apache dan MySQL dibiarkan karena mungkin dipakai aplikasi lain.

Jalankan `check-system.bat` untuk memeriksa PHP, Apache, perlindungan `.env`, basis data, peran, program cadangan, layanan AI, dan OpenSID. Setiap baris menampilkan LULUS, OPSIONAL, atau GAGAL beserta alasannya.

Agar aplikasi dapat dibuka komputer lain di jaringan kantor desa, isi `APP_URL` dengan alamat IP komputer ini, misalnya `http://192.168.1.10/smart-village`, dan izinkan Apache pada Windows Firewall untuk jaringan Private. Sambungan ini belum terenkripsi, jadi jangan dibuka ke internet tanpa HTTPS seperti dijelaskan pada [panduan server](../deployment/INSTALLATION_VPS.md).

## 20. Pemecahan masalah

Masalah yang umum beserta penanganannya ada di [TROUBLESHOOTING.md](TROUBLESHOOTING.md).
