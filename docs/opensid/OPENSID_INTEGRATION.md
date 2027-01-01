# Integrasi OpenSID

OpenSID hanya dibaca. Aplikasi menolak akun basis data yang memiliki hak tulis. Langkah membuat akun baca dan susunan dua XAMPP ada di [KONFIGURASI_OPENSID.md](KONFIGURASI_OPENSID.md).

```mermaid
flowchart LR
  O[(OpenSID)] -->|SELECT| A[Agregat, aparatur, surat, inventaris, pembangunan]
  O -->|SELECT, bila diizinkan| B[NIK, nama, kelahiran, orang tua, alamat]
  A --> C[Pemetaan dan sinkronisasi]
  B --> D[Rekonsiliasi]
  D -->|sama| E[Tandai terhubung]
  D -->|berbeda| F[Kasus kualitas data]
  F --> G[Daftar koreksi untuk dikerjakan di OpenSID]
```

Rekonsiliasi data perorangan mati secara bawaan. Administrator harus mengaktifkannya dan menuliskan dasar otorisasi, misalnya nomor surat kepala desa. Kode desa pada OpenSID dicocokkan dengan kode Kemendagri lebih dahulu, sehingga data desa lain tidak terbaca. Data yang berbeda menjadi kasus dan tidak ditimpa.

Pengujian memakai definisi tabel asli OpenSID 2607.0.1 dengan data rekaan pada MySQL 8.0. Pada v1.0.0, tabel yang sama juga diuji pada MariaDB 10.11. OpenSID yang sedang dipakai desa belum pernah dicoba. Uji lebih dahulu pada salinan basis datanya.

![Integrasi OpenSID](../screenshots/11-opensid-integration.png)
