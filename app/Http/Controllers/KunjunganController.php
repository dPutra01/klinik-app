<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Models\Pasien;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    private function rules(): array
    {
        return [
            'pasien_id'         => 'required|exists:pasiens,id',
            'dokter_id'         => 'required|exists:dokters,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan'           => 'required|string|max:500',
            'diagnosa'          => 'nullable|string|max:500',
            'status'            => 'required|in:Menunggu,Selesai,Batal',
        ];
    }

    public function index()
    {
        $kunjungans = Kunjungan::with(['pasien', 'dokter'])->latest()->paginate(10);
        return view('kunjungan.index', compact('kunjungans'));
    }

    public function create()
    {
        $pasiens = Pasien::orderBy('nama')->get();
        $dokters = Dokter::orderBy('nama')->get();
        return view('kunjungan.create', compact('pasiens', 'dokters'));
    }

    public function store(Request $request)
    {
        Kunjungan::create($request->validate($this->rules()));

        return redirect()->route('kunjungan.index')
            ->with('success', 'Kunjungan berhasil ditambahkan.');
    }

    public function edit(Kunjungan $kunjungan)
    {
        $pasiens = Pasien::orderBy('nama')->get();
        $dokters = Dokter::orderBy('nama')->get();
        return view('kunjungan.edit', compact('kunjungan', 'pasiens', 'dokters'));
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        $kunjungan->update($request->validate($this->rules()));

        return redirect()->route('kunjungan.index')
            ->with('success', 'Kunjungan berhasil diperbarui.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        $kunjungan->delete();

        return redirect()->route('kunjungan.index')
            ->with('success', 'Kunjungan berhasil dihapus.');
    }
}