@extends('laporan.kerangka')
@section('badan')
@if ($catatan)<p><strong>{{ $catatan }}</strong></p>@endif
@foreach ($bagian as $b)@if ($b['judul'] ?? null)<h2>{{ $b['judul'] }}</h2>@endif
<table class="data"><thead><tr>@foreach ($b['kolom'] as $k)<th>{{ $k }}</th>@endforeach</tr></thead><tbody>@forelse ($b['baris'] as $r)<tr>@foreach ($r as $v)<td @class(['angka' => is_int($v) || is_float($v)])>{{ is_float($v) ? App\Support\Format::angka($v) : ($v ?? '-') }}</td>@endforeach</tr>@empty<tr><td colspan="{{ count($b['kolom']) }}">Belum ada data.</td></tr>@endforelse</tbody></table>@endforeach
@endsection
