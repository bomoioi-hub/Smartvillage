# Pustaka pihak ketiga

Smart Village AI berlisensi GPL-3.0. Semua pustaka di bawah ini memakai lisensi yang dapat digabungkan dengan GPL-3.0.

Pustaka tampilan disertakan di `public/aset/vendor` supaya aplikasi tetap berjalan tanpa internet. Versinya dibaca dari berkasnya masing-masing.

| Pustaka | Versi | Lisensi |
|---|---|---|
| Bootstrap | 5.3.9 | MIT |
| Bootstrap Icons | 1.13.2 | MIT |
| Chart.js | 4.6.4 | MIT |
| DataTables dan gaya Bootstrap 5 | 3.1.8 | MIT |
| jQuery (diperlukan DataTables) | 4.1.0 | MIT |
| Leaflet | 1.9.4 | BSD-2-Clause |
| Leaflet-Geoman (versi gratis) | lihat berkas | MIT |
| Leaflet.heat | 1.0.1 | BSD-2-Clause |
| SweetAlert2 | 11.27.0 | MIT |
| Swagger UI | lihat berkas | Apache-2.0 |

Pustaka PHP dipasang Composer. Versi persisnya terkunci di `composer.lock`. Laravel Framework 13.49.0 dan Sanctum 4.5.0 berlisensi MIT, begitu pula sebagian besar dari 85 paket. Paket yang lisensinya berbeda adalah dompdf 3.1.6, php-font-lib, dan php-svg-lib dengan LGPL, phpoption dengan Apache-2.0, serta league/commonmark, league/config, nette/schema, nette/utils, nikic/php-parser, css-to-inline-styles, dan phpdotenv dengan BSD-3-Clause. Daftar lengkapnya dapat dilihat lewat `composer licenses`.

Layanan AI memakai FastAPI (MIT), Uvicorn, NumPy, pandas, dan scikit-learn (keluarga BSD). Jembatan MQTT memakai paho-mqtt, yang berlisensi EPL-2.0 atau EDL-1.0 dan hanya diperlukan bila jembatan itu dipakai.

Latar peta berasal dari OpenStreetMap, dengan data © para kontributor OpenStreetMap berlisensi ODbL. Peta memerlukan internet. Tanpa internet, objek desa tetap tampil tanpa latar.

OpenSID tidak disertakan dalam repository ini. Smart Village AI hanya membaca datanya. OpenSID berlisensi GPL-3.0 dan dikembangkan oleh Perkumpulan Desa Digital Terbuka.
