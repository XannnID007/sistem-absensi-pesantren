<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    public function index()
    {
        $mataPelajaran = MataPelajaran::orderBy('kode_mapel')->paginate(10);
        return view('mata-pelajaran.index', compact('mataPelajaran'));
    }

    public function create()
    {
        return view('mata-pelajaran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_mapel' => 'required|string|max:10|unique:mata_pelajaran,kode_mapel',
            'nama_mapel' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        MataPelajaran::create($request->all());

        return redirect()->route('mata-pelajaran.index')->with('success', 'Data mata pelajaran berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $mataPelajaran = MataPelajaran::findOrFail($id);
        return view('mata-pelajaran.edit', compact('mataPelajaran'));
    }

    public function update(Request $request, $id)
    {
        $mataPelajaran = MataPelajaran::findOrFail($id);

        $request->validate([
            'kode_mapel' => 'required|string|max:10|unique:mata_pelajaran,kode_mapel,' . $id . ',mapel_id',
            'nama_mapel' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $mataPelajaran->update($request->all());

        return redirect()->route('mata-pelajaran.index')->with('success', 'Data mata pelajaran berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $mataPelajaran = MataPelajaran::findOrFail($id);

        // Cek apakah mata pelajaran masih digunakan di jadwal
        if ($mataPelajaran->jadwal()->count() > 0) {
            return redirect()->route('mata-pelajaran.index')->with('error', 'Tidak dapat menghapus mata pelajaran yang masih digunakan di jadwal!');
        }

        $mataPelajaran->delete();

        return redirect()->route('mata-pelajaran.index')->with('success', 'Data mata pelajaran berhasil dihapus!');
    }
}
