<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\CariController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InstallController;
use App\Http\Controllers\KeamananAkunController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LaporanKhususController;
use App\Http\Controllers\PortalController as P;
use App\Http\Controllers\PortalPartisipasiController as PP;
use App\Http\Controllers\PwaController;
use App\Http\Controllers\ResourceController as R;
use App\Http\Controllers\Sistem\ApiKelolaController;
use App\Http\Controllers\Sistem\BackupController;
use App\Http\Controllers\Sistem\PenggunaController;
use App\Http\Controllers\Sistem\PengaturanController;
use App\Http\Controllers\Sistem\PeranController;
use App\Http\Controllers\Sistem\SampahController;
use App\Http\Controllers\Sistem\WilayahController;
use App\Http\Controllers\TentangController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('install/{n?}', [InstallController::class, 'tampil'])->whereNumber('n')->name('install');
Route::post('install/{n}', [InstallController::class, 'simpan'])->whereNumber('n')->name('install.simpan');

// Logo dan favicon dilayani lewat rute agar tidak memerlukan tautan simbolik di Windows.
Route::get('media/{p}', fn (string $p) => Storage::disk('public')->exists($p) ? Storage::disk('public')->response($p, null, ['Cache-Control' => 'public, max-age=86400']) : abort(404))->where('p', '(aplikasi|logo)/[A-Za-z0-9]+\.(png|jpg|jpeg|webp)')->name('media');

Route::get('manifest.webmanifest', [PwaController::class, 'manifest'])->name('manifest');
Route::get('sw.js', [PwaController::class, 'sw'])->name('sw');
Route::get('luring', [PwaController::class, 'luring'])->name('luring');

// Identitas aplikasi dan institusi penggagas, terbuka untuk umum
Route::get('tentang', [TentangController::class, 'index'])->name('tentang');

// Portal berita gabungan semua desa aktif
Route::get('berita', [BeritaController::class, 'index'])->name('berita');
Route::get('berita/rss', [BeritaController::class, 'rss'])->name('berita.rss');

// Portal publik
Route::get('/', [BeritaController::class, 'beranda'])->name('beranda');
Route::get('desa', [P::class, 'pilih'])->name('desa');
Route::prefix('desa/{slug}')->middleware('portal')->group(function () {
    Route::get('/', [P::class, 'beranda'])->name('portal');
    Route::get('berita/{id}', [P::class, 'baca'])->whereNumber('id')->name('portal.baca');
    Route::get('peta/data', [P::class, 'petaData'])->name('portal.peta-data');
    Route::get('gambar/{jenis}/{id}', [P::class, 'gambar'])->whereNumber('id')->name('portal.gambar');
    Route::get('berkas/{id}', [P::class, 'berkas'])->whereNumber('id')->name('portal.berkas');
    Route::post('pesan/{jenis}/{id}', [P::class, 'pesan'])->whereIn('jenis', ['bumdes', 'umkm'])->whereNumber('id')->middleware('throttle:publik')->name('portal.pesan');
    Route::post('pengaduan', [P::class, 'adukan'])->middleware('throttle:publik')->name('portal.adukan');
    Route::post('lacak', [P::class, 'lacak'])->middleware('throttle:publik')->name('portal.lacak');
    Route::get('telusur/{kode}', [P::class, 'telusur'])->where('kode', '[0-9]+-[a-f0-9]{12}')->name('portal.telusur');
    Route::get('surat/periksa/{token}', [P::class, 'periksaSurat'])->where('token', '[A-Za-z0-9]{32}')->middleware('throttle:publik')->name('portal.surat.periksa');
    Route::post('surat/lacak', [P::class, 'lacakSurat'])->middleware('throttle:publik')->name('portal.surat.lacak');
    Route::get('surat/{jenis?}', [P::class, 'surat'])->whereNumber('jenis')->name('portal.surat');
    Route::post('surat/{jenis}', [P::class, 'ajukanSurat'])->whereNumber('jenis')->middleware('throttle:publik')->name('portal.surat.ajukan');
    Route::get('partisipasi', [PP::class, 'index'])->name('portal.partisipasi');
    Route::post('partisipasi', [PP::class, 'usul'])->middleware('throttle:publik')->name('portal.usul');
    Route::post('partisipasi/{id}/dukung', [PP::class, 'dukung'])->whereNumber('id')->middleware('throttle:publik')->name('portal.dukung');
    Route::get('survei/{id}', [PP::class, 'survei'])->whereNumber('id')->name('portal.survei');
    Route::post('survei/{id}', [PP::class, 'jawab'])->whereNumber('id')->middleware('throttle:publik')->name('portal.survei.jawab');
    Route::get('perpustakaan', [PP::class, 'pustaka'])->name('portal.pustaka');
    Route::post('tanya', [P::class, 'tanya'])->middleware('throttle:publik')->name('portal.tanya');
    Route::get('{hal}', [P::class, 'halaman'])->whereIn('hal', ['profil', 'berita', 'agenda', 'galeri', 'layanan', 'statistik', 'transparansi', 'pasar', 'peta', 'pengaduan', 'tanya'])->name('portal.halaman');
});

