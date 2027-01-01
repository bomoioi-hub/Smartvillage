@extends('portal.halaman')
@section('judul', 'Permohonan '.$s->nomor_permohonan)
@section('ket', $s->jenisSurat->nama)
@section('isi')
<div class="row"><div class="col-lg-7"><section class="panel"><header><h2 class="mb-0">Status</h2><x-lencana :nilai="$s->status" /></header><div class="isi"><ul class="linimasa">@foreach ($riwayat as $r)<li><strong>{{ App\Modules\Field::optionLabel($r->status) }}</strong><div>{{ $r->catatan }}</div><div class="small text-redup">{{ App\Support\Format::waktu($r->created_at) }}</div></li>@endforeach</ul>@if ($s->status === 'terbit')<p class="mb-0">Ambil surat di kantor desa dengan membawa KTP dan persyaratan asli.</p>@endif</div></section></div></div>
<p class="mt-3"><a href="{{ route('portal.surat', $d->slug) }}">Kembali ke permohonan surat</a></p>
@endsection
