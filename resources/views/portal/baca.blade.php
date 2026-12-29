@extends('portal.halaman')
@section('judul', $b->judul)
@section('ket', App\Modules\Field::optionLabel($b->jenis).', '.App\Support\Format::tanggal($b->terbit_pada))
@section('isi')<article style="max-width:70ch">@if ($b->gambar)<img class="img-fluid rounded mb-3" src="{{ route('portal.gambar', [$d->slug, 'berita', $b->id]) }}" alt="">@endif<div style="white-space:pre-line">{{ $b->isi }}</div></article>@endsection
