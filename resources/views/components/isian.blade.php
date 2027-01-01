{{-- Satu isian formulir dari definisi kolom modul. --}}
@props(['f', 'nilai' => null, 'opsi' => []])
@php($v = old($f->name, $nilai instanceof DateTimeInterface ? $nilai->format($f->is('datetime') ? 'Y-m-d\TH:i' : 'Y-m-d') : ($nilai ?? $f->default)))
@php($id = 'f-'.$f->name)
@php($kls = $errors->has($f->name) ? 'is-invalid' : '')
@if ($f->is('bool'))
<div class="form-check form-switch mt-md-4 pt-1"><input type="hidden" name="{{ $f->name }}" value="0"><input class="form-check-input" type="checkbox" role="switch" id="{{ $id }}" name="{{ $f->name }}" value="1" @checked($v)><label class="form-check-label" for="{{ $id }}">{{ $f->label }}</label></div>
@else
<label class="form-label {{ $f->required ? 'wajib' : '' }}" for="{{ $id }}">{{ $f->label }}</label>
@if ($f->is('enum'))
<select class="form-select {{ $kls }}" id="{{ $id }}" name="{{ $f->name }}" @required($f->required)><option value="">Pilih</option>@foreach ($f->options as $o)<option value="{{ $o }}" @selected((string) $v === $o)>{{ App\Modules\Field::optionLabel($o) }}</option>@endforeach</select>
@elseif ($f->is('fk'))
<select class="form-select {{ $kls }}" id="{{ $id }}" name="{{ $f->name }}" @required($f->required)><option value="">{{ $opsi ? 'Pilih' : 'Belum ada data untuk dipilih' }}</option>@foreach ($opsi as $k => $o)<option value="{{ $k }}" @selected((string) $v === (string) $k)>{{ $o }}</option>@endforeach</select>
@elseif ($f->is('text'))
<textarea class="form-control {{ $kls }}" id="{{ $id }}" name="{{ $f->name }}" rows="4" @required($f->required)>{{ $v }}</textarea>
@elseif ($f->is('image', 'file', 'video'))
<input class="form-control {{ $kls }}" type="file" id="{{ $id }}" name="{{ $f->name }}" accept="{{ ['image' => 'image/jpeg,image/png,image/webp', 'video' => 'video/mp4,video/webm', 'file' => '.'.implode(',.', $f->options)][$f->type] }}" @required($f->required && ! $nilai)>
<div class="form-text">{{ ['image' => 'JPG, PNG, atau WebP, paling besar 4 MB.', 'video' => 'MP4 atau WebM, paling besar 20 MB.', 'file' => Str::upper(implode(', ', $f->options)).', paling besar 10 MB.'][$f->type] }}{{ $nilai ? ' Kosongkan bila tidak diganti.' : '' }}</div>
@elseif ($f->is('geo'))
<textarea class="form-control font-monospace small {{ $kls }}" id="{{ $id }}" name="{{ $f->name }}" rows="2" data-geo @required($f->required)>{{ $v }}</textarea><div class="form-text">Gambar pada peta di bawah, atau tempel geometri GeoJSON.</div>
@else
<div @class(['input-group' => $f->is('money')])>@if ($f->is('money'))<span class="input-group-text">Rp</span>@endif
<input class="form-control {{ $kls }}" id="{{ $id }}" name="{{ $f->name }}" value="{{ $f->is('time') ? substr((string) $v, 0, 5) : $v }}" @required($f->required) type="{{ ['int' => 'number', 'dec' => 'number', 'dec4' => 'number', 'qty' => 'number', 'money' => 'number', 'lat' => 'number', 'lng' => 'number', 'date' => 'date', 'datetime' => 'datetime-local', 'time' => 'time'][$f->type] ?? 'text' }}" @if ($f->is('dec', 'dec4', 'qty', 'money', 'lat', 'lng')) step="any" @endif @if ($f->is('int', 'qty', 'money')) min="0" @endif @if ($f->is('enc')) data-rahasia @endif @if ($f->identity()) inputmode="numeric" pattern="\d{16}" maxlength="16" autocomplete="off" @elseif ($f->is('str', 'enc')) maxlength="190" @endif></div>
@endif
@error($f->name)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
@if ($f->help)<div class="form-text">{{ $f->help }}</div>@endif
@endif
