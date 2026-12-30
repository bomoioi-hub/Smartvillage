<?php
$ver = 'draf,menunggu_verifikasi,perlu_perbaikan,terverifikasi,ditolak';
return ['key' => 'sdgs', 'nama' => 'SDGs Desa', 'ikon' => 'bullseye', 'urutan' => 6, 'menu' => [
    ['label' => 'Dasbor SDGs Desa', 'ikon' => 'bullseye', 'route' => 'sdgs.index', 'izin' => 'sdgs.sdgs_assessments.lihat'],
    ['label' => 'Penilaian SDGs', 'ikon' => 'ui-checks', 'route' => 'sdgs.penilaian', 'izin' => 'sdgs.sdgs_assessments.lihat'],
], 'resources' => [
    'sdgs_indicator_versions' => ['label' => 'Versi Instrumen SDGs', 'ikon' => 'journal-text', 'judul' => 'nama', 'tenant' => false, 'fields' => [
        'kode' => 'str|Kode versi|!*u', 'nama' => 'str|Nama instrumen|!*', 'regulasi' => 'str|Dasar regulasi|!*', 'sumber_url' => 'str|Tautan sumber|', 'tahun_mulai' => 'int|Berlaku mulai tahun|!*', 'tahun_akhir' => 'int|Berlaku sampai tahun|*', 'metode' => 'text|Metode penilaian|!', 'catatan' => 'text|Catatan|', 'terkunci' => 'bool|Terkunci|~*|0',
    ]],
    'sdgs_goals' => ['label' => 'Tujuan SDGs Desa', 'ikon' => 'flag', 'judul' => 'nama', 'tenant' => false, 'fields' => [
        'versi_id' => 'fk:sdgs.sdgs_indicator_versions|Versi instrumen|!*?', 'nomor' => 'int|Nomor tujuan|!*', 'kode' => 'str|Kode tujuan|!*', 'nama' => 'str|Nama tujuan|!*', 'pilar' => 'str|Pilar|*', 'ikon' => 'str|Ikon||flag', 'deskripsi' => 'text|Deskripsi|', 'bobot' => 'dec4|Bobot|!|1',
    ]],
    'sdgs_indicators' => ['label' => 'Indikator SDGs Desa', 'ikon' => 'list-check', 'judul' => 'nama', 'tenant' => false, 'fields' => [
        'goal_id' => 'fk:sdgs.sdgs_goals|Tujuan|!*?', 'kode' => 'str|Kode indikator|!*', 'nama' => 'str|Indikator|!*', 'subindikator' => 'str|Subindikator|', 'satuan' => 'str|Satuan|!*', 'arah' => 'enum:naik,turun,ada|Arah capaian|!*||Naik: makin tinggi makin baik. Turun: makin rendah makin baik. Ada: ada atau tidak ada.', 'target' => 'dec4|Target|!*', 'batas_terburuk' => 'dec4|Batas terburuk||| Diperlukan untuk menghitung skor indikator berarah turun. Tanpa nilai ini indikator tidak dinilai otomatis.',
        'bobot' => 'dec4|Bobot|!|1', 'rumus' => 'text|Rumus|', 'sumber_data' => 'str|Sumber data|', 'sumber_target' => 'str|Sumber target|', 'pemetaan' => 'str|Pemetaan otomatis||| Kunci pemetaan lintas modul, diatur pada menu Pemetaan Indikator.', 'aktif' => 'bool|Aktif|*|1',
    ]],
    'sdgs_assessments' => ['label' => 'Riwayat Penilaian SDGs', 'ikon' => 'clipboard-data', 'judul' => 'tahun', 'sistem' => true, 'fields' => [
        'versi_id' => 'fk:sdgs.sdgs_indicator_versions|Versi instrumen|!*?', 'tahun' => 'int|Tahun|!*?', 'jenis' => 'enum:resmi,internal,simulasi|Jenis skor|!*?|internal', 'status' => "enum:$ver|Status verifikasi|!*?|draf", 'skor' => 'dec4|Skor|*', 'cakupan' => 'dec|Cakupan indikator (%)|!*|0', 'final' => 'bool|Skor final|!*|0', 'sumber' => 'str|Sumber data|!*', 'dihitung_pada' => 'datetime|Dihitung pada|', 'catatan' => 'text|Catatan|', 'kunci_impor' => 'str|Kunci impor|',
    ]],
    'sdgs_assessment_details' => ['label' => 'Rincian Indikator SDGs', 'judul' => 'sumber', 'sembunyi' => true, 'sistem' => true, 'ringan' => true, 'fields' => [
        'assessment_id' => 'fk:sdgs.sdgs_assessments|Penilaian|!^', 'indicator_id' => 'fk:sdgs.sdgs_indicators|Indikator|!*', 'nilai' => 'dec4|Realisasi|*', 'target' => 'dec4|Target|!*|0', 'skor' => 'dec4|Skor|*', 'tidak_berlaku' => 'bool|Tidak berlaku|!*|0', 'sumber' => 'str|Sumber data|*', 'periode_data' => 'str|Periode data|', 'metode' => 'enum:manual,impor,otomatis|Cara pengisian|!|manual', 'catatan' => 'str|Catatan|',
    ]],
    'sdgs_scores' => ['label' => 'Skor per Tujuan SDGs', 'judul' => 'goal_id', 'sembunyi' => true, 'sistem' => true, 'ringan' => true, 'fields' => [
        'assessment_id' => 'fk:sdgs.sdgs_assessments|Penilaian|!^', 'goal_id' => 'fk:sdgs.sdgs_goals|Tujuan|!*', 'skor' => 'dec4|Skor|*', 'cakupan' => 'dec|Cakupan (%)|!*|0', 'terisi' => 'int|Indikator terisi|!*|0', 'total' => 'int|Jumlah indikator|!*|0',
    ]],
    'sdgs_targets' => ['label' => 'Target Desa', 'ikon' => 'graph-up-arrow', 'judul' => 'tahun', 'fields' => [
        'indicator_id' => 'fk:sdgs.sdgs_indicators|Indikator|!*', 'tahun' => 'int|Tahun|!*?', 'target' => 'dec4|Target tahunan|!*', 'dasar' => 'str|Dasar penetapan|*||Misalnya nomor Peraturan Desa tentang RPJM Desa.',
    ]],
    'sdgs_evidence' => ['label' => 'Bukti SDGs', 'judul' => 'nama', 'sembunyi' => true, 'sistem' => true, 'fields' => [
        'assessment_id' => 'fk:sdgs.sdgs_assessments|Penilaian|!^', 'indicator_id' => 'fk:sdgs.sdgs_indicators|Indikator|!*', 'nama' => 'str|Nama bukti|!*', 'berkas' => 'file:pdf,jpg,jpeg,png,xlsx|Berkas|!',
    ]],
    'sdgs_verifications' => ['label' => 'Verifikasi SDGs', 'judul' => 'keputusan', 'sembunyi' => true, 'sistem' => true, 'fields' => [
        'assessment_id' => 'fk:sdgs.sdgs_assessments|Penilaian|!^', 'waktu' => 'datetime|Waktu|!*', 'keputusan' => "enum:$ver|Keputusan|!*", 'skor' => 'dec4|Skor saat itu|*', 'oleh' => 'str|Oleh|*', 'catatan' => 'str|Catatan|*',
    ]],
]];
