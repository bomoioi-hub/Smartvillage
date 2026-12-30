<?php

namespace Modules\Kualitas\Services;

use App\Models\User;
use App\Services\NotifikasiService;
use App\Support\Nomor;
use App\Support\Tenancy;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Kependudukan\Models\Penduduk;
use Modules\Kependudukan\Models\RiwayatPenduduk;
use Modules\Kualitas\Models\DugaanDuplikat;
use Modules\Kualitas\Models\KasusData;
use Modules\Kualitas\Models\RiwayatKasus;
use Modules\Kualitas\Models\TemuanMutu;

/** Data Quality Case Management. Koreksi hanya diterapkan setelah diusulkan seorang petugas dan disetujui orang lain. */
class KasusService
{
    /** status kini => [status berikutnya => izin] */
    public const ALUR = [
        'open' => ['assigned' => 'verifikasi', 'closed' => 'setujui'],
        'assigned' => ['in_review' => 'edit', 'assigned' => 'verifikasi'],
        'in_review' => ['waiting_for_evidence' => 'edit', 'proposed_correction' => 'edit', 'resolved' => 'setujui'],
        'waiting_for_evidence' => ['in_review' => 'edit'],
        'proposed_correction' => ['approved' => 'setujui', 'rejected' => 'setujui'],
        'approved' => ['resolved' => 'setujui'],
        'rejected' => ['in_review' => 'edit', 'closed' => 'setujui'],
        'resolved' => ['closed' => 'setujui', 'in_review' => 'verifikasi'],
        'closed' => [],
    ];
    public const LABEL = ['open' => 'Open', 'assigned' => 'Assigned', 'in_review' => 'In Review', 'waiting_for_evidence' => 'Waiting for Evidence', 'proposed_correction' => 'Proposed Correction', 'approved' => 'Approved', 'rejected' => 'Rejected', 'resolved' => 'Resolved', 'closed' => 'Closed'];
    public const KOLOM = ['nik', 'nama', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'agama', 'status_perkawinan', 'hubungan_keluarga', 'nama_ayah', 'nama_ibu', 'dusun', 'rw', 'rt', 'alamat', 'pendidikan_terakhir', 'pekerjaan', 'status_penduduk', 'tanggal_perubahan'];
    private const TENGGAT = ['mendesak' => 2, 'tinggi' => 7, 'sedang' => 14, 'rendah' => 30];

    public function __construct(private NotifikasiService $n, private Tenancy $t) {}

    public function buat(array $d): KasusData
    {
        return DB::connection('operations')->transaction(function () use ($d) {
            $d['prioritas'] ??= 'sedang';
            $k = KasusData::create($d + ['nomor' => Nomor::buat('DQ', KasusData::class), 'status' => 'open', 'tenggat' => now()->addDays(self::TENGGAT[$d['prioritas']])]);
            $this->jejak($k, null, 'open', 'Kasus dibuka');

            return $k;
        });
    }

    /** Membuka kasus dari temuan tingkat tinggi yang belum memiliki kasus terbuka. */
    public function dariTemuan(): int
    {
        $ada = KasusData::whereNotIn('status', ['closed'])->whereNotNull('penduduk_id')->get(['penduduk_id', 'jenis'])->mapWithKeys(fn ($k) => [$k->penduduk_id.$k->jenis => true]);
        $n = 0;
        foreach (TemuanMutu::where('tingkat', 'tinggi')->whereNotNull('penduduk_id')->orderBy('id')->limit(500)->get() as $t) {
            if (! isset($ada[$t->penduduk_id.$t->jenis_kasus])) {
                $this->buat(['jenis' => $t->jenis_kasus, 'prioritas' => 'tinggi', 'uraian' => $t->pesan, 'penduduk_id' => $t->penduduk_id]);
                $ada[$t->penduduk_id.$t->jenis_kasus] = true;
                $n++;
            }
        }

        return $n;
    }

