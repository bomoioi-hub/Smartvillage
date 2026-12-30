<?php
$dim = 'completeness,accuracy,consistency,uniqueness,validity,timeliness';
return ['key' => 'kualitas', 'nama' => 'Community Data Quality', 'ikon' => 'shield-check', 'urutan' => 5, 'menu' => [
    ['label' => 'Dasbor Kualitas Data', 'ikon' => 'speedometer', 'route' => 'kualitas.index', 'izin' => 'kualitas.nilai_mutu.lihat'],
    ['label' => 'Deteksi Duplikasi', 'ikon' => 'files', 'route' => 'kualitas.duplikat', 'izin' => 'kualitas.dugaan_duplikat.lihat'],
    ['label' => 'Manajemen Kasus', 'ikon' => 'ticket-detailed', 'route' => 'kualitas.kasus', 'izin' => 'kualitas.kasus_data.lihat'],
], 'resources' => [
    'nilai_mutu' => ['label' => 'Nilai Kualitas Data', 'ikon' => 'graph-up', 'judul' => 'kunci', 'tanggal' => 'dihitung_pada', 'sistem' => true, 'ringan' => true, 'fields' => [
        'cakupan' => 'enum:individu,keluarga,rt,rw,dusun,desa|Tingkat|!*?', 'kunci' => 'str|Acuan|!*', 'penduduk_id' => 'fk:kependudukan.penduduk|Penduduk|^', 'periode' => 'str|Periode|!*',
        'completeness' => 'dec|Completeness|*', 'accuracy' => 'dec|Accuracy|*', 'consistency' => 'dec|Consistency|*', 'uniqueness' => 'dec|Uniqueness|*', 'validity' => 'dec|Validity|*', 'timeliness' => 'dec|Timeliness|*',
        'skor' => 'dec|Skor|*', 'bobot_terukur' => 'dec|Bobot terukur (%)|*', 'kelas' => 'enum:sangat_baik,baik,cukup,kurang,kritis,belum_terverifikasi|Kelas|!*?', 'jumlah_data' => 'int|Jumlah data|!*|1', 'dihitung_pada' => 'datetime|Dihitung pada|!',
    ]],
    'temuan_mutu' => ['label' => 'Temuan Validasi', 'ikon' => 'exclamation-triangle', 'judul' => 'pesan', 'sistem' => true, 'ringan' => true, 'fields' => [
        'penduduk_id' => 'fk:kependudukan.penduduk|Penduduk|*^', 'keluarga_id' => 'fk:kependudukan.keluarga|Keluarga|^', 'aturan' => 'str|Aturan|!', 'jenis_kasus' => 'str|Jenis kasus|!', 'dimensi' => "enum:$dim|Dimensi|!*?", 'tingkat' => 'enum:tinggi,sedang,rendah|Tingkat|!*?', 'pesan' => 'str|Temuan|!*',
    ]],
    'dugaan_duplikat' => ['label' => 'Dugaan Duplikat', 'ikon' => 'files', 'judul' => 'kategori', 'sistem' => true, 'fields' => [
        'penduduk_a_id' => 'fk:kependudukan.penduduk|Data pertama|!*^', 'penduduk_b_id' => 'fk:kependudukan.penduduk|Data kedua|!*^', 'skor' => 'dec|Skor kemiripan|!*', 'kategori' => 'enum:identik,tinggi,sedang,rendah|Kategori|!*?', 'rincian' => 'json|Rincian|', 'status' => 'enum:baru,diperiksa,bukan_duplikat,koreksi_diajukan,disetujui|Status|!*?|baru', 'catatan' => 'text|Catatan|', 'diperiksa_oleh' => 'str|Diperiksa oleh|*', 'diperiksa_pada' => 'datetime|Diperiksa pada|',
    ]],
    'kasus_data' => ['label' => 'Kasus Kualitas Data', 'ikon' => 'ticket-detailed', 'judul' => 'nomor', 'sistem' => true, 'aksi' => 'kasus', 'fields' => [
        'nomor' => 'str|Nomor tiket|!*u', 'jenis' => 'enum:nik_tidak_valid,nik_duplikat,kk_bermasalah,data_tidak_lengkap,data_tidak_konsisten,kode_wilayah_tidak_valid,konflik_opensid,dokumen_tidak_lengkap,data_tidak_mutakhir,belum_diverifikasi,anomali_tanggal|Jenis kasus|!*?', 'prioritas' => 'enum:rendah,sedang,tinggi,mendesak|Prioritas|!*?|sedang',
        'status' => 'enum:open,assigned,in_review,waiting_for_evidence,proposed_correction,approved,rejected,resolved,closed|Status|!*?|open', 'uraian' => 'text|Uraian|!', 'penduduk_id' => 'fk:kependudukan.penduduk|Penduduk|*', 'duplikat_id' => 'fk:kualitas.dugaan_duplikat|Dugaan duplikat|', 'petugas_id' => 'int|ID petugas|', 'petugas' => 'str|Penanggung jawab|*', 'tenggat' => 'date|Tenggat|*',
        'kolom_koreksi' => 'str|Kolom yang dikoreksi|', 'nilai_usulan' => 'enc|Nilai usulan|', 'dasar_usulan' => 'str|Dasar usulan|', 'jalur_koreksi' => 'enum:lokal,opensid,dukcapil|Jalur koreksi|', 'selesai_pada' => 'datetime|Selesai pada|',
    ]],
    'riwayat_kasus' => ['label' => 'Jejak Kasus', 'judul' => 'ke', 'sembunyi' => true, 'sistem' => true, 'fields' => [
        'kasus_id' => 'fk:kualitas.kasus_data|Kasus|!^', 'waktu' => 'datetime|Waktu|!*', 'dari' => 'str|Dari|*', 'ke' => 'str|Menjadi|!*', 'oleh' => 'str|Oleh|*', 'catatan' => 'str|Catatan|*',
    ]],
    'bukti_kasus' => ['label' => 'Bukti Kasus', 'judul' => 'nama', 'sembunyi' => true, 'sistem' => true, 'fields' => [
        'kasus_id' => 'fk:kualitas.kasus_data|Kasus|!^', 'nama' => 'str|Nama bukti|!*', 'berkas' => 'file:pdf,jpg,jpeg,png|Berkas|!',
    ]],
]];
