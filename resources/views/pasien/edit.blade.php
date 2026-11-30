@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Pasien</h3>
    <form action="{{ route('pasien.update', $pasien) }}" method="POST">
        @csrf
        @method('PUT')
        @include('pasien._form')
    </form>
</div>
@endsection