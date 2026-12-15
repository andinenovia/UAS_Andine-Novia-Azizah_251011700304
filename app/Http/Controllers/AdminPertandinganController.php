<?php

namespace App\Http\Controllers;

use App\Models\Pertandingan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminPertandinganController extends Controller
{
    public function index()
    {
        $pertandingans = Pertandingan::latest()->get();

        return view('admin.pertandingan.index', compact('pertandingans'));
    }

    public function create()
    {
        return view('admin.pertandingan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_event' => 'required|unique:pertandingans,id_event',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_event' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'tempat' => 'required|string|max:255',
            'penanggung_jawab' => 'required|string|max:255',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('gambar-pertandingan', 'public');
        }

        Pertandingan::create($validated);

        return redirect()->route('admin.pertandingan.index')
            ->with('success', 'Jadwal pertandingan berhasil ditambahkan.');
    }

    public function edit(Pertandingan $pertandingan)
    {
        return view('admin.pertandingan.edit', compact('pertandingan'));
    }

    public function update(Request $request, Pertandingan $pertandingan)
    {
        $validated = $request->validate([
            'id_event' => [
                'required',
                Rule::unique('pertandingans', 'id_event')
                    ->ignore($pertandingan->id),
            ],
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_event' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'tempat' => 'required|string|max:255',
            'penanggung_jawab' => 'required|string|max:255',
        ]);

        if ($request->hasFile('gambar')) {
            if ($pertandingan->gambar) {
                Storage::disk('public')->delete($pertandingan->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('gambar-pertandingan', 'public');
        }

        $pertandingan->update($validated);

        return redirect()->route('admin.pertandingan.index')
            ->with('success', 'Jadwal pertandingan berhasil diperbarui.');
    }

    public function destroy(Pertandingan $pertandingan)
    {
        if ($pertandingan->gambar) {
            Storage::disk('public')->delete($pertandingan->gambar);
        }

        $pertandingan->delete();

        return redirect()->route('admin.pertandingan.index')
            ->with('success', 'Jadwal pertandingan berhasil dihapus.');
    }
}
