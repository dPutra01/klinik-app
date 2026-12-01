@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Tambah Kunjungan</h3>
    <form action="{{ route('kunjungan.store') }}" method="POST">
        @csrf
        @include('kunjungan._form')
    </form>
</div>
@endsection