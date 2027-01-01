# Audit sebelum v1.2.0

Audit dilakukan pada kode v1.0.0 sebelum perubahan. Sebanyak 117 tes ada pada saat itu, dengan 105 lolos dan 12 dilewati karena memerlukan layanan tambahan.

| Area | Temuan pada v1.0.0 | Penyelesaian pada v1.2.0 |
|---|---|---|
| Penduduk | Hanya statistik agregat, belum ada formulir perorangan | Modul Data Penduduk |
| Wilayah | Diisi manual | Master nasional berversi dan registrasi |
| Mutu data | Belum ada | Community Data Quality |
| SDGs, IDM, Indeks Desa | Belum ada | Modul dengan metodologi berversi |
| API pemerintah | Belum ada | API Integration Hub |
| OpenSID | Agregat dan data layanan | Ditambah rekonsiliasi perorangan berizin |
| Peran | 24 peran | 32 peran |
| Skrip uji OpenSID | Hanya berjalan di MariaDB | Berjalan juga di MySQL 8 |
| Alur rilis | Judul dan catatan umum | Judul dan catatan rilis khusus |

Indeks inovasi desa tidak dibuat karena metodologi resmi yang dapat diverifikasi tidak ditemukan. Struktur modul lama, nama tabel, lisensi, dan `APP_KEY` tidak diubah. Tidak ada tes lama yang dihapus. Satu tes lama disesuaikan, yaitu daftar alamat publik pada `KeamananTest`, karena halaman `/tentang` memang terbuka untuk umum.
