@extends('errors.layout')

@section('kode', '403')
@section('judul', 'Akses ditolak')
@section('pesan', $exception->getMessage() ?: 'Anda tidak punya izin untuk membuka halaman ini')