    public function langkah(KasusData $k, string $ke, array $d, User $oleh): void
    {
        $gagal = fn (string $f, string $p) => throw ValidationException::withMessages([$f => $p]);
        $izin = self::ALUR[$k->status][$ke] ?? $gagal('status', 'Perubahan status dari '.self::LABEL[$k->status].' tidak tersedia.');
        abort_unless($oleh->punyaIzin('kualitas.kasus_data.'.$izin), 403, 'Anda tidak memiliki izin untuk langkah ini.');
        $this->t->runAs($k->village_id, fn () => DB::connection('operations')->transaction(function () use ($k, $ke, $d, $oleh, $gagal) {
            $k = KasusData::lockForUpdate()->findOrFail($k->id);
            $dari = $k->status;
            isset(self::ALUR[$dari][$ke]) || $gagal('status', 'Status kasus sudah berubah. Muat ulang halaman.');
            $catatan = $d['catatan'] ?? null;
            $isi = ['status' => $ke];
            if ($ke === 'assigned') {
                $u = User::where(['id' => $d['petugas_id'] ?? 0, 'village_id' => $k->village_id, 'active' => true])->first() ?? $gagal('petugas_id', 'Pilih petugas aktif dari desa ini.');
                $isi += ['petugas_id' => $u->id, 'petugas' => $u->name] + array_filter(['tenggat' => $d['tenggat'] ?? null, 'prioritas' => $d['prioritas'] ?? null]);
            }
            if ($ke === 'proposed_correction') {
                $jalur = $d['jalur_koreksi'] ?? $gagal('jalur_koreksi', 'Pilih jalur koreksi.');
                filled($d['dasar_usulan'] ?? null) || $gagal('dasar_usulan', 'Sebutkan dasar usulan koreksi.');
                $kol = $d['kolom_koreksi'] ?? null;
                if ($jalur !== 'dukcapil') {
                    in_array($kol, self::KOLOM, true) || $gagal('kolom_koreksi', 'Pilih kolom yang dikoreksi.');
                    $k->penduduk_id || $gagal('kolom_koreksi', 'Kasus ini tidak terhubung dengan data penduduk.');
                    $this->coba($k, $kol, $d['nilai_usulan'] ?? null);
                }
                $isi += ['jalur_koreksi' => $jalur, 'kolom_koreksi' => $kol, 'nilai_usulan' => $d['nilai_usulan'] ?? null, 'dasar_usulan' => $d['dasar_usulan']];
            }
            if (in_array($ke, ['approved', 'rejected'], true)) {
                $pengusul = RiwayatKasus::where(['kasus_id' => $k->id, 'ke' => 'proposed_correction'])->latest('id')->first()?->created_by;
                $pengusul === $oleh->id && $gagal('status', 'Usulan koreksi harus diputuskan oleh orang yang berbeda dari pengusulnya.');
            }
            if (in_array($ke, ['rejected', 'waiting_for_evidence'], true) || ($ke === 'resolved' && $dari !== 'approved') || ($dari === 'open' && $ke === 'closed')) {
                filled($catatan) || $gagal('catatan', 'Isi catatan untuk langkah ini.');
            }
            if ($ke === 'resolved' && $dari === 'approved') {
                $this->terapkan($k, $catatan, $gagal);
            }
            $ke === 'resolved' && $isi['selesai_pada'] = now();
            $k->update($isi);
            $this->jejak($k, $dari, $ke, $catatan);
            if ($k->duplikat_id && in_array($ke, ['proposed_correction', 'approved'], true)) {
                DugaanDuplikat::whereKey($k->duplikat_id)->first()?->update(['status' => $ke === 'approved' ? 'disetujui' : 'koreksi_diajukan']);
            }
            if ($ke === 'assigned') {
                $this->n->kirim([$k->petugas_id], 'kasus_data', "Kasus {$k->nomor} ditugaskan kepada Anda", null, route('resource.show', ['kualitas', 'kasus_data', $k->id]), 'kasus-'.$k->id.'-'.$k->petugas_id, $k->village_id);
            }
        }));
    }

    /** Usulan diperiksa dengan aturan yang sama seperti formulir, tanpa disimpan. */
    private function coba(KasusData $k, string $kol, ?string $nilai): void
    {
        $r = app(\App\Modules\ModuleManager::class)->resource('kependudukan.penduduk');
        $v = validator(['nilai_usulan' => $nilai], ['nilai_usulan' => $r->fields[$kol]->rules()], [], ['nilai_usulan' => 'nilai usulan']);
        $v->validate();
        $p = Penduduk::findOrFail($k->penduduk_id);
        $p->$kol = $nilai ?: null;
        if ($e = app(ValidasiService::class)->tolak($p)) {
            throw ValidationException::withMessages(['nilai_usulan' => reset($e)]);
        }
    }

    private function terapkan(KasusData $k, ?string $catatan, callable $gagal): void
    {
        if ($k->jalur_koreksi === 'lokal') {
            $p = Penduduk::findOrFail($k->penduduk_id);
            $p->external_id && $gagal('status', 'Data ini berasal dari OpenSID. Ajukan koreksi lewat jalur OpenSID agar kedua sistem tetap sama.');
            $p->update([$k->kolom_koreksi => $k->nilai_usulan ?: null]);
            RiwayatPenduduk::create(['penduduk_id' => $p->id, 'tanggal' => now(), 'jenis' => 'koreksi', 'dasar' => $k->dasar_usulan, 'keterangan' => "Koreksi {$k->kolom_koreksi} melalui {$k->nomor}"]);
        } elseif ($k->jalur_koreksi === 'opensid') {
            $p = Penduduk::findOrFail($k->penduduk_id);
            $kini = $p->{$k->kolom_koreksi};
            $kini = $kini instanceof \DateTimeInterface ? $kini->format('Y-m-d') : (string) $kini;
            $kini === (string) $k->nilai_usulan || $gagal('status', 'Nilai di OpenSID belum berubah. Perbaiki di OpenSID, jalankan sinkronisasi, lalu selesaikan kasus ini.');
        } else {
            filled($catatan) || $gagal('catatan', 'Sebutkan bukti penyelesaian dari Dinas Dukcapil.');
        }
    }

    private function jejak(KasusData $k, ?string $dari, string $ke, ?string $catatan): void
    {
        RiwayatKasus::create(['kasus_id' => $k->id, 'waktu' => now(), 'dari' => $dari, 'ke' => $ke, 'oleh' => auth()->user()->name ?? 'Sistem', 'catatan' => $catatan ? mb_substr($catatan, 0, 190) : null]);
    }
}
