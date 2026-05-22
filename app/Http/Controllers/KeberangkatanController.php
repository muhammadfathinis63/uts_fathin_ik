<?php

namespace App\Http\Controllers;

use App\Models\Keberangkatan;
use App\Models\Kapal;
use App\Models\Pelabuhan;
use Illuminate\Http\Request;

class KeberangkatanController extends Controller
{
    public function index()
    {
        $keberangkatans = Keberangkatan::with(['kapal', 'pelabuhan'])->get();
        return view('keberangkatan.index', compact('keberangkatans'));
    }

    public function create()
    {
        $kapals = Kapal::all();
        $pelabuhans = Pelabuhan::all();
        return view('keberangkatan.create', compact('kapals', 'pelabuhans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kapal_id' => 'required|exists:kapals,id',
            'pelabuhan_id' => 'required|exists:pelabuhans,id',
            'tujuan' => 'required|string|max:255',
            'waktu_berangkat' => 'nullable|date',
            'waktu_tiba' => 'nullable|date|after_or_equal:waktu_berangkat',
        ]);

        Keberangkatan::create($data);

        return redirect()->route('keberangkatan.index')->with('success', 'Keberangkatan berhasil ditambahkan.');
    }

    public function show(Keberangkatan $keberangkatan)
    {
        $keberangkatan->load(['kapal', 'pelabuhan']);
        return view('keberangkatan.show', compact('keberangkatan'));
    }

    public function edit(Keberangkatan $keberangkatan)
    {
        $kapals = Kapal::all();
        $pelabuhans = Pelabuhan::all();
        return view('keberangkatan.edit', compact('keberangkatan', 'kapals', 'pelabuhans'));
    }

    public function update(Request $request, Keberangkatan $keberangkatan)
    {
        $data = $request->validate([
            'kapal_id' => 'required|exists:kapals,id',
            'pelabuhan_id' => 'required|exists:pelabuhans,id',
            'tujuan' => 'required|string|max:255',
            'waktu_berangkat' => 'nullable|date',
            'waktu_tiba' => 'nullable|date|after_or_equal:waktu_berangkat',
        ]);

        $keberangkatan->update($data);

        return redirect()->route('keberangkatan.index')->with('success', 'Keberangkatan berhasil diperbarui.');
    }

    public function destroy(Keberangkatan $keberangkatan)
    {
        $keberangkatan->delete();
        return redirect()->route('keberangkatan.index')->with('success', 'Keberangkatan dihapus.');
    }
}
