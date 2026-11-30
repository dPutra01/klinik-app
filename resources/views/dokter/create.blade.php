@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Tambah Dokter</h3>
    <form action="{{ route('dokter.store') }}" method="POST">
        @csrf
        @include('dokter._form')
    </form>
</div>
@endsection