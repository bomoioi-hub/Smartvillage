# Smart GIS

Peta Desa menampilkan objek seperti batas, jalan, lahan, dan fasilitas dalam satu desa. Peta Status Desa menampilkan warna titik desa menurut status atau skor Indeks Desa, IDM, SDGs, dimensi, tujuan, dan kualitas data. Saringannya meliputi provinsi, kabupaten, kecamatan, desa, tahun, jenis skor, status, dan rentang skor.

Titik pada peta status adalah koordinat kantor desa. Alamat dan koordinat rumah penduduk tidak ditampilkan pada kedua peta maupun portal publik. Skor internal hanya terlihat untuk desa dalam kewenangan pembaca. Desa tanpa koordinat tetap muncul pada tabel di bawah peta.

Latar peta berasal dari [OpenStreetMap](https://www.openstreetmap.org/copyright) dan memerlukan internet. Untuk jaringan tertutup, arahkan `MAP_TILE_URL` pada `.env` ke server ubin lokal. Batas wilayah berbentuk poligon tidak disertakan karena berkas batas resmi belum tersedia, sehingga pewarnaan memakai titik.

![Peta status desa](../screenshots/23-gis-map.png)
