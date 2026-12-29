@extends('errors.minimal')
@section('code', '422')
@section('title', 'Permintaan belum lengkap')
@section('message', $exception->getMessage() ?: 'Periksa kembali isian Anda.')
