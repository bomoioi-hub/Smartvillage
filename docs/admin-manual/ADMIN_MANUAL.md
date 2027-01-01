# Panduan administrator

## Urutan kerja awal

Muat referensi wilayah, setujui registrasi desa, buat akun, lalu atur OpenSID dan konektor API. Isi nama instansi dan logo pada menu Pengaturan. Langkah pemasangannya ada di [INSTALLATION.md](../installation/INSTALLATION.md).

## Peran baru

| Peran | Tugas utama |
|---|---|
| Administrator Nasional | Mengelola wilayah, verifikasi, dan pemantauan antardesa |
| Administrator Desa | Mengelola akun dan data satu desa |
| Petugas Pendataan | Mengisi penduduk dan menindaklanjuti kasus |
| Petugas SDGs Desa | Mengisi SDGs dan Indeks Desa |
| Petugas Verifikasi | Memeriksa data dan penilaian |
| Supervisor Data | Mengawasi mutu dan menyetujui koreksi |
| Auditor | Membaca data pengawasan dan audit log |
| Analis Data | Membaca data agregat dan laporan |

Bersama 24 peran v1.0.0, tersedia 32 peran. Izin rinci dapat diubah pada menu Peran dan izin.

## Memverifikasi

Penilaian SDGs, IDM, dan Indeks Desa diajukan oleh petugas dan diputuskan oleh akun berbeda. Membuka kembali penilaian terverifikasi memerlukan izin persetujuan dan alasan. Peringkat hanya memakai penilaian terverifikasi.

## Mengubah metodologi

Versi instrumen yang sudah dipakai dikunci. Buat versi baru bila regulasi berubah, kemudian isi indikatornya. Hasil tahun sebelumnya tetap memakai salinan metodologi lama.

## Profil inisiator

Menu Sistem, Profil inisiator, hanya terbuka bagi Super Administrator. Isi biografi, foto, dan tautan hanya dengan persetujuan pemiliknya.

## Perawatan

Periksa pemberitahuan retensi berkas dan tenggat kasus. Jalankan `check-system.bat` setelah pembaruan, dan coba pemulihan cadangan secara berkala pada komputer lain.

![Pengguna](../screenshots/25-user-management.png)

![Audit log](../screenshots/26-audit-log.png)

![Pengaturan](../screenshots/27-settings.png)
