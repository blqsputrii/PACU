@extends('layouts.app')

@section('title', 'Tambah Pegawai')

@section('content')
<div class="py-3">
    <h2 class="fw-bold text-pacu-orange mb-4">Tambah Pegawai</h2>
    @include('pegawai._form', ['action' => route('pegawai.store')])
</div>
@endsection
