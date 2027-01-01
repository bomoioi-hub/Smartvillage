@extends('layouts.app')
@section('judul', 'Ringkasan pendidikan')
@section('jejak')<li class="breadcrumb-item active" aria-current="page">Ringkasan pendidikan</li>@endsection
@section('isi')
<div class="jalur mb-3">@foreach ($angka as $l => $n)<div><span>{{ $l }}</span><b>{{ App\Support\Format::angka($n, 0) }}</b></div>@endforeach</div>
<div class="row g-3">@foreach ($bagian as $l => $x)<div class="col-md-6"><section class="panel h-100"><header><h2>{{ $l }}</h2></header><table class="table mb-0"><tbody>@foreach ($x as $k => $n)<tr><td>{{ $k }}</td><td class="angka">{{ App\Support\Format::angka($n, 0) }}</td></tr>@endforeach</tbody></table></section></div>@endforeach</div>
@endsection
