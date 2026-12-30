<?php

namespace Modules\Wilayah\Services;

use App\Models\Region;
use App\Models\RegionChange;
use App\Models\RegionImportBatch;
use App\Models\RegionVersion;
use App\Services\AuditService;
use App\Support\Tabel;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Pembaruan referensi wilayah melalui staging: berkas dibaca, dibandingkan dengan data yang ada, ditinjau, baru diterapkan.
 * Wilayah lama tidak pernah dihapus; yang hilang dari referensi hanya ditandai tidak aktif agar data operasional tetap utuh.
 */
class ReferensiService
{
    public const PAKET = [
        'kode' => 'KEPMENDAGRI-300.2.2-2430-2025', 'nama' => 'Kode dan Data Wilayah Administrasi Pemerintahan 2025', 'regulasi' => 'Kepmendagri Nomor 300.2.2-2430 Tahun 2025',
        'sumber_url' => 'https://github.com/cahyadsn/wilayah', 'catatan' => 'Transkripsi komunitas (Cahya DSN, lisensi MIT) atas Keputusan Menteri Dalam Negeri, bukan umpan data langsung dari Kemendagri. Cocokkan dengan salinan keputusan sebelum dipakai untuk keperluan resmi.',
    ];

    private const TINGKAT = ['provinsi', 'kabupaten', 'kecamatan', 'desa'];

    public static function paket(): string { return database_path('data/wilayah/kode_wilayah.csv.gz'); }

    public static function sah(string $kode): bool { return (bool) preg_match('/^\d{2}(\.\d{2}(\.\d{2}(\.\d{4})?)?)?$/', $kode); }

    /** Membaca berkas ke staging dan menghitung perbedaannya. Data wilayah belum berubah. */
    public function siapkan(string $berkas, string $jenis, array $versi, string $lingkup, ?int $user = null): RegionImportBatch
    {
        $sidik = hash_file('sha256', $berkas);
        $v = RegionVersion::firstOrNew(['kode' => $versi['kode']]);
        if ($v->exists && $v->diterapkan_pada && $v->checksum === $sidik) {
            throw ValidationException::withMessages(['berkas' => 'Berkas yang sama sudah diterapkan sebagai versi '.$v->kode.'.']);
        }
        [$ada, $nama] = $this->yangAda();
        $di = $tahap = [];
        $n = ['dibaca' => 0, 'tetap' => 0];
        foreach (Tabel::baca($berkas, $jenis) as $no => $b) {
            $n['dibaca']++;
            $kode = $b['kode'] ?? $b['kode_kemendagri'] ?? $b['code'] ?? '';
            $nm = trim(preg_replace('/\s+/u', ' ', $b['nama'] ?? $b['name'] ?? ''));
            $bps = preg_replace('/\D/', '', $b['kode_bps'] ?? '') ?: null;
            $kind = Region::jenisDariKode($kode, $nm);
            $x = ['code' => mb_substr($kode, 0, 30), 'name' => mb_substr($nm, 0, 120), 'kind' => $kind, 'bps_code' => $bps ? substr($bps, 0, 20) : null, 'region_id' => null, 'lama' => null, 'pesan' => null];
            $induk = strrpos($kode, '.') ? substr($kode, 0, strrpos($kode, '.')) : null;
            $salah = match (true) {
                ! self::sah($kode) => 'Kode tidak mengikuti format Kemendagri XX.XX.XX.XXXX.', $nm === '' => 'Nama wilayah kosong.', $kind === null => 'Ruas keempat harus berawalan 1 (kelurahan), 2 (desa), atau 3 (desa adat).',
                $induk !== null && ! isset($di[$induk]) && ! isset($ada[$induk]) => "Induk $induk tidak ada pada berkas maupun referensi.", default => null,
            };
            if ($salah) {
                $tahap[] = ['tindakan' => 'tidak_valid', 'pesan' => mb_substr("Baris $no: $salah", 0, 190)] + $x;
            } elseif (isset($di[$kode])) {
                $tahap[] = ['tindakan' => 'duplikat', 'pesan' => "Baris $no: kode sudah muncul sebelumnya pada berkas ini."] + $x;
            } else {
                $di[$kode] = $nm;
                [$id, $lama, $lb, $aktif, $ver] = $ada[$kode] ?? [null, null, null, true, null];
                if (! $id) {
                    $tahap[] = ['tindakan' => 'baru'] + $x;
                } elseif ($lama !== $nm || ! $aktif || ($bps && $bps !== $lb)) {
                    $tahap[] = ['tindakan' => 'ubah_nama', 'region_id' => $id, 'lama' => $lama, 'pesan' => implode(', ', array_filter([$lama !== $nm ? 'nama berubah' : null, $aktif ? null : 'diaktifkan kembali', $bps && $bps !== $lb ? 'kode BPS berubah' : null]))] + $x;
                } else {
                    $n['tetap']++;
                    $ver === null && $tahap[] = ['tindakan' => 'tetap', 'region_id' => $id, 'pesan' => 'cocok dengan referensi'] + $x;
                }
            }
        }
        if ($lingkup === 'penuh') {
            $tahap = $this->hilang($tahap, $ada, $di, $nama);
        }

        return DB::transaction(function () use ($v, $versi, $sidik, $lingkup, $user, $tahap, $n, $di) {
            $v->fill($versi + ['checksum' => $sidik, 'jumlah' => count($di), 'rincian' => $this->hitung(array_keys($di))])->save();
            RegionImportBatch::where(['version_id' => $v->id, 'status' => 'pratinjau'])->update(['status' => 'ditolak', 'diputuskan_pada' => now()]);
            $n += array_count_values(array_column($tahap, 'tindakan'));
            $batch = RegionImportBatch::create(['version_id' => $v->id, 'lingkup' => $lingkup, 'ringkasan' => $n, 'user_id' => $user]);
            foreach (array_chunk($tahap, 1000) as $c) {
                DB::table('region_import_rows')->insert(array_map(fn ($r) => ['batch_id' => $batch->id] + array_merge(array_fill_keys(['code', 'name', 'kind', 'bps_code', 'tindakan', 'region_id', 'lama', 'pesan'], null), $r), $c));
            }

            return $batch;
        });
    }

