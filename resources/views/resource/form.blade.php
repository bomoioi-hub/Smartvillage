@extends('layouts.app')
@php($kol = $r->formFields())
@php($peta = isset($kol['lat']) || array_filter($kol, fn ($f) => $f->is('geo')))
@php($ds = app(App\Support\Tenancy::class)->active() ?? $m->village)
@section('judul', ($m->exists ? 'Ubah ' : 'Tambah ').$r->label())
@section('jejak')<li class="breadcrumb-item"><a href="{{ route('resource.index', [$r->module, $r->key]) }}">{{ $r->label() }}</a></li><li class="breadcrumb-item active" aria-current="page">{{ $m->exists ? 'Ubah' : 'Tambah' }}</li>@endsection
@section('isi')
<form class="panel" @if (! $m->exists && ! $r->sensitive()) data-draf="{{ $r->id }}-{{ auth()->id() }}-{{ app(App\Support\Tenancy::class)->activeId() }}" @endif method="post" enctype="multipart/form-data" action="{{ $m->exists ? route('resource.update', [$r->module, $r->key, $m->id]) : route('resource.store', [$r->module, $r->key]) }}">
    @csrf @if ($m->exists) @method('put') @endif
    <div class="isi">
        <p class="small text-redup">Isian bertanda bintang wajib diisi.@if ($r->sensitive()) Data ini dilindungi. Setiap pembukaan dan perubahan tercatat pada audit log.@endif</p>
        <div class="row g-3">
            @foreach ($kol as $n => $f)<div class="{{ $f->is('text', 'geo') ? 'col-12' : 'col-md-6 col-xl-4' }}"><x-isian :f="$f" :nilai="$m->$n" :opsi="$opsi[$n] ?? []" /></div>@endforeach
            @if ($peta)
            <div class="col-12"><div class="form-label">Peta</div><div class="peta" data-peta-form data-lat="{{ $ds?->lat }}" data-lng="{{ $ds?->lng }}"></div>@if (isset($kol['lat']))<div class="form-text">Klik peta untuk mengisi koordinat.</div>@endif</div>
            @include('layouts.pustaka', ['pakai' => ['peta', 'gambar']])
            @endif
        </div>
    </div>
    <div class="isi border-top d-flex gap-2"><button class="btn btn-primary">Simpan</button><a class="btn btn-outline-secondary" href="{{ $m->exists ? route('resource.show', [$r->module, $r->key, $m->id]) : route('resource.index', [$r->module, $r->key]) }}">Batal</a></div>
</form>
@endsection
