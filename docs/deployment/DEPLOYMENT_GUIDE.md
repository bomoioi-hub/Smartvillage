# Panduan penerapan

Dokumen ini membantu memilih susunan pemasangan. Langkah rincinya ada pada [Windows dengan XAMPP](../installation/INSTALLATION_XAMPP.md), [komputer Linux](../installation/INSTALLATION_LINUX.md), dan [server](INSTALLATION_VPS.md).

| Susunan | Cocok untuk | Yang harus disiapkan | Keadaan uji |
|---|---|---|---|
| Satu komputer Windows dengan XAMPP | Satu desa, pemakaian di kantor | Cadangan ke diska luar dan UPS | Belum dicoba utuh di Windows sungguhan |
| Satu komputer Linux | Satu desa atau percobaan | Sama seperti di atas | Diuji |
| Server kabupaten | Banyak desa | HTTPS, pemantauan, petugas sistem | Konfigurasi Nginx diuji lokal, server sungguhan belum |

## Ukuran awal

Uji beban pada komputer empat inti dengan memori 16 GB menampung 100.000 penduduk rekaan dalam satu desa dan, pada uji terpisah, 1.000 desa. Halaman daftar penduduk tampil dalam median 33 milidetik, dan delapan pengguna serentak memperoleh median 68 milidetik. Angka itu diukur langsung di server tanpa jaringan luar. Jangan memakainya sebagai janji kapasitas. Mulailah dengan empat inti, memori 8 GB, serta SSD, lalu ukur pada pemakaian nyata.

## Sebelum dibuka

Pastikan `APP_ENV=production`, `APP_DEBUG=false`, HTTPS aktif, dan alamat `/.env` ditolak. Jalankan `php artisan sv:cek`. Buat cadangan dan tekan Uji pulih. Aktifkan verifikasi dua langkah untuk administrator. Hapus data percobaan dengan memasang ulang pada basis data kosong, bukan dengan menghapus tabel satu per satu.

## Lingkungan percobaan

Pasang salinan terpisah dengan basis data dan `APP_KEY` sendiri. Data demo serta akun `demo.*` hanya boleh ada di sana. Coba pembaruan pada salinan itu sebelum menerapkannya pada server pelayanan.

## Pemantauan

Alamat `/up` dapat dipakai pemantau sederhana. Periksa setiap hari apakah cadangan berhasil, diska masih lapang, dan penjadwal berjalan. Galat aplikasi tersimpan pada `storage/logs` selama 14 hari tanpa memuat kata sandi basis data.
