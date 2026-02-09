<?php

namespace App\Http\Controllers;

use App\Models\siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = siswa::all();
        return view('siswa.index', compact('siswa'));
    }

    public function create()
    {
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:siswa|max:10',
            'nama' => 'required|max:255',
            'kelas' => 'required|in:X PPLG,XI PPLG',
            'alamat' => 'nullable|max:255',
            'tanggal_lahir' => 'nullable|date',
        ]);
        siswa::create($request->all());
        return redirect()->route('siswa.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function show(siswa $siswa)
    {
        return view('siswa.show', compact('siswa'));
    }
    public function edit(siswa $siswa)
    {
        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, siswa $siswa)
    {
        $request->validate([
            'nis' => 'required|max:10|unique:siswa,nis,' . $siswa->id,
            'nama' => 'required|max:255',
            'kelas' => 'required|in:X PPLG,XI PPLG',
            'alamat' => 'nullable|max:255',
            'tanggal_lahir' => 'nullable|date',
        ]);

        $siswa->update($request->all());
        return redirect()->route('siswa.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(siswa $siswa)
    {
        $siswa->delete();
        return redirect()->route('siswa.index')->with('success', 'Data berhasil dihapus');
    }
}
