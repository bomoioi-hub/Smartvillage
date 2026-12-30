<?php
return ['key' => 'peringkat', 'nama' => 'Pemeringkatan Desa', 'ikon' => 'trophy', 'urutan' => 8, 'menu' => [
    ['label' => 'Papan Peringkat', 'ikon' => 'trophy', 'route' => 'peringkat.index', 'izin' => 'peringkat.village_rankings.lihat'],
], 'resources' => [
    'village_ranking_scopes' => ['label' => 'Kawasan dan Kelompok Pembanding', 'ikon' => 'diagram-3', 'judul' => 'nama', 'tenant' => false, 'fields' => [
        'nama' => 'str|Nama|!*', 'jenis' => 'enum:kawasan,kelompok|Jenis|!*?', 'dasar' => 'str|Dasar pengelompokan|*||Misalnya nomor keputusan penetapan kawasan perdesaan.', 'anggota' => 'text|Kode Kemendagri desa anggota|!||Satu kode per baris, misalnya 12.07.26.2001.',
    ]],
    'village_ranking_snapshots' => ['label' => 'Hasil Pemeringkatan', 'ikon' => 'camera', 'judul' => 'nama', 'tenant' => false, 'sistem' => true, 'fields' => [
        'nama' => 'str|Nama|!*', 'metrik' => 'str|Metrik|!*?', 'jenis_skor' => 'enum:resmi,internal|Jenis skor|!*?', 'metodologi' => 'str|Metodologi|!*', 'tahun' => 'int|Tahun|!*?', 'tingkat' => 'enum:nasional,provinsi,kabupaten,kecamatan,kawasan,kelompok|Tingkat|!*?', 'wilayah_kode' => 'str|Kode wilayah|*', 'wilayah_nama' => 'str|Wilayah|*', 'populasi' => 'int|Populasi pembanding|!*', 'terdaftar' => 'int|Desa pada referensi wilayah|*', 'rata_rata' => 'dec4|Rata-rata|*', 'diterbitkan' => 'bool|Diterbitkan|!*?|0', 'dihitung_pada' => 'datetime|Dihitung pada|!*',
    ]],
    'village_rankings' => ['label' => 'Peringkat Desa', 'ikon' => 'list-ol', 'judul' => 'peringkat', 'sistem' => true, 'ringan' => true, 'fields' => [
        'snapshot_id' => 'fk:peringkat.village_ranking_snapshots|Hasil pemeringkatan|!*?^', 'peringkat' => 'int|Peringkat|!*', 'skor' => 'dec4|Skor|!*', 'status_desa' => 'str|Status desa|*', 'skor_sebelumnya' => 'dec4|Skor tahun sebelumnya|', 'perubahan_skor' => 'dec4|Perubahan skor|*', 'perubahan_persen' => 'dec4|Pertumbuhan (%)|*', 'perubahan_peringkat' => 'int|Perubahan peringkat|*', 'sumber' => 'str|Sumber data|*',
    ]],
]];
