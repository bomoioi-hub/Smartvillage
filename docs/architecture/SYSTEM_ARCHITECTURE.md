# Arsitektur

Dokumen ini melengkapi [ARCHITECTURE.md](../../ARCHITECTURE.md) di akar repositori, yang menjelaskan mesin modul dan alasan rancangannya.

## Arsitektur sistem

```mermaid
flowchart TB
  U[Peramban petugas dan warga] --> W[Laravel 13]
  X[Aplikasi lain] -->|REST API dan token| W
  I[Perangkat IoT] -->|token perangkat| W
  W --> MA[(smart_village_master)]
  W --> OP[(smart_village_operations)]
  W -.->|hanya SELECT| OS[(OpenSID)]
  W -->|HTTPS, GET| BM[BMKG]
  W -->|HTTPS, GET, kunci API| BP[BPS WebAPI]
  W -->|127.0.0.1| PY[Layanan analitik Python]
  J[Penjadwal] --> W
```

## Ekosistem data

```mermaid
flowchart LR
  WIL[Master wilayah] --> REG[Registrasi desa]
  REG --> PEN[Penduduk dan keluarga]
  OS[OpenSID] -.-> PEN
  PEN --> CDQ[Community Data Quality]
  PEN --> SDG[SDGs Desa]
  MOD[Pertanian, BUMDes, Posyandu, MBG, IoT, pembangunan] --> SDG
  IMP[Impor data resmi] --> IDX[IDM dan Indeks Desa]
  SDG --> RNK[Pemeringkatan]
  IDX --> RNK
  CDQ --> RNK
  SDG --> ADV[AI Village Advisor]
  IDX --> ADV
  CDQ --> ADV
  ADV --> SIM[Simulasi pembangunan]
  RNK --> GIS[Peta status dan dasbor]
  SIM --> LAP[Laporan]
```

Keterkaitan modul ekonomi dan layanan dengan SDGs bersifat terbatas pada indikator yang memang dapat dihitung dari data aplikasi. Indikator lain diisi petugas beserta sumbernya. Daftar pemetaannya ada pada menu SDGs Desa, Pemetaan indikator.

## Pemisahan antardesa

```mermaid
flowchart LR
  A[Pengguna] --> R{Cakupan peran}
  R -->|desa| D1[Satu desa]
  R -->|kecamatan, kabupaten, provinsi| D2[Desa dalam jalur wilayah]
  R -->|nasional| D3[Seluruh desa terdaftar]
  D1 --> S[Penyaring global village_id]
  D2 --> S
  D3 --> S
  S --> DB[(Tabel operasional)]
```

Bila cakupan tidak dapat ditentukan, kueri mengembalikan data kosong. Peringkat menghitung semua desa bernilai valid, tetapi skor internal desa di luar kewenangan pembaca tidak dikirim ke peramban sampai hasilnya diterbitkan.

## Modul baru pada v1.2.0

| Modul | Tugas |
|---|---|
| `wilayah` | Master wilayah, versi referensi, dan registrasi desa |
| `kependudukan` | Penduduk, keluarga, dokumen, riwayat, dan impor |
| `kualitas` | Validasi, skor mutu, duplikasi, dan kasus |
| `sdgs` | Instrumen, penilaian, bukti, dan verifikasi SDGs Desa |
| `indeks` | IDM historis dan Indeks Desa |
| `peringkat` | Peringkat langsung dan hasil tersimpan |
| `perencanaan` | Rekomendasi dan simulasi |
| `integrasi` | Konektor API, sinkronisasi, impor, dan konflik |

## Modul dan layanan baru pada v2.0.0

| Modul atau layanan | Tugas |
|---|---|
| `administrasi` | Surat, buku administrasi, produk hukum, disposisi, aset, tanah, dan usulan perubahan penduduk |
| `hukum` | Basis regulasi berversi, pencarian pasal, dan pemeriksaan rancangan peraturan |
| `peringatan` | Aturan ambang, insiden, eskalasi, dan Pusat Komando |
| `literasi` | Perpustakaan, guru, anak putus sekolah, beasiswa, dan pendidikan nonformal |
| `partisipasi` | Survei, usulan warga, dan musyawarah |
| `MfaService` | Verifikasi dua langkah dan kode cadangan |
| `WebhookService` dan `OpenApi` | Pengiriman bertanda tangan dan spesifikasi API |
| `BackupService::ujiPulih` | Pemulihan percobaan ke basis data sementara |

## Aplikasi web yang dapat dipasang

Service worker menyimpan berkas tampilan dan halaman portal yang pernah dibuka. Halaman setelah masuk tidak disimpan karena dapat memuat data pribadi. Tanpa jaringan, pengguna melihat salinan halaman publik atau pemberitahuan luring. Formulir memerlukan jaringan, sehingga tidak ada antrean data yang dapat hilang atau bertabrakan.

## Alur surat

```mermaid
stateDiagram-v2
  [*] --> Diajukan: warga atau loket
  Diajukan --> Diverifikasi: petugas menyatakan sesuai
  Diajukan --> Ditolak: petugas memberi alasan
  Diverifikasi --> Terbit: pejabat lain menyetujui
  Diverifikasi --> Ditolak: pejabat memberi alasan
  Terbit --> Dibatalkan: pejabat memberi alasan
```
