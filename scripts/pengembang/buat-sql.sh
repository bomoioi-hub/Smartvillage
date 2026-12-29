#!/bin/bash
# Membuat database/sql/skema.sql dan demo.sql dari pemasangan baru. Untuk pengembang di Linux; memakai basis data sementara
# sv_ekspor_* yang dibuat dan dihapus di sini. Basis data aplikasi tidak disentuh.
set -euo pipefail
cd "$(dirname "$0")/../.."
M="${MYSQL_ADMIN:-mysql -uroot}"; D="${MYSQLDUMP_ADMIN:-mysqldump -uroot}"
export DB_DATABASE=sv_ekspor_master DB_OPERATIONS_DATABASE=sv_ekspor_operations
buang() { for d in operations master; do $M -e "drop database if exists sv_ekspor_$d"; done; }
buang; trap buang EXIT; mkdir -p database/sql
AKUN=$(grep -m1 '^DB_USERNAME=' .env | cut -d= -f2- | tr -d "\"'")
for d in master operations; do
  $M -e "create database sv_ekspor_$d character set utf8mb4 collate utf8mb4_unicode_ci"
  for h in $($M -Ne "select host from mysql.user where user='$AKUN'"); do $M -e "grant all on sv_ekspor_$d.* to '$AKUN'@'$h'"; done
done
tulis() {
  echo "-- Smart Village AI. Dibuat oleh scripts/pengembang/buat-sql.sh. $2"
  echo "-- Memerlukan MySQL 8.0.16 ke atas. Tidak ada perintah DROP: bila tabelnya sudah ada, impor berhenti dan data lama tetap utuh."
  echo "SET NAMES utf8mb4; SET FOREIGN_KEY_CHECKS=0;"
  for d in master operations; do
    echo "CREATE DATABASE IF NOT EXISTS \`smart_village_$d\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; USE \`smart_village_$d\`;"
    $D --skip-comments --skip-add-drop-table --skip-add-locks --no-tablespaces --set-gtid-purged=OFF --complete-insert --hex-blob "sv_ekspor_$d" | sed -E 's/sv_ekspor_(master|operations)/smart_village_\1/g; s/ AUTO_INCREMENT=[0-9]+//' | grep -v '^/\*!50503\|^$'
  done
  echo "SET FOREIGN_KEY_CHECKS=1;"
} > "database/sql/$1.sql"
php artisan migrate --force -q; php artisan db:seed --force -q
bersih='truncate sessions; truncate cache; truncate audit_log;'
$M sv_ekspor_master -e "$bersih"; tulis skema "Struktur dua basis data beserta peran, izin, dan data acuan."
php artisan db:seed --class=DemoSeeder --force -q
$M sv_ekspor_master -e "$bersih truncate notifikasi; update users set password='!', remember_token=null; insert into pengaturan (kunci,nilai) values ('demo_polos','1');"
php artisan tinker --execute='echo App\Support\DemoSql::polos();'
tulis demo "Struktur, data acuan, dan data demo. Semua nama dan nomor adalah rekaan. Akun belum dapat dipakai masuk sebelum wizard dijalankan."
ls -la database/sql
