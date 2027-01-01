# Peta jalan perbaikan

Urutan ini disusun berdasarkan risiko, bukan berdasarkan daya tarik fitur. Setiap tahap memiliki syarat selesai yang dapat diperiksa, dan nomor versi baru dinaikkan setelah syaratnya terpenuhi.

| Tahap | Pekerjaan | Syarat selesai |
|---|---|---|
| Menuju beta | Pemasangan di Windows 10 dan 11 dengan XAMPP, sesuai [prosedur uji Windows](testing/WINDOWS_TEST_PROCEDURE.md) | Semua langkah lulus dan hasilnya dilampirkan |
| Menuju beta | Pembacaan salinan basis data OpenSID milik satu desa yang memberi izin | Angka pratinjau cocok dengan laporan OpenSID |
| Menuju beta | Uji penerimaan dengan delapan kelompok pengguna, sesuai [paket uji coba](testing/UAT.md) | Kriteria penerimaan terpenuhi |
| Menuju beta | Satu sensor ESP32 fisik selama tujuh hari | Kehilangan data dan waktu luring tercatat |
| Menuju rc | Uji penetrasi independen | Tidak ada temuan kritis atau tinggi yang terbuka |
| Menuju rc | Evaluasi pemeriksa peraturan oleh ahli hukum dengan korpus nyata berlabel | Presisi, perolehan, dan kesepakatan penilai dilaporkan |
| Menuju rc | Peninjauan format buku administrasi dan surat oleh kecamatan | Catatan peninjau diselesaikan |
| Menuju stabil | Pemakaian terbatas pada satu desa selama satu bulan | Tidak ada kehilangan data dan cadangan berhasil dipulihkan |
| Sesudah stabil | Unggah templat DOCX, tanda tangan tersertifikasi, aplikasi Android | Bergantung pada kebutuhan dan kerja sama |

Penelitian tentang model bahasa untuk peraturan desa dapat berjalan sejajar. Rencananya dijelaskan pada [docs/research/METODOLOGI_EVALUASI.md](research/METODOLOGI_EVALUASI.md).