    private function hitung(array $kode): array
    {
        $o = array_fill_keys(['provinsi', 'kabupaten_kota', 'kecamatan', 'kelurahan', 'desa', 'desa_adat'], 0);
        foreach ($kode as $k) {
            $j = Region::jenisDariKode((string) $k);
            $o[in_array($j, ['kabupaten', 'kota'], true) ? 'kabupaten_kota' : $j]++;
        }

        return $o;
    }

    private function yangAda(): array
    {
        $ada = $nama = [];
        foreach (DB::table('regions')->whereIn('level', self::TINGKAT)->orderBy('id')->select('id', 'code', 'name', 'bps_code', 'active', 'version_id')->cursor() as $r) {
            $ada[$r->code] = [$r->id, $r->name, $r->bps_code, (bool) $r->active, $r->version_id];
            $nama[$r->code] = $r->name;
        }

        return [$ada, $nama];
    }

    /** Wilayah yang tidak lagi tercantum. Bila nama dan induknya sama dengan satu wilayah baru, keduanya dianggap satu wilayah yang berganti kode. */
    private function hilang(array $tahap, array $ada, array $di, array $nama): array
    {
        $kunci = function (string $kode, string $nm, array $peta): string {
            $r = explode('.', $kode);
            $i = implode('.', array_slice($r, 0, -1));
            $k = implode('.', array_slice($r, 0, 2));

            return mb_strtolower(count($r).'|'.$nm.'|'.(count($r) > 2 ? ($peta[$i] ?? '') : '').'|'.(count($r) > 3 ? ($peta[$k] ?? '') : ''));
        };
        $prov = [];
        foreach ($di as $k => $_) {
            $prov[substr((string) $k, 0, 2)] = true;
        }
        $lama = [];
        foreach ($ada as $k => $r) {
            // Provinsi yang sama sekali tidak ada pada berkas (misalnya kode demo 99) dibiarkan.
            if ($r[3] && ! isset($di[$k]) && (isset($prov[substr((string) $k, 0, 2)]) && $r[4] !== null)) {
                $lama[$kunci((string) $k, $r[1], $nama)][] = (string) $k;
            }
        }
        $baru = [];
        foreach ($tahap as $i => $t) {
            $t['tindakan'] === 'baru' && $baru[$kunci($t['code'], $t['name'], $di)][] = $i;
        }
        foreach ($lama as $k => $kode) {
            if (count($kode) === 1 && count($baru[$k] ?? []) === 1) {
                $i = $baru[$k][0];
                $tahap[$i] = ['tindakan' => 'ubah_kode', 'region_id' => $ada[$kode[0]][0], 'lama' => $kode[0], 'pesan' => 'nama dan induk sama, kode berganti'] + $tahap[$i];

                continue;
            }
            foreach ($kode as $c) {
                $tahap[] = ['code' => $c, 'name' => $ada[$c][1], 'kind' => Region::jenisDariKode($c), 'tindakan' => 'nonaktif', 'region_id' => $ada[$c][0], 'pesan' => 'tidak tercantum pada referensi baru'];
            }
        }

        return $tahap;
    }

