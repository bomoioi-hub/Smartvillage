@extends('layouts.app')
@section('judul', 'Asisten desa')
@section('ket', 'Menjawab dari data dan dokumen yang boleh Anda buka, dengan menyebut sumbernya.')
@section('jejak')<li class="breadcrumb-item">AI Analytics</li><li class="breadcrumb-item active" aria-current="page">Asisten</li>@endsection
@section('isi')
<div class="panel" style="max-width:900px"><div class="obrolan" id="obrolan" aria-live="polite"><div class="dia">Silakan bertanya tentang layanan, dokumen desa, stok, panen, atau program di desa ini.</div></div>
<div class="isi border-top"><div class="d-flex flex-wrap gap-2 mb-3">@foreach (['Bagaimana cara mengurus surat keterangan usaha?', 'Berapa stok pangan sekarang?', 'Berapa hasil panen bulan ini?', 'Apa saja agenda desa?'] as $c)<button type="button" class="btn btn-sm btn-outline-primary" data-contoh>{{ $c }}</button>@endforeach</div>
<form id="tanya" action="{{ route('ai.tanya') }}" class="d-flex gap-2"><input class="form-control" name="tanya" maxlength="500" placeholder="Tulis pertanyaan" aria-label="Pertanyaan" autocomplete="off" required><button class="btn btn-primary">Kirim</button></form></div></div>
@endsection
