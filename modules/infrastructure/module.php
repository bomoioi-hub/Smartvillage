<?php
return ['key' => 'infrastructure', 'nama' => 'Smart Infrastructure', 'ikon' => 'cone-striped', 'urutan' => 90, 'resources' => [
    'proyek' => ['label' => 'Proyek Pembangunan', 'ikon' => 'building-gear', 'judul' => 'nama', 'tanggal' => 'mulai', 'peta' => true, 'fields' => [
        'external_id' => 'str|ID OpenSID|~', 'nama' => 'str|Nama kegiatan|!*', 'tahun_anggaran' => 'int|Tahun anggaran|!*?', 'jenis' => 'enum:jalan,jembatan,irigasi,gedung,air_bersih,sanitasi,lainnya|Jenis|!*?', 'sumber_dana' => 'str|Sumber dana|!*', 'anggaran' => 'money|Anggaran|!*', 'realisasi' => 'money|Realisasi|~*|0', 'pelaksana' => 'str|Pelaksana|*', 'lokasi' => 'str|Lokasi|*', 'mulai' => 'date|Mulai|', 'target_selesai' => 'date|Target selesai|*', 'tanggal_selesai' => 'date|Tanggal selesai|', 'progres_fisik' => 'dec|Progres fisik (%)|~*|0', 'status' => 'enum:perencanaan,berjalan,selesai,terhenti|Status|!*?|perencanaan', 'manfaat' => 'text|Manfaat|', 'lat' => 'lat|Lintang|', 'lng' => 'lng|Bujur|',
    ]],
    'progres_proyek' => ['label' => 'Progres dan Dokumentasi', 'ikon' => 'camera', 'judul' => 'tanggal', 'tanggal' => 'tanggal', 'fields' => [
        'proyek_id' => 'fk:infrastructure.proyek|Proyek|!*?', 'tanggal' => 'date|Tanggal|!*', 'tahap' => 'enum:sebelum,proses,sesudah|Tahap dokumentasi|!*?', 'progres_fisik' => 'dec|Progres fisik kumulatif (%)|!*', 'realisasi_dana' => 'money|Realisasi dana kumulatif|!*', 'foto' => 'image|Foto|', 'catatan' => 'text|Catatan|',
    ]],
    'pengawasan_proyek' => ['label' => 'Pengawasan dan Evaluasi', 'ikon' => 'clipboard-check', 'judul' => 'temuan', 'tanggal' => 'tanggal', 'fields' => [
        'proyek_id' => 'fk:infrastructure.proyek|Proyek|!*?', 'tanggal' => 'date|Tanggal|!*', 'pengawas' => 'str|Pengawas|!*', 'temuan' => 'text|Temuan|!', 'rekomendasi' => 'text|Rekomendasi|', 'status' => 'enum:terbuka,ditindaklanjuti,selesai|Status|!*?|terbuka',
    ]],
]];
