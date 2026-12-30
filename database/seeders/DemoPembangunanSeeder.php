<?php

namespace Database\Seeders;

use App\Models\Region;
use App\Models\Role;
use App\Models\User;
use App\Models\Village;
use App\Models\VillageRegistration;
use App\Support\Tenancy;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\Indeks\Models\VillageIndexDimensions;
use Modules\Indeks\Models\VillageIndexIndicators;
use Modules\Indeks\Models\VillageIndexVersions;
use Modules\Indeks\Services\IndeksService;
use Modules\Kependudukan\Models\Keluarga;
use Modules\Kependudukan\Models\Penduduk;
use Modules\Kualitas\Models\KasusData;
use Modules\Kualitas\Services\KasusService;
use Modules\Kualitas\Services\MutuService;
use Modules\Perencanaan\Services\RekomendasiService;
use Modules\Perencanaan\Services\SimulasiService;
use Modules\Peringkat\Services\PeringkatService;
use Modules\Sdgs\Models\SdgsGoals;
use Modules\Sdgs\Models\SdgsIndicators;
use Modules\Sdgs\Models\SdgsIndicatorVersions;
use Modules\Sdgs\Services\SdgsService;

/**
 * Data rekaan untuk modul penduduk, kualitas data, SDGs, IDM, Indeks Desa, dan perencanaan pada desa demo (kode 99).
 * Sebagian data penduduk sengaja dibuat keliru agar pemeriksaan kualitas data dapat diperagakan. Seluruh skor berjenis
 * internal dan bersumber "Data demo rekaan", sehingga tidak dapat disangka skor resmi.
 */
class DemoPembangunanSeeder extends Seeder
{
    private const SUMBER = 'Data demo rekaan';
    private const LK = ['Budi', 'Agus', 'Rahmat', 'Joko', 'Hendra', 'Bayu', 'Dedi', 'Rizal', 'Surya', 'Togar', 'Eko', 'Fajar'];
    private const PR = ['Siti', 'Dewi', 'Lestari', 'Wati', 'Ratna', 'Yuni', 'Maya', 'Indah', 'Fitri', 'Rosma', 'Melati', 'Aisyah'];
    private const MARGA = ['Santoso', 'Rahayu', 'Wijaya', 'Hasanah', 'Pratama', 'Kusuma', 'Permata', 'Utami', 'Saputra', 'Handayani', 'Hidayat', 'Mulyana'];
    private Tenancy $t;

    public function run(): void
    {
        $this->t = app(Tenancy::class);
        $senyap = app()->bound('audit.senyap');
        app()->instance('audit.senyap', true);
        mt_srand(20261230);
        try {
            $v = $this->akun();
            if (! $v) {
                return;
            }
            foreach (Village::whereHas('region', fn ($q) => $q->where('code', 'like', '99.%'))->with('region')->orderBy('id')->get()->values() as $j => $ds) {
                $o = User::where('username', 'demo.operator'.($j + 1))->first();
                if (! $o || $this->t->runAs($ds->id, fn () => Penduduk::exists())) {
                    continue;
                }
                auth()->setUser($o);
                $this->t->runAs($ds->id, fn () => DB::connection('operations')->transaction(fn () => $this->desa($ds, $j, $o, $v)));
            }
            $this->nasional();
        } finally {
            $senyap || app()->forgetInstance('audit.senyap');
            auth()->forgetUser();
        }
    }

    /** Akun demo untuk peran baru, dengan kata sandi yang sama seperti akun demo lain. Mengembalikan akun verifikator. */
    private function akun(): ?User
    {
        $p = User::where('username', 'demo.provinsi')->first();
        $desa = User::where('username', 'demo.operator1')->value('village_id');
        if (! $p || ! $desa) {
            return null;
        }
        foreach (['admin_nasional' => 'nasional', 'auditor' => 'auditor', 'analis_data' => 'analis', 'admin_desa' => 'admindesa', 'petugas_pendataan' => 'pendataan', 'petugas_sdgs' => 'sdgs', 'petugas_verifikasi' => 'verifikasi', 'supervisor_data' => 'supervisor'] as $peran => $u) {
            $r = Role::where('key', $peran)->firstOrFail();
            $x = User::firstOrNew(['username' => "demo.$u"]);
            $x->exists || $x->fill(['name' => $r->name.' Demo'])->forceFill(['password' => $p->password, 'role_id' => $r->id, 'village_id' => $r->scope === 'desa' ? $desa : null, 'active' => true])->save();
        }

        return $p;
    }

