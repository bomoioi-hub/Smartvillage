@extends('portal.halaman')
@section('judul', 'Pemeriksaan keaslian surat')
@section('isi')
<div class="row"><div class="col-lg-7">
@if (! $h)<div class="alert alert-danger"><strong>Surat tidak ditemukan.</strong> Kode ini tidak tercatat pada Desa {{ $d->name }}. Tanyakan kepada kantor desa sebelum memakai surat tersebut.</div>
@else @php($s = $h['surat'])
@if (! $h['utuh'])<div class="alert alert-danger"><strong>Data surat tidak utuh.</strong> Hubungi kantor desa.</div>@elseif ($s->status === 'dibatalkan')<div class="alert alert-danger"><strong>Surat ini telah dibatalkan</strong> dan tidak berlaku.</div>@elseif ($s->berlaku_sampai && $s->berlaku_sampai->endOfDay()->isPast())<div class="alert alert-warning"><strong>Surat asli, tetapi masa berlakunya sudah lewat.</strong></div>@else<div class="alert alert-success"><strong>Surat tercatat dan berlaku.</strong></div>@endif
<section class="panel"><div class="isi"><dl class="rincian"><dt>Jenis surat</dt><dd>{{ $s->jenisSurat->nama }}</dd><dt>Nomor</dt><dd>{{ $s->nomor_surat }}</dd><dt>Atas nama</dt><dd>{{ $nama }}</dd><dt>Terbit</dt><dd>{{ App\Support\Format::tanggal($s->terbit_pada) }}</dd><dt>Berlaku sampai</dt><dd>{{ $s->berlaku_sampai ? App\Support\Format::tanggal($s->berlaku_sampai) : 'Tidak dibatasi' }}</dd><dt>Penanda tangan</dt><dd>{{ $s->penandatangan }}, {{ $s->jabatan_penandatangan }}</dd></dl></div></section>
<p class="small text-redup mt-3">Cocokkan nomor, tanggal, dan nama dengan surat yang Anda pegang. Nama disamarkan untuk melindungi data pribadi. Pemeriksaan ini bukan sertifikat elektronik.</p>@endif
</div></div>
@endsection
