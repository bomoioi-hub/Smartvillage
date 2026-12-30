@extends('layouts.app')
@section('judul', 'Dasbor')
@section('ket', app(App\Support\Tenancy::class)->active() ? 'Desa '.app(App\Support\Tenancy::class)->active()->name.', kode wilayah '.app(App\Support\Tenancy::class)->active()->region->code : auth()->user()->cakupan())
@section('isi')
@foreach ($notif->where('tingkat', 'bahaya')->take(3) as $n)
<div class="alert alert-danger d-flex justify-content-between align-items-center gap-2 py-2"><div><strong>{{ $n->judul }}</strong> {{ $n->isi }}</div><form method="post" action="{{ route('sistem.notifikasi.baca', $n->id) }}">@csrf<button class="btn btn-sm btn-outline-danger">Buka</button></form></div>
@endforeach
@includeWhen($kinerja, 'dasbor.desa', ['k' => $kinerja])
@includeWhen($wilayah, 'dasbor.wilayah', ['w' => $wilayah])
@foreach ($kartu as $grup => $isi)
<div class="judul-grup">{{ $grup }}</div>
<div class="jalur">@foreach ($isi as $k)@if (isset($k[3]))<a href="{{ $k[3] }}"><span>{{ $k[0] }}</span><b>{{ $k[1] }}</b></a>@else<div><span>{{ $k[0] }}</span><b>{{ $k[1] }}</b></div>@endif @endforeach</div>
@endforeach
@if (! $kartu)<div class="panel mb-3"><x-kosong>Belum ada data ringkasan untuk peran Anda. Gunakan menu di samping untuk memulai.</x-kosong></div>@endif
@php([$daftar, $deret] = collect($grafik)->partition(fn ($g) => $g['tipe'] === 'doughnut')->map->values()->all())
@php($pertama = $daftar->first())
<div class="row g-3 mt-1">
    @foreach ($deret as $g)<div class="{{ $loop->first ? 'col-xl-8' : 'col-md-6 col-xl-4' }}"><section class="panel h-100"><header><h2>{{ $g['judul'] }}</h2></header><div class="isi"><x-grafik :d="$g" :tinggi="$loop->first" /></div></section></div>@if ($loop->first && $pertama)<div class="col-xl-4"><section class="panel h-100"><header><h2>{{ $pertama['judul'] }}</h2></header><div class="isi"><x-grafik :d="$pertama" /></div></section></div>@endif @endforeach
    @foreach ($deret->isEmpty() ? $daftar : $daftar->skip(1) as $g)<div class="col-md-6 col-xl-4"><section class="panel h-100"><header><h2>{{ $g['judul'] }}</h2></header><div class="isi"><x-grafik :d="$g" /></div></section></div>@endforeach
    @if (count($titik) > 1)<div class="col-12"><section class="panel h-100"><header><h2>Sebaran desa dan aduan aktif</h2></header><div class="isi"><div class="peta" style="height:275px" data-peta-titik="{{ json_encode($titik) }}"></div><p class="small text-redup mt-2 mb-0">Warna panas menunjukkan jumlah aduan yang belum selesai.</p></div></section></div>@include('layouts.pustaka', ['pakai' => 'peta'])@endif
</div>
@if ($banding)
<section class="panel mt-3"><header><h2>Perbandingan antardesa</h2></header><div class="table-responsive"><table class="table"><thead><tr><th>Desa</th><th>Kecamatan</th>@foreach (array_keys($banding['kolom']) as $l)<th class="angka">{{ $l }}</th>@endforeach</tr></thead><tbody>
@foreach ($banding['desa'] as $v)<tr><td>{{ $v->name }}</td><td>{{ $v->region->parent?->name }}</td>@foreach ($banding['kolom'] as $l => $k)<td class="angka">{{ $l === 'Omzet POS' ? App\Support\Format::rupiah($k[$v->id] ?? 0) : App\Support\Format::angka($k[$v->id] ?? 0, $l === 'Progres fisik (%)' ? 1 : 0) }}</td>@endforeach</tr>@endforeach
</tbody></table></div></section>
@endif
@if ($notif->isNotEmpty())
<section class="panel mt-3"><header><h2>Pemberitahuan terbaru</h2><a href="{{ route('sistem.notifikasi') }}">Semua</a></header><div class="isi"><ul class="linimasa">@foreach ($notif as $n)<li><div>{{ $n->judul }}</div><div class="small text-redup">{{ $n->isi }} {{ App\Support\Format::waktu($n->created_at) }}</div></li>@endforeach</ul></div></section>
@endif
@endsection
