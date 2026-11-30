@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h3>Data Dokter</h3>
        <a href="{{ route('dokter.create') }}" class="btn btn-primary">+ Tambah</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th><th>Nama</th><th>Spesialis</th>
                <th>Poliklinik</th><th>No. HP</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($dokters as $d)
                <tr>
                    <td>{{ $dokters->firstItem() + $loop->index }}</td>
                    <td>{{ $d->nama }}</td>
                    <td>{{ $d->spesialis }}</td>
                    <td>{{ $d->poliklinik->nama }}</td>
                    <td>{{ $d->no_hp }}</td>
                    <td>
                        <a href="{{ route('dokter.edit', $d) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('dokter.destroy', $d) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $dokters->links() }}
</div>
@endsection