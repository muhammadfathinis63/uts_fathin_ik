<?php

namespace App\Http\Controllers;

use App\Models\Kapal;
use Illuminate\Http\Request;

class KapalController extends Controller
{
    public function index()
    {
        $kapals = Kapal::all();
        return view('kapal.index', compact('kapals'));
    }

    public function create()
    {
        return view('kapal.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'tipe' => 'nullable|string|max:255',
            'kapasitas' => 'nullable|integer',
            'registrasi' => 'nullable|string|max:255',
        ]);

        Kapal::create($data);

        return redirect()->route('kapal.index')->with('success', 'Kapal berhasil ditambahkan.');
    }

    public function show(Kapal $kapal)
    {
        return view('kapal.show', compact('kapal'));
    }

    public function edit(Kapal $kapal)
    {
        return view('kapal.edit', compact('kapal'));
    }

    public function update(Request $request, Kapal $kapal)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'tipe' => 'nullable|string|max:255',
            'kapasitas' => 'nullable|integer',
            'registrasi' => 'nullable|string|max:255',
        ]);

        $kapal->update($data);

        return redirect()->route('kapal.index')->with('success', 'Kapal berhasil diperbarui.');
    }

    public function destroy(Kapal $kapal)
    {
        $kapal->delete();
        return redirect()->route('kapal.index')->with('success', 'Kapal dihapus.');
    }
}
