
@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Kunjungan</h3>
    <form action="{{ route('kunjungan.update', $kunjungan) }}" method="POST">
        @csrf
        @method('PUT')
        @include('kunjungan._form')
    </form>
</div>
@endsection