# Pemecahan Masalah

Mulailah dengan `check-system.bat`. Rincian galat aplikasi tersimpan di `storage\logs`, sedangkan galat Apache ada di `C:\xampp\apache\logs\error.log`.

## Apache tidak mau menyala

Porta 80 biasanya dipakai IIS, Skype lama, atau program lain. Tekan Netstat pada XAMPP Control Panel untuk melihat pemakainya. Bila program itu tidak dapat dihentikan, ubah `Listen 80` di `httpd.conf` menjadi `Listen 8080`, lalu ubah `APP_URL` menjadi `http://localhost:8080/smart-village`.

## Server pada porta itu adalah MariaDB

Porta yang diisi menuju MariaDB bawaan XAMPP. Pasang MySQL 8 dan isi porta 3307. Jangan mengganti MariaDB bawaan XAMPP karena phpMyAdmin dan OpenSID memakainya.

## Nama akun atau kata sandi MySQL ditolak

Periksa akun yang ditulis pada `DB_USERNAME` dan `DB_PASSWORD` di `.env`. Bila lupa, masuk sebagai root lalu jalankan `ALTER USER 'smart_village'@'127.0.0.1' IDENTIFIED BY 'kata-sandi-baru';` dan tulis kata sandi yang sama di `.env`.

## Semua halaman selain halaman depan menampilkan 404 dari Apache

Berkas `.htaccess` tidak dibaca. Atur `AllowOverride All` dan aktifkan `mod_rewrite` di `httpd.conf`, lalu mulai ulang Apache.

## Halaman kosong atau HTTP 500

Buka berkas terbaru di `storage\logs`. Penyebab yang sering ditemui adalah ekstensi PHP belum aktif, folder `storage` tidak dapat ditulis, atau `APP_KEY` berubah. Kembalikan `APP_KEY` yang lama bila muncul pesan The MAC is invalid.

## 419 atau halaman kedaluwarsa saat menyimpan

Sesi sudah berakhir atau cookie ditolak. Muat ulang halaman lalu masuk lagi. Bila terus terjadi pada alamat `http`, pastikan `SESSION_SECURE_COOKIE=false` di `.env`. Nilai `true` hanya untuk HTTPS.

## Cadangan gagal karena mysqldump tidak ditemukan

Isi `MYSQL_BIN_PATH` di `.env` dengan folder bin MySQL 8, misalnya `C:/Program Files/MySQL/MySQL Server 8.4/bin`. Jangan memakai `mysqldump` milik XAMPP karena berasal dari MariaDB.

## Layanan AI tidak berjalan

Jalankan `C:\xampp\php\php.exe scripts\kelola.php pasang-ai`, lalu `start.bat`. Bila tetap gagal, baca `storage\logs\layanan-ai.log`. Porta 8100 dapat diganti lewat `AI_SERVICE_URL`.

## AI menjawab data belum cukup

Ini bukan galat. Prakiraan memerlukan riwayat yang cukup panjang, dan layanan sengaja menolak menghitung daripada memberi angka yang tidak berdasar.

## Peta tidak tampil

Ubin peta diambil dari OpenStreetMap dan memerlukan internet. Titik dan batas desa tetap tergambar tanpa ubin. Untuk pemakaian luring, arahkan `MAP_TILE_URL` ke server ubin lokal.

## Sinkronisasi OpenSID gagal

Buka Integrasi OpenSID, tekan Simpan dan uji, lalu baca pesannya. Akun yang masih memiliki hak tulis memang ditolak. Penjelasannya ada di [KONFIGURASI_OPENSID.md](../opensid/KONFIGURASI_OPENSID.md).

## Lupa kata sandi superadmin

Jalankan perintah berikut di folder aplikasi. Kata sandi acak ditampilkan sekali dan harus diganti saat masuk.

```bat
C:\xampp\php\php.exe artisan sv:admin nama.pengguna
```

## Kode verifikasi dua langkah selalu ditolak

Kode dihitung dari jam. Aktifkan jam otomatis pada ponsel dan server. Di Windows, buka Settings, Time & language, lalu tekan Sync now. Pakai kode cadangan bila ponsel hilang, atau minta administrator mengatur ulang verifikasinya.

## Uji pulih ditolak

Akun basis data belum memiliki hak membuat basis data. Beri hak itu pada server percobaan, atau pulihkan cadangan di komputer lain.

## Tombol lokasi perangkat tidak bekerja

Peramban hanya memberi lokasi pada HTTPS atau `localhost`. Buka aplikasi lewat HTTPS, lalu izinkan lokasi pada pengaturan situs.

## Webhook berstatus gagal

Alamat penerima harus HTTPS dan publik. Periksa kode HTTP pada daftar kiriman. Alamat jaringan lokal sengaja ditolak.

## Pemeriksaan peraturan tidak menemukan apa pun

Baca cakupan pembanding pada hasilnya. Bila belum ada regulasi yang teksnya dimuat, hanya kerangka naskah yang diperiksa. Administrator kabupaten memuat teks pada Basis Data Regulasi.
