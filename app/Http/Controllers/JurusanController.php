<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index(Request $request)
    {
        $query = Jurusan::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('nama_jurusan', 'like', '%' . $search . '%')
                  ->orWhere('akreditasi', 'like', '%' . $search . '%');
        }

        $jurusan = $query->paginate(10);
        $search = $request->input('search', '');

        return view('jurusan.index', compact('jurusan', 'search'));
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_jurusan' => 'required|unique:jurusan|max:100',
            'akreditasi' => 'nullable|max:10',
        ]);

        Jurusan::create($validated);

        return redirect()->route('jurusan.index')
                        ->with('success', 'Jurusan berhasil ditambahkan');
    }

    public function edit(Jurusan $jurusan)
    {
        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, Jurusan $jurusan)
    {
        $validated = $request->validate([
            'nama_jurusan' => 'required|unique:jurusan,nama_jurusan,' . $jurusan->id_jurusan . ',id_jurusan|max:100',
            'akreditasi' => 'nullable|max:10',
        ]);

        $jurusan->update($validated);

        return redirect()->route('jurusan.index')
                        ->with('success', 'Jurusan berhasil diperbarui');
    }

    public function destroy(Jurusan $jurusan)
    {
        $jurusan->delete();

        return redirect()->route('jurusan.index')
                        ->with('success', 'Jurusan berhasil dihapus');
    }
}
