<?php

namespace Modules\Opensid\Adapters;

use App\Models\OpensidKoneksi;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

/**
 * Membaca basis data OpenSID dengan akun yang hanya memiliki hak SELECT. Koneksi ditolak bila akunnya dapat menulis.
 * Nama tabel dan kolom diverifikasi terhadap skema OpenSID 2607.0.1. Data penduduk hanya diambil dalam bentuk agregat.
 */
class DatabaseAdapter implements Adapter
{
    private ?Connection $db = null;
    private ?int $configId = null;

    public function __construct(private OpensidKoneksi $k) {}

    private function db(): Connection
    {
        if ($this->db) {
            return $this->db;
        }
        Config::set('database.connections.opensid', ['driver' => 'mysql', 'host' => $this->k->db_host, 'port' => $this->k->db_port ?: 3306, 'database' => $this->k->db_name, 'username' => $this->k->db_username, 'password' => (string) $this->k->db_password, 'charset' => 'utf8mb4', 'collation' => 'utf8mb4_general_ci', 'prefix' => '', 'strict' => false, 'options' => [\PDO::ATTR_TIMEOUT => 5]]);
        DB::purge('opensid');
        $db = DB::connection('opensid');
        foreach ($db->select('SHOW GRANTS FOR CURRENT_USER()') as $g) {
            $g = (string) current((array) $g);
            if (preg_match('/^GRANT (.+?) ON /i', $g, $m) && preg_match('/ALL PRIVILEGES|INSERT|UPDATE|DELETE|DROP|ALTER|CREATE|INDEX|TRIGGER|EXECUTE|FILE|SUPER/i', $m[1])) {
                throw new RuntimeException('Akun basis data OpenSID masih memiliki hak tulis. Gunakan akun yang hanya diberi SELECT.');
            }
        }
        $q = $db->table('config');
        $this->k->config_id ? $q->where('id', $this->k->config_id) : null;
        $ids = $q->pluck('id');
        if ($ids->count() !== 1) {
            throw new RuntimeException($ids->isEmpty() ? 'config_id tidak ditemukan di OpenSID.' : 'Basis data OpenSID ini memuat beberapa desa. Isi config_id desa yang sesuai.');
        }
        $this->configId = (int) $ids[0];

        return $this->db = $db;
    }

    /** Semua kueri dibatasi config_id karena OpenSID mendukung basis data gabungan. */
    private function t(string $tabel, string $alias = 't')
    {
        $db = $this->db();
        if (! Schema::connection('opensid')->hasTable($tabel)) {
            throw new RuntimeException("Tabel $tabel tidak ada pada OpenSID ini.");
        }

        return $db->table("$tabel as $alias")->where("$alias.config_id", $this->configId);
    }

    public function uji(): array
    {
        $db = $this->db();
        $c = $db->table('config')->where('id', $this->configId)->first(['nama_desa']);
        $v = Schema::connection('opensid')->hasTable('setting_aplikasi') ? $db->table('setting_aplikasi')->where('key', 'current_version')->value('value') : null;

        return ['versi' => $v, 'nama_desa' => $c->nama_desa, 'pesan' => "Terhubung ke basis data OpenSID Desa {$c->nama_desa} dengan akun baca saja."];
    }

