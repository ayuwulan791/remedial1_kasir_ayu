<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jurusan;

class JurusanController extends Controller
{
    // Menampilkan daftar jurusan
    public function index()
    {
        $jurusans = Jurusan::query()
            ->when(request('search'), function ($query) {
                $query->where('kode_jurusan', 'like', '%' . request('search') . '%')
                    ->orWhere('nama_jurusan', 'like', '%' . request('search') . '%');
            })
            ->paginate(10);

        return view('jurusan.index', compact('jurusans'));
    }

    // Form tambah jurusan
    public function create()
    {
        return view('jurusan.create');
    }

    // Menyimpan jurusan
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_jurusan' => 'required|string|max:255',
            'kode_jurusan' => 'required|string|max:10|unique:jurusans',
            'keterangan' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif'
        ]);

        Jurusan::create($validatedData);

        return redirect()->route('jurusan.index')
            ->with('success', 'Jurusan berhasil ditambahkan.');
    }

    // Menampilkan detail jurusan
    public function show(string $id)
    {
        $jurusan = Jurusan::findOrFail($id);

        return view('jurusan.show', compact('jurusan'));
    }

    // Form edit jurusan
    public function edit(string $id)
    {
        $jurusan = Jurusan::findOrFail($id);

        return view('jurusan.edit', compact('jurusan'));
    }

    // Memperbarui data jurusan
    public function update(Request $request, string $id)
    {
        $jurusan = Jurusan::findOrFail($id);

        $validatedData = $request->validate([
            'kode_jurusan' => 'required|string|max:10|unique:jurusans,kode_jurusan,' . $jurusan->id,
            'nama_jurusan' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $jurusan->update($validatedData);

        return redirect()->route('jurusan.index')
            ->with('success', 'Jurusan berhasil diperbarui.');
    }

    // Menghapus jurusan
    public function destroy(Jurusan $jurusan)
    {
        $jurusan->delete();

        return redirect()->route('jurusan.index')
            ->with('success', 'Jurusan berhasil dihapus.');
    }
}
