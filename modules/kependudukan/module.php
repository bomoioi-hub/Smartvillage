<?php
$pend = 'tidak_sekolah,belum_tamat_sd,sd_sederajat,smp_sederajat,sma_sederajat,diploma_1_2,diploma_3,sarjana,magister,doktor';
$ya = 'ya,tidak,belum_didata';
return ['key' => 'kependudukan', 'nama' => 'Data Penduduk', 'ikon' => 'people', 'urutan' => 4, 'resources' => [
    'keluarga' => ['label' => 'Keluarga', 'ikon' => 'house-door', 'judul' => 'kepala_keluarga', 'sensitif' => true, 'fields' => [
        'no_kk' => 'enc|Nomor KK|!*', 'no_kk_hash' => 'hash|Sidik KK|~u', 'kepala_keluarga' => 'str|Kepala keluarga|!*', 'alamat' => 'text|Alamat|', 'dusun' => 'str|Dusun|*?', 'rw' => 'str|RW|*', 'rt' => 'str|RT|*', 'kode_pos' => 'str|Kode pos|',
        'status' => 'enum:aktif,pindah,bubar|Status keluarga|!*?|aktif', 'status_kesejahteraan' => 'enum:miskin,rentan,tidak_miskin,belum_didata|Status kesejahteraan|?|belum_didata|Isi menurut data resmi (misalnya DTSEN), bukan perkiraan petugas.', 'sumber_kesejahteraan' => 'str|Sumber data kesejahteraan|',
        'penerima_bansos' => "enum:$ya|Penerima bantuan sosial|?|belum_didata", 'air_minum_layak' => "enum:$ya|Akses air minum layak||belum_didata", 'sanitasi_layak' => "enum:$ya|Akses sanitasi layak||belum_didata", 'listrik' => "enum:$ya|Sambungan listrik||belum_didata", 'external_id' => 'str|ID OpenSID|~',
    ]],
    'penduduk' => ['label' => 'Penduduk', 'ikon' => 'person-vcard', 'judul' => 'nama', 'sensitif' => true, 'form' => 'kependudukan::form', 'aksi' => 'penduduk', 'fields' => [
        // A. Identitas
        'nik' => 'enc|NIK|*||16 angka. Kosongkan bila belum memiliki NIK.', 'nik_hash' => 'hash|Sidik NIK|~u', 'nama' => 'str|Nama lengkap|!*', 'jenis_kelamin' => 'enum:L,P|Jenis kelamin|!*?', 'tempat_lahir' => 'str|Tempat lahir|', 'tanggal_lahir' => 'date|Tanggal lahir|*',
        'agama' => 'enum:islam,kristen,katolik,hindu,buddha,khonghucu,kepercayaan|Agama atau kepercayaan|', 'status_perkawinan' => 'enum:belum_kawin,kawin,cerai_hidup,cerai_mati|Status perkawinan|', 'kewarganegaraan' => 'enum:WNI,WNA|Kewarganegaraan|!|WNI', 'golongan_darah' => 'enum:A,B,AB,O,tidak_tahu|Golongan darah|', 'foto' => 'image|Foto||| Hanya bila diperlukan dan diizinkan penduduk yang bersangkutan.',
        // B. Keluarga
        'keluarga_id' => 'fk:kependudukan.keluarga|Keluarga (KK)|', 'hubungan_keluarga' => 'enum:kepala_keluarga,suami,istri,anak,menantu,cucu,orang_tua,mertua,famili_lain,pembantu,lainnya|Hubungan dalam keluarga|*', 'nama_ayah' => 'str|Nama ayah|', 'nama_ibu' => 'str|Nama ibu|', 'nama_pasangan' => 'str|Nama pasangan|',
        // C. Alamat
        'dusun' => 'str|Dusun|*?', 'lingkungan' => 'str|Lingkungan|', 'rw' => 'str|RW|', 'rt' => 'str|RT|', 'alamat' => 'text|Alamat lengkap|', 'kode_pos' => 'str|Kode pos|', 'status_domisili' => 'enum:sesuai_kk,berbeda_dengan_kk,merantau|Status domisili|',
        // D. Pendidikan dan pekerjaan
        'pendidikan_terakhir' => "enum:$pend|Pendidikan terakhir|", 'pendidikan_sedang' => 'enum:tidak_sedang_sekolah,paud,sd,smp,sma,pendidikan_tinggi|Pendidikan sedang ditempuh|', 'pekerjaan' => 'str|Pekerjaan|', 'status_pekerjaan' => 'enum:bekerja,mencari_kerja,sekolah,mengurus_rumah_tangga,pensiun,tidak_bekerja|Status pekerjaan|',
        'bidang_pekerjaan' => 'enum:pertanian,perikanan,perdagangan,industri,jasa,pemerintahan,konstruksi,lainnya|Bidang pekerjaan|', 'status_usaha' => 'enum:tidak_ada,milik_sendiri,usaha_keluarga,kelompok|Status usaha|', 'jenis_usaha' => 'str|Jenis usaha|', 'keterampilan' => 'str|Keterampilan|', 'jaminan_kesehatan' => 'enum:bpjs_kesehatan,asuransi_lain,tidak_ada|Jaminan kesehatan|',
        // E. Status kependudukan
        'status_penduduk' => 'enum:tetap,sementara,datang,pindah,meninggal|Status penduduk|!*?|tetap', 'tanggal_perubahan' => 'date|Tanggal perubahan status||| Wajib untuk status datang, pindah, dan meninggal.', 'dasar_perubahan' => 'str|Dasar perubahan||| Nomor surat atau akta.',
        'status_verifikasi' => 'enum:belum,terverifikasi_dokumen,terverifikasi_sumber,perlu_perbaikan|Status verifikasi|~*?|belum', 'diverifikasi_pada' => 'datetime|Diverifikasi pada|~',
        // F. Kontak
        'telepon' => 'str|Nomor telepon|', 'whatsapp' => 'str|WhatsApp|', 'email' => 'str|Email|', 'external_id' => 'str|ID OpenSID|~',
    ]],
    'dokumen_penduduk' => ['label' => 'Dokumen Penduduk', 'ikon' => 'file-earmark-lock', 'judul' => 'jenis', 'sensitif' => true, 'aksi' => 'dokumen_penduduk', 'fields' => [
        'penduduk_id' => 'fk:kependudukan.penduduk|Penduduk|!*', 'jenis' => 'enum:ktp,kk,akta_kelahiran,akta_perkawinan,akta_kematian,surat_pindah,pendukung|Jenis dokumen|!*?', 'nomor' => 'enc|Nomor dokumen|', 'tanggal_terbit' => 'date|Tanggal terbit|', 'berkas' => 'file:pdf,jpg,jpeg,png|Berkas|',
        'simpan_sampai' => 'date|Disimpan sampai|*||Batas retensi. Setelah lewat, petugas diminta memusnahkan berkas.', 'status_verifikasi' => 'enum:belum,sesuai,tidak_sesuai|Hasil pemeriksaan|*?|belum', 'catatan' => 'text|Catatan|',
    ]],
    'riwayat_penduduk' => ['label' => 'Riwayat Kependudukan', 'judul' => 'jenis', 'tanggal' => 'tanggal', 'sembunyi' => true, 'sistem' => true, 'fields' => [
        'penduduk_id' => 'fk:kependudukan.penduduk|Penduduk|!^', 'tanggal' => 'date|Tanggal|!*', 'jenis' => 'enum:tetap,sementara,datang,pindah,meninggal,verifikasi,koreksi|Peristiwa|!*', 'dasar' => 'str|Dasar|*', 'keterangan' => 'str|Keterangan|*',
    ]],
]];
