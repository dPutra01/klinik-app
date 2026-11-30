@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Dokter</h3>
    <form action="{{ route('dokter.update', $dokter) }}" method="POST">
        @csrf
        @method('PUT')
        @include('dokter._form')
    </form>
</div>
@endsection