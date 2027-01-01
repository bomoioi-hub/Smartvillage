# SDGs Desa

## Dua instrumen

| Kode | Tujuan | Indikator terisi | Dasar |
|---|---|---|---|
| `SDGS-2020` | 18 | 115 | [Permendesa PDTT Nomor 21 Tahun 2020](https://peraturan.bpk.go.id/Details/199685/permendesa-pdtt-no-21-tahun-2020) |
| `SDGS-2025` | 17 dalam empat pilar | Belum ada | [Permendesa PDT Nomor 13 Tahun 2025](https://peraturan.go.id/files/permendespdt-no-13-tahun-2025.pdf), Pasal 106 dan 107 |

Permintaan awal menyebut 18 tujuan. Peraturan tahun 2025 menyusun 17 tujuan dalam empat pilar, sehingga kedua instrumen disediakan. Lampiran indikator peraturan 2025 belum berhasil dibaca, jadi indikatornya tidak dikarang. Administrator dapat menambahkannya atau menyalin indikator dari instrumen lama lalu menyesuaikannya.

Indikator dan target instrumen 2020 ditranskripsi dari lampiran [Rancangan Peraturan Bupati Cirebon tentang RPJM Desa dan RKP Desa](https://jdih.cirebonkab.go.id/storage/app/uploads/public/rap/erb/up_/raperbup_rpjmdesa_dan_rkpdesa_6_agust_2025.pdf), yaitu sumber sekunder. Tujuan ke-18 belum memiliki indikator yang terverifikasi.

## Rumus internal

Rumus skor resmi yang terbuka tidak ditemukan, sehingga aplikasi memakai rumus sendiri dan selalu menandainya "Skor internal, bukan skor resmi". Indikator yang makin besar makin baik dihitung sebagai nilai dibagi target, dibatasi 100. Indikator yang makin kecil makin baik dihitung dari jarak nilai terhadap batas terburuk. Indikator ada atau tidak bernilai 100 atau 0. Skor tujuan adalah rata-rata tertimbang indikator yang terisi, dan skor desa adalah rata-rata tertimbang tujuan.

Indikator kosong tidak dianggap nol. Persentase isian ditampilkan di samping skor, dan skor internal baru berstatus final bila seluruh indikator yang berlaku terisi dan terverifikasi.

```mermaid
flowchart LR
  A[Pilih instrumen dan tahun] --> B[Isi manual atau otomatis dari modul]
  B --> C[Lampirkan bukti]
  C --> D[Ajukan verifikasi]
  D --> E{Verifikator}
  E -->|setuju| F[Terverifikasi]
  E -->|perbaikan| B
  F --> G[Peringkat, dasbor, laporan, rekomendasi]
```

Pengaju tidak dapat memverifikasi penilaiannya sendiri. Skor resmi dari pemerintah dimasukkan sebagai jenis tersendiri dan tidak dicampur dengan skor internal.

![Dasbor SDGs Desa](../screenshots/12-sdgs-dashboard.png)

![Penilaian delapan belas tujuan](../screenshots/13-sdgs-18-goals.png)
