<?php
return ['key' => 'perencanaan', 'nama' => 'AI Village Advisor', 'ikon' => 'lightbulb', 'urutan' => 9, 'menu' => [
    ['label' => 'Rekomendasi Pembangunan', 'ikon' => 'lightbulb', 'route' => 'perencanaan.rekomendasi', 'izin' => 'perencanaan.village_recommendations.lihat'],
    ['label' => 'Simulasi Pembangunan', 'ikon' => 'sliders', 'route' => 'perencanaan.simulasi', 'izin' => 'perencanaan.village_scenarios.lihat'],
], 'resources' => [
    'village_recommendations' => ['label' => 'Daftar Rekomendasi', 'ikon' => 'lightbulb', 'judul' => 'masalah', 'sistem' => true, 'fields' => [
        'tahun' => 'int|Tahun|!*?', 'asal' => 'enum:sdgs,indeks_desa,idm,kualitas_data,peringkat|Asal analisis|!*?', 'masalah' => 'str|Masalah|!*', 'indikator' => 'str|Indikator|!*', 'nilai_kini' => 'str|Nilai saat ini|!*', 'target' => 'str|Target|!*', 'sumber' => 'str|Sumber data|!', 'alasan' => 'text|Alasan|!', 'prioritas' => 'enum:tinggi,sedang,rendah|Prioritas|!*?', 'program' => 'text|Program dan kegiatan yang disarankan|!', 'target_tahunan' => 'str|Target tahunan|', 'anggaran' => 'str|Anggaran indikatif|', 'keyakinan' => 'enum:tinggi,sedang,rendah|Tingkat keyakinan|!*', 'perlu_verifikasi' => 'str|Kebutuhan verifikasi|!', 'metode' => 'str|Metode|!',
        'status' => 'enum:usulan,diterima,ditunda,ditolak|Keputusan petugas|!*?|usulan', 'tanggapan' => 'text|Tanggapan petugas|', 'ditanggapi_oleh' => 'str|Ditanggapi oleh|', 'sidik' => 'str|Sidik|!',
    ]],
    'village_scenarios' => ['label' => 'Skenario Tersimpan', 'ikon' => 'sliders', 'judul' => 'nama', 'sistem' => true, 'fields' => [
        'nama' => 'str|Nama skenario|!*', 'metode' => 'enum:indeks_desa,idm,sdgs|Metodologi|!*?', 'acuan_id' => 'int|ID penilaian acuan|!', 'tahun_dasar' => 'int|Tahun dasar|!*', 'jangka_tahun' => 'int|Jangka (tahun)|!*|3', 'nilai_awal' => 'dec4|Nilai awal|*', 'nilai_akhir' => 'dec4|Nilai akhir simulasi|*', 'status_awal' => 'str|Status awal|*', 'status_akhir' => 'str|Status akhir simulasi|*', 'status_target' => 'str|Status target|*', 'anggaran' => 'money|Anggaran indikatif|*|0', 'catatan' => 'text|Catatan|',
    ]],
    'village_scenario_details' => ['label' => 'Rincian Skenario', 'judul' => 'nama', 'sembunyi' => true, 'sistem' => true, 'ringan' => true, 'fields' => [
        'scenario_id' => 'fk:perencanaan.village_scenarios|Skenario|!^', 'indikator_id' => 'int|ID indikator|!', 'nama' => 'str|Indikator|!*', 'nilai_awal' => 'dec4|Nilai awal|*', 'nilai_target' => 'dec4|Nilai target|!*', 'dampak' => 'dec4|Dampak pada nilai|*', 'program' => 'str|Program|*', 'anggaran' => 'money|Anggaran|*|0',
    ]],
]];
