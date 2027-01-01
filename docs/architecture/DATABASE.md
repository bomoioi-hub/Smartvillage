# Basis data

Aplikasi memakai dua basis data MySQL 8 pada satu server. `smart_village_master` menyimpan wilayah, akun, peran, pengaturan, registrasi, dan profil inisiator. `smart_village_operations` menyimpan data kerja setiap desa. Seluruhnya ada 163 tabel dengan 267 relasi foreign key. Daftar kolomnya dibuat otomatis pada [docs/architecture/DATABASE_SCHEMA.md](DATABASE_SCHEMA.md), dan diagram per modul ada pada [ERD.md](ERD.md).

## Migrasi v1.2.0

| Berkas | Isi |
|---|---|
| `2026_12_30_000100` | Wilayah, versi referensi, registrasi, inisiator, dan izin data individu OpenSID |
| `2026_12_30_001900` | Keluarga, penduduk, dokumen, dan riwayat |
| `2026_12_30_002000` | Nilai mutu, temuan, dugaan duplikat, kasus, dan koreksi |
| `2026_12_30_002100` | Instrumen, tujuan, indikator, penilaian, bukti, dan verifikasi SDGs |
| `2026_12_30_002200` | Jenis, versi, dimensi, indikator, penilaian, dan riwayat indeks |
| `2026_12_30_002300` | Lingkup, hasil, dan baris peringkat |
| `2026_12_30_002400` | Rekomendasi dan skenario |
| `2026_12_30_002500` | Penyedia, endpoint, kunci, pemetaan, pekerjaan, log, impor, dan konflik |
| `2026_12_31_000100` | Kategori, ringkasan, penulis, dan tanda utama pada berita |

Semua migrasi bersifat menambah.

## Relasi inti

```mermaid
erDiagram
  regions ||--o{ regions : parent_id
  regions ||--o| villages : region_id
  regions ||--o{ village_registrations : region_id
  villages ||--o{ keluarga : village_id
  keluarga ||--o{ penduduk : keluarga_id
  penduduk ||--o{ temuan_mutu : penduduk_id
  penduduk ||--o{ kasus_data : penduduk_id
  villages ||--o{ sdgs_assessments : village_id
  villages ||--o{ village_index_assessments : village_id
  village_ranking_snapshots ||--o{ village_rankings : snapshot_id
```

NIK, nomor KK, nomor dokumen, dan kunci API disimpan sebagai teks AES-256. Pencarian NIK dan KK memakai sidik HMAC-SHA-256 yang dihitung dengan `APP_KEY`, sehingga sidiknya berbeda pada setiap pemasangan. Foreign key `village_id` menghubungkan dua basis data. Bila keduanya harus dihapus, hapus basis data operasional lebih dahulu.
