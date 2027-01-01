<p align="center"><img src="public/aset/ikon.svg" width="96" alt="Logo Smart Village AI"></p>
<h1 align="center">SmartVillage AI</h1>
<p align="center"><strong>Versi 2.0.0-alpha.1, Next Generation</strong><br>Intelligent and Integrated Village Governance Ecosystem</p>
<p align="center">Institusi penggagas awal: <strong>UNIVERSITAS SUMATERA UTARA (USU)</strong></p>

| Inisiator awal | Institusi |
|---|---|
| Dr. Fauzan Nur Ahmadi, S.Kom., M.Cs. | Universitas Sumatera Utara |
| Prof. Dr. Syahril Efendi, S.Si., M.I.T. | Universitas Sumatera Utara |
| Prof. Dr. Tamrin, M.Sc. | Universitas Sumatera Utara |

![Dasbor nasional](docs/screenshots/02-dashboard.png)

> **Pra-rilis.** Versi ini ditujukan untuk percobaan dengan data rekaan. Pemasangan utuh di Windows, OpenSID yang dipakai desa, perangkat IoT fisik, dan uji penetrasi independen belum dilakukan. Rilis yang lebih lama, v1.2.2, tetap tersedia.

## Deskripsi

Smart Village AI merupakan platform ekosistem desa cerdas yang dikembangkan untuk mendukung transformasi digital pemerintahan desa melalui integrasi sistem informasi, kecerdasan buatan, pengendalian kualitas data masyarakat, pengukuran SDGs Desa, Indeks Desa, serta pengambilan keputusan berbasis data. Aplikasi membaca [OpenSID](https://github.com/OpenSID/OpenSID) tanpa mengubah datanya, dan berjalan di komputer sendiri tanpa layanan cloud berbayar.

## Visi

Membangun ekosistem desa cerdas terintegrasi berbasis data, kecerdasan buatan, interoperabilitas, dan pengendalian kualitas data masyarakat.

## Misi

Menyatukan data desa yang sumbernya dapat ditelusuri, menjaga mutunya melalui pemeriksaan berjenjang, mengukur pembangunan dengan metodologi yang berlaku, dan membantu perangkat desa menyusun prioritas tanpa menggantikan keputusan mereka.

## Keunggulan

Setiap skor menyimpan sumber, tahun, dan metodologinya. Skor resmi dan skor internal selalu dipisahkan. Data kosong ditampilkan sebagai belum tersedia, bukan nol. Verifikasi dilakukan oleh orang yang berbeda dari pengaju, dan data ganda tidak pernah digabung otomatis.

## Yang baru pada versi 2

Administrasi desa kini mencakup 12 templat surat dengan persetujuan dua orang, kode QR, serta 23 buku administrasi. Village Legal Intelligence mencari pasal dan memeriksa rancangan peraturan desa dengan kutipan yang dapat ditelusuri. Peringatan dini, Pusat Komando, perpustakaan, survei, dan usulan warga menjadi modul baru. Akun dilindungi verifikasi dua langkah, sedangkan cadangan dapat diuji pulih tanpa menyentuh data aktif. Daftar lengkapnya ada pada [catatan rilis](docs/releases/RELEASE_NOTES_V2.0.0-ALPHA.1.md).

<table>
<tr>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/30-pusat-komando.png"><img src="docs/screenshots/30-pusat-komando.png" alt="Pusat Komando"></a><br><sub>Pusat Komando</sub></td>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/31-surat-desa.png"><img src="docs/screenshots/31-surat-desa.png" alt="Pelayanan surat"></a><br><sub>Pelayanan surat</sub></td>
</tr>
<tr>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/33-naskah-hukum.png"><img src="docs/screenshots/33-naskah-hukum.png" alt="Pemeriksaan rancangan peraturan"></a><br><sub>Pemeriksaan rancangan peraturan</sub></td>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/42-partisipasi-warga.png"><img src="docs/screenshots/42-partisipasi-warga.png" alt="Partisipasi warga"></a><br><sub>Partisipasi warga</sub></td>
</tr>
</table>

## Arsitektur

Aplikasi berupa satu proyek Laravel modular dengan dua basis data MySQL 8 dan layanan Python lokal yang bersifat pilihan. Penjelasannya ada di [docs/architecture/SYSTEM_ARCHITECTURE.md](docs/architecture/SYSTEM_ARCHITECTURE.md).

## Diagram ekosistem

```mermaid
flowchart LR
  WIL[Master wilayah] --> PEN[Penduduk]
  OS[OpenSID, hanya baca] -.-> PEN
  PEN --> CDQ[Kualitas data]
  PEN --> SDG[SDGs Desa]
  MOD[Modul pelayanan dan ekonomi] --> SDG
  API[API dan impor resmi] --> IDX[IDM dan Indeks Desa]
  SDG --> RNK[Peringkat]
  IDX --> RNK
  CDQ --> RNK
  RNK --> ADV[AI Village Advisor]
  ADV --> SIM[Simulasi]
  SIM --> LAP[Peta, dasbor, laporan]
```

## Teknologi

| Bagian | Teknologi |
|---|---|
| Aplikasi | Laravel 13, PHP 8.3 |
| Basis data | MySQL 8 |
| Tampilan | Bootstrap 5, Chart.js, Leaflet, DataTables |
| Analitik | FastAPI dan scikit-learn, lokal |

## Master wilayah nasional

Referensi mengikuti Keputusan Menteri Dalam Negeri Nomor 300.2.2-2430 Tahun 2025 melalui transkripsi komunitas. Lihat [docs/architecture/MASTER_WILAYAH.md](docs/architecture/MASTER_WILAYAH.md).

## Community Data Quality

Enam dimensi mutu, dugaan duplikat, dan kasus perbaikan dijelaskan di [docs/architecture/DATA_QUALITY.md](docs/architecture/DATA_QUALITY.md).

## SDGs Desa

Tersedia instrumen 18 tujuan tahun 2020 dan kerangka 17 tujuan tahun 2025. Lihat [docs/architecture/SDGS_DESA.md](docs/architecture/SDGS_DESA.md).

## IDM

Indeks Desa Membangun disimpan sebagai data historis sampai 2024. Lihat [docs/architecture/IDM.md](docs/architecture/IDM.md).

## Indeks Desa

Perhitungan mengikuti Permendesa PDTT Nomor 9 Tahun 2024. Lihat [docs/architecture/INDEKS_DESA.md](docs/architecture/INDEKS_DESA.md).

## Automatic Village Ranking

Peringkat hanya membandingkan desa dengan metodologi, tahun, dan jenis skor yang sama. Lihat [docs/architecture/VILLAGE_RANKING.md](docs/architecture/VILLAGE_RANKING.md).

## AI Village Advisor

Rekomendasi dan simulasi disusun dengan aturan yang dapat ditelusuri. Lihat [docs/ai/AI_RECOMMENDATION.md](docs/ai/AI_RECOMMENDATION.md) dan [docs/ai/AI_DOCUMENTATION.md](docs/ai/AI_DOCUMENTATION.md).

## API Integration Hub

Konektor BMKG dan BPS serta impor data resmi dijelaskan di [docs/api/API_INTEGRATION.md](docs/api/API_INTEGRATION.md). Status setiap sumber ada di [docs/api/API_CATALOG.md](docs/api/API_CATALOG.md).

## OpenSID

Integrasinya satu arah dan hanya membaca. Perbandingan fungsi keduanya, termasuk aspek yang lebih matang pada OpenSID, ada di [SMARTVILLAGE_VS_OPENSID.md](docs/SMARTVILLAGE_VS_OPENSID.md). Lihat [docs/opensid/OPENSID_INTEGRATION.md](docs/opensid/OPENSID_INTEGRATION.md).

## GIS

Peta desa dan peta status dijelaskan di [docs/architecture/GIS.md](docs/architecture/GIS.md).

## Portal publik desa

Setiap desa memiliki halaman publik berisi profil, berita, agenda, layanan, statistik, transparansi anggaran, pasar desa, peta, dan pengaduan. Data penduduk hanya tampil sebagai jumlah.

![Beranda desa](docs/screenshots/29-beranda-desa.png)

## Portal Berita Desa

Halaman `/berita` menggabungkan berita dan pengumuman terbit dari semua desa aktif, dengan kategori, pencarian, saringan desa, dan RSS. Halaman ini dapat dibaca tanpa akun dan menjadi halaman utama (`/`) bila aplikasi melayani lebih dari satu desa. Daftar desa tersedia di `/desa`. Bila hanya ada satu desa aktif, halaman utama langsung menuju beranda desa itu. Lihat [docs/architecture/PORTAL_BERITA.md](docs/architecture/PORTAL_BERITA.md).

![Portal Berita Desa](docs/screenshots/28-portal-berita.png)

## Multi-tenant

Satu pemasangan melayani banyak desa. Setiap akun hanya membaca desa dalam kewenangannya.

## Keamanan

NIK, nomor KK, dan kunci API dienkripsi. Lihat [docs/security/SECURITY_GUIDE.md](docs/security/SECURITY_GUIDE.md) dan [cara melaporkan kerentanan](SECURITY.md).

## Tangkapan layar

Semua gambar diambil dari aplikasi v2.0.0-alpha.1 yang berjalan dengan data rekaan. Angkanya bukan data desa sungguhan. Klik gambar untuk memperbesar, dan lihat [seluruh tangkapan layar](docs/screenshots/SCREENSHOTS.md) pada satu halaman.

<table>
<tr>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/01-login.png"><img src="docs/screenshots/01-login.png" alt="Halaman masuk"></a><br><sub>Halaman masuk</sub></td>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/02-dashboard.png"><img src="docs/screenshots/02-dashboard.png" alt="Dasbor nasional"></a><br><sub>Dasbor nasional</sub></td>
</tr>
<tr>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/03-about-usu.png"><img src="docs/screenshots/03-about-usu.png" alt="Tentang aplikasi dan USU"></a><br><sub>Tentang aplikasi dan USU</sub></td>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/04-master-wilayah.png"><img src="docs/screenshots/04-master-wilayah.png" alt="Master wilayah"></a><br><sub>Master wilayah</sub></td>
</tr>
<tr>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/05-registrasi-desa.png"><img src="docs/screenshots/05-registrasi-desa.png" alt="Registrasi desa"></a><br><sub>Registrasi desa</sub></td>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/06-form-penduduk.png"><img src="docs/screenshots/06-form-penduduk.png" alt="Formulir penduduk"></a><br><sub>Formulir penduduk</sub></td>
</tr>
<tr>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/07-data-keluarga.png"><img src="docs/screenshots/07-data-keluarga.png" alt="Data keluarga"></a><br><sub>Data keluarga</sub></td>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/08-data-quality.png"><img src="docs/screenshots/08-data-quality.png" alt="Kualitas data"></a><br><sub>Kualitas data</sub></td>
</tr>
<tr>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/09-duplicate-detection.png"><img src="docs/screenshots/09-duplicate-detection.png" alt="Dugaan duplikat"></a><br><sub>Dugaan duplikat</sub></td>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/10-quality-case.png"><img src="docs/screenshots/10-quality-case.png" alt="Kasus kualitas data"></a><br><sub>Kasus kualitas data</sub></td>
</tr>
<tr>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/11-opensid-integration.png"><img src="docs/screenshots/11-opensid-integration.png" alt="Integrasi OpenSID"></a><br><sub>Integrasi OpenSID</sub></td>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/12-sdgs-dashboard.png"><img src="docs/screenshots/12-sdgs-dashboard.png" alt="Dasbor SDGs Desa"></a><br><sub>Dasbor SDGs Desa</sub></td>
</tr>
<tr>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/13-sdgs-18-goals.png"><img src="docs/screenshots/13-sdgs-18-goals.png" alt="Penilaian 18 tujuan"></a><br><sub>Penilaian 18 tujuan</sub></td>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/14-idm-dashboard.png"><img src="docs/screenshots/14-idm-dashboard.png" alt="IDM historis"></a><br><sub>IDM historis</sub></td>
</tr>
<tr>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/15-indeks-desa.png"><img src="docs/screenshots/15-indeks-desa.png" alt="Indeks Desa"></a><br><sub>Indeks Desa</sub></td>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/16-ranking-desa.png"><img src="docs/screenshots/16-ranking-desa.png" alt="Posisi satu desa"></a><br><sub>Posisi satu desa</sub></td>
</tr>
<tr>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/17-ranking-nasional.png"><img src="docs/screenshots/17-ranking-nasional.png" alt="Peringkat nasional"></a><br><sub>Peringkat nasional</sub></td>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/18-ranking-provinsi.png"><img src="docs/screenshots/18-ranking-provinsi.png" alt="Peringkat provinsi"></a><br><sub>Peringkat provinsi</sub></td>
</tr>
<tr>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/19-ai-recommendation.png"><img src="docs/screenshots/19-ai-recommendation.png" alt="Rekomendasi"></a><br><sub>Rekomendasi</sub></td>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/20-scenario-simulation.png"><img src="docs/screenshots/20-scenario-simulation.png" alt="Simulasi pembangunan"></a><br><sub>Simulasi pembangunan</sub></td>
</tr>
<tr>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/21-api-management.png"><img src="docs/screenshots/21-api-management.png" alt="Pengelolaan API"></a><br><sub>Pengelolaan API</sub></td>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/22-api-synchronization.png"><img src="docs/screenshots/22-api-synchronization.png" alt="Sinkronisasi API"></a><br><sub>Sinkronisasi API</sub></td>
</tr>
<tr>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/23-gis-map.png"><img src="docs/screenshots/23-gis-map.png" alt="Peta status desa"></a><br><sub>Peta status desa</sub></td>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/24-laporan.png"><img src="docs/screenshots/24-laporan.png" alt="Laporan"></a><br><sub>Laporan</sub></td>
</tr>
<tr>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/25-user-management.png"><img src="docs/screenshots/25-user-management.png" alt="Pengguna"></a><br><sub>Pengguna</sub></td>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/26-audit-log.png"><img src="docs/screenshots/26-audit-log.png" alt="Audit log"></a><br><sub>Audit log</sub></td>
</tr>
<tr>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/27-settings.png"><img src="docs/screenshots/27-settings.png" alt="Pengaturan"></a><br><sub>Pengaturan</sub></td>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/28-portal-berita.png"><img src="docs/screenshots/28-portal-berita.png" alt="Portal Berita Desa"></a><br><sub>Portal Berita Desa</sub></td>
</tr>
<tr>
<td width="50%" align="center" valign="top"><a href="docs/screenshots/29-beranda-desa.png"><img src="docs/screenshots/29-beranda-desa.png" alt="Beranda desa"></a><br><sub>Beranda desa</sub></td>
</tr>
</table>

<details><summary>Modul pelayanan, pangan, ekonomi, kesehatan, dan tampilan ponsel</summary>

### Portal publik

<table>
<tr>
<td width="50%" align="center" valign="top"><a href="screenshots/portal/02-beranda-desa.png"><img src="screenshots/portal/02-beranda-desa.png" alt="Beranda desa"></a><br><sub>Beranda desa</sub></td>
<td width="50%" align="center" valign="top"><a href="screenshots/portal/03-statistik.png"><img src="screenshots/portal/03-statistik.png" alt="Statistik agregat penduduk"></a><br><sub>Statistik agregat penduduk</sub></td>
</tr>
<tr>
<td width="50%" align="center" valign="top"><a href="screenshots/portal/05-pasar.png"><img src="screenshots/portal/05-pasar.png" alt="Pasar desa untuk produk BUMDes dan UMKM"></a><br><sub>Pasar desa untuk produk BUMDes dan UMKM</sub></td>
<td width="50%" align="center" valign="top"><a href="screenshots/portal/06-pengaduan.png"><img src="screenshots/portal/06-pengaduan.png" alt="Formulir pengaduan dan pelacakan tiket"></a><br><sub>Formulir pengaduan dan pelacakan tiket</sub></td>
</tr>
</table>

### Dasbor dan pengelolaan sistem

<table>
<tr>
<td width="50%" align="center" valign="top"><a href="screenshots/superadmin/01-dasbor.png"><img src="screenshots/superadmin/01-dasbor.png" alt="Dasbor superadmin dengan angka gabungan semua desa"></a><br><sub>Dasbor superadmin dengan angka gabungan semua desa</sub></td>
<td width="50%" align="center" valign="top"><a href="screenshots/superadmin/04-izin-peran.png"><img src="screenshots/superadmin/04-izin-peran.png" alt="Matriks izin satu peran"></a><br><sub>Matriks izin satu peran</sub></td>
</tr>
<tr>
<td width="50%" align="center" valign="top"><a href="screenshots/kepala_desa/01-dasbor.png"><img src="screenshots/kepala_desa/01-dasbor.png" alt="Dasbor kepala desa"></a><br><sub>Dasbor kepala desa</sub></td>
<td width="50%" align="center" valign="top"><a href="screenshots/operator_desa/05-opensid.png"><img src="screenshots/operator_desa/05-opensid.png" alt="Integrasi OpenSID"></a><br><sub>Integrasi OpenSID</sub></td>
</tr>
</table>

### Pertanian dan pangan

<table>
<tr>
<td width="50%" align="center" valign="top"><a href="screenshots/petugas_pertanian/03-rincian-tanam.png"><img src="screenshots/petugas_pertanian/03-rincian-tanam.png" alt="Rincian tanam"></a><br><sub>Rincian tanam</sub></td>
<td width="50%" align="center" valign="top"><a href="screenshots/pengelola_lumbung/02-lumbung.png"><img src="screenshots/pengelola_lumbung/02-lumbung.png" alt="Penerimaan, pengeluaran, dan pemindahan stok"></a><br><sub>Penerimaan, pengeluaran, dan pemindahan stok</sub></td>
</tr>
<tr>
<td width="50%" align="center" valign="top"><a href="screenshots/admin_provinsi/03-neraca-pangan.png"><img src="screenshots/admin_provinsi/03-neraca-pangan.png" alt="Analitik dan neraca pangan antardesa"></a><br><sub>Analitik dan neraca pangan antardesa</sub></td>
<td width="50%" align="center" valign="top"><a href="screenshots/pengelola_lumbung/03-batch.png"><img src="screenshots/pengelola_lumbung/03-batch.png" alt="Batch stok dan kedaluwarsa"></a><br><sub>Batch stok dan kedaluwarsa</sub></td>
</tr>
</table>

### BUMDes dan kasir

<table>
<tr>
<td width="50%" align="center" valign="top"><a href="screenshots/kasir_bumdes/02-kasir.png"><img src="screenshots/kasir_bumdes/02-kasir.png" alt="Keranjang belanja pada layar kasir"></a><br><sub>Keranjang belanja pada layar kasir</sub></td>
<td width="50%" align="center" valign="top"><a href="screenshots/bendahara_bumdes/02-keuangan.png"><img src="screenshots/bendahara_bumdes/02-keuangan.png" alt="Laba rugi, neraca, dan arus kas"></a><br><sub>Laba rugi, neraca, dan arus kas</sub></td>
</tr>
<tr>
<td width="50%" align="center" valign="top"><a href="screenshots/pengelola_bumdes/03-produk.png"><img src="screenshots/pengelola_bumdes/03-produk.png" alt="Produk dan stok"></a><br><sub>Produk dan stok</sub></td>
<td width="50%" align="center" valign="top"><a href="screenshots/kasir_bumdes/03-laporan.png"><img src="screenshots/kasir_bumdes/03-laporan.png" alt="Laporan penjualan"></a><br><sub>Laporan penjualan</sub></td>
</tr>
</table>

### Posyandu dan MBG

<table>
<tr>
<td width="50%" align="center" valign="top"><a href="screenshots/petugas_posyandu/03-anak.png"><img src="screenshots/petugas_posyandu/03-anak.png" alt="Grafik pertumbuhan anak"></a><br><sub>Grafik pertumbuhan anak</sub></td>
<td width="50%" align="center" valign="top"><a href="screenshots/tenaga_kesehatan/02-pantauan.png"><img src="screenshots/tenaga_kesehatan/02-pantauan.png" alt="Hasil ukur yang perlu ditinjau"></a><br><sub>Hasil ukur yang perlu ditinjau</sub></td>
</tr>
<tr>
<td width="50%" align="center" valign="top"><a href="screenshots/pengelola_dapur/02-papan.png"><img src="screenshots/pengelola_dapur/02-papan.png" alt="Papan produksi dan batas waktu konsumsi"></a><br><sub>Papan produksi dan batas waktu konsumsi</sub></td>
<td width="50%" align="center" valign="top"><a href="screenshots/admin_sekolah/02-penerimaan.png"><img src="screenshots/admin_sekolah/02-penerimaan.png" alt="Penerimaan makanan di sekolah"></a><br><sub>Penerimaan makanan di sekolah</sub></td>
</tr>
</table>

### Peta, IoT, laporan, dan AI

<table>
<tr>
<td width="50%" align="center" valign="top"><a href="screenshots/operator_desa/04-peta.png"><img src="screenshots/operator_desa/04-peta.png" alt="Peta digital desa"></a><br><sub>Peta digital desa</sub></td>
<td width="50%" align="center" valign="top"><a href="screenshots/operator_desa/06-iot.png"><img src="screenshots/operator_desa/06-iot.png" alt="Pemantauan sensor"></a><br><sub>Pemantauan sensor</sub></td>
</tr>
<tr>
<td width="50%" align="center" valign="top"><a href="screenshots/operator_desa/07-laporan.png"><img src="screenshots/operator_desa/07-laporan.png" alt="Laporan dengan saringan tanggal"></a><br><sub>Laporan dengan saringan tanggal</sub></td>
<td width="50%" align="center" valign="top"><a href="screenshots/operator_desa/08-asisten.png"><img src="screenshots/operator_desa/08-asisten.png" alt="Asisten AI"></a><br><sub>Asisten AI</sub></td>
</tr>
</table>

### Tampilan ponsel

<table>
<tr>
<td width="50%" align="center" valign="top"><a href="screenshots/ponsel/01-dasbor.png"><img width="240" src="screenshots/ponsel/01-dasbor.png" alt="Dasbor warga pada layar ponsel"></a><br><sub>Dasbor warga pada layar ponsel</sub></td>
<td width="50%" align="center" valign="top"><a href="screenshots/ponsel/02-portal.png"><img width="240" src="screenshots/ponsel/02-portal.png" alt="Portal desa pada layar ponsel"></a><br><sub>Portal desa pada layar ponsel</sub></td>
</tr>
</table>

</details>

## Persyaratan

PHP 8.3 ke atas, MySQL 8, Composer, dan Apache atau Nginx. MariaDB bawaan XAMPP tidak dapat dipakai untuk aplikasi ini. Python 3.10 ke atas bersifat pilihan.

## Instalasi XAMPP

Unduh ZIP rilis, ekstrak ke `C:\xampp\htdocs\smart-village`, jalankan `install.bat`, lalu `start.bat`. Ikuti [ringkasan pemasangan](docs/installation/INSTALLATION.md) atau [panduan rinci](docs/installation/INSTALLATION_XAMPP.md). Pengguna versi lama membaca [panduan pembaruan](docs/installation/UPGRADE.md), dan server Linux dibahas pada [panduan server](docs/deployment/INSTALLATION_VPS.md). Pemasangan utuh di Windows sungguhan belum diuji.

## Konfigurasi

Pemasang membuat `.env` secara otomatis. Simpan salinannya di tempat aman karena `APP_KEY` diperlukan untuk membaca data terenkripsi. Setelah masuk, jalankan `php artisan sv:wilayah --terapkan` untuk memuat referensi wilayah.

## Penggunaan

Buku tersedia dalam Markdown, DOCX, dan PDF, yaitu [Panduan Pengguna](docs/user-manual/USER_MANUAL.md), [Panduan Administrator](docs/admin-manual/ADMIN_MANUAL.md), dan [Panduan Super Administrator](docs/superadmin-manual/SUPERADMIN_MANUAL.md). Setiap isian menu dijelaskan pada [buku panduan lengkap](docs/panduan/PANDUAN_PENGGUNA.md).

## Hak akses

Tersedia 41 peran dari tingkat nasional sampai masyarakat, dengan izin per tindakan yang dapat diubah.

## API

REST API memakai token dan batas desa yang sama dengan aplikasi web. Lihat [docs/api/API_DOCUMENTATION.md](docs/api/API_DOCUMENTATION.md).

## Dokumentasi

| Kebutuhan | Dokumen |
|---|---|
| Memasang | [Windows](docs/installation/INSTALLATION_WINDOWS.md), [XAMPP](docs/installation/INSTALLATION_XAMPP.md), [Linux](docs/installation/INSTALLATION_LINUX.md), [server](docs/deployment/INSTALLATION_VPS.md) |
| Memperbarui dan merawat | [Pembaruan](docs/installation/UPGRADE.md), [cadangan](docs/deployment/BACKUP_RESTORE_GUIDE.md), [penerapan](docs/deployment/DEPLOYMENT_GUIDE.md) |
| Mengembangkan | [Arsitektur](docs/architecture/SYSTEM_ARCHITECTURE.md), [API](docs/api/API_DOCUMENTATION.md), [AI](docs/ai/AI_DOCUMENTATION.md), [IoT](docs/iot/IOT_DOCUMENTATION.md) |
| Menilai | [Audit awal](docs/AUDIT_REPORT.md), [keamanan](docs/SECURITY_AUDIT.md), [kesenjangan](docs/GAP_ANALYSIS.md), [peraturan desa](docs/HUKUM.md) |
| Meneliti | [Metodologi evaluasi](docs/research/METODOLOGI_EVALUASI.md) |

## Basis data

Lihat [docs/architecture/DATABASE.md](docs/architecture/DATABASE.md), [skema lengkap](docs/architecture/DATABASE_SCHEMA.md), dan [ERD](docs/architecture/ERD.md).

## Pengujian

Seluruh 225 tes PHPUnit dan 8 tes Python lolos di Linux, tanpa tes yang dilewati. Hasil, uji beban, dan hal yang belum diuji ada di [TEST_RESULTS.md](TEST_RESULTS.md) dan [KNOWN_ISSUES.md](KNOWN_ISSUES.md). Skenario untuk pengguna tersedia pada [paket uji coba](docs/testing/UAT.md).

## Troubleshooting

Galat yang umum dan penanganannya ada di [docs/installation/TROUBLESHOOTING.md](docs/installation/TROUBLESHOOTING.md).

## Roadmap

Tahap menuju beta adalah uji pemasangan di Windows, pembacaan salinan OpenSID milik satu desa, uji penerimaan oleh delapan kelompok pengguna, dan percobaan satu sensor fisik. Rinciannya ada di [IMPROVEMENT_ROADMAP.md](docs/IMPROVEMENT_ROADMAP.md).

## Kontribusi

Lihat [CONTRIBUTING.md](CONTRIBUTING.md). Jangan melampirkan data penduduk sungguhan pada issue atau pull request.

## Lisensi

GPL-3.0, lihat [LICENSE](LICENSE). Pustaka pihak ketiga tercantum di [docs/architecture/PUSTAKA.md](docs/architecture/PUSTAKA.md). Kode ini dibuat dengan bantuan AI, yaitu Claude dari Anthropic.

## Kredit

Kode wilayah memakai transkripsi [cahyadsn/wilayah](https://github.com/cahyadsn/wilayah) berlisensi MIT. Prakiraan cuaca bersumber dari BMKG, dan latar peta dari kontributor OpenStreetMap. Pustaka lain tercantum pada [docs/architecture/PUSTAKA.md](docs/architecture/PUSTAKA.md). Kode dan dokumentasi disusun dengan bantuan Claude dari Anthropic.

## Inisiator

Dr. Fauzan Nur Ahmadi, S.Kom., M.Cs., Prof. Dr. Syahril Efendi, S.Si., M.I.T., dan Prof. Dr. Tamrin, M.Sc., Universitas Sumatera Utara. Lihat [docs/research/INITIATORS.md](docs/research/INITIATORS.md).
