# Status proyek

Diperbarui 1 Januari 2027, versi 2.0.0-alpha.1. Rincian per bagian ada di [daftar pelaksanaan](docs/IMPLEMENTATION_CHECKLIST.md).

Modul v1.0.0, v1.2.0, dan v2.0.0 sudah ditulis dan berjalan di Linux. Aplikasi belum pernah dipasang di Windows sungguhan dengan XAMPP dan belum pernah disambungkan ke OpenSID yang sedang dipakai desa. Karena itu versi ini belum layak disebut siap produksi.

| Bagian | Keadaan |
|---|---|
| 41 peran, izin per tindakan, isolasi desa | Berjalan dan diuji otomatis |
| Tata kelola, pertanian, pangan, lumbung, BUMDes, kasir | Berjalan dan diuji otomatis |
| Posyandu, kesehatan, MBG, pendidikan, UMKM | Berjalan dan diuji otomatis. Belum ditinjau tenaga kesehatan |
| GIS, pembangunan, pengaduan, portal | Berjalan. Latar peta memerlukan internet |
| IoT | Berjalan dengan simulator dan MQTT lokal. Alat fisik belum dicoba |
| AI dan asisten | Berjalan lokal. Ketepatan pada data desa sungguhan belum diketahui |
| Sinkronisasi OpenSID | Seri v1 diuji dengan skema asli 2607.0.1, versi 2 dengan simulator. OpenSID hidup belum dicoba |
| Wilayah, penduduk, kualitas data | Berjalan dan diuji otomatis dengan data rekaan |
| SDGs, IDM, Indeks Desa, peringkat | Berjalan dan diuji otomatis. Indikator SDGs 2025 belum terisi |
| Rekomendasi dan simulasi | Berjalan, berbasis aturan |
| Konektor BMKG dan BPS | Diuji dengan balasan tiruan. Sambungan langsung belum dicoba |
| Administrasi, surat, produk hukum, dan pemeriksa peraturan | Berjalan dan diuji otomatis. Belum ditinjau ahli hukum |
| Peringatan, Pusat Komando, literasi, dan partisipasi | Berjalan dan diuji otomatis |
| API, webhook, dan aplikasi web terpasang | Berjalan dan diuji otomatis |
| Cadangan dan pemulihan | Berjalan di Linux dengan mysqldump sungguhan, termasuk uji pulih |
| Wizard dan pemasang terminal | Berjalan utuh di Linux |
| Berkas .bat | Diuji sebagian lewat Wine. Belum di Windows |
| Buku panduan | Satu buku lengkap dan tiga buku peran dengan tangkapan layar dari aplikasi |

Rincian pengujian ada di [TEST_RESULTS.md](TEST_RESULTS.md). Keterbatasan ada di [KNOWN_ISSUES.md](KNOWN_ISSUES.md). Langkah berikutnya ada di [peta jalan](docs/IMPROVEMENT_ROADMAP.md).
