@extends('layouts.app')

@section('title', 'Ubah Kategori')

@section('content')
<div class="py-3">
    <h2 class="fw-bold text-pacu-orange mb-4">Ubah Kategori Properti</h2>
    @include('kategori._form', ['action' => route('kategori.update', $kategori->id_kategori)])
</div>
@endsection
