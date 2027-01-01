# Community Data Quality

Modul ini memeriksa data penduduk, menghitung skor mutu, mencari dugaan data ganda, dan mengelola perbaikannya. Skor mutu adalah ukuran internal aplikasi.

```mermaid
flowchart LR
  A[Formulir, impor, OpenSID] --> B{Aturan pasti}
  B -->|melanggar| X[Ditolak saat disimpan]
  B -->|lolos| C[Data penduduk]
  C --> D[Validasi bertingkat]
  D --> E[Skor enam dimensi]
  C --> F[Dugaan duplikat]
  D --> G[Kasus]
  F --> G
  G --> H[Usulan koreksi]
  H --> I{Disetujui orang lain}
  I -->|ya| J[Data diperbarui dan diaudit]
  I -->|tidak| G
```

## Skor

| Dimensi | Bobot bawaan |
|---|---|
| Kelengkapan | 25 |
| Akurasi | 20 |
| Konsistensi | 20 |
| Keunikan | 15 |
| Validitas | 10 |
| Kemutakhiran | 10 |

Skor adalah jumlah skor dimensi dikali bobotnya, dibagi bobot dimensi yang terukur. Nilai 90 ke atas berarti sangat baik, 80 baik, 70 cukup, 60 kurang, dan di bawah 60 kritis. Akurasi hanya diukur dari data yang pernah dicocokkan dengan dokumen atau sumber berwenang. Dimensi yang belum terukur tidak dihitung sebagai nol maupun sempurna, dan kelas baru diberikan bila sedikitnya 60 persen bobot terukur. Bobot dapat diubah administrator.

## Pemeriksaan NIK

NIK wajib berisi 16 angka dan unik di satu desa. Pola tanggal lahir, jenis kelamin, dan wilayah pada NIK hanya menghasilkan temuan, bukan penolakan, karena wilayah dapat berubah setelah NIK terbit. Aplikasi tidak terhubung ke Dukcapil, sehingga NIK yang lolos belum tentu benar terdaftar.

## Dugaan duplikat

Kemiripan nama memakai rata-rata [Jaro-Winkler](https://en.wikipedia.org/wiki/Jaro%E2%80%93Winkler_distance) dan [Levenshtein](https://en.wikipedia.org/wiki/Levenshtein_distance) setelah gelar dan ejaan umum dinormalkan. Bobot parameternya adalah nama 30, tanggal lahir 22, nama ibu 12, tempat lahir 8, nama ayah 8, KK 8, jenis kelamin 5, alamat 4, dan hubungan keluarga 3. Skor 88 ke atas berkategori tinggi, 75 sedang, dan 60 rendah. Kategori identik hanya diberikan bila NIK sama. Pembanding yang sedikit membatasi skor di bawah 75. Bobot dan ambang ini adalah pilihan rancangan yang belum dikalibrasi dengan data desa sungguhan.

Aplikasi tidak pernah menggabungkan atau menghapus data secara otomatis. Petugas membandingkan dua data berdampingan dan mencatat keputusannya.

## Kasus

Kasus bergerak dari Open, Assigned, In Review, Waiting for Evidence, Proposed Correction, Approved atau Rejected, Resolved, sampai Closed. Pengusul koreksi tidak dapat menyetujui usulannya sendiri. Koreksi yang harus dilakukan di OpenSID atau Dukcapil masuk daftar tindak lanjut dan tidak ditulis ke sistem tersebut.

![Dasbor kualitas data](../screenshots/08-data-quality.png)

![Perbandingan dugaan duplikat](../screenshots/09-duplicate-detection.png)

![Kasus kualitas data](../screenshots/10-quality-case.png)
