@extends('layouts.app')
@section('judul', 'Pencarian')
@section('jejak')<li class="breadcrumb-item active" aria-current="page">Pencarian</li>@endsection
@section('isi')
<form class="d-flex gap-2 mb-3" action="{{ route('cari') }}"><input class="form-control" type="search" name="q" value="{{ $q }}" minlength="3" maxlength="80" placeholder="Nama, judul, atau nomor" aria-label="Kata yang dicari" autofocus required><button class="btn btn-primary">Cari</button></form>
@if ($q !== '')<p class="text-redup">{{ mb_strlen($q) < 3 ? 'Tulis sedikitnya tiga huruf.' : $n.' data ditemukan.' }} Data penduduk, kesehatan, dan data lain yang dilindungi hanya dapat dicari pada menunya sendiri.</p>@endif
@foreach ($hasil as $h)<section class="panel mb-3"><header><h2>{{ $h['r']->label() }}</h2><a class="small" href="{{ route('resource.index', [$h['r']->module, $h['r']->key]) }}">{{ $h['modul'] }}</a></header><div class="list-group list-group-flush">@foreach ($h['baris'] as $m)<a class="list-group-item list-group-item-action" href="{{ route('resource.show', [$h['r']->module, $h['r']->key, $m->id]) }}">{{ $m->judul() }}@if ($m->relationLoaded('village') && $m->village)<span class="small text-redup">, {{ $m->village->name }}</span>@endif</a>@endforeach</div></section>@endforeach
@endsection
