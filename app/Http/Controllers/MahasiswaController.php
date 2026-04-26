<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Mahasiswa::with('jurusan');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('nim', 'like', '%' . $search . '%')
                  ->orWhere('nama', 'like', '%' . $search . '%')
                  ->orWhereHas('jurusan', function ($q) use ($search) {
                      $q->where('nama_jurusan', 'like', '%' . $search . '%');
                  });
        }

        $mahasiswa = $query->paginate(10);
        $search = $request->input('search', '');

        return view('mahasiswa.index', compact('mahasiswa', 'search'));
    }

    public function create()
    {
        $jurusan = Jurusan::all();
        return view('mahasiswa.create', compact('jurusan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|unique:mahasiswa|max:20',
            'nama' => 'required|max:100',
            'id_jurusan' => 'required|exists:jurusan,id_jurusan',
        ]);

        Mahasiswa::create($validated);

        return redirect()->route('mahasiswa.index')
                        ->with('success', 'Mahasiswa berhasil ditambahkan');
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        $jurusan = Jurusan::all();
        return view('mahasiswa.edit', compact('mahasiswa', 'jurusan'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate([
            'nim' => 'required|unique:mahasiswa,nim,' . $mahasiswa->id_mahasiswa . ',id_mahasiswa|max:20',
            'nama' => 'required|max:100',
            'id_jurusan' => 'required|exists:jurusan,id_jurusan',
        ]);

        $mahasiswa->update($validated);

        return redirect()->route('mahasiswa.index')
                        ->with('success', 'Mahasiswa berhasil diperbarui');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
                        ->with('success', 'Mahasiswa berhasil dihapus');
    }
}
