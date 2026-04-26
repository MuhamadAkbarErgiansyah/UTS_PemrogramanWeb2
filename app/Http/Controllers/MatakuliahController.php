<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    public function index(Request $request)
    {
        $query = Matakuliah::with('jurusan');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('nama_matakuliah', 'like', '%' . $search . '%')
                  ->orWhereHas('jurusan', function ($q) use ($search) {
                      $q->where('nama_jurusan', 'like', '%' . $search . '%');
                  });
        }

        $matakuliah = $query->paginate(10);
        $search = $request->input('search', '');

        return view('matakuliah.index', compact('matakuliah', 'search'));
    }

    public function create()
    {
        $jurusan = Jurusan::all();
        return view('matakuliah.create', compact('jurusan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_matakuliah' => 'required|max:100',
            'sks' => 'required|integer|min:1|max:6',
            'id_jurusan' => 'required|exists:jurusan,id_jurusan',
        ]);

        Matakuliah::create($validated);

        return redirect()->route('matakuliah.index')
                        ->with('success', 'Matakuliah berhasil ditambahkan');
    }

    public function edit(Matakuliah $matakuliah)
    {
        $jurusan = Jurusan::all();
        return view('matakuliah.edit', compact('matakuliah', 'jurusan'));
    }

    public function update(Request $request, Matakuliah $matakuliah)
    {
        $validated = $request->validate([
            'nama_matakuliah' => 'required|max:100',
            'sks' => 'required|integer|min:1|max:6',
            'id_jurusan' => 'required|exists:jurusan,id_jurusan',
        ]);

        $matakuliah->update($validated);

        return redirect()->route('matakuliah.index')
                        ->with('success', 'Matakuliah berhasil diperbarui');
    }

    public function destroy(Matakuliah $matakuliah)
    {
        $matakuliah->delete();

        return redirect()->route('matakuliah.index')
                        ->with('success', 'Matakuliah berhasil dihapus');
    }
}
