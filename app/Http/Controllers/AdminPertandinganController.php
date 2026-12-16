<?php

namespace App\Http\Controllers;

use App\Models\Pertandingan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class AdminPertandinganController extends Controller
{
    // Menampilkan seluruh jadwal pertandingan
    public function index()
    {
        $pertandingans = Pertandingan::latest()->get();

        return view('admin.pertandingan.index', compact('pertandingans'));
    }

    // Menampilkan form tambah jadwal
    public function create()
    {
        return view('admin.pertandingan.create');
    }

    // Menyimpan jadwal pertandingan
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
            $namaGambar = time() . '_' . $request->file('gambar')->getClientOriginalName();

            $request->file('gambar')->move(public_path('gambar'), $namaGambar);

            $validated['gambar'] = 'gambar/' . $namaGambar;
        }

        Pertandingan::create($validated);

        return redirect()->route('admin.pertandingan.index')
            ->with('success', 'Jadwal pertandingan berhasil ditambahkan.');
    }

    // Menampilkan form edit jadwal
    public function edit(Pertandingan $pertandingan)
    {
        return view('admin.pertandingan.edit', compact('pertandingan'));
    }

    // Memperbarui jadwal pertandingan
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
            // Hapus gambar lama
            if ($pertandingan->gambar) {
                $gambarLama = public_path('gambar/' . basename($pertandingan->gambar));

                if (File::exists($gambarLama)) {
                    File::delete($gambarLama);
                }
            }

            // Simpan gambar baru
            $namaGambar = time() . '_' . $request->file('gambar')->getClientOriginalName();

            $request->file('gambar')->move(public_path('gambar'), $namaGambar);

            $validated['gambar'] = 'gambar/' . $namaGambar;
        }

        $pertandingan->update($validated);

        return redirect()->route('admin.pertandingan.index')
            ->with('success', 'Jadwal pertandingan berhasil diperbarui.');
    }

    // Menghapus jadwal pertandingan
    public function destroy(Pertandingan $pertandingan)
    {
        if ($pertandingan->gambar) {
            $gambar = public_path('gambar/' . basename($pertandingan->gambar));

            if (File::exists($gambar)) {
                File::delete($gambar);
            }
        }

        $pertandingan->delete();

        return redirect()->route('admin.pertandingan.index')
            ->with('success', 'Jadwal pertandingan berhasil dihapus.');
    }
}
