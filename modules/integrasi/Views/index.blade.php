@extends('layouts.app')
@php($L = fn ($s) => App\Modules\Field::optionLabel($s))
@php($ubah = auth()->user()->punyaIzin('integrasi.api_providers.edit'))
@section('judul', 'API Integration Hub')
@section('ket', 'Katalog sumber data resmi, kunci akses, dan status layanan.')
@section('jejak')<li class="breadcrumb-item active" aria-current="page">API Integration Hub</li>@endsection
@section('tombol')<a class="btn btn-primary" href="{{ route('integrasi.sinkron') }}">Sinkronisasi</a><a class="btn btn-outline-primary" href="{{ route('integrasi.impor') }}">Impor data resmi</a>@endsection
@section('isi')
<div class="jalur mb-3">@foreach ($pantau as $k => $n)<div><span>{{ $k }}</span><b>{{ $n }}</b></div>@endforeach</div>
<div class="row g-3 mb-3">@foreach ($penyedia as $p)<div class="col-lg-6"><div class="panel h-100"><header><h2>{{ $p->nama }}</h2><x-lencana :nilai="$p->ketersediaan" /></header><div class="isi">
<p class="small text-redup mb-2">{{ $p->pemilik }}</p><p>{{ $p->catatan }}</p>
<dl class="rincian"><div><dt>Status layanan</dt><dd><x-lencana :nilai="$p->status_layanan" /> @if ($p->terakhir_diuji)<span class="small">{{ App\Support\Format::waktu($p->terakhir_diuji) }}</span>@endif</dd></div>@if ($p->pesan)<div><dt>Pesan terakhir</dt><dd>{{ $p->pesan }}</dd></div>@endif
@if ($p->autentikasi !== 'tanpa')<div><dt>Kunci API</dt><dd>{{ isset($kunci[$p->id]) ? 'Tersimpan, berakhiran '.$kunci[$p->id] : 'Belum diisi' }}</dd></div>@endif
@foreach ($endpoint[$p->id] ?? [] as $e)<div><dt>{{ $e->nama }}</dt><dd><code class="text-break">{{ $e->metode_http }} {{ $e->jalur }}</code></dd></div>@endforeach</dl>
<div class="d-flex flex-wrap gap-2">@if ($p->dokumentasi_url)<a class="btn btn-sm btn-outline-secondary" href="{{ $p->dokumentasi_url }}" target="_blank" rel="noopener">Dokumentasi</a>@endif
@if ($ubah)<a class="btn btn-sm btn-outline-secondary" href="{{ route('resource.edit', ['integrasi', 'api_providers', $p->id]) }}">Atur</a>@if ($p->base_url)<form method="post" action="{{ route('integrasi.uji', $p->id) }}">@csrf<button class="btn btn-sm btn-outline-primary">Uji koneksi</button></form><form method="post" action="{{ route('integrasi.aktif', $p->id) }}">@csrf<button class="btn btn-sm {{ $p->aktif ? 'btn-outline-danger' : 'btn-primary' }}">{{ $p->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>@endif @endif</div>
@if ($ubah && $p->autentikasi !== 'tanpa')<form method="post" action="{{ route('integrasi.kunci', $p->id) }}" class="input-group mt-3">@csrf<input class="form-control" type="password" name="kunci" autocomplete="off" placeholder="Kunci API baru, kosongkan untuk menghapus" aria-label="Kunci API {{ $p->nama }}"><button class="btn btn-outline-primary">Simpan kunci</button></form>@endif
</div></div></div>@endforeach</div>
<div class="panel table-responsive"><header><h2>Rujukan resmi</h2></header><table class="table"><thead><tr><th>Sumber</th><th>Pemilik</th><th>Regulasi</th><th>Diperiksa</th></tr></thead><tbody>@foreach ($rujukan as $x)<tr><td><a href="{{ $x->url }}" target="_blank" rel="noopener">{{ $x->nama }}</a>@if ($x->catatan)<div class="small text-redup">{{ $x->catatan }}</div>@endif</td><td>{{ $x->pemilik }}</td><td>{{ $x->regulasi ?? '-' }}</td><td>{{ App\Support\Format::tanggal($x->diperiksa_pada) }}</td></tr>@endforeach</tbody></table></div>
@endsection