    private function desa(Village $v, int $j, User $o, User $k): void
    {
        $this->penduduk($v, $j);
        app(MutuService::class)->hitung($v->id);
        app(KasusService::class)->dariTemuan();
        if ($j === 0 && ($pt = User::where('username', 'demo.pendataan')->first())) {
            foreach (KasusData::where('status', 'open')->orderBy('id')->limit(3)->get() as $n => $x) {
                auth()->setUser(User::where('username', 'demo.verifikasi')->firstOrFail());
                app(KasusService::class)->langkah($x, 'assigned', ['petugas_id' => $pt->id], User::where('username', 'demo.verifikasi')->firstOrFail());
                auth()->setUser($pt);
                $n && app(KasusService::class)->langkah($x->fresh(), 'in_review', [], $pt);
            }
        }
        auth()->setUser($o);
        $this->indeks($j, $o, $k);
        $this->sdgs($j, $o, $k);
        app(RekomendasiService::class)->susun($v->id);
        if ($j < 3) {
            $sim = app(SimulasiService::class);
            $acuan = $sim->acuan();
            [$m, $id] = explode(':', collect($acuan)->keys()->first(fn ($x) => str_starts_with($x, 'indeks_desa:')));
            $a = \Modules\Indeks\Models\VillageIndexAssessments::find($id);
            $i = array_search($a->status_desa, IndeksService::STATUS, true);
            $sim->buat($m, (int) $id, 'Rencana peningkatan tiga tahun', 3, $i > 0 ? IndeksService::STATUS[$i - 1] : null, 'Skenario peragaan.');
        }
    }

