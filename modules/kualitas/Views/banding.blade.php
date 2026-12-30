@extends('layouts.app')
@section('judul', 'Bandingkan dua data penduduk')
@section('jejak')<li class="breadcrumb-item"><a href="{{ route('kualitas.duplikat') }}">Duplikasi</a></li><li class="breadcrumb-item active" aria-current="page">Bandingkan</li>@endsection
@php($f = app(App\Modules\ModuleManager::class)->resource('kependudukan.penduduk')->fields)
@php([$a, $b] = [$d->pendudukA, $d->pendudukB])
@section('isi')
<div class="jalur mb-3"><div><span>Skor kemiripan</span><b>{{ App\Support\Format::angka($d->skor) }}%</b></div><div><span>Kategori</span><b><x-lencana :nilai="$d->kategori" /></b></div><div><span>NIK</span><b>{{ $d->rincian['nik_sama'] ?? false ? 'Sama' : (($d->rincian['nik_berbeda'] ?? false) ? 'Berbeda' : 'Tidak lengkap') }}</b></div><div><span>Status</span><b><x-lencana :nilai="$d->status" /></b></div></div>
<div class="row g-3"><div class="col-xl-8"><div class="panel table-responsive"><table class="table"><thead><tr><th>Kolom</th><th>Data pertama</th><th>Data kedua</th><th class="angka">Kemiripan</th></tr></thead><tbody>
@foreach (['nik', 'nama', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'keluarga_id', 'hubungan_keluarga', 'nama_ayah', 'nama_ibu', 'alamat', 'dusun', 'rw', 'rt', 'status_penduduk', 'status_verifikasi', 'external_id'] as $n)
@php([$x, $y] = array_map(fn ($p) => $n === 'keluarga_id' ? ($p?->keluarga?->judul() ?? '-') : $f[$n]->display($p?->$n), [$a, $b]))
@php($s = $d->rincian['parameter'][$n === 'keluarga_id' ? 'no_kk' : $n] ?? null)
<tr @class(['beda' => $x !== $y])><th scope="row">{{ $f[$n]->label }}</th><td>{{ $x }}</td><td>{{ $y }}</td><td class="angka">{{ $s === null ? '-' : App\Support\Format::angka($s).'%' }}</td></tr>@endforeach
<tr><th scope="row">Rincian</th>@foreach ([$a, $b] as $p)<td>@if ($p)<a href="{{ route('resource.show', ['kependudukan', 'penduduk', $p->id]) }}">Buka data</a>@endif</td>@endforeach<td></td></tr></tbody></table></div>
<p class="small text-redup mt-2">Baris yang berbeda diberi warna. Kemiripan nama memakai rata-rata Jaro-Winkler dan Levenshtein setelah gelar dan ejaan umum dinormalkan. Skor tinggi adalah petunjuk, bukan bukti. Anak kembar dan nama yang lazim dapat menghasilkan skor tinggi.</p></div>
<div class="col-xl-4">
@if ($d->catatan)<div class="panel mb-3"><header><h2>Pemeriksaan terakhir</h2></header><div class="isi"><p>{{ $d->catatan }}</p><div class="small text-redup">{{ $d->diperiksa_oleh }}, {{ App\Support\Format::waktu($d->diperiksa_pada) }}</div></div></div>@endif
@foreach ($kasus as $k)<div class="panel mb-3"><div class="isi"><a class="fw-semibold" href="{{ route('resource.show', ['kualitas', 'kasus_data', $k->id]) }}">Kasus {{ $k->nomor }}</a> <x-lencana :nilai="$k->status" :teks="Modules\Kualitas\Services\KasusService::LABEL[$k->status]" /></div></div>@endforeach
@if ($d->status !== 'disetujui' && auth()->user()->punyaIzin('kualitas.dugaan_duplikat.verifikasi'))
<form class="panel" method="post">@csrf<header><h2>Keputusan</h2></header><div class="isi vstack gap-3"><div>@foreach (['diperiksa' => 'Masih diperiksa', 'bukan_duplikat' => 'Dua orang yang berbeda', 'koreksi_diajukan' => 'Diduga orang yang sama, ajukan koreksi'] as $k => $l)<div class="form-check"><input class="form-check-input" type="radio" name="keputusan" id="k-{{ $k }}" value="{{ $k }}" required><label class="form-check-label" for="k-{{ $k }}">{{ $l }}</label></div>@endforeach</div>
<div><label class="form-label wajib" for="cat">Catatan pemeriksaan</label><textarea class="form-control" id="cat" name="catatan" rows="3" required minlength="5">{{ old('catatan') }}</textarea></div><button class="btn btn-primary">Simpan keputusan</button></div></form>@endif
</div></div>
@endsection
