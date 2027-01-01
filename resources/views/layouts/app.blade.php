@php($u = auth()->user())
@php($mm = app(App\Modules\ModuleManager::class))
@php($t = app(App\Support\Tenancy::class))
@php($kini = request()->path())
<!DOCTYPE html>
<html lang="id">
<head>@include('layouts.kepala')</head>
<body data-sw="{{ route('sw') }}" data-aset="{{ asset('aset') }}" data-ubin="{{ config('smartvillage.peta_url') }}" data-atribusi="{{ html_entity_decode(config('smartvillage.peta_atribusi')) }}">
<a class="visually-hidden-focusable" href="#isi">Langsung ke isi</a>
<aside class="sisi" aria-label="Menu utama">
    <a class="merek" href="{{ route('dashboard') }}">
        @if (! empty($set['logo']))<img class="tanda" src="{{ route('media', $set['logo']) }}" alt="">@else<img class="tanda" src="{{ asset('aset/ikon.svg') }}" alt="">@endif
        <span>{{ $set['nama_aplikasi'] ?? 'Smart Village AI' }}<small>{{ $set['instansi'] ?? '' ?: $u->cakupan() }}</small></span>
    </a>
    <nav>
        <a href="{{ route('dashboard') }}" @class(['aktif' => request()->routeIs('dashboard')])><i class="bi bi-speedometer2"></i>Dasbor</a>
        @foreach ($mm->all() as $k => $m)
            @continue($k === 'opensid' || ! $mm->enabled($k))
            @php($res = array_filter($mm->resources($k), fn ($r) => ! $r->hidden() && $r->can('lihat')))
            @php($men = array_filter($m['menu'] ?? [], fn ($x) => Route::has($x['route']) && ($x['izin'] === null || $u->punyaIzin($x['izin']))))
            @continue(! $res && ! $men)
            @php($buka = str_starts_with($kini, "modul/$k/") || collect($men)->contains(fn ($x) => request()->routeIs($x['route'])))
            <details @if($buka) open @endif>
                <summary><i class="bi bi-{{ $m['ikon'] }}"></i>{{ $m['nama'] }}</summary>
                @foreach ($men as $x)<a href="{{ route($x['route']) }}" @class(['aktif' => request()->routeIs($x['route'])])>{{ $x['label'] }}</a>@endforeach
                @foreach ($res as $r)<a href="{{ route('resource.index', [$k, $r->key]) }}" @class(['aktif' => str_starts_with($kini.'/', "modul/$k/{$r->key}/")])>{{ $r->label() }}</a>@endforeach
            </details>
        @endforeach
        <a href="{{ route('laporan.index') }}" @class(['aktif' => request()->is('laporan*')])><i class="bi bi-file-earmark-bar-graph"></i>Laporan</a>
        @php($sis = array_filter(['sistem.wilayah' => ['Wilayah', 'sistem.wilayah.lihat'], 'sistem.desa' => ['Identitas desa', 'sistem.wilayah.lihat'], 'sistem.pengguna' => ['Pengguna', 'sistem.pengguna.lihat'], 'sistem.peran' => ['Peran dan izin', 'sistem.peran.lihat'], 'opensid.index' => ['Integrasi OpenSID', 'sistem.opensid.lihat'], 'sistem.modul' => ['Modul', 'sistem.modul.lihat'], 'sistem.inisiator' => ['Profil inisiator', 'sistem.pengaturan.edit'], 'sistem.pengaturan' => ['Pengaturan', 'sistem.pengaturan.lihat'], 'sistem.api' => ['API dan webhook', 'sistem.api.lihat'], 'sistem.backup' => ['Cadangan', 'sistem.backup.lihat'], 'sistem.audit' => ['Audit log', 'sistem.audit.lihat']], fn ($x) => $u->punyaIzin($x[1])))
        @if (app(App\Modules\ModuleManager::class)->bisaMemulihkan())<a href="{{ route('sistem.sampah') }}" @class(['aktif' => request()->routeIs('sistem.sampah')])><i class="bi bi-trash"></i>Data terhapus</a>@endif
        @if ($sis)
        <details @if(request()->is('sistem/*')) open @endif>
            <summary><i class="bi bi-gear"></i>Sistem</summary>
            @foreach ($sis as $rt => [$l])<a href="{{ route($rt) }}" @class(['aktif' => request()->routeIs($rt, $rt.'.*')])>{{ $l }}</a>@endforeach
        </details>
        @endif
        <a href="{{ route('tentang') }}" @class(['aktif' => request()->routeIs('tentang')])><i class="bi bi-info-circle"></i>Tentang aplikasi</a>
    </nav>
