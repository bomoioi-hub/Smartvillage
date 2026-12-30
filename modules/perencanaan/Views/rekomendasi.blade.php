@extends('layouts.app')
@php($L = fn ($s) => App\Modules\Field::optionLabel($s))
@php($u = auth()->user())
@section('judul', 'AI Village Advisor')
@section('ket', 'Usulan program berdasarkan kesenjangan pada SDGs, Indeks Desa, dan kualitas data.')
@section('jejak')<li class="breadcrumb-item active" aria-current="page">Rekomendasi pembangunan</li>@endsection
@section('tombol')@if ($u->punyaIzin('perencanaan.village_recommendations.tambah'))<form method="post">@csrf<button class="btn btn-primary" @disabled(! $desa)>Susun ulang rekomendasi</button></form>@endif<a class="btn btn-outline-primary" href="{{ route('perencanaan.simulasi') }}">Simulasi</a>@endsection
@section('isi')
<div class="alert alert-info">Usulan disusun dengan aturan yang dapat ditelusuri dari skor tersimpan. Contoh kegiatan bersifat umum, anggaran tidak diperkirakan, dan keputusan tetap berada pada musyawarah desa.</div>
<div class="jalur mb-3">@foreach (['usulan', 'diterima', 'ditunda', 'ditolak'] as $k)<a href="{{ route('perencanaan.rekomendasi', ['status' => $k]) }}"><span>{{ $L($k) }}</span><b>{{ $jumlah[$k] ?? 0 }}</b></a>@endforeach</div>
<form method="get" class="d-flex flex-wrap gap-2 mb-3">@foreach (['asal' => ['sdgs', 'indeks_desa', 'kualitas_data'], 'prioritas' => ['tinggi', 'sedang', 'rendah'], 'status' => ['usulan', 'diterima', 'ditunda', 'ditolak']] as $k => $o)<select class="form-select form-select-sm w-auto" name="{{ $k }}" data-kirim aria-label="{{ $L($k) }}"><option value="">Semua {{ $k }}</option>@foreach ($o as $x)<option value="{{ $x }}" @selected(($f[$k] ?? '') === $x)>{{ $L($x) }}</option>@endforeach</select>@endforeach</form>
@forelse ($daftar as $r)<section class="panel mb-3"><header><h2>{{ $r->masalah }}</h2><div class="d-flex gap-1"><x-lencana :nilai="$r->prioritas" :teks="'Prioritas '.$r->prioritas" /><x-lencana :nilai="$r->status" /></div></header><div class="isi">
<div class="row g-3"><div class="col-lg-7"><p>{{ $r->alasan }}</p><p class="mb-2"><strong>Contoh kegiatan.</strong> {{ $r->program }}</p>@if ($r->target_tahunan)<p class="mb-0"><strong>Target tahunan.</strong> {{ $r->target_tahunan }}</p>@endif</div>
<div class="col-lg-5"><dl class="rincian mb-0"><div><dt>Indikator</dt><dd>{{ $desa ? '' : 'Desa '.$r->village->name.', ' }}{{ $r->indikator }}</dd></div><div><dt>Saat ini</dt><dd>{{ $r->nilai_kini }}</dd></div><div><dt>Target</dt><dd>{{ $r->target }}</dd></div><div><dt>Sumber</dt><dd>{{ $r->sumber }}, {{ $r->tahun }}</dd></div><div><dt>Keyakinan</dt><dd>{{ $L($r->keyakinan) }}. {{ $r->perlu_verifikasi }}</dd></div><div><dt>Anggaran</dt><dd>{{ $r->anggaran }}</dd></div></dl></div></div>
@if ($r->ditanggapi_oleh)<p class="small text-redup mt-2 mb-0">Diputuskan {{ $r->ditanggapi_oleh }}{{ $r->tanggapan ? ': '.$r->tanggapan : '' }}</p>@endif
@if ($u->punyaIzin('perencanaan.village_recommendations.edit'))<form method="post" action="{{ route('perencanaan.tanggapi', $r->id) }}" class="d-flex flex-wrap gap-2 mt-3 tanpa-cetak">@csrf<input class="form-control form-control-sm" style="max-width:320px" name="tanggapan" maxlength="2000" placeholder="Tanggapan" aria-label="Tanggapan">@foreach (['diterima' => 'Terima', 'ditunda' => 'Tunda', 'ditolak' => 'Tolak'] as $k => $n)<button class="btn btn-sm {{ $k === 'diterima' ? 'btn-primary' : 'btn-outline-secondary' }}" name="status" value="{{ $k }}">{{ $n }}</button>@endforeach</form>@endif</div></section>
@empty<div class="panel"><x-kosong ikon="lightbulb">{{ $desa ? 'Belum ada rekomendasi. Tekan Susun ulang rekomendasi setelah penilaian terisi.' : 'Pilih satu desa untuk menyusun rekomendasi.' }}</x-kosong></div>@endforelse
{{ $daftar->links() }}
@endsection
