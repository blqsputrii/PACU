@extends('layouts.app')

@section('title', 'Ubah Pegawai')

@section('content')
<div class="py-3">
    <h2 class="fw-bold text-pacu-orange mb-4">Ubah Pegawai</h2>
    @include('pegawai._form', ['action' => route('pegawai.update', $pegawai->id_user)])
</div>
@endsection
