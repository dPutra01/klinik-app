@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Poliklinik</h3>
    <form action="{{ route('poliklinik.update', $poliklinik) }}" method="POST">
        @csrf
        @method('PUT')
        @include('poliklinik._form')
    </form>
</div>
@endsection