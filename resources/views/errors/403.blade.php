@extends('errors.minimal')
@section('code', '403')
@section('title', 'Akses ditolak')
@section('message', $exception->getMessage() ?: 'Anda tidak memiliki izin untuk halaman ini.')
