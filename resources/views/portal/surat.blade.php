@extends('portal.halaman')
@section('judul', isset($j) ? $j->nama : 'Permohonan surat')
@section('isi')
@if ($t = session('permohonan'))<div class="alert alert-success"><strong>Permohonan diterima.</strong> Simpan kedua kode ini. Kode lacak tidak dapat ditampilkan ulang.<div class="fs-5 mt-2">Nomor permohonan <strong>{{ $t['nomor'] }}</strong>, kode lacak <strong>{{ $t['kode'] }}</strong></div></div>@endif
<div class="row g-4"><div class="col-lg-7">
@isset ($j)
<form class="panel" method="post" action="{{ route('portal.surat.ajukan', [$d->slug, $j->id]) }}" data-draf="surat-{{ $j->id }}">@csrf<div class="isi row g-3"><input class="isian-jebakan" name="situs" tabindex="-1" autocomplete="off" aria-hidden="true">
<div class="col-md-6"><label class="form-label wajib" for="pm">Nama lengkap</label><input class="form-control" id="pm" name="pemohon" maxlength="120" value="{{ old('pemohon') }}" autocomplete="name" required></div>
<div class="col-md-6"><label class="form-label wajib" for="nk">NIK</label><input class="form-control" id="nk" name="nik" inputmode="numeric" pattern="[0-9]{16}" maxlength="16" autocomplete="off" data-rahasia required><div class="form-text">Disimpan terenkripsi dan hanya dipakai petugas untuk mencocokkan data.</div></div>
<div class="col-md-6"><label class="form-label wajib" for="kt">Telepon atau email</label><input class="form-control" id="kt" name="kontak" maxlength="120" value="{{ old('kontak') }}" required></div>
@include('administrasi::isian')
<div class="col-12 form-check ms-2"><input class="form-check-input" type="checkbox" id="st" name="setuju" value="1" required><label class="form-check-label" for="st">Saya menyatakan data ini benar dan menyetujui pemrosesannya untuk pelayanan surat ini.</label></div>
<div class="col-12"><button class="btn btn-primary">Kirim permohonan</button> <a class="btn btn-outline-secondary" href="{{ route('portal.surat', $d->slug) }}">Kembali</a></div></div></form>
@else
<section class="panel"><header><h2 class="mb-0">Pilih jenis surat</h2></header><div class="list-group list-group-flush">@forelse ($jenis as $x)<a class="list-group-item list-group-item-action" href="{{ route('portal.surat', [$d->slug, $x->id]) }}"><div class="fw-semibold">{{ $x->nama }}</div><div class="small text-redup">{{ str_replace("\n", ', ', trim((string) $x->syarat)) }}</div></a>@empty<x-kosong ikon="envelope-paper">Desa ini belum membuka permohonan surat melalui portal.</x-kosong>@endforelse</div></section>
@endisset
</div><div class="col-lg-5">@isset ($j)<section class="panel mb-3"><header><h2 class="mb-0">Persyaratan</h2></header><div class="isi" style="white-space:pre-line">{{ $j->syarat ?: 'Tanyakan kepada kantor desa.' }}</div></section>@endisset
<form class="panel" method="post" action="{{ route('portal.surat.lacak', $d->slug) }}">@csrf<header><h2 class="mb-0">Lacak permohonan</h2></header><div class="isi vstack gap-3"><div><label class="form-label" for="nt">Nomor permohonan</label><input class="form-control" id="nt" name="nomor" value="{{ old('nomor') }}" required></div><div><label class="form-label" for="kl">Kode lacak</label><input class="form-control" id="kl" name="kode" autocomplete="off" required></div><button class="btn btn-outline-primary">Lihat status</button></div></form></div></div>
@endsection
