<?php

namespace Modules\Hukum\Services;

use App\Services\AuditService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Hukum\Models\Ketentuan;
use Modules\Hukum\Models\Regulasi;

/** Mengurai naskah peraturan menjadi pasal dan ayat. Bunyi asli disimpan apa adanya dan versi lama tidak dihapus. */
class TeksRegulasi
{
    public function __construct(private AuditService $audit) {}

    /** @return array<int,array{bab:?string,pasal:string,ayat:?string,teks:string}> */
    public static function urai(string $t): array
    {
        $t = preg_replace('/\r\n?/', "\n", $t);
        // Penjelasan juga berjudul "Pasal n", sehingga harus dipisahkan dari batang tubuh.
        $t = preg_split('/^\s*PENJELASAN\s*$/mu', $t)[0];
        $o = [];
        $bab = $pasal = $ayat = null;
        $b = [];
        $tutup = function () use (&$o, &$b, &$bab, &$pasal, &$ayat) {
            $x = trim(preg_replace('/\s+/u', ' ', implode(' ', $b)));
            $pasal !== null && $x !== '' && $o[] = ['bab' => $bab, 'pasal' => $pasal, 'ayat' => $ayat, 'teks' => $x];
            $b = [];
        };
        $judulBab = false;
        foreach (explode("\n", $t) as $l) {
            $l = trim($l);
            if (preg_match('/^BAB\s+([IVXLCDM]+[A-Z]?)\b\s*(.*)$/u', $l, $m)) {
                $tutup();
                $bab = trim('BAB '.$m[1].' '.$m[2]);
                $pasal = null;
                $judulBab = $m[2] === '';
            } elseif (preg_match('/^Pasal\s+(\d+[A-Z]{0,2})\.?$/u', $l, $m)) {
                $tutup();
                [$pasal, $ayat, $judulBab] = [$m[1], null, false];
            } elseif ($pasal !== null && preg_match('/^\((\d+[a-z]?)\)\s*(.*)$/u', $l, $m)) {
                $tutup();
                $ayat = $m[1];
                $b[] = $m[2];
            } elseif ($judulBab && $l !== '') {
                $bab = mb_substr($bab.' '.$l, 0, 180);
                $judulBab = false;
            } elseif ($pasal !== null && preg_match('/^(Ditetapkan|Disahkan|Diundangkan) di\b/u', $l)) {
                $tutup();
                $pasal = null;
            } else {
                $b[] = $pasal === null ? '' : $l;
            }
        }
        $tutup();

        return $o;
    }

    /** @return array{baru:int,berubah:int,hilang:int,sama:int,versi:int} perbedaan dengan versi sebelumnya */
    public function muat(Regulasi $r, string $teks): array
    {
        $k = self::urai($teks);
        if (count($k) < 1) {
            throw ValidationException::withMessages(['teks' => 'Tidak ditemukan baris "Pasal n" pada naskah. Pastikan setiap pasal berada pada baris tersendiri.']);
        }
        $kunci = fn ($x) => $x['pasal'].'|'.$x['ayat'];
        $baru = [];
        foreach ($k as $x) {
            $baru[$kunci($x)] = hash('sha256', $x['teks']);
        }
        $sidik = hash('sha256', json_encode($k));
        if ($sidik === $r->sidik_teks) {
            throw ValidationException::withMessages(['teks' => 'Naskah ini sama dengan versi yang sudah dimuat.']);
        }
        $lama = Ketentuan::where(['regulasi_id' => $r->id, 'versi' => $r->versi_teks])->get()->mapWithKeys(fn ($x) => [$x->pasal.'|'.$x->ayat => $x->sidik])->all();
        $h = ['baru' => count(array_diff_key($baru, $lama)), 'hilang' => count(array_diff_key($lama, $baru)), 'berubah' => 0, 'sama' => 0];
        foreach (array_intersect_key($baru, $lama) as $i => $s) {
            $h[$s === $lama[$i] ? 'sama' : 'berubah']++;
        }
        DB::connection('operations')->transaction(function () use ($r, $k, $sidik) {
            $v = $r->versi_teks + 1;
            foreach (array_chunk($k, 200, true) as $b) {
                Ketentuan::insert(array_map(fn ($x, $i) => ['regulasi_id' => $r->id, 'versi' => $v, 'urutan' => $i + 1, 'bab' => $x['bab'] ? mb_substr($x['bab'], 0, 190) : null, 'pasal' => $x['pasal'], 'ayat' => $x['ayat'], 'teks' => $x['teks'], 'sidik' => hash('sha256', $x['teks']), 'created_by' => auth()->id(), 'created_at' => now(), 'updated_at' => now()], $b, array_keys($b)));
            }
            $r->forceFill(['versi_teks' => $v, 'jumlah_ketentuan' => count($k), 'sidik_teks' => $sidik, 'teks_dimuat_pada' => now()])->save();
        });
        $this->audit->catat('muat_teks', 'hukum.regulasi', $r->id, $h);

        return $h + ['versi' => $r->versi_teks];
    }
}
