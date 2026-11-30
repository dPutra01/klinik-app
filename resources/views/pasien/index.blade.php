@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h3>Data Pasien</h3>
        <a href="{{ route('pasien.create') }}" class="btn btn-primary">+ Tambah</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th><th>Nama</th><th>NIK</th><th>Tgl Lahir</th>
                <th>JK</th><th>No. HP</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pasiens as $p)
                <tr>
                    <td>{{ $pasiens->firstItem() + $loop->index }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->nik }}</td>
                    <td>{{ $p->tanggal_lahir }}</td>
                    <td>{{ $p->jenis_kelamin }}</td>
                    <td>{{ $p->no_hp }}</td>
                    <td>
                        <a href="{{ route('pasien.edit', $p) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('pasien.destroy', $p) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $pasiens->links() }}
</div>
@endsection