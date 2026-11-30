<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Poliklinik;
use Illuminate\Http\Request;


class DokterController extends Controller
{
    private function rules(): array
    {
        return [
            'nama'          => 'required|string|max:100',
            'spesialis'     => 'required|string|max:100',
            'no_hp'         => 'nullable|string|max:20',
            'poliklinik_id' => 'required|exists:polikliniks,id',
        ];
    }

    public function index()
    {
        $dokters = Dokter::with('poliklinik')->latest()->paginate(10);
        return view('dokter.index', compact('dokters'));
    }

    public function create()
    {
        $polikliniks = Poliklinik::orderBy('nama')->get();
        return view('dokter.create', compact('polikliniks'));
    }

    public function store(Request $request)
    {
        Dokter::create($request->validate($this->rules()));

        return redirect()->route('dokter.index')
            ->with('success', 'Dokter berhasil ditambahkan.');
    }

    public function edit(Dokter $dokter)
    {
        $polikliniks = Poliklinik::orderBy('nama')->get();
        return view('dokter.edit', compact('dokter', 'polikliniks'));
    }

    public function update(Request $request, Dokter $dokter)
    {
        $dokter->update($request->validate($this->rules()));

        return redirect()->route('dokter.index')
            ->with('success', 'Dokter berhasil diperbarui.');
    }

    public function destroy(Dokter $dokter)
    {
        $dokter->delete();

        return redirect()->route('dokter.index')
            ->with('success', 'Dokter berhasil dihapus.');
    }
}