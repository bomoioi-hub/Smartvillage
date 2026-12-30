<?php
return ['key' => 'gis', 'nama' => 'Smart GIS', 'ikon' => 'geo-alt', 'urutan' => 85, 'menu' => [
    ['label' => 'Peta Desa', 'ikon' => 'map', 'route' => 'gis.peta', 'izin' => 'gis.objek_peta.lihat'],
    ['label' => 'Peta Status Desa', 'ikon' => 'map-fill', 'route' => 'gis.status', 'izin' => 'peringkat.village_rankings.lihat'],
], 'resources' => [
    'objek_peta' => ['label' => 'Objek Peta', 'ikon' => 'pin-map', 'judul' => 'nama', 'peta' => true, 'fields' => [
        'nama' => 'str|Nama objek|!*', 'lapisan' => 'enum:batas_desa,batas_dusun,batas_rw,batas_rt,kantor_desa,jalan,jembatan,irigasi,fasilitas_umum,lainnya|Lapisan|!*?', 'geometri' => 'geo|Geometri (GeoJSON)|!', 'luas_m2' => 'dec|Luas (m²)|~*', 'panjang_m' => 'dec|Panjang (m)|~*', 'warna' => 'str|Warna||#0f766e', 'keterangan' => 'text|Keterangan|', 'publik' => 'bool|Tampil di portal|*?|1',
    ]],
]];
