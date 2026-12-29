<?php
return ['key' => 'health', 'nama' => 'Smart Health', 'ikon' => 'hospital', 'urutan' => 65, 'resources' => [
    'fasilitas_kesehatan' => ['label' => 'Fasilitas Kesehatan', 'ikon' => 'hospital', 'judul' => 'nama', 'peta' => true, 'fields' => [
        'nama' => 'str|Nama|!*', 'jenis' => 'enum:puskesmas,pustu,polindes,klinik,rumah_sakit|Jenis|!*?', 'telepon' => 'str|Telepon|*', 'alamat' => 'str|Alamat|*', 'lat' => 'lat|Lintang|', 'lng' => 'lng|Bujur|',
    ]],
    'ibu' => ['label' => 'Ibu Hamil dan Menyusui', 'ikon' => 'person-heart', 'judul' => 'nama', 'sensitif' => true, 'fields' => [
        'posyandu_id' => 'fk:posyandu.posyandu|Posyandu|!*?', 'nama' => 'enc|Nama|!*', 'nik' => 'enc|NIK|', 'tanggal_lahir' => 'date|Tanggal lahir|*', 'status' => 'enum:hamil,menyusui,selesai|Status|!*?', 'hpht' => 'date|Hari pertama haid terakhir|', 'perkiraan_lahir' => 'date|Perkiraan persalinan|*',
    ]],
    'pemeriksaan_ibu' => ['label' => 'Pemeriksaan Ibu', 'ikon' => 'clipboard2-heart', 'judul' => 'tanggal', 'tanggal' => 'tanggal', 'sensitif' => true, 'fields' => [
        'ibu_id' => 'fk:health.ibu|Ibu|!*', 'tanggal' => 'date|Tanggal|!*', 'berat_kg' => 'dec|Berat (kg)|*', 'tekanan_darah' => 'str|Tekanan darah|*', 'lila_cm' => 'dec|LILA (cm)|*', 'tinggi_fundus_cm' => 'dec|Tinggi fundus (cm)|', 'tablet_fe' => 'int|Tablet tambah darah|*', 'catatan' => 'text|Catatan|',
    ]],
    'rujukan' => ['label' => 'Rujukan', 'ikon' => 'signpost-split', 'judul' => 'alasan', 'tanggal' => 'tanggal', 'sensitif' => true, 'fields' => [
        'balita_id' => 'fk:posyandu.balita|Anak|*', 'ibu_id' => 'fk:health.ibu|Ibu|*', 'fasilitas_kesehatan_id' => 'fk:health.fasilitas_kesehatan|Fasilitas tujuan|!*', 'tanggal' => 'date|Tanggal|!*', 'alasan' => 'text|Alasan rujukan|!', 'status' => 'enum:diajukan,diterima,selesai|Status|!*?|diajukan', 'hasil' => 'text|Hasil|',
    ]],
    'intervensi' => ['label' => 'Riwayat Intervensi', 'ikon' => 'bandaid', 'judul' => 'jenis', 'tanggal' => 'tanggal', 'sensitif' => true, 'fields' => [
        'balita_id' => 'fk:posyandu.balita|Anak|!*', 'tanggal' => 'date|Tanggal|!*', 'jenis' => 'str|Jenis intervensi|!*', 'pelaksana' => 'str|Pelaksana|*', 'hasil' => 'text|Hasil|',
    ]],
]];