</aside>
<div class="tirai" data-menu></div>
<div class="isi-utama">
    <div class="atas tanpa-cetak">
        <button class="btn d-lg-none" data-menu aria-label="Buka menu"><i class="bi bi-list fs-5"></i></button>
        @php($bisa = $t->accessible())
        @if (count($bisa) > 1)
            <form method="post" action="{{ route('pilih-desa') }}" class="flex-grow-1" style="max-width:300px">@csrf
                <select name="village_id" class="form-select form-select-sm" data-kirim aria-label="Desa yang dibuka">
                    <option value="">Semua desa ({{ count($bisa) }})</option>
                    @foreach (App\Models\Village::whereIn('id', $bisa)->orderBy('name')->get(['id', 'name']) as $v)<option value="{{ $v->id }}" @selected($v->id === $t->activeId())>{{ $v->name }}</option>@endforeach
                </select>
            </form>
        @else<span class="fw-semibold text-truncate">{{ $t->active()?->name ? 'Desa '.$t->active()->name : $u->cakupan() }}</span>@endif
        <div class="ms-auto d-flex align-items-center gap-1">
            <form action="{{ route('cari') }}" class="d-none d-md-block" role="search"><input class="form-control form-control-sm" type="search" name="q" minlength="3" maxlength="80" placeholder="Cari data" aria-label="Cari data" required></form><a class="btn d-md-none" href="{{ route('cari') }}" aria-label="Cari data"><i class="bi bi-search"></i></a>
            @if ($t->active())<a class="btn btn-sm d-none d-md-inline-block" href="{{ route('portal', $t->active()->slug) }}" target="_blank" rel="noopener"><i class="bi bi-globe2 me-1"></i>Portal</a>@endif
            <button class="btn" data-tema aria-label="Ganti mode terang atau gelap"><i class="bi bi-circle-half"></i></button>
            @php($nb = App\Models\Notifikasi::where('user_id', $u->id)->whereNull('dibaca_pada')->count())
            <a class="btn position-relative" href="{{ route('sistem.notifikasi') }}" aria-label="Notifikasi, {{ $nb }} belum dibaca"><i class="bi bi-bell"></i>@if ($nb)<span class="position-absolute top-0 end-0 badge rounded-pill text-bg-danger">{{ min($nb, 99) }}</span>@endif</a>
            <div class="dropdown">
                <button class="btn dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown"><i class="bi bi-person-circle d-md-none"></i><span class="text-truncate d-none d-md-inline-block" style="max-width:170px">{{ $u->name }}</span></button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><span class="dropdown-item-text small text-redup">{{ $u->role->name }}<br>{{ $u->cakupan() }}</span></li>
                    <li><a class="dropdown-item" href="{{ route('profil') }}">Profil dan kata sandi</a></li>
                    <li><a class="dropdown-item" href="{{ route('keamanan') }}">Keamanan akun</a></li>
                    <li><form method="post" action="{{ route('logout') }}" data-hapus-draf>@csrf<button class="dropdown-item">Keluar</button></form></li>
                </ul>
            </div>
        </div>
    </div>
    <main id="isi">
        <div class="kepala">
            <div>
                @unless (request()->routeIs('dashboard'))<nav aria-label="Jejak halaman"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dasbor</a></li>@yield('jejak')</ol></nav>@endunless
                <h1>@yield('judul')</h1>
                @hasSection('ket')<div class="text-redup mt-1">@yield('ket')</div>@endif
            </div>
            <div class="d-flex gap-2 flex-wrap tanpa-cetak">@yield('tombol')</div>
        </div>
        @if ($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->count() > 1 ? 'Periksa kembali isian berikut: ' : '' }}{{ implode(' ', $errors->all()) }}</div>@endif
        @yield('isi')
    </main>
    <footer>{{ $set['footer'] ?? '' ?: config('smartvillage.tagline') }}<br><a href="{{ route('tentang') }}">Smart Village AI {{ config('smartvillage.versi') }}</a>, digagas oleh {{ config('smartvillage.penggagas') }}</footer>
</div>
@include('layouts.kaki')
</body>
</html>
