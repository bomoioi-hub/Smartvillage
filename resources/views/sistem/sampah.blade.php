@extends('layouts.app')
@section('judul', 'Data terhapus')
@section('jejak')<li class="breadcrumb-item">Sistem</li><li class="breadcrumb-item active" aria-current="page">Data terhapus</li>@endsection
@section('isi')
@if ($jumlah)<form class="mb-3" style="max-width:420px"><select class="form-select" name="jenis" data-kirim aria-label="Jenis data"><option value="">Pilih jenis data</option>@foreach ($jumlah as $k => [$l, $n])<option value="{{ $k }}" @selected($k === $id)>{{ $l }} ({{ $n }})</option>@endforeach</select></form>@else<div class="panel"><x-kosong ikon="trash">Tidak ada data terhapus yang dapat Anda pulihkan.</x-kosong></div>@endif
@if ($isi)<div class="panel table-responsive"><table class="table"><thead><tr><th>Data</th><th>Dihapus</th><th></th></tr></thead><tbody>@foreach ($isi as $m)<tr><td>{{ $m->judul() }}</td><td>{{ App\Support\Format::waktu($m->deleted_at) }}</td><td class="text-end"><form method="post" action="{{ route('sistem.sampah.pulihkan') }}">@csrf<input type="hidden" name="jenis" value="{{ $id }}"><input type="hidden" name="id" value="{{ $m->id }}"><button class="btn btn-sm btn-outline-primary">Pulihkan</button></form></td></tr>@endforeach</tbody></table><div class="isi">{{ $isi->links() }}</div></div>@endif
@endsection
