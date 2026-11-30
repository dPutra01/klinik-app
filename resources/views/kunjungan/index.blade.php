@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h3>Data Kunjungan</h3>
        <a href="{{ route('kunjungan.create') }}" class="btn btn-primary">+ Tambah</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th><th>Tanggal</th><th>Pasien</th><th>Dokter</th>
                <th>Keluhan</th><th>Status</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kunjungans as $k)
                <tr>
                    <td>{{ $kunjungans->firstItem() + $loop->index }}</td>
                    <td>{{ $k->tanggal_kunjungan }}</td>
                    <td>{{ $k->pasien->nama }}</td>
                    <td>{{ $k->dokter->nama }}</td>
                    <td>{{ $k->keluhan }}</td>
                    <td>{{ $k->status }}</td>
                    <td>
                        <a href="{{ route('kunjungan.edit', $k) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('kunjungan.destroy', $k) }}" method="POST" class="d-inline"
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

    {{ $kunjungans->links() }}
</div>
@endsection