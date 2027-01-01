# Master wilayah nasional

## Sumber dan keterbatasannya

Referensi bawaan mengikuti [Keputusan Menteri Dalam Negeri Nomor 300.2.2-2430 Tahun 2025](https://ditjenbinaadwil.kemendagri.go.id/peraturan/keputusan-menteri-dalam-negeri-300.2.2-2430-2025-228). Berkas datanya berasal dari [transkripsi komunitas cahyadsn/wilayah](https://github.com/cahyadsn/wilayah) berlisensi MIT, bukan umpan data langsung dari Kemendagri. Cocokkan kode dengan salinan keputusan sebelum dipakai untuk keperluan resmi.

Paket itu memuat 75.252 desa dan 14 desa adat. Jumlah keduanya, yaitu 75.266, sama dengan jumlah desa pada penetapan status desa tahun 2026. Kecocokan jumlah ini tidak membuktikan setiap baris bebas salah ketik. Kode BPS tidak tersedia dalam paket dan diisi melalui impor tersendiri.

## Hierarki

```mermaid
flowchart LR
  P["Provinsi (12)"] --> K["Kabupaten atau kota (12.07)"] --> C["Kecamatan (12.07.26)"] --> D["Desa atau kelurahan (12.07.26.2005)"] --> S[Dusun, RW, RT]
```

## Memperbarui referensi

Berkas dimuat ke tahap pratinjau, diperiksa, lalu diterapkan oleh administrator. Pratinjau menampilkan data baru, berubah, dan tidak lagi tercantum. Wilayah yang hilang dari referensi dinonaktifkan, tidak dihapus, sehingga riwayat desa tetap utuh. Setiap penerapan mencatat versi, sumber, dan petugasnya.

```bash
php artisan sv:wilayah             # pratinjau
php artisan sv:wilayah --terapkan  # langsung diterapkan
```

## Registrasi desa

```mermaid
stateDiagram-v2
  [*] --> Draft
  Draft --> Menunggu_verifikasi
  Menunggu_verifikasi --> Perlu_perbaikan
  Perlu_perbaikan --> Menunggu_verifikasi
  Menunggu_verifikasi --> Disetujui
  Menunggu_verifikasi --> Ditolak
  Disetujui --> Nonaktif
```

Desa dipilih dari master wilayah, sehingga nama dan kodenya tidak diketik. Satu wilayah hanya dapat memiliki satu pengajuan yang masih berlaku, dan aturan ini dijaga oleh indeks unik pada basis data.

![Master wilayah](../screenshots/04-master-wilayah.png)

![Registrasi desa](../screenshots/05-registrasi-desa.png)
