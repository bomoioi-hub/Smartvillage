@php($d = $info['desa'])
@php($mt = $info['meta'])
@php($logo = $d?->logo ?: ($set['logo'] ?? app('pengaturan')['logo'] ?? null))
@php($bl = $logo ? Storage::disk('public')->path($logo) : null)
<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><title>{{ $mt['Judul'] }}</title>
<style>
@page{margin:14mm 12mm 16mm}body{font-family:DejaVu Sans,Arial,sans-serif;font-size:9pt;color:#111;margin:{{ $pdf ? 0 : '16px auto' }};max-width:1100px}
.kop{width:100%;border-bottom:2px solid #111;padding-bottom:6px;margin-bottom:10px}.kop td{vertical-align:middle;text-align:center}.kop img{height:58px}.kop .a{font-size:10pt}.kop .b{font-size:14pt;font-weight:bold}
h1{font-size:12pt;text-align:center;margin:8px 0}.meta td{padding:1px 8px 1px 0;vertical-align:top}.meta{margin-bottom:8px}
table.data{width:100%;border-collapse:collapse;font-size:{{ count($kolom) > 9 ? '6.6pt' : '7.8pt' }}}.data th,.data td{border:1px solid #888;padding:3px 4px;vertical-align:top}.data th{background:#e8efec;text-align:left}.data thead{display:table-header-group}.data tr{page-break-inside:avoid}.angka{text-align:right!important}
.rekap{margin:0 0 10px;width:100%}.rekap td{vertical-align:top;width:50%;padding-right:10px}.batang td{padding:1px 4px;font-size:8pt;width:auto}.batang div{background:#0f766e;height:9px}
.ttd{width:100%;margin-top:26px;page-break-inside:avoid}.ttd td{width:50%;text-align:center}@media print{.tanpa-cetak{display:none}}
</style></head><body>
@unless ($pdf)<p class="tanpa-cetak"><button id="cetak">Cetak</button></p><script nonce="{{ app('csp.nonce') }}">document.getElementById('cetak').addEventListener('click',()=>print())</script>@endunless
<table class="kop"><tr><td style="width:80px">@if ($bl && is_file($bl))<img src="data:{{ mime_content_type($bl) }};base64,{{ base64_encode(file_get_contents($bl)) }}" alt="">@endif</td><td>@if (isset($mt['Kabupaten']))<div class="a">PEMERINTAH {{ Str::upper(App\Models\Region::lengkap('kabupaten', $mt['Kabupaten'])) }}</div>@endif @if (isset($mt['Kecamatan']))<div class="a">KECAMATAN {{ Str::upper($mt['Kecamatan']) }}</div>@endif<div class="b">{{ $d ? 'DESA '.Str::upper($d->name) : Str::upper(app('pengaturan')['instansi'] ?? '' ?: $mt['Desa']) }}</div>@if ($d)<div>{{ implode(' | ', array_filter([$d->address, $d->phone, $d->email])) }}</div>@endif</td><td style="width:80px"></td></tr></table>
<h1>{{ Str::upper($mt['Judul']) }}</h1>
<table class="meta">@foreach (Arr::except($mt, ['Judul', 'Kecamatan', 'Kabupaten', 'Provinsi']) as $k => $v)<tr><td>{{ $k }}</td><td>: {{ $v }}</td></tr>@endforeach<tr><td>Jumlah data</td><td>: {{ App\Support\Format::angka($info['jumlah'], 0) }}</td></tr>@foreach ($rekap['total'] as $k => $v)<tr><td>Total {{ Str::lcfirst($k) }}</td><td>: {{ $v }}</td></tr>@endforeach</table>
@php($bk = array_filter(['Jumlah data per bulan' => collect($rekap['bulan'] ?? [])->mapWithKeys(fn ($n, $b) => [now()->parse($b.'-01')->locale('id')->translatedFormat('M Y') => $n])->take(-12)->all(), 'Menurut '.Str::lcfirst($rekap['kelompok']['label'] ?? '') => $rekap['kelompok']['data'] ?? []]))
@if ($bk)<table class="rekap"><tr>@foreach ($bk as $j => $g)<td><strong>{{ $j }}</strong><table class="batang" style="width:100%">@foreach ($g as $l => $n)<tr><td style="width:32%">{{ $l }}</td><td style="width:56%"><div style="width:{{ max(1, round($n / max(1, max($g)) * 100)) }}%"></div></td><td class="angka">{{ $n }}</td></tr>@endforeach</table></td>@endforeach</tr></table>@endif
@if ($info['terpotong'])<p><strong>Hanya {{ $info['batas'] }} baris pertama yang dimuat.</strong> Persempit periode untuk laporan lengkap.</p>@endif
@include('laporan.tabel')
<table class="ttd"><tr><td></td><td>{{ $d ? $d->name.', ' : '' }}{{ App\Support\Format::tanggal(now()) }}<br>{{ $d ? 'Kepala Desa '.$d->name : 'Mengetahui' }}<br><br><br><br><strong>{{ $d?->head_name ?: '______________________' }}</strong></td></tr></table>
</body></html>
