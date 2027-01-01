# Pengujian

Cara menyiapkan basis data tes dan layanan pendukung ada di [PENGUJIAN.md](PENGUJIAN.md). Hasil terbaru ada di [TEST_RESULTS.md](../../TEST_RESULTS.md).

```bash
php vendor/bin/phpunit
python -m pytest ai-services/tests
```

Seluruh tes memakai desa berkode 99, yaitu kode yang tidak dipakai Kemendagri, dan orang rekaan. Kelas dasar tes menolak basis data yang namanya tidak berakhiran `_test`.

| Kelas | Cakupan v1.2.0 |
|---|---|
| `WilayahTest` | Impor referensi, versi, registrasi, dan pencegahan pengajuan ganda |
| `KependudukanTest` | Validasi, impor, verifikasi, isolasi, dan retensi berkas |
| `KualitasTest` | Skor, duplikasi, dan alur kasus |
| `SdgsTest`, `IndeksTest` | Rumus, nilai batas, data kosong, verifikasi, dan metodologi historis |
| `PeringkatTest` | Seri, perubahan, tingkat, dan kerahasiaan skor internal |
| `PerencanaanTest` | Rekomendasi dan simulasi |
| `IntegrasiTest` | Kegagalan, batas laju, keamanan kunci, impor, dan konflik |
| `OpensidTest` | Sinkronisasi dan rekonsiliasi |
| `TentangTest` | Identitas USU, dasbor, peta status, dan laporan gabungan |
| `AdministrasiTest`, `HukumTest`, `EvaluasiHukumTest` | Surat, buku, usulan penduduk, dan pemeriksa peraturan |
| `PeringatanTest`, `PartisipasiTest`, `LayananDesaTest` | Insiden, survei, usulan, dan perpustakaan |
| `KeamananAkunTest`, `PengelolaanApiTest` | Dua langkah, sesi, token, webhook, dan idempotensi |

Tes dapat dibagi empat agar selesai lebih cepat dengan `BAGIAN=4 scripts/pengembang/uji-paralel.sh`. Uji pembaruan memakai `scripts/pengembang/uji-naik-versi.sh v1.2.2`, sedangkan uji beban memakai `php scripts/pengembang/uji-beban.php`.