Route::middleware('guest')->group(function () {
    Route::get('masuk', [AuthController::class, 'form'])->name('login');
    Route::post('masuk', [AuthController::class, 'login'])->name('login.kirim');
    Route::get('masuk/kode', [KeamananAkunController::class, 'kode'])->name('login.kode');
    Route::post('masuk/kode', [KeamananAkunController::class, 'periksaKode'])->name('login.kode.kirim');
});

Route::middleware(['auth', 'aktif'])->group(function () {
    Route::post('keluar', [AuthController::class, 'logout'])->name('logout');
    Route::get('dasbor', DashboardController::class)->name('dashboard');
    Route::get('profil', [AuthController::class, 'profil'])->name('profil');
    Route::post('profil', [AuthController::class, 'simpanProfil'])->name('profil.simpan');
    Route::post('profil/sandi', [AuthController::class, 'sandi'])->name('profil.sandi');
    Route::get('keamanan', [KeamananAkunController::class, 'index'])->name('keamanan');
    Route::post('keamanan/mfa', [KeamananAkunController::class, 'aktifkan'])->middleware('throttle:10,1')->name('keamanan.mfa');
    Route::delete('keamanan/mfa', [KeamananAkunController::class, 'matikan'])->name('keamanan.mfa.mati');
    Route::post('keamanan/keluarkan', [KeamananAkunController::class, 'keluarkanLain'])->middleware('throttle:10,1')->name('keamanan.keluarkan');
    Route::delete('keamanan/token/{id}', [KeamananAkunController::class, 'cabutToken'])->whereNumber('id')->name('keamanan.token');
    Route::post('pilih-desa', [AuthController::class, 'pilihDesa'])->name('pilih-desa');

    Route::prefix('modul/{modul}/{res}')->middleware('modul')->group(function () {
        Route::get('/', [R::class, 'index'])->name('resource.index');
        Route::get('data', [R::class, 'data'])->name('resource.data');
        Route::get('tambah', [R::class, 'create'])->name('resource.create');
        Route::post('/', [R::class, 'store'])->name('resource.store');
        Route::get('{id}', [R::class, 'show'])->whereNumber('id')->name('resource.show');
        Route::get('{id}/ubah', [R::class, 'edit'])->whereNumber('id')->name('resource.edit');
        Route::put('{id}', [R::class, 'update'])->whereNumber('id')->name('resource.update');
        Route::delete('{id}', [R::class, 'destroy'])->whereNumber('id')->name('resource.destroy');
        Route::get('{id}/berkas/{kolom}', [R::class, 'berkas'])->whereNumber('id')->name('resource.berkas');
    });
    Route::get('cari', CariController::class)->name('cari');
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/khusus/{jenis}', LaporanKhususController::class)->name('laporan.khusus');
    Route::get('laporan/{modul}/{res}', [LaporanController::class, 'show'])->middleware('modul')->name('laporan.show');

    Route::get('notifikasi', [PengaturanController::class, 'notifikasi'])->name('sistem.notifikasi');
    Route::post('notifikasi/{id?}', [PengaturanController::class, 'bacaNotifikasi'])->whereNumber('id')->name('sistem.notifikasi.baca');
    Route::prefix('sistem')->name('sistem.')->group(function () {
        Route::get('pengguna', [PenggunaController::class, 'index'])->name('pengguna');
        Route::get('pengguna/form/{id?}', [PenggunaController::class, 'form'])->whereNumber('id')->name('pengguna.form');
        Route::post('pengguna/{id?}', [PenggunaController::class, 'simpan'])->whereNumber('id')->name('pengguna.simpan');
        Route::post('pengguna/{id}/reset-mfa', [PenggunaController::class, 'resetMfa'])->whereNumber('id')->name('pengguna.reset-mfa');
        Route::delete('pengguna/{id}', [PenggunaController::class, 'hapus'])->whereNumber('id')->name('pengguna.hapus');
        Route::get('peran', [PeranController::class, 'index'])->name('peran');
        Route::post('peran', [PeranController::class, 'simpanBaru'])->name('peran.baru');
        Route::get('peran/{role}', [PeranController::class, 'form'])->name('peran.izin');
        Route::post('peran/{role}', [PeranController::class, 'simpan'])->name('peran.simpan');
        Route::delete('peran/{role}', [PeranController::class, 'hapus'])->name('peran.hapus');
        Route::get('wilayah', [WilayahController::class, 'index'])->name('wilayah');
        Route::post('wilayah', [WilayahController::class, 'simpan'])->name('wilayah.simpan');
        Route::put('wilayah/{region}', [WilayahController::class, 'ubah'])->name('wilayah.ubah');
        Route::delete('wilayah/{region}', [WilayahController::class, 'hapus'])->name('wilayah.hapus');
        Route::get('desa/{id?}', [WilayahController::class, 'desa'])->whereNumber('id')->name('desa');
        Route::post('desa/{id}', [WilayahController::class, 'simpanDesa'])->whereNumber('id')->name('desa.simpan');
        Route::get('pengaturan', [PengaturanController::class, 'index'])->name('pengaturan');
        Route::post('pengaturan', [PengaturanController::class, 'simpan'])->name('pengaturan.simpan');
        Route::get('inisiator/{id?}', [TentangController::class, 'kelola'])->whereNumber('id')->name('inisiator');
        Route::post('inisiator/{id?}', [TentangController::class, 'simpan'])->whereNumber('id')->name('inisiator.simpan');
        Route::delete('inisiator/{id}', [TentangController::class, 'hapus'])->whereNumber('id')->name('inisiator.hapus');
        Route::get('modul', [PengaturanController::class, 'modul'])->name('modul');
        Route::post('modul', [PengaturanController::class, 'simpanModul'])->name('modul.simpan');
        Route::get('audit', [PengaturanController::class, 'audit'])->name('audit');
        Route::get('sampah', [SampahController::class, 'index'])->name('sampah');
        Route::post('sampah', [SampahController::class, 'pulihkan'])->name('sampah.pulihkan');
        Route::get('api', [ApiKelolaController::class, 'index'])->name('api');
        Route::get('api/dokumentasi', [ApiKelolaController::class, 'dokumentasi'])->name('api.dokumentasi');
        Route::post('api/token', [ApiKelolaController::class, 'token'])->name('api.token');
        Route::post('api/token/{id}/putar', [ApiKelolaController::class, 'putar'])->whereNumber('id')->name('api.putar');
        Route::delete('api/token/{id}', [ApiKelolaController::class, 'cabut'])->whereNumber('id')->name('api.cabut');
        Route::post('api/webhook', [ApiKelolaController::class, 'webhook'])->name('api.webhook');
        Route::post('api/webhook/{id}', [ApiKelolaController::class, 'webhookUbah'])->whereNumber('id')->name('api.webhook.ubah');
        Route::get('backup', [BackupController::class, 'index'])->name('backup');
        Route::post('backup', [BackupController::class, 'buat'])->name('backup.buat');
        Route::post('backup/{backup}/verifikasi', [BackupController::class, 'verifikasi'])->name('backup.verifikasi');
        Route::post('backup/{backup}/uji', [BackupController::class, 'uji'])->middleware('throttle:4,1')->name('backup.uji');
        Route::get('backup/{backup}/unduh', [BackupController::class, 'unduh'])->name('backup.unduh');
        Route::post('backup/{backup}/pulihkan', [BackupController::class, 'pulihkan'])->name('backup.pulihkan');
    });
});
