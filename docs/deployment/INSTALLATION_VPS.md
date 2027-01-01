# Memasang di Server Linux

Panduan ini memakai Ubuntu 24.04, Nginx, PHP 8.3 FPM, dan MySQL 8. Susunan ini ditulis sebagai acuan. Yang sudah diuji pembuatnya adalah Ubuntu 24.04 dengan Apache dan mod_php, ditambah berkas Nginx di folder `deployment` yang sudah dicoba secara lokal dengan PHP 8.3 FPM. Berkas systemd, Certbot, dan langkah firewall belum dijalankan pada server sungguhan. VPS dan domain biasanya berbayar, jadi langkah ini pilihan.

## Paket

```bash
sudo apt update
sudo apt install nginx mysql-server php8.3-fpm php8.3-{mysql,mbstring,xml,curl,zip,gd,intl} composer git python3-venv certbot python3-certbot-nginx
```

## Aplikasi

```bash
sudo git clone https://github.com/bomoioi-hub/Smartvillage.git /var/www/smart-village
cd /var/www/smart-village
sudo chown -R www-data:www-data .
sudo -u www-data composer install --no-dev --optimize-autoloader
sudo -u www-data php scripts/kelola.php install
```

Isi alamat aplikasi dengan alamat `https` yang akan dipakai. Setelah selesai, buka `.env` dan pastikan `APP_ENV=production`, `APP_DEBUG=false`, dan `SESSION_SECURE_COOKIE=true`. Batasi haknya dengan `chmod 600 .env`.

## Nginx dan HTTPS

```bash
sudo cp deployment/nginx.conf /etc/nginx/sites-available/smart-village
sudo ln -s /etc/nginx/sites-available/smart-village /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
sudo certbot --nginx -d desa.contoh.id
```

Ganti `desa.contoh.id` pada berkas itu lebih dahulu. Akar situs harus menunjuk ke folder `public`, bukan folder utama aplikasi. Nginx tidak membaca `.htaccess`, sehingga akar yang salah akan membuka `.env` kepada umum. Periksa dengan `curl -i https://desa.contoh.id/.env` dan pastikan isinya tidak keluar.

## Penjadwal dan layanan AI

```bash
echo '* * * * * www-data cd /var/www/smart-village && php artisan schedule:run >/dev/null 2>&1' | sudo tee /etc/cron.d/smart-village
sudo -u www-data php scripts/kelola.php pasang-ai
sudo cp deployment/smart-village-ai.service /etc/systemd/system/
sudo systemctl enable --now smart-village-ai
```

Layanan AI hanya mendengarkan `127.0.0.1` dan tidak perlu dibuka di firewall.

## Pengamanan

Buka hanya porta 22, 80, dan 443 dengan `ufw`. Jangan membuka porta MySQL ke internet. Cadangan harian tersimpan di server yang sama, jadi salin berkasnya ke tempat lain secara berkala dan simpan `BACKUP_PASSWORD` terpisah. Lakukan uji pemulihan setidaknya sekali sebelum data sungguhan dimasukkan.

## Memperbarui

```bash
cd /var/www/smart-village && sudo -u www-data php scripts/kelola.php update
```

Perintah itu membuat cadangan lebih dahulu dan berhenti bila cadangannya gagal.
