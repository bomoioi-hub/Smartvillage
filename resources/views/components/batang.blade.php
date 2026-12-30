@props(['nilai', 'maks' => null, 'satuan' => '', 'sorot' => 'terbesar'])
{{-- Daftar dengan batang tipis. Satu baris memakai warna aksen: yang terbesar atau terendah. Nilai seri tidak ditandai. --}}
@php($isi = array_filter($nilai, fn ($v) => $v !== null))
@php($puncak = $isi ? (float) ($maks ?? max($isi)) : 0)
@php($acuan = $isi ? ($sorot === 'terendah' ? min($isi) : max($isi)) : null)
@php($pilih = count($isi) > 1 && count(array_keys($isi, $acuan)) === 1 ? array_search($acuan, $isi) : null)
<ul class="batang">@foreach ($nilai as $l => $v)<li @class(['sorot' => $pilih !== null && $l === $pilih])><span>{{ $l }}@if ($sorot === 'terendah' && $pilih !== null && $l === $pilih) <small class="text-redup">terendah</small>@endif</span><b>{{ $v === null ? 'Belum terukur' : ($satuan === 'Rp' ? App\Support\Format::rupiah($v) : App\Support\Format::angka($v).($satuan === '%' ? '%' : ($satuan ? ' '.$satuan : ''))) }}</b><i aria-hidden="true"><i style="width:{{ $puncak > 0 ? round(min(100, max(0, $v / $puncak * 100)), 2) : 0 }}%"></i></i></li>@endforeach</ul>
