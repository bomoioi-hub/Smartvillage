@props(['d', 'tinggi' => false])
@if (array_sum(array_map(fn ($s) => count(array_filter($s['nilai'] ?? [], fn ($v) => $v != 0)), $d['seri'] ?? [['nilai' => $d['nilai'] ?? []]])) === 0)
<x-kosong ikon="bar-chart">Belum ada data pada periode ini.</x-kosong>
@elseif ($d['tipe'] === 'doughnut')
<x-batang :nilai="array_combine($d['label'], $d['nilai'])" :satuan="$d['satuan'] ?? ''" />
@else
<div @class(['grafik', 'tinggi' => $tinggi])><canvas data-grafik="{{ json_encode($d) }}" role="img" aria-label="Grafik {{ $d['judul'] ?? '' }}"></canvas></div>
<details class="small mt-2 tanpa-cetak"><summary class="text-redup">Lihat angka</summary><div class="table-responsive" style="max-height:220px"><table class="table table-sm"><tr><th></th>@foreach ($d['seri'] ?? [['nama' => $d['satuan'] ?? 'Nilai']] as $s)@continue(str_starts_with($s['nama'], '_'))<th class="angka">{{ $s['nama'] }}</th>@endforeach</tr>
@foreach ($d['label'] as $i => $l)<tr><td>{{ $l }}</td>@foreach ($d['seri'] ?? [['nama' => '', 'nilai' => $d['nilai']]] as $s)@continue(str_starts_with($s['nama'], '_'))<td class="angka">{{ isset($s['nilai'][$i]) ? App\Support\Format::angka($s['nilai'][$i]) : '-' }}</td>@endforeach</tr>@endforeach</table></div></details>
@endif
@include('layouts.pustaka', ['pakai' => 'grafik'])
