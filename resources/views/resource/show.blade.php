@extends('layouts.app')
@php($bisaNik = $r->can('verifikasi') || $r->can('edit'))
@php($geo = collect($r->fields)->first(fn ($f) => $f->is('geo') && $m->{$f->name}))
@section('judul', $m->judul())
@section('jejak')<li class="breadcrumb-item"><a href="{{ route('resource.index', [$r->module, $r->key]) }}">{{ $r->label() }}</a></li><li class="breadcrumb-item active" aria-current="page">Rincian</li>@endsection
@section('tombol')
@if ($r->id === 'posyandu.balita' && auth()->user()->punyaIzin('posyandu.pemeriksaan_balita.lihat'))<a class="btn btn-outline-primary" href="{{ route('posyandu.anak', $m->id) }}"><i class="bi bi-graph-up me-1"></i>Grafik pertumbuhan</a>@endif
@if (! $r->readonly())
@if ($r->can('edit'))<a class="btn btn-primary" href="{{ route('resource.edit', [$r->module, $r->key, $m->id]) }}"><i class="bi bi-pencil me-1"></i>Ubah</a>@endif
@if ($r->can('hapus'))<form method="post" action="{{ route('resource.destroy', [$r->module, $r->key, $m->id]) }}" data-konfirmasi="Data &quot;{{ $m->judul() }}&quot; akan dihapus." data-ya="Hapus">@csrf @method('delete')<button class="btn btn-outline-danger"><i class="bi bi-trash me-1"></i>Hapus</button></form>@endif
@endif
@endsection
@section('isi')
<div class="row g-3">
    <div class="{{ $geo || $m->lat || $riwayat->isNotEmpty() || isset($r->def['aksi']) ? 'col-xl-8' : 'col-12' }}">
        <div class="panel"><div class="isi"><dl class="rincian">
            @if ($r->tenant() && $m->village)<dt>Desa</dt><dd>{{ $m->village->name }}</dd>@endif
            @foreach ($r->fields as $n => $f)
            @continue($f->is('hash', 'geo', 'json') || ($f->is('image', 'file', 'video') && ! $m->$n))
            <dt>{{ $f->label }}</dt>
            <dd>@if ($f->is('fk'))@php($t = $m->{$f->relation()})@php($tr = app(App\Modules\ModuleManager::class)->resource($f->target))@if ($t && $tr->can('lihat') && ! $tr->hidden())<a href="{{ route('resource.show', [$tr->module, $tr->key, $t->id]) }}">{{ $t->judul() }}</a>@else{{ $t?->judul() ?? '-' }}@endif
                @elseif ($f->is('image'))<a href="{{ route('resource.berkas', [$r->module, $r->key, $m->id, $n]) }}"><img src="{{ route('resource.berkas', [$r->module, $r->key, $m->id, $n]) }}" alt="{{ $f->label }}" class="img-fluid rounded border" style="max-height:240px"></a>
                @elseif ($f->is('video'))<video controls preload="metadata" class="rounded" style="max-width:100%;max-height:260px" src="{{ route('resource.berkas', [$r->module, $r->key, $m->id, $n]) }}"></video>
                @elseif ($f->is('file'))<a href="{{ route('resource.berkas', [$r->module, $r->key, $m->id, $n]) }}"><i class="bi bi-paperclip"></i> Buka berkas</a>
                @elseif ($f->is('enum', 'bool') && $m->$n !== null)<x-lencana :nilai="$m->$n" :teks="$f->display($m->$n)" />
                @elseif ($f->identity() && $m->$n && $bisaNik && request()->boolean('buka')){{ $m->$n }}
                @elseif ($f->identity() && $m->$n){{ $f->display($m->$n) }}@if ($bisaNik) <a class="small tanpa-cetak" href="{{ request()->fullUrlWithQuery(['buka' => 1]) }}">Tampilkan</a>@endif
                @elseif ($f->is('enc') && $m->$n && ! $bisaNik){{ App\Modules\Field::mask($m->$n) }}
                @else{{ $f->display($m->$n) }}@endif</dd>
            @endforeach
            <dt>Dicatat</dt><dd>{{ App\Support\Format::waktu($m->created_at) }}{{ $m->updated_at && $m->updated_at->ne($m->created_at) ? ', diubah '.App\Support\Format::waktu($m->updated_at) : '' }}</dd>
        </dl></div></div>
        @foreach ($anak as $a)
        @php($kf = array_filter($a['r']->fields, fn ($f) => $f->inList && ! $f->is('hash', 'json', 'image', 'geo', 'video', 'file', 'enc') && $f->name !== $a['fk']))
        <div class="panel mt-3"><header><h2>{{ $a['r']->label() }}</h2><span class="text-redup small">{{ $a['jumlah'] > 10 ? '10 terbaru dari '.$a['jumlah'] : $a['jumlah'].' data' }}</span></header>
            <div class="table-responsive"><table class="table"><thead><tr>@foreach ($kf as $f)<th @class(['angka' => $f->is('int', 'dec', 'qty', 'money', 'dec4')])>{{ $f->label }}</th>@endforeach</tr></thead><tbody>
            @foreach ($a['baris'] as $b)<tr>@foreach ($kf as $f)@php($t = Str::limit($f->is('fk') ? ($b->{$f->relation()}?->judul() ?? '-') : $f->display($b->{$f->name}), 60))<td @class(['angka' => $f->is('int', 'dec', 'qty', 'money', 'dec4')])>@if ($loop->first && ! $a['r']->hidden())<a href="{{ route('resource.show', [$a['r']->module, $a['r']->key, $b->id]) }}">{{ $t }}</a>@elseif ($f->is('enum', 'bool'))<x-lencana :nilai="$b->{$f->name}" :teks="$t" />@else{{ $t }}@endif</td>@endforeach</tr>@endforeach
            </tbody></table></div></div>
        @endforeach
    </div>
    <div class="col-xl-4">
        @isset ($r->def['aksi'])@include('aksi.'.$r->def['aksi'])@endisset
        @if ($r->id === 'umkm.umkm' && $r->can('verifikasi'))
        <form class="panel mb-3" method="post" action="{{ route('umkm.verifikasi', $m->id) }}">@csrf<header><h2>Verifikasi UMKM</h2></header><div class="isi d-flex gap-2"><select class="form-select" name="status" aria-label="Status">@foreach (['terverifikasi', 'diajukan', 'nonaktif'] as $s)<option value="{{ $s }}" @selected($m->status === $s)>{{ ucfirst($s) }}</option>@endforeach</select><button class="btn btn-primary">Simpan</button></div></form>
        @endif
        @if ($geo || $m->lat)
        <div class="peta kecil mb-3" id="peta-rinci" data-geo="{{ $geo ? $m->{$geo->name} : json_encode(['type' => 'Point', 'coordinates' => [$m->lng, $m->lat]]) }}" data-nama="{{ $m->judul() }}"></div>
        @include('layouts.pustaka', ['pakai' => 'peta'])
        @push('skrip')<script nonce="{{ app('csp.nonce') }}">{const e=document.getElementById('peta-rinci');SV.lapisan(SV.peta(e),{features:[{type:'Feature',geometry:JSON.parse(e.dataset.geo),properties:{nama:e.dataset.nama,lapisan:'Lokasi'}}]},false)}</script>@endpush
        @endif
        @if ($riwayat->isNotEmpty())
        <div class="panel"><header><h2>Riwayat perubahan</h2></header><div class="isi"><ul class="linimasa">@foreach ($riwayat as $h)<li><div>{{ ['tambah' => 'Ditambahkan', 'edit' => 'Diubah', 'hapus' => 'Dihapus'][$h->aksi] }} oleh {{ $h->user->name ?? 'sistem' }}</div><div class="small text-redup">{{ App\Support\Format::waktu($h->created_at) }}</div></li>@endforeach</ul></div></div>
        @endif
    </div>
</div>
@endsection
