@extends('layouts.app')
@section('judul', $r->label())
@section('jejak')<li class="breadcrumb-item">{{ app(App\Modules\ModuleManager::class)->get($r->module)['nama'] }}</li><li class="breadcrumb-item active" aria-current="page">{{ $r->label() }}</li>@endsection
@php($lintas = $r->tenant() && ! $desa)
@if ($r->mirror())@section('ket', 'Disalin dari OpenSID. Perubahan dilakukan di OpenSID, lalu disinkronkan.')@elseif ($r->readonly())@section('ket', 'Terisi otomatis dari transaksi, sehingga tidak diubah dari halaman ini.')@endif
@section('tombol')
@if ($r->can('laporan'))<a class="btn btn-outline-primary" href="{{ route('laporan.show', [$r->module, $r->key]) }}"><i class="bi bi-file-earmark-bar-graph me-1"></i>Laporan</a>@endif
@if ($r->can('tambah') && ! $r->readonly())<a class="btn btn-primary" href="{{ route('resource.create', [$r->module, $r->key]) }}"><i class="bi bi-plus-lg me-1"></i>Tambah</a>@endif
@endsection
@section('isi')
<div class="panel">
    @if ($r->filterFields() || $r->dateField())
    <header>
        <form id="saring" class="row g-2 w-100">
            @foreach ($r->filterFields() as $n => $f)
            <div class="col-sm-6 col-lg-3">
                @if ($f->is('enum'))<select class="form-select form-select-sm" name="{{ $n }}" aria-label="{{ $f->label }}"><option value="">{{ $f->label }}: semua</option>@foreach ($f->options as $o)<option value="{{ $o }}">{{ App\Modules\Field::optionLabel($o) }}</option>@endforeach</select>
                @elseif ($f->is('fk'))<select class="form-select form-select-sm" name="{{ $n }}" aria-label="{{ $f->label }}"><option value="">{{ $f->label }}: semua</option>@foreach ($opsi[$n] as $k => $o)<option value="{{ $k }}">{{ $o }}</option>@endforeach</select>
                @elseif ($f->is('bool'))<select class="form-select form-select-sm" name="{{ $n }}" aria-label="{{ $f->label }}"><option value="">{{ $f->label }}: semua</option><option value="1">Ya</option><option value="0">Tidak</option></select>
                @else<input class="form-control form-control-sm" name="{{ $n }}" placeholder="{{ $f->label }}" aria-label="{{ $f->label }}">@endif
            </div>
            @endforeach
            @if ($r->dateField())
            <div class="col-6 col-lg-2"><input type="date" class="form-control form-control-sm" name="dari" aria-label="Dari tanggal" title="Dari tanggal"></div>
            <div class="col-6 col-lg-2"><input type="date" class="form-control form-control-sm" name="sampai" aria-label="Sampai tanggal" title="Sampai tanggal"></div>
            @endif
            <div class="col-auto"><button type="reset" class="btn btn-sm btn-outline-secondary">Bersihkan</button></div>
        </form>
    </header>
    @endif
    <div class="isi table-responsive">
        <table class="table table-hover w-100" data-tabel="{{ route('resource.data', [$r->module, $r->key]) }}">
            <thead><tr>
                @if ($lintas)<th data-tetap="1">Desa</th>@endif
                @foreach ($r->listFields() as $f)@continue($f->is('image', 'geo', 'video', 'file'))<th @if ($f->is('int', 'dec', 'dec4', 'qty', 'money') && ! $loop->first) data-angka="1" @endif @if ($f->is('fk', 'enc')) data-tetap="1" @endif>{{ $f->label }}</th>@endforeach
            </tr></thead>
        </table>
    </div>
</div>
@include('layouts.pustaka', ['pakai' => 'tabel'])
@endsection
