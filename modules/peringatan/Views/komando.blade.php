@extends('layouts.app')
@section('judul', 'Pusat Komando')
@section('ket', $judul)
@section('jejak')<li class="breadcrumb-item active" aria-current="page">Pusat Komando</li>@endsection
@section('tombol')<form><select class="form-select" name="hari" data-kirim aria-label="Masa">@foreach ([1 => 'Hari ini', 7 => '7 hari', 30 => '30 hari', 90 => '90 hari', 365 => '1 tahun'] as $k => $l)<option value="{{ $k }}" @selected($k === $hari)>{{ $l }}</option>@endforeach</select></form><button class="btn btn-outline-primary" id="penuh"><i class="bi bi-arrows-fullscreen me-1"></i>Layar penuh</button>@if (auth()->user()->punyaIzin('peringatan.insiden.ekspor'))@foreach (['pdf' => 'PDF', 'xlsx' => 'Excel'] as $f => $l)<a class="btn btn-outline-primary" href="{{ route('komando.ekspor', [$f, 'hari' => $hari]) }}">{{ $l }}</a>@endforeach @endif @endsection
@section('isi')
<div id="komando" data-sumber="{{ route('komando.data', ['hari' => $hari]) }}">
<div class="jalur mb-3" id="k-ukuran">@foreach ($i['ukuran'] as $u)<a href="{{ $u[2] }}"><span>{{ $u[0] }}</span><b>{{ $u[1] }}</b></a>@endforeach</div>
<div class="row g-3"><div class="col-xl-8"><section class="panel h-100"><header><h2>Keadaan lapangan</h2><span class="small text-redup d-flex flex-wrap gap-3">@foreach (['Normal' => '#2f9e6e', 'Perlu perhatian' => '#d9a300', 'Bermasalah' => '#b42318', 'Tanpa data' => '#8a94a0'] as $l => $w)<span><span class="d-inline-block rounded-circle me-1" style="width:.7rem;height:.7rem;background:{{ $w }}"></span>{{ $l }}</span>@endforeach</span></header><div class="isi"><div class="peta" style="height:430px" id="k-peta"></div></div></section></div>
<div class="col-xl-4 vstack gap-3"><section class="panel"><header><h2>Insiden belum selesai</h2></header><div class="list-group list-group-flush" id="k-insiden" style="max-height:300px;overflow:auto"></div></section><section class="panel"><header><h2>Perlu ditindaklanjuti</h2></header><div class="list-group list-group-flush" id="k-tindak"></div></section></div>
<div class="col-12"><section class="panel"><header><h2>Kegiatan harian</h2><span class="small text-redup">Diperbarui <span id="k-waktu">{{ $i['diperbarui'] }}</span></span></header><div class="isi"><x-grafik :d="$i['harian']" /></div></section></div></div></div>
@include('layouts.pustaka', ['pakai' => ['peta', 'grafik']])
@push('skrip')<script nonce="{{ app('csp.nonce') }}">
(()=>{const E=(t,c,x)=>{const e=document.createElement(t);if(c)e.className=c;if(x!=null)e.textContent=x;return e},K=document.getElementById('komando'),awal=@json($i, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
const m=SV.peta(document.getElementById('k-peta'));let lap={},kendali,pas=true;
const W={darurat:'buruk',siaga:'buruk',waspada:'awas',informasi:'jalan'};
function isi(d){const u=document.getElementById('k-ukuran');u.replaceChildren(...d.ukuran.map(x=>{const a=E('a');a.href=x[2];a.append(E('span','',x[0]),E('b','',x[1]));return a}));
const n=document.getElementById('k-insiden');n.replaceChildren(...d.insiden.map(x=>{const a=E('a','list-group-item list-group-item-action');a.href=x.url;const t=E('div','d-flex justify-content-between gap-2');t.append(E('strong','',(x.simulasi?'[Simulasi] ':'')+x.judul),E('span','lencana '+(W[x.tingkat]||''),x.tingkat));a.append(t,E('div','small text-redup',[x.desa,x.status,x.mulai].filter(Boolean).join(', ')));return a}));if(!d.insiden.length)n.append(E('div','list-group-item text-redup','Tidak ada insiden.'));
const k=document.getElementById('k-tindak');k.replaceChildren(...d.tindak.map(x=>{const a=E('a','list-group-item list-group-item-action d-flex justify-content-between');a.href=x.url;a.append(E('span','',x.label),E('b','',SV.angka(x.jumlah)));return a}));if(!d.tindak.length)k.append(E('div','list-group-item text-redup','Tidak ada pekerjaan tertunda.'));
const mati=new Set(Object.entries(lap).filter(([,g])=>!m.hasLayer(g)).map(([x])=>x));Object.values(lap).forEach(g=>g.remove());kendali?.remove();lap={};
d.objek.features.forEach(f=>{const p=f.properties,c=f.geometry.coordinates;(lap[p.lapisan]??=L.layerGroup()).addLayer(L.circleMarker([c[1],c[0]],{radius:p.lapisan==='Insiden'?11:7,color:'#fff',weight:2,fillColor:p.warna,fillOpacity:1}).bindPopup(()=>{const e=E('div'),a=E('a','','Lihat rincian');a.href=p.url;e.append(E('b','',p.nama),E('br'),p.lapisan+': '+p.keadaan,E('br'),a);return e}))});
Object.entries(lap).forEach(([x,g])=>mati.has(x)||g.addTo(m));if(Object.keys(lap).length){kendali=L.control.layers(null,lap).addTo(m);if(pas){m.fitBounds(L.featureGroup(Object.values(lap).flatMap(g=>g.getLayers())).getBounds().pad(.15),{maxZoom:15});pas=false}}
document.getElementById('k-waktu').textContent=d.diperbarui}
isi(awal);setInterval(async()=>{if(document.hidden)return;try{isi(await SV.ambil(K.dataset.sumber))}catch(e){document.getElementById('k-waktu').textContent='gagal, menampilkan data terakhir'}},30000);
document.getElementById('penuh').addEventListener('click',()=>document.fullscreenElement?document.exitFullscreen():K.requestFullscreen());document.addEventListener('fullscreenchange',()=>{K.classList.toggle('komando-penuh',!!document.fullscreenElement);setTimeout(()=>m.invalidateSize(),200)})})()
</script>@endpush
@endsection
