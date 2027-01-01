<?php

namespace App\Http\Controllers\Sistem;

use App\Http\Controllers\Controller;
use App\Models\Backup;
use App\Services\AuditService;
use App\Services\BackupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BackupController extends Controller
{
    public function __construct(private BackupService $s, private AuditService $audit) {}

    public function index()
    {
        $this->izin('sistem.backup.lihat');

        return view('sistem.backup', ['daftar' => Backup::with('user')->latest('id')->paginate(20)]);
    }

    public function buat()
    {
        $this->izin('sistem.backup.tambah');

        return $this->coba(function () {
            $b = $this->s->buat();
            $this->audit->catat('backup', 'backup', $b->id, ['berkas' => $b->berkas]);

            return 'Cadangan dibuat dan lolos verifikasi.';
        });
    }

    public function verifikasi(Backup $backup)
    {
        $this->izin('sistem.backup.lihat');

        return $this->coba(fn () => 'Cadangan utuh: '.count($this->s->verifikasi($backup)['sha256']).' berkas cocok dengan checksum.');
    }

    public function uji(Backup $backup)
    {
        $this->izin('sistem.backup.setujui');
        try {
            $h = $this->s->ujiPulih($backup);
        } catch (\Throwable $e) {
            Log::error($e);

            return redirect()->route('sistem.backup')->with('peringatan', str_contains($e->getMessage(), 'Access denied') ? 'Akun basis data tidak boleh membuat basis data sementara. Beri hak CREATE dan DROP, atau uji di server lain.' : $e->getMessage());
        }
        $this->audit->catat('uji_pulih', 'backup', $backup->id);

        return view('sistem.backup-uji', ['b' => $backup, 'hasil' => $h]);
    }

    public function unduh(Backup $backup)
    {
        $this->izin('sistem.backup.setujui');
        $this->audit->catat('unduh', 'backup', $backup->id);

        return response()->download($this->s->path($backup));
    }

    public function pulihkan(Request $r, Backup $backup)
    {
        $this->izin('sistem.backup.setujui');
        $r->validate(['konfirmasi' => 'required|in:PULIHKAN', 'password' => 'required|current_password'], ['konfirmasi.in' => 'Ketik PULIHKAN untuk melanjutkan.']);

        return $this->coba(function () use ($backup, $r) {
            $this->s->pulihkan($this->s->path($backup), $r->boolean('berkas'));
            $this->audit->catat('restore', 'backup', $backup->id, ['berkas' => $backup->berkas]);

            return 'Data dipulihkan. Cadangan keadaan sebelumnya tersimpan dengan pemicu pra_restore.';
        });
    }

    private function coba(callable $f)
    {
        try {
            return redirect()->route('sistem.backup')->with('sukses', $f());
        } catch (\Throwable $e) {
            Log::error($e);

            return redirect()->route('sistem.backup')->with('peringatan', $e->getMessage());
        }
    }
}
