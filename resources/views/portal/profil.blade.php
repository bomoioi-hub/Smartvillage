@extends('portal.halaman')
@section('judul', 'Profil Desa '.$d->name)
@section('isi')
@php($sil = $d->region->silsilah())
<div class="row g-4"><div class="col-lg-8">
@foreach (['history' => 'Sejarah', 'vision' => 'Visi', 'mission' => 'Misi'] as $k => $l)@if ($d->$k)<section class="mb-4"><h2>{{ $l }}</h2><div style="white-space:pre-line;max-width:70ch">{{ $d->$k }}</div></section>@endif @endforeach
<section class="mb-4"><h2>Struktur pemerintahan</h2><div class="panel table-responsive"><table class="table"><thead><tr><th>Nama</th><th>Jabatan</th></tr></thead><tbody>@forelse ($aparatur as $a)<tr><td>{{ $a->nama }}</td><td>{{ $a->jabatan }}</td></tr>@empty<tr><td colspan="2"><x-kosong ikon="people">Data aparatur belum diisi.</x-kosong></td></tr>@endforelse</tbody></table></div></section>
@if ($potensi->isNotEmpty())<section><h2>Potensi desa</h2><div class="row g-3">@foreach ($potensi as $b)@include('portal.kartu-berita')@endforeach</div></section>@endif
</div><div class="col-lg-4"><div class="panel"><div class="isi"><dl class="rincian" style="grid-template-columns:110px 1fr"><dt>Kepala desa</dt><dd>{{ $d->head_name ?: '-' }}</dd><dt>Kode wilayah</dt><dd>{{ $d->region->code }}</dd><dt>Kecamatan</dt><dd>{{ $sil['kecamatan'] ?? '-' }}</dd><dt>Kabupaten</dt><dd>{{ $sil['kabupaten'] ?? '-' }}</dd><dt>Provinsi</dt><dd>{{ $sil['provinsi'] ?? '-' }}</dd><dt>Alamat</dt><dd>{{ $d->address ?: '-' }}</dd><dt>Telepon</dt><dd>{{ $d->phone ?: '-' }}</dd><dt>Email</dt><dd>{{ $d->email ?: '-' }}</dd></dl></div></div>
@if ($d->lat)<div class="peta kecil mt-3" data-peta-titik="{{ json_encode([['nama' => 'Kantor Desa '.$d->name, 'lat' => $d->lat, 'lng' => $d->lng, 'bobot' => 0]]) }}"></div>@include('layouts.pustaka', ['pakai' => 'peta'])@endif</div></div>
@endsection
