# Pemeringkatan desa

Peringkat dihitung untuk tingkat nasional, provinsi, kabupaten, kecamatan, kawasan, dan kelompok pembanding. Dasarnya dapat berupa Indeks Desa, IDM, SDGs, atau kualitas data, termasuk satu dimensi atau satu tujuan.

```mermaid
flowchart LR
  A[Penilaian terverifikasi] --> B{Metodologi, tahun, dan jenis skor sama}
  B -->|ya| C[Urutkan]
  B -->|tidak| X[Tidak dibandingkan]
  C --> D[Peringkat dan posisi seri]
  D --> E[Bandingkan dengan tahun lalu]
  E --> F[Simpan hasil]
  F --> G[Terbitkan]
```

Desa tanpa nilai valid tidak ikut diperingkat dan tidak diberi nilai nol. Skor yang sama mendapat peringkat yang sama, lalu nomor berikutnya dilompati, misalnya 1, 2, 2, 4. Perbandingan skor memakai ketelitian empat angka desimal.

Skor resmi dan skor internal tidak pernah dicampur. Hasil yang disimpan menjadi potret dan tidak berubah walaupun penilaian kemudian diperbaiki. Skor internal desa di luar kewenangan pembaca ditampilkan hanya sebagai rekap bila jumlah desanya sedikitnya lima, sampai hasil itu diterbitkan.

Peringkat nasional pada aplikasi berarti peringkat di antara desa yang datanya ada pada pemasangan tersebut. Jumlah desa pembanding selalu ditampilkan supaya tidak terbaca sebagai peringkat resmi seluruh Indonesia.

![Peringkat nasional](../screenshots/17-ranking-nasional.png)
