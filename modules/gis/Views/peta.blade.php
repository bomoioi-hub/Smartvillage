@extends('layouts.app')
@section('judul', 'Peta desa')
@section('jejak')<li class="breadcrumb-item">Smart GIS</li><li class="breadcrumb-item active" aria-current="page">Peta</li>@endsection
@php($u = auth()->user())
@php($tambah = $desa && $u->punyaIzin('gis.objek_peta.tambah'))
@php($lap = app(App\Modules\ModuleManager::class)->resource('gis.objek_peta')->fields['lapisan']->options)
@section('tombol')<button class="btn btn-outline-primary" data-cetak><i class="bi bi-printer me-1"></i>Cetak</button>@if ($u->punyaIzin('gis.objek_peta.ekspor'))<div class="dropdown"><button class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-download me-1"></i>Ekspor</button><ul class="dropdown-menu">@foreach (['geojson' => 'GeoJSON', 'kml' => 'KML', 'csv' => 'CSV (hanya titik)'] as $f => $l)<li><a class="dropdown-item" href="{{ route('gis.ekspor', ['format' => $f]) }}">{{ $l }}</a></li>@endforeach</ul></div>@endif @if ($tambah)<button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#impor"><i class="bi bi-upload me-1"></i>Impor</button>@endif @endsection
@section('isi')
<div class="d-flex flex-wrap gap-3 mb-2 small text-redup"><span id="ket-peta">Memuat peta</span>@if ($tambah)<span>Pakai alat di kiri peta untuk menggambar titik, garis, atau bidang baru dan mengukur jarak.</span>@endif</div>
<div class="peta penuh" id="peta" data-lat="{{ $desa?->lat }}" data-lng="{{ $desa?->lng }}"></div>
@include('layouts.pustaka', ['pakai' => ['peta', 'gambar']])
@if ($tambah)
<div class="modal fade" id="impor" tabindex="-1" aria-label="Impor data peta"><div class="modal-dialog"><form class="modal-content" method="post" enctype="multipart/form-data" action="{{ route('gis.impor') }}">@csrf<div class="modal-header"><h2>Impor data peta</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div><div class="modal-body vstack gap-3"><div><label class="form-label" for="gf">Berkas</label><input class="form-control" type="file" id="gf" name="berkas" accept=".json,.geojson,.kml,.csv" required><div class="form-text">GeoJSON, KML, atau CSV dengan kolom nama, lat, dan lng. Koordinat WGS84.</div></div><div><label class="form-label" for="gl">Lapisan</label><select class="form-select" id="gl" name="lapisan">@foreach ($lap as $l)<option value="{{ $l }}">{{ App\Modules\Field::optionLabel($l) }}</option>@endforeach</select></div></div><div class="modal-footer"><button class="btn btn-primary">Impor</button></div></form></div></div>
<div class="modal fade" id="baru" tabindex="-1" aria-label="Objek baru"><div class="modal-dialog"><form class="modal-content" id="f-baru"><div class="modal-header"><h2>Simpan objek baru</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div><div class="modal-body vstack gap-3"><p class="m-0" id="ukuran"></p><div><label class="form-label" for="bn">Nama</label><input class="form-control" id="bn" name="nama" required></div><div><label class="form-label" for="bl">Lapisan</label><select class="form-select" id="bl" name="lapisan">@foreach ($lap as $l)<option value="{{ $l }}">{{ App\Modules\Field::optionLabel($l) }}</option>@endforeach</select></div><div><label class="form-label" for="bw">Warna</label><input class="form-control form-control-color" type="color" id="bw" name="warna" value="#0f766e"></div></div><div class="modal-footer"><button class="btn btn-primary">Simpan</button></div></form></div></div>
@endif
@push('skrip')<script nonce="{{ app('csp.nonce') }}">
(async()=>{const el=document.getElementById('peta'),m=SV.peta(el,el.dataset.lat||null,el.dataset.lng||null),k=document.getElementById('ket-peta');
try{const g=await SV.ambil('{{ route('gis.data') }}');SV.lapisan(m,g);k.textContent=SV.angka(g.features.length)+' objek ditampilkan'}catch(e){k.textContent=e.message}
@if ($tambah)
m.pm.setLang('id');m.pm.addControls({position:'topleft',drawCircle:false,drawCircleMarker:false,drawText:false,editMode:false,dragMode:false,cutPolygon:false,removalMode:false,rotateMode:false});
let l;const mod=new bootstrap.Modal('#baru');
m.on('pm:create',e=>{l=e.layer;let t='';if(l.getLatLngs){const p=l.getLatLngs(),f=Array.isArray(p[0])?p[0]:p;let d=0;for(let i=1;i<f.length;i++)d+=f[i-1].distanceTo(f[i]);if(f!==p){d+=f.at(-1).distanceTo(f[0]);const R=6378137,r=Math.PI/180;let a=0;f.forEach((q,i)=>{const n=f[(i+1)%f.length];a+=(n.lng-q.lng)*r*(2+Math.sin(q.lat*r)+Math.sin(n.lat*r))});t='Luas sekitar '+SV.angka(Math.abs(a*R*R/2)/1e4)+' ha, keliling '+SV.angka(d)+' m.'}else t='Panjang sekitar '+SV.angka(d)+' m.'}document.getElementById('ukuran').textContent=t;mod.show()});
document.getElementById('baru').addEventListener('hidden.bs.modal',()=>{if(l){m.removeLayer(l);l=null}});
document.getElementById('f-baru').addEventListener('submit',async e=>{e.preventDefault();try{await SV.kirim('{{ route('gis.simpan') }}',{...Object.fromEntries(new FormData(e.target)),geometri:JSON.stringify(l.toGeoJSON().geometry)});location.reload()}catch(x){SV.pesan('error',x.message)}});
@endif
})()
</script>@endpush
@endsection
