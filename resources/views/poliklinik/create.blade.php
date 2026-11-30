@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Tambah Poliklinik</h3>
    <form action="{{ route('poliklinik.store') }}" method="POST">
        @csrf
        @include('poliklinik._form')
    </form>
</div>
@endsection