# Pemasangan di Linux

Panduan ini untuk komputer atau laptop Linux, misalnya saat mencoba dan mengembangkan. Server yang dibuka ke internet mengikuti [INSTALLATION_VPS.md](../deployment/INSTALLATION_VPS.md). Langkah di bawah dijalankan dan diuji pada Ubuntu 24.04 dengan PHP 8.3 dan MySQL 8.0.46.

```bash
sudo apt install mysql-server php8.3-cli php8.3-{mysql,mbstring,xml,curl,zip,gd,intl} composer git python3-venv
git clone https://github.com/bomoioi-hub/Smartvillage.git smart-village
cd smart-village
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
php artisan serve
```

Baris pertama memasang MySQL dan PHP beserta ekstensinya. `composer install` mengambil pustaka PHP, sedangkan `key:generate` membuat kunci enkripsi dan hanya dijalankan pada pemasangan baru. Perintah terakhir menyalakan server percobaan di `http://127.0.0.1:8000`.

Buka `/install` dan ikuti sepuluh langkahnya. Porta MySQL di Ubuntu biasanya 3306, jadi ganti isian bawaan 3307. Akun root MySQL Ubuntu sering kali hanya dapat dipakai lewat `sudo`. Bila wizard ditolak, buat dahulu akun admin dengan kata sandi melalui `sudo mysql`.

Penjadwal dijalankan dengan `php artisan schedule:work` pada terminal lain. Layanan AI dipasang dengan `php scripts/kelola.php pasang-ai`, lalu semuanya dapat dinyalakan dengan `php scripts/kelola.php start`.

Pemasangan dari terminal tanpa peramban memakai `php scripts/kelola.php install`. Hasil akhirnya diperiksa dengan `php artisan sv:cek`.
