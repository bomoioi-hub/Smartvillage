# Menjalankan Pengujian

Pengujian memakai dua basis data terpisah, `smart_village_master_test` dan `smart_village_operations_test`. Kelas dasar tes menolak berjalan pada basis data yang namanya tidak berakhiran `_test`, karena tabelnya dikosongkan setiap kali skema berubah.

```sql
CREATE DATABASE smart_village_master_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE smart_village_operations_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL ON smart_village_master_test.* TO 'smart_village'@'127.0.0.1';
GRANT ALL ON smart_village_operations_test.* TO 'smart_village'@'127.0.0.1';
```

```bash
composer install
php vendor/bin/phpunit --testdox
php vendor/bin/phpunit --testsuite Unit,Fitur
python -m pytest ai-services/tests
```

## Tes yang memerlukan layanan lain

Tes layanan AI memerlukan layanan Python yang menyala serta variabel `AI_UJI_URL` dan `AI_UJI_TOKEN`. Tes OpenSID memerlukan MariaDB, salinan kode sumber OpenSID, dan variabel `OPENSID_UJI_HOST`, `OPENSID_UJI_PORT`, `OPENSID_UJI_DB`, `OPENSID_UJI_ADMIN`, serta `OPENSID_UJI_SANDI`. Bentuk basis datanya dengan perintah berikut. Tanpa variabel itu kedua kelompok tes ditandai dilewati, bukan lolos.

```bash
php scripts/pengembang/siapkan-uji-opensid.php /lokasi/OpenSID
```

Tes cadangan menjalankan `mysqldump` dan `mysql` sungguhan, jadi kedua program itu harus tersedia. Hasil terakhir dicatat di [TEST_RESULTS.md](../../TEST_RESULTS.md).
