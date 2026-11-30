@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Tambah Pasien</h3>
    <form action="{{ route('pasien.store') }}" method="POST">
        @csrf
        @include('pasien._form')
    </form>
</div>
@endsection