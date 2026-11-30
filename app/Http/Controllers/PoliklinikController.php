<?php

namespace App\Http\Controllers;

use App\Models\Poliklinik;
use Illuminate\Http\Request;

class PoliklinikController extends Controller
{
    public function index()
    {
        $polikliniks = Poliklinik::latest()->paginate(10);
        return view('poliklinik.index', compact('polikliniks'));
    }

    public function create()
    {
        return view('poliklinik.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'      => 'required|string|max:100|unique:polikliniks,nama',
            'deskripsi' => 'nullable|string|max:500',
        ]);

        Poliklinik::create($data);

        return redirect()->route('poliklinik.index')
            ->with('success', 'Poliklinik berhasil ditambahkan.');
    }

    public function edit(Poliklinik $poliklinik)
    {
        return view('poliklinik.edit', compact('poliklinik'));
    }

    public function update(Request $request, Poliklinik $poliklinik)
    {
        $data = $request->validate([
            'nama'      => 'required|string|max:100|unique:polikliniks,nama,' . $poliklinik->id,
            'deskripsi' => 'nullable|string|max:500',
        ]);

        $poliklinik->update($data);

        return redirect()->route('poliklinik.index')
            ->with('success', 'Poliklinik berhasil diperbarui.');
    }

    public function destroy(Poliklinik $poliklinik)
    {
        $poliklinik->delete();

        return redirect()->route('poliklinik.index')
            ->with('success', 'Poliklinik berhasil dihapus.');
    }
}