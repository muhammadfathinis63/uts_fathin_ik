<?php

namespace App\Http\Controllers;

use App\Models\Pelabuhan;
use Illuminate\Http\Request;

class PelabuhanController extends Controller
{
    public function index()
    {
        $pelabuhans = Pelabuhan::with('keberangkatans.kapal')->get();

        return view('pelabuhan.index', compact('pelabuhans'));
    }

    public function create()
    {
        return view('pelabuhan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'kota' => 'nullable|string|max:255',
            'kapasitas' => 'nullable|integer',
            'alamat' => 'nullable|string',
        ]);

        Pelabuhan::create($data);

        return redirect()->route('pelabuhan.index')->with('success', 'Pelabuhan berhasil ditambahkan.');
    }

    public function show(Pelabuhan $pelabuhan)
    {
        $pelabuhan->load('keberangkatans.kapal');
        return view('pelabuhan.show', compact('pelabuhan'));
    }

    public function edit(Pelabuhan $pelabuhan)
    {
        return view('pelabuhan.edit', compact('pelabuhan'));
    }

    public function update(Request $request, Pelabuhan $pelabuhan)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'kota' => 'nullable|string|max:255',
            'kapasitas' => 'nullable|integer',
            'alamat' => 'nullable|string',
        ]);

        $pelabuhan->update($data);

        return redirect()->route('pelabuhan.index')->with('success', 'Pelabuhan berhasil diperbarui.');
    }

    public function destroy(Pelabuhan $pelabuhan)
    {
        $pelabuhan->delete();
        return redirect()->route('pelabuhan.index')->with('success', 'Pelabuhan dihapus.');
    }
}