    public function ambil(string $entitas): ?array
    {
        $map = fn ($rows, $f, $id = 'id') => collect($rows)->mapWithKeys(fn ($r) => [$r->$id => $f($r)])->all();
        $tgl = fn ($v) => $v && ! str_starts_with((string) $v, '0000') ? substr((string) $v, 0, 10) : null;

        return match ($entitas) {
            'statistik_penduduk' => $this->penduduk(),
            'aparatur' => $map($this->t('tweb_desa_pamong')->leftJoin('ref_jabatan as j', 'j.id', 't.jabatan_id')->leftJoin('tweb_penduduk as p', 'p.id', 't.id_pend')->where('t.pamong_status', 1)
                ->get(['t.pamong_id', 't.pamong_nama', 'p.nama as nama_penduduk', 't.gelar_depan', 't.gelar_belakang', 'j.nama as jabatan', 't.pamong_nosk', 't.pamong_masajab', 't.urut']),
                fn ($r) => ['nama' => trim(($r->gelar_depan ? $r->gelar_depan.' ' : '').($r->pamong_nama ?: $r->nama_penduduk ?: '-').($r->gelar_belakang ? ', '.$r->gelar_belakang : '')), 'jabatan' => $r->jabatan, 'nomor_sk' => $r->pamong_nosk, 'masa_jabatan' => $r->pamong_masajab ? mb_substr($r->pamong_masajab, 0, 190) : null, 'aktif' => true, 'urutan' => (int) $r->urut], 'pamong_id'),
            // Nama dan NIK pemohon tidak diambil.
            'layanan_surat' => $map($this->t('log_surat')->leftJoin('tweb_surat_format as f', 'f.id', 't.id_format_surat')->whereNull('t.deleted_at')->get(['t.id', 't.tanggal', 'f.nama as jenis', 't.no_surat', 't.nama_jabatan', 't.status', 't.verifikasi_operator']),
                fn ($r) => ['tanggal' => $tgl($r->tanggal) ?? now()->toDateString(), 'jenis_surat' => $r->jenis ?: 'Tidak diketahui', 'nomor_surat' => $r->no_surat, 'penandatangan' => $r->nama_jabatan, 'status' => (string) $r->verifikasi_operator === '-1' ? 'ditolak' : ($r->status == 1 ? 'selesai' : ($r->verifikasi_operator ? 'verifikasi' : 'konsep'))]),
            'permohonan_surat' => $map($this->t('permohonan_surat')->leftJoin('tweb_surat_format as f', 'f.id', 't.id_surat')->get(['t.id', 't.created_at', 't.updated_at', 'f.nama as jenis', 't.no_antrian', 't.status']),
                fn ($r) => ['tanggal' => $tgl($r->created_at) ?? now()->toDateString(), 'jenis_surat' => $r->jenis ?: 'Tidak diketahui', 'nomor_antrean' => $r->no_antrian, 'status' => Peta::PERMOHONAN[(int) $r->status] ?? 'sedang_diperiksa', 'tanggal_ubah' => $tgl($r->updated_at)]),
            'surat_masuk' => $map($this->t('surat_masuk')->get(['t.id', 't.tanggal_penerimaan', 't.nomor_surat', 't.pengirim', 't.isi_singkat']), fn ($r) => ['tanggal' => $tgl($r->tanggal_penerimaan) ?? now()->toDateString(), 'nomor_surat' => $r->nomor_surat, 'pengirim' => $r->pengirim, 'ringkasan' => $r->isi_singkat]),
            'surat_keluar' => $map($this->t('surat_keluar')->get(['t.id', 't.tanggal_surat', 't.nomor_surat', 't.tujuan', 't.isi_singkat']), fn ($r) => ['tanggal' => $tgl($r->tanggal_surat) ?? now()->toDateString(), 'nomor_surat' => $r->nomor_surat, 'tujuan' => $r->tujuan, 'ringkasan' => $r->isi_singkat]),
            'inventaris' => $this->inventaris(),
            'anggaran' => $this->anggaran(),
            'proyek' => $map($this->t('pembangunan')->where('t.status', 1)->get(['t.id', 't.judul', 't.keterangan', 't.tahun_anggaran', 't.sumber_dana', 't.anggaran', 't.pelaksana_kegiatan', 't.lokasi', 't.manfaat', 't.lat', 't.lng']), fn ($r) => Peta::proyek((array) $r)),
            default => null,
        };
    }

    private function inventaris(): array
    {
        $out = [];
        foreach (['inventaris_tanah' => 'tanah', 'inventaris_peralatan' => 'peralatan', 'inventaris_gedung' => 'gedung', 'inventaris_jalan' => 'jalan', 'inventaris_asset' => 'aset_tetap_lain', 'inventaris_kontruksi' => 'konstruksi'] as $tabel => $gol) {
            if (! Schema::connection('opensid')->hasTable($tabel)) {
                continue;
            }
            $kol = Schema::connection('opensid')->getColumnListing($tabel);
            foreach ($this->t($tabel)->when(in_array('visible', $kol), fn ($q) => $q->where('t.visible', 1))->get() as $r) {
                $th = $r->tahun_pengadaan ?? (isset($r->tanggal_dokument) ? substr((string) $r->tanggal_dokument, 0, 4) : null);
                $out["$gol:{$r->id}"] = ['golongan' => $gol, 'nama_barang' => mb_substr((string) $r->nama_barang, 0, 190), 'kode_barang' => $r->kode_barang ?? null, 'tahun' => (int) $th ?: null, 'asal' => isset($r->asal) ? mb_substr((string) $r->asal, 0, 190) : null, 'harga' => (float) ($r->harga ?? 0)];
            }
        }

        return $out;
    }

