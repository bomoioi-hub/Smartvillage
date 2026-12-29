@extends('portal.halaman')
@section('judul', 'Agenda desa')
@section('isi')
@foreach (['Akan datang' => $depan, 'Sudah berlangsung' => $lalu] as $j => $g)@if ($j === 'Akan datang' || $g->isNotEmpty())<section class="mb-4"><h2>{{ $j }}</h2><div class="panel table-responsive"><table class="table"><tbody>@forelse ($g as $a)<tr><td class="text-nowrap">{{ App\Support\Format::waktu($a->mulai) }}</td><td><strong>{{ $a->judul }}</strong><div class="small text-redup">{{ $a->keterangan }}</div></td><td>{{ $a->lokasi }}</td><td>{{ $a->penyelenggara }}</td></tr>@empty<tr><td><x-kosong ikon="calendar3">Belum ada agenda.</x-kosong></td></tr>@endforelse</tbody></table></div></section>@endif @endforeach
@endsection