    public function terapkan(RegionImportBatch $batch, int $user): array
    {
        $n = DB::transaction(function () use ($batch, $user) {
            $batch = RegionImportBatch::lockForUpdate()->find($batch->id);
            abort_unless($batch->status === 'pratinjau', 422, 'Impor ini sudah diputuskan.');
            $v = $batch->version;
            $perdana = ! RegionVersion::whereNotNull('diterapkan_pada')->exists();
            $kini = now();
            $hari = $kini->toDateString();
            $n = array_fill_keys(['baru', 'ubah_nama', 'ubah_kode', 'nonaktif', 'tetap'], 0);
            $catat = [];
            $ubah = function (int $id, string $jenis, ?string $dari, ?string $ke) use (&$catat, $v, $hari, $user, $kini) {
                $catat[] = ['region_id' => $id, 'jenis' => $jenis, 'dari' => $dari, 'ke' => $ke, 'version_id' => $v->id, 'dasar' => $v->regulasi, 'tanggal' => $hari, 'user_id' => $user, 'created_at' => $kini, 'updated_at' => $kini];
            };
            $q = fn (string $t) => DB::table('region_import_rows')->where(['batch_id' => $batch->id, 'tindakan' => $t]);
            // Kode lama dilepas lebih dahulu supaya pertukaran kode tidak berbenturan dengan indeks unik.
            $pindah = $q('ubah_kode')->orderByRaw('length(code)')->get();
            foreach ($pindah as $r) {
                DB::table('regions')->where('id', $r->region_id)->update(['code' => 'x'.$r->region_id]);
            }
            $id = (int) DB::table('regions')->max('id');
            foreach ([2, 5, 8, 13] as $i => $panjang) {
                $induk = $i ? DB::table('regions')->where('level', self::TINGKAT[$i - 1])->get(['id', 'code', 'path'])->keyBy('code') : collect();
                $ibu = fn (string $k) => $i ? ($induk[substr($k, 0, strrpos($k, '.'))] ?? throw ValidationException::withMessages(['berkas' => "Induk wilayah $k belum ada."])) : null;
                foreach ($pindah->filter(fn ($r) => strlen($r->code) === $panjang) as $r) {
                    $p = $ibu($r->code);
                    $lama = DB::table('regions')->where('id', $r->region_id)->value('path');
                    $jalur = ($p->path ?? '/').$r->region_id.'/';
                    DB::table('regions')->where('id', $r->region_id)->update(['code' => $r->code, 'parent_id' => $p?->id, 'kind' => $r->kind, 'version_id' => $v->id, 'updated_at' => $kini]);
                    DB::update('update regions set path = concat(?, substring(path, ?)) where path like ?', [$jalur, strlen($lama) + 1, $lama.'%']);
                    // Kode dusun, RW, dan RT menurunkan kode desanya.
                    DB::update("update regions set code = concat(?, substring(code, ?)) where level in ('dusun', 'rw', 'rt') and path like ?", [$r->code, strlen($r->lama) + 1, $jalur.'%']);
                    $ubah($r->region_id, 'ganti_kode', $r->lama, $r->code);
                    $n['ubah_kode']++;
                }
                foreach ($q('baru')->whereRaw('length(code) = ?', [$panjang])->orderBy('id')->get()->chunk(1000) as $c) {
                    $isi = [];
                    foreach ($c as $r) {
                        $p = $ibu($r->code);
                        $id++;
                        $isi[] = ['id' => $id, 'parent_id' => $p?->id, 'level' => self::TINGKAT[$i], 'kind' => $r->kind, 'code' => $r->code, 'bps_code' => $r->bps_code, 'name' => $r->name, 'active' => true, 'version_id' => $v->id, 'path' => ($p->path ?? '/').$id.'/', 'created_at' => $kini, 'updated_at' => $kini];
                        $perdana || $ubah($id, 'baru', null, $r->name);
                    }
                    DB::table('regions')->insert($isi);
                    $n['baru'] += count($isi);
                }
            }
            foreach ($q('ubah_nama')->get() as $r) {
                $x = DB::table('regions')->where('id', $r->region_id)->first();
                DB::table('regions')->where('id', $r->region_id)->update(['name' => $r->name, 'kind' => $r->kind, 'bps_code' => $r->bps_code ?? $x->bps_code, 'active' => true, 'version_id' => $v->id, 'updated_at' => $kini]);
                DB::table('villages')->where('region_id', $r->region_id)->update(['name' => $r->name]);
                $x->name !== $r->name && $ubah($r->region_id, 'ganti_nama', $x->name, $r->name);
                $x->active || $ubah($r->region_id, 'aktif', null, $r->code);
                $r->bps_code && $r->bps_code !== $x->bps_code && $ubah($r->region_id, 'kode_bps', $x->bps_code, $r->bps_code);
                $n['ubah_nama']++;
            }
            foreach ($q('nonaktif')->get() as $r) {
                DB::table('regions')->where('id', $r->region_id)->update(['active' => false, 'updated_at' => $kini]);
                $ubah($r->region_id, 'nonaktif', $r->code, null);
                $n['nonaktif']++;
            }
            $n['tetap'] = DB::table('regions')->whereIn('id', $q('tetap')->select('region_id'))->update(['version_id' => $v->id]);
            foreach (array_chunk($catat, 500) as $c) {
                RegionChange::insert($c);
            }
            $v->update(['diterapkan_pada' => $kini, 'disetujui_oleh' => $user]);
            $batch->update(['status' => 'diterapkan', 'diputuskan_oleh' => $user, 'diputuskan_pada' => $kini]);
            // Baris staging yang sudah diterapkan tidak disimpan ganda; yang tidak valid tetap ada untuk ditelusuri.
            DB::table('region_import_rows')->where('batch_id', $batch->id)->whereIn('tindakan', ['baru', 'tetap'])->delete();

            return $n;
        });
        app(AuditService::class)->catat('setujui', 'referensi_wilayah', $batch->id, $n);

        return $n;
    }

    public function tolak(RegionImportBatch $batch, int $user): void
    {
        abort_unless($batch->status === 'pratinjau', 422, 'Impor ini sudah diputuskan.');
        DB::table('region_import_rows')->where('batch_id', $batch->id)->delete();
        $batch->update(['status' => 'ditolak', 'diputuskan_oleh' => $user, 'diputuskan_pada' => now()]);
        app(AuditService::class)->catat('tolak', 'referensi_wilayah', $batch->id);
    }
}
