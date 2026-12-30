<?php
$st = 'mandiri,maju,berkembang,tertinggal,sangat_tertinggal,belum_dihitung';
$ver = 'draf,menunggu_verifikasi,perlu_perbaikan,terverifikasi,ditolak';
return ['key' => 'indeks', 'nama' => 'IDM dan Indeks Desa', 'ikon' => 'bar-chart-steps', 'urutan' => 7, 'menu' => [
    ['label' => 'IDM (historis)', 'ikon' => 'clock-history', 'route' => 'indeks.idm', 'izin' => 'indeks.village_index_assessments.lihat'],
    ['label' => 'Indeks Desa', 'ikon' => 'bar-chart-steps', 'route' => 'indeks.desa', 'izin' => 'indeks.village_index_assessments.lihat'],
], 'resources' => [
    'village_index_types' => ['label' => 'Jenis Indeks', 'ikon' => 'collection', 'judul' => 'nama', 'tenant' => false, 'fields' => ['kode' => 'str|Kode|!*u', 'nama' => 'str|Nama|!*', 'keterangan' => 'text|Keterangan|']],
    'village_index_versions' => ['label' => 'Versi Metodologi', 'ikon' => 'journal-text', 'judul' => 'nama', 'tenant' => false, 'fields' => [
        'type_id' => 'fk:indeks.village_index_types|Jenis indeks|!*?', 'kode' => 'str|Kode versi|!*u', 'nama' => 'str|Nama metodologi|!*', 'regulasi' => 'str|Regulasi|!*', 'sumber_url' => 'str|Tautan sumber|', 'tahun_mulai' => 'int|Berlaku mulai tahun|!*', 'tahun_akhir' => 'int|Berlaku sampai tahun|*', 'rumus' => 'text|Rumus|!', 'skala_maks' => 'dec4|Nilai maksimum|!*', 'ambang' => 'json|Ambang status|~', 'terkunci' => 'bool|Terkunci|~*|0',
    ]],
    'village_index_dimensions' => ['label' => 'Dimensi Indeks', 'ikon' => 'columns-gap', 'judul' => 'nama', 'tenant' => false, 'fields' => [
        'version_id' => 'fk:indeks.village_index_versions|Versi metodologi|!*?', 'urutan' => 'int|Urutan|!*', 'kode' => 'str|Kode|!*', 'nama' => 'str|Dimensi|!*', 'skor_maks' => 'dec4|Skor maksimum|!*', 'bobot' => 'dec4|Bobot (%)|*',
    ]],
    'village_index_indicators' => ['label' => 'Pertanyaan dan Indikator', 'ikon' => 'question-square', 'judul' => 'pertanyaan', 'tenant' => false, 'fields' => [
        'dimension_id' => 'fk:indeks.village_index_dimensions|Dimensi|!*?', 'urutan' => 'int|Nomor|!*', 'subdimensi' => 'str|Subdimensi|*', 'indikator' => 'str|Indikator|!*', 'pertanyaan' => 'text|Pertanyaan|!*', 'opsi' => 'json|Pilihan skor|~', 'skor_maks' => 'dec4|Skor maksimum|!|5',
    ]],
    'village_index_assessments' => ['label' => 'Riwayat Penilaian Indeks', 'ikon' => 'clipboard-data', 'judul' => 'tahun', 'sistem' => true, 'fields' => [
        'version_id' => 'fk:indeks.village_index_versions|Metodologi|!*?', 'tahun' => 'int|Tahun|!*?', 'jenis' => 'enum:resmi,internal,simulasi|Jenis nilai|!*?|internal', 'nilai' => 'dec4|Nilai|*', 'status_desa' => "enum:$st|Status desa|!*?|belum_dihitung", 'status' => "enum:$ver|Status verifikasi|!*?|draf", 'cakupan' => 'dec|Cakupan (%)|!*|0', 'sumber' => 'str|Sumber data|!*', 'salinan_metode' => 'json|Salinan metodologi|', 'dihitung_pada' => 'datetime|Dihitung pada|', 'catatan' => 'text|Catatan|', 'kunci_impor' => 'str|Kunci impor|',
    ]],
    'village_index_scores' => ['label' => 'Skor Rincian Indeks', 'judul' => 'id', 'sembunyi' => true, 'sistem' => true, 'ringan' => true, 'fields' => [
        'assessment_id' => 'fk:indeks.village_index_assessments|Penilaian|!^', 'dimension_id' => 'fk:indeks.village_index_dimensions|Dimensi|!*', 'indicator_id' => 'fk:indeks.village_index_indicators|Pertanyaan|', 'skor' => 'dec4|Skor|*', 'nilai' => 'dec4|Nilai dimensi|*', 'sumber' => 'str|Sumber|',
    ]],
    'village_index_history' => ['label' => 'Jejak Penilaian Indeks', 'judul' => 'keputusan', 'sembunyi' => true, 'sistem' => true, 'fields' => [
        'assessment_id' => 'fk:indeks.village_index_assessments|Penilaian|!^', 'waktu' => 'datetime|Waktu|!*', 'keputusan' => 'str|Peristiwa|!*', 'nilai' => 'dec4|Nilai saat itu|*', 'status_desa' => "enum:$st|Status desa|*", 'oleh' => 'str|Oleh|*', 'catatan' => 'str|Catatan|*',
    ]],
]];