    /** Hanya baris rincian (kode tiga tingkat ke bawah tanpa anak) supaya jumlah tidak terhitung ganda. */
    private function anggaran(): array
    {
        $rows = $this->t('keuangan')->join('keuangan_template as k', 'k.uuid', 't.template_uuid')->get(['t.id', 't.tahun', 'k.uuid', 'k.parent_uuid', 'k.uraian', 't.anggaran', 't.realisasi']);
        $induk = $rows->pluck('parent_uuid')->filter()->flip();
        $jenis = ['4' => 'pendapatan', '5' => 'belanja', '6' => 'pembiayaan'];

        return $rows->filter(fn ($r) => ! isset($induk[$r->uuid]) && isset($jenis[$r->uuid[0]]) && ($r->anggaran != 0 || $r->realisasi != 0))
            ->mapWithKeys(fn ($r) => [$r->id => ['tahun' => (int) $r->tahun, 'jenis' => $jenis[$r->uuid[0]], 'kode' => $r->uuid, 'uraian' => mb_substr($r->uraian, 0, 190), 'anggaran' => (float) $r->anggaran, 'realisasi' => (float) $r->realisasi]])->all();
    }

    private function penduduk(): array
    {
        $hidup = fn () => $this->t('tweb_penduduk')->where('t.status_dasar', 1);
        $lp = 'sum(t.sex = 1) l, sum(t.sex = 2) p';
        $out = [];
        $r = $hidup()->selectRaw($lp)->first();
        $out['ringkasan:penduduk'] = Peta::statistik('ringkasan', 'penduduk', 'Jumlah penduduk', (int) $r->l, (int) $r->p, $hidup()->count());
        $kk = $this->t('tweb_keluarga')->join('tweb_penduduk as p', 'p.id', 't.nik_kepala')->where('p.status_dasar', 1)->count();
        $out['ringkasan:keluarga'] = Peta::statistik('ringkasan', 'keluarga', 'Jumlah keluarga', 0, 0, $kk);
        foreach ($hidup()->join('tweb_wil_clusterdesa as w', 'w.id', 't.id_cluster')->selectRaw("w.dusun k, $lp")->groupBy('w.dusun')->get() as $x) {
            $out['dusun:'.$x->k] = Peta::statistik('dusun', $x->k, $x->k, (int) $x->l, (int) $x->p);
        }
        $u = 'timestampdiff(year, t.tanggallahir, curdate())';
        foreach ($hidup()->whereNotNull('t.tanggallahir')->selectRaw("least(floor($u / 5), 15) k, $lp")->groupBy('k')->get() as $x) {
            $a = (int) $x->k * 5;
            $out["umur:$a"] = Peta::statistik('umur', (string) $a, $a >= 75 ? '75 tahun ke atas' : $a.'-'.($a + 4).' tahun', (int) $x->l, (int) $x->p);
        }
        foreach (['pendidikan' => ['tweb_penduduk_pendidikan_kk', 'pendidikan_kk_id'], 'pekerjaan' => ['tweb_penduduk_pekerjaan', 'pekerjaan_id'], 'agama' => ['tweb_penduduk_agama', 'agama_id']] as $kel => [$tabel, $kol]) {
            if (Schema::connection('opensid')->hasTable($tabel)) {
                foreach ($hidup()->join("$tabel as r", 'r.id', "t.$kol")->selectRaw("r.id k, max(r.nama) n, $lp")->groupBy('r.id')->get() as $x) {
                    $out["$kel:{$x->k}"] = Peta::statistik($kel, (string) $x->k, $x->n, (int) $x->l, (int) $x->p);
                }
            }
        }

        return $out;
    }
}
