# Rekomendasi dan simulasi

## Rekomendasi

```mermaid
flowchart LR
  A[Skor terbaru] --> B[Hitung kesenjangan]
  B --> C[Urutkan menurut dampak]
  C --> D[Contoh kegiatan umum]
  D --> E{Keputusan petugas}
  E --> F[Diterima]
  E --> G[Ditunda]
  E --> H[Ditolak dengan alasan]
```

Setiap usulan memuat masalah, nilai saat ini, target, alasan, sumber data, tingkat keyakinan, dan hal yang perlu diverifikasi. Anggaran tidak diperkirakan karena memerlukan rencana anggaran biaya setempat. Contoh kegiatannya umum dan perlu disesuaikan dalam musyawarah desa. Menyusun ulang rekomendasi tidak menghapus keputusan petugas.

## Simulasi

```mermaid
flowchart LR
  A[Penilaian asal] --> B[Pilih target dan jangka 1, 3, atau 5 tahun]
  B --> C[Ubah nilai indikator]
  C --> D[Rumus penilaian yang sama]
  D --> E[Nilai dan status akhir]
  E --> F[Lintasan tahunan]
```

Simulasi memakai rumus penilaian yang sama dan tidak mengubah penilaian asal. Bila status sasaran dipilih, aplikasi mengusulkan perubahan indikator sampai ambang tercapai. Nilainya dapat sedikit melampaui ambang karena pilihan jawaban instrumen berjenjang. Hasilnya menjawab "berapa skornya bila target ini tercapai", bukan memperkirakan apakah target akan tercapai.

![Rekomendasi](../screenshots/19-ai-recommendation.png)

![Simulasi](../screenshots/20-scenario-simulation.png)