    private function penduduk(Village $v, int $j): void
    {
        $wil = str_replace('.', '', substr($v->region->code, 0, 8));
        $n = 0;
        $buat = function (array $d, bool $nik = true) use ($wil, &$n) {
            $t = Carbon::parse($d['tanggal_lahir']);
            $n++;
            $hari = (int) $t->format('d') + ($d['jenis_kelamin'] === 'P' ? 40 : 0);

            return Penduduk::create($d + ['nik' => $nik ? $wil.sprintf('%02d', $hari).$t->format('my').sprintf('%04d', $n) : null, 'tempat_lahir' => 'Kota Demo', 'agama' => 'islam', 'kewarganegaraan' => 'WNI', 'status_domisili' => 'sesuai_kk', 'golongan_darah' => ['A', 'B', 'O', 'AB'][$n % 4], 'jaminan_kesehatan' => $n % 7 ? 'bpjs_kesehatan' : 'tidak_ada', 'status_penduduk' => 'tetap', 'status_verifikasi' => $n % 3 ? 'terverifikasi_dokumen' : 'belum', 'diverifikasi_pada' => $n % 3 ? now()->subDays(mt_rand(5, 200)) : null]);
        };
        $tgl = fn (int $umur) => now()->subYears($umur)->subDays(mt_rand(1, 360))->toDateString();
        foreach (range(1, 14 + $j % 4) as $x) {
            $marga = self::MARGA[($x * 5 + $j) % 12];
            $ayah = self::LK[($x + $j) % 12]." $marga";
            $ibu = self::PR[($x * 7 + $j) % 12].' '.self::MARGA[($x + $j * 3) % 12];
            $al = ['dusun' => $x % 2 ? 'Dusun Satu' : 'Dusun Dua', 'rw' => '001', 'rt' => '00'.(1 + $x % 2), 'alamat' => 'Jalan Demo No. '.$x, 'kode_pos' => '20999'];
            $kk = Keluarga::create($al + ['no_kk' => $wil.'010120'.sprintf('%04d', $x), 'kepala_keluarga' => $ayah, 'status' => 'aktif', 'status_kesejahteraan' => ['miskin', 'rentan', 'tidak_miskin', 'tidak_miskin', 'tidak_miskin'][$x % 5], 'sumber_kesejahteraan' => self::SUMBER, 'penerima_bansos' => $x % 5 < 2 ? 'ya' : 'tidak', 'air_minum_layak' => $x % 6 ? 'ya' : 'tidak', 'sanitasi_layak' => $x % 4 ? 'ya' : 'tidak', 'listrik' => 'ya']);
            $u = mt_rand(30, 58);
            $dasar = $al + ['keluarga_id' => $kk->id];
            $buat($dasar + ['nama' => $ayah, 'jenis_kelamin' => 'L', 'tanggal_lahir' => $tgl($u), 'hubungan_keluarga' => 'kepala_keluarga', 'status_perkawinan' => 'kawin', 'nama_pasangan' => $ibu, 'nama_ayah' => self::LK[$x % 12], 'nama_ibu' => self::PR[$x % 12], 'pendidikan_terakhir' => ['sma_sederajat', 'smp_sederajat', 'sarjana'][$x % 3], 'pendidikan_sedang' => 'tidak_sedang_sekolah', 'pekerjaan' => $x % 2 ? 'Petani' : 'Pedagang', 'status_pekerjaan' => 'bekerja', 'bidang_pekerjaan' => $x % 2 ? 'pertanian' : 'perdagangan', 'telepon' => $x % 4 ? '0800-0000-'.sprintf('%04d', $x + $j * 20) : null]);
            $buat($dasar + ['nama' => $ibu, 'jenis_kelamin' => 'P', 'tanggal_lahir' => $tgl($u - 3), 'hubungan_keluarga' => 'istri', 'status_perkawinan' => 'kawin', 'nama_pasangan' => $ayah, 'nama_ayah' => self::LK[($x + 3) % 12], 'nama_ibu' => self::PR[($x + 3) % 12], 'pendidikan_terakhir' => ['sma_sederajat', 'sd_sederajat'][$x % 2], 'pendidikan_sedang' => 'tidak_sedang_sekolah', 'pekerjaan' => 'Mengurus rumah tangga', 'status_pekerjaan' => 'mengurus_rumah_tangga'], $x % 6 !== 0);
            foreach (range(1, 1 + $x % 3) as $a) {
                $l = ($x + $a) % 2 === 0;
                $um = max(1, $u - 26 - $a * 3);
                $anak = $buat($dasar + ['nama' => ($l ? self::LK : self::PR)[($x * 3 + $a + $j) % 12]." $marga", 'jenis_kelamin' => $l ? 'L' : 'P', 'tanggal_lahir' => $tgl($um), 'hubungan_keluarga' => 'anak', 'status_perkawinan' => 'belum_kawin', 'nama_ayah' => $ayah, 'nama_ibu' => $ibu, 'pendidikan_terakhir' => $um > 18 ? 'sma_sederajat' : ($um > 6 ? 'belum_tamat_sd' : 'tidak_sekolah'), 'pendidikan_sedang' => $um > 18 ? 'tidak_sedang_sekolah' : ($um > 15 ? 'sma' : ($um > 12 ? 'smp' : ($um > 6 ? 'sd' : 'paud'))), 'pekerjaan' => $um > 18 ? 'Karyawan swasta' : 'Pelajar', 'status_pekerjaan' => $um > 18 ? 'bekerja' : 'sekolah']);
            }
        }
        // Kekeliruan yang disengaja: kembaran dengan ejaan berbeda, data tidak lengkap, dan anak lebih tua dari orang tua.
        $s = $anak;
        [$dp, $bl] = explode(' ', $s->nama);
        $buat(['nama' => substr($dp, 0, -1).'h'.substr($dp, -1)." $bl", 'jenis_kelamin' => $s->jenis_kelamin, 'tanggal_lahir' => $s->tanggal_lahir->toDateString(), 'nama_ibu' => $s->nama_ibu, 'nama_ayah' => $s->nama_ayah, 'dusun' => $s->dusun, 'rt' => $s->rt, 'rw' => $s->rw], false);
        Penduduk::create(['nama' => 'Warga Tanpa Berkas '.($j + 1), 'jenis_kelamin' => 'L', 'dusun' => 'Dusun Dua']);
        $buat(['nama' => 'Pratiwi Anjani', 'jenis_kelamin' => 'P', 'tanggal_lahir' => $tgl(70), 'keluarga_id' => $s->keluarga_id, 'hubungan_keluarga' => 'anak', 'status_perkawinan' => 'belum_kawin', 'dusun' => $s->dusun]);
        $buat(['nama' => 'Suharto Lama', 'jenis_kelamin' => 'L', 'tanggal_lahir' => $tgl(77), 'dusun' => 'Dusun Satu', 'status_penduduk' => 'meninggal', 'tanggal_perubahan' => now()->subDays(40)->toDateString(), 'dasar_perubahan' => 'Akta demo']);
    }

    private function nyatakan(object $s, $a, User $o, User $k): void
    {
        foreach ([[$o, 'menunggu_verifikasi', null], [$k, 'terverifikasi', 'Diperiksa untuk peragaan.']] as [$u, $ke, $c]) {
            auth()->setUser($u);
            $s->status($a->fresh(), $ke, $c, $u);
        }
        auth()->setUser($o);
    }

