# Indeks Desa Membangun

IDM diatur oleh [Permendesa PDTT Nomor 2 Tahun 2016](https://peraturan.bpk.go.id/Download/142786/Permendesa%20Nomor%202%20Tahun%202016.pdf). Peraturan itu dicabut oleh Pasal 37 [Permendesa PDTT Nomor 9 Tahun 2024](https://peraturan.bpk.go.id/Details/307189/permendesa-pdtt-no-9-tahun-2024). Karena itu IDM pada aplikasi hanya dipakai untuk data sampai tahun 2024, dan status terbaru memakai [Indeks Desa](INDEKS_DESA.md).

IDM adalah rata-rata Indeks Ketahanan Sosial, Indeks Ketahanan Ekonomi, dan Indeks Ketahanan Lingkungan.

| Status | Nilai |
|---|---|
| Mandiri | lebih dari 0,8155 |
| Maju | lebih dari 0,7072 sampai 0,8155 |
| Berkembang | lebih dari 0,5989 sampai 0,7072 |
| Tertinggal | lebih dari 0,4907 sampai 0,5989 |
| Sangat tertinggal | sampai 0,4907 |

```mermaid
flowchart LR
  S[IKS] --> R[Rata-rata]
  E[IKE] --> R
  L[IKL] --> R
  R --> A[Ambang 2016] --> T[Status historis]
```

Nilai tepat pada ambang masuk status yang lebih rendah, dan perilaku ini diuji otomatis. Nilai IDM dan Indeks Desa memakai skala berbeda, sehingga aplikasi tidak menggabungkannya dalam satu peringkat atau perhitungan kenaikan. Skor resmi dapat diimpor dari CSV atau Excel.

![IDM historis](../screenshots/14-idm-dashboard.png)
