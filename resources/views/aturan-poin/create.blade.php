@extends('layouts.app')

@section('title', 'Tambah Aturan Poin')

@section('content')
<div class="py-3">
    <h2 class="fw-bold text-pacu-orange mb-4">Tambah Aturan Poin</h2>
    @include('aturan-poin._form', ['action' => route('aturan-poin.store')])
</div>
@endsection