    private function indeks(int $j, User $o, User $k): void
    {
        $s = app(IndeksService::class);
        $bg = [3.0, 3.9, 4.3, 3.1, 2.8, 4.0, 3.3, 2.4, 3.7, 2.0][$j];
        foreach ([['IDM-2016', 2022, -.5], ['IDM-2016', 2023, -.2], ['ID-2024', 2025, -.25], ['ID-2024', 2026, 0]] as [$kode, $th, $geser]) {
            $v = VillageIndexVersions::where('kode', $kode)->first();
            if (! $v) {
                continue;
            }
            $a = $s->buat($v, $th, 'internal', self::SUMBER);
            $isi = [];
            $mau = fn (int $dim, string $acak) => $bg + $geser + (($dim * 7 + $j * 3) % 5 - 2) * .35 + (crc32("$acak-$j") % 21 - 10) / 10;
            foreach (VillageIndexDimensions::where('version_id', $v->id)->orderBy('id')->get() as $d) {
                if ($kode === 'IDM-2016') {
                    $isi[$d->id] = round(max(.2, min(1, $mau($d->id, 'd') / 5)), 4);
                    continue;
                }
                foreach (VillageIndexIndicators::where('dimension_id', $d->id)->orderBy('id')->get() as $b) {
                    $isi[$b->id] = collect(array_keys($b->opsi))->sortBy(fn ($n) => abs($n - $mau($d->id, (string) $b->id)))->first();
                }
            }
            $s->isi($a, $isi);
            $this->nyatakan($s, $a, $o, $k);
        }
    }

    private function sdgs(int $j, User $o, User $k): void
    {
        $s = app(SdgsService::class);
        $v = SdgsIndicatorVersions::where('kode', 'SDGS-2020')->first();
        $a = $s->buat($v, 2026, 'internal', self::SUMBER);
        $isi = [];
        foreach (SdgsIndicators::with('goal')->whereIn('goal_id', SdgsGoals::where('versi_id', $v->id)->select('id'))->orderBy('id')->get() as $i) {
            $acak = crc32($i->id.'x'.$j) % 100;
            if ($acak < 8) {
                continue; // Sebagian dibiarkan kosong agar cakupan terlihat.
            }
            $c = max(.05, min(1, .82 - $j * .045 + (($i->goal->nomor * 5 + $j) % 7 - 3) * .06 + ($acak - 50) / 250));
            $isi[$i->id] = ['nilai' => match ($i->arah) {
                'ada' => $c > .55 ? 1 : 0,
                'turun' => round((float) $i->target + (1 - $c) * (($i->batas_terburuk === null ? (float) $i->target + 10 : (float) $i->batas_terburuk) - (float) $i->target) * .5, 2),
                default => round((float) $i->target * $c, 2),
            }, 'sumber' => self::SUMBER];
        }
        $s->isi($a, $isi);
        $this->nyatakan($s, $a, $o, $k);
    }

    private function nasional(): void
    {
        auth()->setUser($u = User::where('username', 'demo.provinsi')->first() ?? User::first());
        $p = app(PeringkatService::class);
        if (! \Modules\Peringkat\Models\VillageRankingSnapshots::exists()) {
            foreach ([2025, 2026] as $th) {
                $p->simpan(['metodologi' => 'indeks:ID-2024', 'jenis' => 'internal', 'tahun' => $th, 'tingkat' => 'nasional'])->update(['diterbitkan' => true]);
            }
        }
        $kec = Region::where('code', '99.02.02')->first();
        if ($kec && ! VillageRegistration::exists()) {
            foreach (['Harapan Baru' => 'menunggu_verifikasi', 'Mulya Asri' => 'draft', 'Sinar Pagi' => 'perlu_perbaikan'] as $n => $st) {
                static $x = 7;
                $r = Region::firstOrCreate(['code' => '99.02.02.'.(2000 + ++$x)], ['parent_id' => $kec->id, 'level' => 'desa', 'name' => $n]);
                $g = VillageRegistration::create(['nomor' => "REG-DEMO-$x", 'region_id' => $r->id, 'head_name' => 'Nama Rekaan', 'address' => 'Jalan Demo', 'email' => "daftar$x@example.invalid", 'phone' => '0800-0000-000'.$x, 'status' => $st, 'kunci_aktif' => $r->id, 'user_id' => $u->id]);
                $g->logs()->create(['dari' => null, 'ke' => $st, 'user_id' => $u->id, 'catatan' => $st === 'perlu_perbaikan' ? 'Unggah surat permohonan yang sudah ditandatangani.' : null]);
            }
        }
    }
}
