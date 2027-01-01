@extends('portal.halaman')
@section('judul', $s->judul)
@section('isi')
<p style="white-space:pre-line">{{ $s->pengantar }}</p>
@if ($sudah)<div class="alert alert-info">Survei ini sudah diisi dari peramban ini.</div>@else
<form class="panel" method="post" action="{{ route('portal.survei.jawab', [$d->slug, $s->id]) }}">@csrf<div class="isi vstack gap-4"><input class="isian-jebakan" name="situs" tabindex="-1" autocomplete="off" aria-hidden="true">
@foreach ($tanya as $i => $p)<fieldset><legend class="fs-6 fw-semibold {{ $p->wajib ? 'wajib' : '' }}">{{ $i + 1 }}. {{ $p->pertanyaan }}</legend>@if ($p->jenis === 'isian')<textarea class="form-control" name="j[{{ $p->id }}]" rows="3" maxlength="1000" @required($p->wajib) aria-label="{{ $p->pertanyaan }}">{{ old("j.{$p->id}") }}</textarea><div class="form-text">Jangan menuliskan data pribadi.</div>@else @foreach ($p->jenis === 'skala' ? [1 => '1, sangat tidak puas', 2 => '2', 3 => '3', 4 => '4', 5 => '5, sangat puas'] : $p->daftarPilihan() as $k => $l)<div class="form-check"><input class="form-check-input" type="radio" name="j[{{ $p->id }}]" id="p{{ $p->id }}-{{ $k }}" value="{{ $k }}" @checked((string) old("j.{$p->id}") === (string) $k) @required($p->wajib)><label class="form-check-label" for="p{{ $p->id }}-{{ $k }}">{{ $l }}</label></div>@endforeach @endif</fieldset>@endforeach
@if ($tanya->isNotEmpty())<div><button class="btn btn-primary">Kirim jawaban</button><p class="small text-redup mt-2 mb-0">Jawaban disimpan tanpa nama, akun, atau alamat IP. Penanda di peramban ini hanya mencegah pengisian ganda.</p></div>@else<x-kosong ikon="ui-checks">Pertanyaan belum tersedia.</x-kosong>@endif</div></form>@endif
@endsection
