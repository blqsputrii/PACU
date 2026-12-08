@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="py-3">
    <h2 class="fw-bold text-pacu-orange mb-4">Tambah Kategori Properti</h2>
    @include('kategori._form', ['action' => route('kategori.store')])
</div>
@endsection
