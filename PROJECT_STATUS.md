# Status proyek

Diperbarui 31 Desember 2026, versi 1.2.2.

Modul v1.0.0 dan perluasan v1.2.0 sudah ditulis dan berjalan di Linux. Aplikasi belum pernah dipasang di Windows sungguhan dengan XAMPP dan belum pernah disambungkan ke OpenSID yang sedang dipakai desa. Karena itu versi ini belum layak disebut siap produksi.

| Bagian | Keadaan |
|---|---|
| 32 peran, izin per tindakan, isolasi desa | Berjalan dan diuji otomatis |
| Tata kelola, pertanian, pangan, lumbung, BUMDes, kasir | Berjalan dan diuji otomatis |
| Posyandu, kesehatan, MBG, pendidikan, UMKM | Berjalan dan diuji otomatis. Belum ditinjau tenaga kesehatan |
| GIS, pembangunan, pengaduan, portal | Berjalan. Latar peta memerlukan internet |
| IoT | Berjalan dengan simulator dan MQTT lokal. Alat fisik belum dicoba |
| AI dan asisten | Berjalan lokal. Ketepatan pada data desa sungguhan belum diketahui |
| Sinkronisasi OpenSID | Diuji dengan skema asli 2607.0.1 dan data rekaan. OpenSID hidup belum dicoba |
| Wilayah, penduduk, kualitas data | Berjalan dan diuji otomatis dengan data rekaan |
| SDGs, IDM, Indeks Desa, peringkat | Berjalan dan diuji otomatis. Indikator SDGs 2025 belum terisi |
| Rekomendasi dan simulasi | Berjalan, berbasis aturan |
| Konektor BMKG dan BPS | Diuji dengan balasan tiruan. Sambungan langsung belum dicoba |
| Cadangan dan pemulihan | Berjalan di Linux dengan mysqldump sungguhan |
| Wizard dan pemasang terminal | Berjalan utuh di Linux |
| Berkas .bat | Diuji sebagian lewat Wine. Belum di Windows |
| Buku panduan | 35 bab dengan 87 tangkapan layar dari aplikasi, ditambah 10 gambar wizard |

Rincian pengujian ada di [TEST_RESULTS.md](TEST_RESULTS.md). Keterbatasan ada di [KNOWN_ISSUES.md](KNOWN_ISSUES.md). Langkah berikutnya ada di [IMPLEMENTATION_PLAN.md](IMPLEMENTATION_PLAN.md).
