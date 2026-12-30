<?php
// Tabel wilayah berada di basis data master (regions, region_versions, dan seterusnya), jadi modul ini tidak punya resource umum.
return ['key' => 'wilayah', 'nama' => 'Master Wilayah', 'ikon' => 'globe-asia-australia', 'urutan' => 2, 'inti' => true, 'menu' => [
    ['label' => 'Master Wilayah Nasional', 'ikon' => 'globe', 'route' => 'wilayah.index', 'izin' => 'sistem.wilayah.lihat'],
    ['label' => 'Impor dan Versi Referensi', 'ikon' => 'upload', 'route' => 'wilayah.impor', 'izin' => 'sistem.wilayah.setujui'],
    ['label' => 'Riwayat Perubahan Wilayah', 'ikon' => 'clock-history', 'route' => 'wilayah.perubahan', 'izin' => 'sistem.wilayah.lihat'],
    ['label' => 'Registrasi Desa', 'ikon' => 'clipboard-check', 'route' => 'registrasi.index', 'izin' => 'sistem.registrasi.lihat'],
], 'resources' => []];
