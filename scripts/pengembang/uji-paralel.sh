#!/usr/bin/env bash
# Menjalankan PHPUnit dalam beberapa bagian serentak. Setiap bagian memakai pasangan basis data _test sendiri.
# Pemakaian: BAGIAN=4 scripts/pengembang/uji-paralel.sh [berkas tes...]
# Akun DB_USERNAME harus boleh membuat basis data smart_village_uji*_test.
set -uo pipefail
cd "$(dirname "$0")/../.."
N=${BAGIAN:-4}; KERJA=$(mktemp -d); AKAR=$PWD
if [ $# -gt 0 ]; then BERKAS=("$@"); else mapfile -t BERKAS < <(ls -S tests/Unit/*Test.php tests/Feature/*Test.php tests/Integrasi/*Test.php); fi
for i in $(seq 0 $((N-1))); do
  php -r '
    [, $asal, $akar, $i, $n, $tujuan] = $argv; $f = array_slice($argv, 6);
    foreach (["master", "operations"] as $d) {
        $p = new PDO("mysql:host=".(getenv("DB_HOST") ?: "127.0.0.1").";port=".(getenv("DB_PORT") ?: 3306), getenv("DB_USERNAME") ?: "root", getenv("DB_PASSWORD") ?: "");
        $p->exec("CREATE DATABASE IF NOT EXISTS smart_village_uji{$i}_{$d}_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    }
    $x = file_get_contents($asal);
    $x = str_replace(["smart_village_master_test", "smart_village_operations_test", "bootstrap=\"vendor"], ["smart_village_uji{$i}_master_test", "smart_village_uji{$i}_operations_test", "cacheDirectory=\"$tujuan.cache\" bootstrap=\"$akar/vendor"], $x);
    $daftar = ""; foreach ($f as $k => $b) { if ($k % $n == $i) { $daftar .= "<file>$akar/$b</file>"; } }
    $x = preg_replace("~<testsuites>.*</testsuites>~s", "<testsuites><testsuite name=\"Bagian\">$daftar</testsuite></testsuites>", $x);
    $x = preg_replace("~<source>.*</source>~s", "", $x);
    file_put_contents($tujuan, $x);
  ' phpunit.xml "$AKAR" "$i" "$N" "$KERJA/$i.xml" "${BERKAS[@]}" || exit 1
  grep -q '<file>' "$KERJA/$i.xml" || continue
  php vendor/bin/phpunit -c "$KERJA/$i.xml" --colors=never >"$KERJA/$i.log" 2>&1 & PID[$i]=$!
done
GAGAL=0
for i in "${!PID[@]}"; do wait "${PID[$i]}" || GAGAL=1; echo "== bagian $i"; tail -n +5 "$KERJA/$i.log" | tail -c 6000; done
rm -rf "$KERJA"; exit $GAGAL
