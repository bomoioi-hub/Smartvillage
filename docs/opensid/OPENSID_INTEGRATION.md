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

## Pemeriksaan, pratinjau, dan pembatalan

Tombol Simpan dan uji memeriksa tabel, kolom, versi, serta hak akun. Hak tulis yang diberikan lewat peran MySQL juga ditolak. Pratinjau menjalankan impor sungguhan di dalam transaksi lalu membatalkannya, sehingga jumlah yang ditampilkan sama dengan hasil impor sebenarnya. Setelah impor, keadaan setiap baris dicatat. Batalkan impor mengembalikan sinkronisasi terakhir, kecuali baris yang sesudahnya diubah petugas. Baris itu dibiarkan dan jumlahnya dilaporkan.

Aplikasi tidak pernah menulis ke basis data OpenSID. Sinkronisasi dua arah tidak dibuat karena memerlukan API tulis yang didukung OpenDesa. Koreksi dikerjakan petugas di OpenSID dari daftar yang disediakan.

## Mencoba dengan simulator

```bash
OPENSID_UJI_SANDI=kata-sandi-uji php scripts/pengembang/siapkan-uji-opensid.php --simulasi
```

Perintah ini membuat basis data `opensid_uji` berisi 19 tabel sederhana dan penduduk rekaan, lengkap dengan akun baca `uji_baca`. Tabelnya disusun sendiri menurut kebutuhan konektor dan bukan salinan skema OpenSID. Simulator menguji alur aplikasi, bukan kecocokan dengan rilis OpenSID tertentu.

## Keadaan pengujian

Pada seri v1, konektor diuji dengan definisi tabel OpenSID 2607.0.1 dan data rekaan. Pada v2, seluruh tes konektor dijalankan dengan simulator. Jalur HTTP diuji dengan balasan tiruan. OpenSID yang dipakai desa belum pernah dihubungkan, jadi mulailah dengan salinan basis datanya.

![Integrasi OpenSID](../screenshots/11-opensid-integration.png)
