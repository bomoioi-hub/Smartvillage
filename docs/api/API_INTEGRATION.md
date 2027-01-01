# API Integration Hub

```mermaid
sequenceDiagram
  participant J as Penjadwal
  participant H as API Integration Hub
  participant G as Layanan pemerintah
  participant P as Petugas
  J->>H: Pekerjaan jatuh tempo
  H->>H: Periksa batas laju dan pemutus sirkuit
  H->>G: GET melalui HTTPS
  G-->>H: JSON
  H->>H: Petakan kolom dan validasi
  H->>P: Pratinjau dan konflik
  P->>H: Setujui
  H->>H: Terapkan dan catat log
```

## Perlindungan

Permintaan hanya memakai HTTPS ke alamat IP publik, tanpa mengikuti pengalihan. Balasan dibatasi 8 MB. Lima kegagalan berturut-turut menghentikan konektor selama 10 menit. Percobaan ulang memakai jeda, dan batas laju diatur untuk setiap penyedia. Kunci API disimpan terenkripsi, tidak ditampilkan kembali, serta tidak ditulis ke log atau pesan galat. Bila host penyedia diganti, kuncinya dihapus supaya tidak terkirim ke pihak lain.

## Mengaktifkan konektor

Buka API Integration Hub, tekan Uji koneksi, lalu Aktifkan. Untuk BPS, daftarkan kunci di [portal pengembang BPS](https://webapi.bps.go.id/developer/) dan simpan pada kartu BPS. Kode BPS provinsi harus terisi pada master wilayah. Penjadwal memeriksa pekerjaan setiap 30 menit dan hanya menjalankan yang sudah jatuh tempo.

```bash
php artisan sv:sinkron-api
```

## Impor data resmi

Berkas CSV atau Excel memerlukan kolom kode desa dan nilai. Kolom tahun dan status bersifat pilihan. Sistem mencocokkan kode Kemendagri, menghitung ulang status dari nilai, dan menandai perbedaannya sebagai konflik. Data lama tidak ditimpa sebelum petugas memilih nilai yang dipakai.

Daftar sumbernya ada di [API_CATALOG.md](API_CATALOG.md). REST API milik aplikasi ini dijelaskan pada [API.md](API_DOCUMENTATION.md).

![Pengelolaan API](../screenshots/21-api-management.png)

![Sinkronisasi API](../screenshots/22-api-synchronization.png)
