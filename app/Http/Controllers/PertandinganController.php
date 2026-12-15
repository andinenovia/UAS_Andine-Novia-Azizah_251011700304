<?php

namespace App\Http\Controllers;

use App\Models\Pertandingan;
use Illuminate\Http\Request;

class PertandinganController extends Controller
{
    // Menampilkan seluruh data pertandingan
    
    
    public function index(Request $request)
    {
        $search = $request->search;

        $pertandingans = Pertandingan::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_event', 'like', "%{$search}%")
                        ->orWhere('id_event', 'like', "%{$search}%")
                        ->orWhere('tempat', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('pertandingan.index', compact('pertandingans', 'search'));
    }


    // Menampilkan detail pertandingan
    public function show($id)
    {
        $pertandingan = Pertandingan::findOrFail($id);

        return view('pertandingan.detail', compact('pertandingan'));
    }

    // Menampilkan form tambah data
    public function create()
    {
        return view('pertandingan.create');
    }

    // Menyimpan data pertandingan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_event' => 'required|string|max:255|unique:pertandingans,id_event',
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

        return redirect()->route('pertandingan.index')
            ->with('success', 'Data pertandingan berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit(Pertandingan $pertandingan)
    {
        return view('pertandingan.edit', compact('pertandingan'));
    }

    // Memperbarui data pertandingan
    public function update(Request $request, Pertandingan $pertandingan)
    {
        $validated = $request->validate([
            'id_event' => 'required|string|max:255|unique:pertandingans,id_event,' . $pertandingan->id,
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_event' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'tempat' => 'required|string|max:255',
            'penanggung_jawab' => 'required|string|max:255',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('gambar-pertandingan', 'public');
        } else {
            unset($validated['gambar']);
        }

        $pertandingan->update($validated);

        return redirect()->route('pertandingan.index')
            ->with('success', 'Data pertandingan berhasil diperbarui.');
    }

    // Menghapus data pertandingan
    public function destroy(Pertandingan $pertandingan)
    {
        $pertandingan->delete();

        return redirect()->route('pertandingan.index')
            ->with('success', 'Data pertandingan berhasil dihapus.');
    }
}
