@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h3>Data Poliklinik</h3>
        <a href="{{ route('poliklinik.create') }}" class="btn btn-primary">+ Tambah</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th><th>Nama</th><th>Deskripsi</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($polikliniks as $p)
                <tr>
                    <td>{{ $polikliniks->firstItem() + $loop->index }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->deskripsi }}</td>
                    <td>
                        <a href="{{ route('poliklinik.edit', $p) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('poliklinik.destroy', $p) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $polikliniks->links() }}
</div>
@endsection