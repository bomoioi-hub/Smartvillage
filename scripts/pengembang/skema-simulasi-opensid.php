<?php

/**
 * Tabel tiruan untuk mode --simulasi. Hanya memuat kolom yang dibaca adapter atau diisi data rekaan,
 * disusun sendiri dari kontrak adapter dan bukan salinan skema OpenSID.
 */

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

$t = 'text';
$i = 'integer';
$tabel = [
    'config' => ['app_key' => $t, 'nama_desa' => $t, 'kode_desa' => $t, 'kode_pos' => $t, 'nama_kecamatan' => $t, 'kode_kecamatan' => $t, 'nama_kepala_camat' => $t, 'nip_kepala_camat' => $t, 'nama_kabupaten' => $t, 'kode_kabupaten' => $t, 'nama_propinsi' => $t, 'kode_propinsi' => $t, 'alamat_kantor' => $t, 'nama_kontak' => $t, 'hp_kontak' => $t, 'jabatan_kontak' => $t],
    'setting_aplikasi' => ['config_id' => $i, 'key' => $t, 'value' => $t, 'judul' => $t],
    'tweb_penduduk_agama' => ['nama' => $t], 'tweb_penduduk_pendidikan_kk' => ['nama' => $t], 'tweb_penduduk_pekerjaan' => ['nama' => $t],
    'tweb_wil_clusterdesa' => ['config_id' => $i, 'dusun' => $t, 'rt' => $t, 'rw' => $t],
    'tweb_penduduk' => ['config_id' => $i, 'nama' => $t, 'nik' => $t, 'id_kk' => $i, 'kk_level' => $i, 'sex' => $i, 'tempatlahir' => $t, 'tanggallahir' => 'date', 'nama_ayah' => $t, 'nama_ibu' => $t, 'id_cluster' => $i, 'status_dasar' => $i, 'agama_id' => $i, 'pendidikan_kk_id' => $i, 'pekerjaan_id' => $i],
    'tweb_keluarga' => ['config_id' => $i, 'no_kk' => $t, 'nik_kepala' => $i, 'id_cluster' => $i],
    'ref_jabatan' => ['config_id' => $i, 'nama' => $t],
    'tweb_desa_pamong' => ['config_id' => $i, 'pamong_nama' => $t, 'gelar_depan' => $t, 'gelar_belakang' => $t, 'pamong_status' => $i, 'jabatan_id' => $i, 'id_pend' => $i, 'pamong_nik' => $t, 'pamong_nosk' => $t, 'pamong_masajab' => $t, 'urut' => $i],
    'tweb_surat_format' => ['config_id' => $i, 'nama' => $t, 'url_surat' => $t, 'kode_surat' => $t],
    'log_surat' => ['config_id' => $i, 'id_format_surat' => $i, 'id_pend' => $i, 'id_user' => $i, 'tanggal' => 'dateTime', 'no_surat' => $t, 'nama_jabatan' => $t, 'verifikasi_operator' => $i, 'status' => $i, 'deleted_at' => 'dateTime'],
    'permohonan_surat' => ['config_id' => $i, 'id_pemohon' => $i, 'id_surat' => $i, 'isian_form' => $t, 'no_antrian' => $t, 'status' => $i, 'created_at' => 'dateTime', 'updated_at' => 'dateTime'],
    'surat_masuk' => ['config_id' => $i, 'nomor_urut' => $i, 'tanggal_penerimaan' => 'date', 'nomor_surat' => $t, 'pengirim' => $t, 'isi_singkat' => $t],
    'surat_keluar' => ['config_id' => $i, 'nomor_urut' => $i, 'tanggal_surat' => 'date', 'nomor_surat' => $t, 'tujuan' => $t, 'isi_singkat' => $t],
    'inventaris_tanah' => ['config_id' => $i, 'nama_barang' => $t, 'kode_barang' => $t, 'register' => $t, 'luas' => $i, 'tahun_pengadaan' => $i, 'letak' => $t, 'hak' => $t, 'no_sertifikat' => $t, 'tanggal_sertifikat' => 'date', 'penggunaan' => $t, 'asal' => $t, 'harga' => 'double', 'keterangan' => $t, 'visible' => $i, 'status' => $i],
    'pembangunan' => ['config_id' => $i, 'judul' => $t, 'slug' => $t, 'keterangan' => $t, 'sumber_dana' => $t, 'anggaran' => 'double', 'tahun_anggaran' => $i, 'pelaksana_kegiatan' => $t, 'lokasi' => $t, 'manfaat' => $t, 'lat' => $t, 'lng' => $t, 'status' => $i],
    'keuangan_template' => ['uuid' => 'uuid', 'parent_uuid' => $t, 'uraian' => $t],
    'keuangan' => ['config_id' => $i, 'template_uuid' => 'uuid', 'tahun' => $i, 'anggaran' => 'double', 'realisasi' => 'double'],
];
foreach ($tabel as $nama => $kolom) {
    Schema::create($nama, function (Blueprint $b) use ($nama, $kolom) {
        $b->id($nama === 'tweb_desa_pamong' ? 'pamong_id' : 'id');
        foreach ($kolom as $k => $tipe) {
            ($tipe === 'uuid' ? $b->string($k, 40) : $b->$tipe($k))->nullable();
        }
    });
}

return count($tabel);
