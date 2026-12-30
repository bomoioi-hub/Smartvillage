# Katalog API pemerintah

Status di bawah ini berdasarkan dokumentasi publik yang dibaca sampai 30 Desember 2026. Jaringan tempat pengembangan tidak dapat membuka alamat `.go.id` secara langsung, sehingga konektor diuji dengan balasan tiruan yang mengikuti dokumentasi. Tekan Uji koneksi setelah pemasangan untuk membuktikannya.

| Sumber | Status | Keterangan |
|---|---|---|
| BMKG prakiraan cuaca | API resmi, tanpa kunci | [Dokumentasi](https://www.bmkg.go.id/data/prakiraan-cuaca). Paling banyak 60 permintaan per menit per IP dan wajib menyebut BMKG |
| BPS WebAPI | API resmi, memerlukan kunci | [Dokumentasi](https://webapi.bps.go.id/documentation/openapi.yaml). Indikator strategis tersedia untuk pusat dan provinsi, bukan desa |
| Sistem Informasi Desa Kemendesa | Memerlukan kerja sama | Dokumentasi API publik tidak ditemukan. Data IDM, Indeks Desa, dan SDGs dimasukkan melalui impor berkas |
| Kode wilayah Kemendagri | Impor berkas | Terbit sebagai keputusan menteri |
| Dukcapil | Memerlukan otorisasi | Akses hanya melalui kerja sama hak akses |
| Portal Satu Data Indonesia | Belum terverifikasi | Tidak diaktifkan |

Alamat tidak resmi untuk data Kemendesa pernah dibahas pada [isu OpenSID 5890](https://github.com/OpenSID/OpenSID/issues/5890). Aplikasi ini tidak memakainya karena tidak ada dokumentasi atau izin resmi.
