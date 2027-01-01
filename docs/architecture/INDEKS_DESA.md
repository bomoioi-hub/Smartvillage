# Indeks Desa

## Dasar dan rumus

Metodologi mengikuti [Permendesa PDTT Nomor 9 Tahun 2024](https://peraturan.bpk.go.id/Details/307189/permendesa-pdtt-no-9-tahun-2024). Instrumennya terdiri atas 6 dimensi, 48 indikator, dan 127 pertanyaan dengan skor maksimum 635. Nilai adalah jumlah skor dibagi 635 dikali 100.

| Dimensi | Skor maksimum |
|---|---|
| Layanan Dasar | 170 |
| Sosial | 85 |
| Ekonomi | 160 |
| Lingkungan | 90 |
| Aksesibilitas | 50 |
| Tata Kelola Pemerintahan Desa | 80 |

| Status, Pasal 26 | Batas bawah |
|---|---|
| Mandiri | 79,63 |
| Maju | 69,35 |
| Berkembang | 57,39 |
| Tertinggal | 49,49 |
| Sangat tertinggal | di bawah 49,49 |

```mermaid
flowchart LR
  Q[127 pertanyaan, skor 1 sampai 5] --> D[6 dimensi]
  D --> N[Jumlah / 635 x 100]
  N --> P[Ambang Pasal 26]
  P --> S[Status desa]
  S --> V[Verifikasi]
```

Nilai dan status baru keluar bila seluruh pertanyaan terisi. Setiap penilaian menyimpan salinan metodologinya, sehingga hasil lama tidak berubah ketika ambang atau instrumen diperbarui. Pasal 36 mengatur bahwa desa berstatus Mandiri menurut IDM 2024 tetap berstatus Mandiri sampai 2026. Aplikasi tidak menerapkan ketentuan peralihan ini secara otomatis, jadi status resmi tetap mengikuti keputusan menteri.

## Kejanggalan pada naskah sumber

Beberapa bagian lampiran tidak konsisten dan ditranskripsi dengan catatan. Skor maksimum indikator 34 dan 37 tertulis 20 dan 25, sedangkan jumlah pertanyaannya menghasilkan 25 dan 20. Keterangan jarak pada indikator 5, pilihan pada indikator 10, 28, 29, dan 30, serta 15 skor pilihan yang tidak tercetak juga perlu dicocokkan dengan kuesioner resmi. Catatan setiap butir tersimpan bersama instrumen di `database/data/referensi/indeks_desa.php`.

## Data nasional 2026

Menurut [salinan sekunder Kepmendesa Nomor 728 Tahun 2026](https://www.ainamulyana.com/2026/11/kepmendesa-nomor-728-tahun-2026-tentang-status-desa.html), terdapat 23.409 desa Mandiri, 23.098 Maju, 19.145 Berkembang, 4.647 Tertinggal, dan 4.961 Sangat Tertinggal. Enam desa belum memenuhi kriteria. Angka ini tidak ditanamkan pada aplikasi. Data per desa dapat dimuat melalui Impor Data Resmi.

![Indeks Desa](../screenshots/15-indeks-desa.png)
