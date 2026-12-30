@extends('laporan.kerangka', ['lebar' => count($kolom)])
@section('meta')<tr><td>Jumlah data</td><td>: {{ App\Support\Format::angka($info['jumlah'], 0) }}</td></tr>@foreach ($rekap['total'] as $k => $v)<tr><td>Total {{ Str::lcfirst($k) }}</td><td>: {{ $v }}</td></tr>@endforeach @endsection
@section('badan')
@php($bk = array_filter(['Jumlah data per bulan' => collect($rekap['bulan'] ?? [])->mapWithKeys(fn ($n, $b) => [now()->parse($b.'-01')->locale('id')->translatedFormat('M Y') => $n])->take(-12)->all(), 'Menurut '.Str::lcfirst($rekap['kelompok']['label'] ?? '') => $rekap['kelompok']['data'] ?? []]))
@if ($bk)<table class="rekap"><tr>@foreach ($bk as $j => $g)<td><strong>{{ $j }}</strong><table class="batang" style="width:100%">@foreach ($g as $l => $n)<tr><td style="width:32%">{{ $l }}</td><td style="width:56%"><div style="width:{{ max(1, round($n / max(1, max($g)) * 100)) }}%"></div></td><td class="angka">{{ $n }}</td></tr>@endforeach</table></td>@endforeach</tr></table>@endif
@if ($info['terpotong'])<p><strong>Hanya {{ $info['batas'] }} baris pertama yang dimuat.</strong> Persempit periode untuk laporan lengkap.</p>@endif
@include('laporan.tabel')
@endsection
