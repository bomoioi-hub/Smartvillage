#!/usr/bin/env bash
# Menguji pembaruan dari rilis lama: memasang versi lama berisi data demo, menjalankan migrasi versi ini, lalu membandingkan
# jumlah baris dan sidik isi setiap tabel lama. Hanya memakai basis data sementara sv_naik_*.
# Pemakaian: scripts/pengembang/uji-naik-versi.sh [tag, bawaan v1.2.2]
set -euo pipefail
cd "$(dirname "$0")/../.."
LAMA=${1:-v1.2.2}; AKAR=$PWD; W=$(mktemp -d); M="${MYSQL_ADMIN:-mysql -uroot}"
buang() { for d in operations master; do $M -e "drop database if exists sv_naik_$d"; done; git worktree remove --force "$W/lama" 2>/dev/null || true; rm -rf "$W"; }
buang; W=$(mktemp -d); trap buang EXIT
for d in master operations; do $M -e "create database sv_naik_$d character set utf8mb4 collate utf8mb4_unicode_ci"; for h in $($M -Ne "select host from mysql.user where user='${DB_USERNAME:-uji}'"); do $M -e "grant all on sv_naik_$d.* to '${DB_USERNAME:-uji}'@'$h'"; done; done
git worktree add -q --detach "$W/lama" "$LAMA"
cp -r vendor "$W/lama/"; cp .env "$W/lama/"; mkdir -p "$W/lama/storage/framework/"{views,cache,sessions}
export DB_DATABASE=sv_naik_master DB_OPERATIONS_DATABASE=sv_naik_operations
(cd "$W/lama" && composer dump-autoload -q && php artisan migrate --force -q && php artisan db:seed --force -q && php artisan db:seed --class=DemoSeeder --force -q)
potret() { for d in master operations; do for t in $($M -Ne "select table_name from information_schema.tables where table_schema='sv_naik_$d' order by 1"); do [ "$1" = semua ] || grep -q "^$d.$t " "$W/awal" || continue
  k=$([ "$1" = semua ] && $M -Ne "set group_concat_max_len=99999; select group_concat(concat('coalesce(hex(\`',column_name,'\`),0)') order by ordinal_position) from information_schema.columns where table_schema='sv_naik_$d' and table_name='$t'" | tee "$W/kolom.$d.$t" || cat "$W/kolom.$d.$t")
  echo "$d.$t $($M -Ne "set group_concat_max_len=99999; select count(*), coalesce(sum(crc32(concat_ws('|',$k))),0) from sv_naik_$d.\`$t\`" | tr '\t' ' ')"; done; done; }
potret semua > "$W/awal"
cd "$AKAR"; php artisan migrate --force -q; php artisan db:seed --force -q
potret lama > "$W/akhir"
echo "Tabel pada $LAMA: $(wc -l < "$W/awal"). Tabel setelah pembaruan: $($M -Ne "select count(*) from information_schema.tables where table_schema like 'sv\_naik\_%'")."
echo "Tabel lama yang baris atau isinya berbeda (jumlah dan sidik, sebelum lalu sesudah):"; diff "$W/awal" "$W/akhir" || true
