<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SantriController extends Controller
{
    public function index()
    {
        $santri = Santri::with('kelas')->orderBy('nama_lengkap')->paginate(10);
        return view('santri.index', compact('santri'));
    }

    public function create()
    {
        $kelas = Kelas::where('status', 'aktif')->get();
        return view('santri.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|string|max:20|unique:santri,nis',
            'nama_lengkap' => 'required|string|max:50',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:30',
            'tanggal_lahir' => 'required|date',
            'kelas_id' => 'required|exists:kelas,kelas_id',
            'nama_wali' => 'nullable|string|max:50',
            'telepon_wali' => 'nullable|string|max:15',
            'alamat' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $filename = time() . '_' . $foto->getClientOriginalName();
            $foto->storeAs('public/santri', $filename);
            $data['foto'] = $filename;
        }

        Santri::create($data);

        return redirect()->route('santri.index')->with('success', 'Data santri berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $santri = Santri::findOrFail($id);
        $kelas = Kelas::where('status', 'aktif')->get();
        return view('santri.edit', compact('santri', 'kelas'));
    }

    public function update(Request $request, $id)
    {
        $santri = Santri::findOrFail($id);

        $request->validate([
            'nis' => 'required|string|max:20|unique:santri,nis,' . $id . ',santri_id',
            'nama_lengkap' => 'required|string|max:50',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:30',
            'tanggal_lahir' => 'required|date',
            'kelas_id' => 'required|exists:kelas,kelas_id',
            'nama_wali' => 'nullable|string|max:50',
            'telepon_wali' => 'nullable|string|max:15',
            'alamat' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($santri->foto && Storage::exists('public/santri/' . $santri->foto)) {
                Storage::delete('public/santri/' . $santri->foto);
            }

            $foto = $request->file('foto');
            $filename = time() . '_' . $foto->getClientOriginalName();
            $foto->storeAs('public/santri', $filename);
            $data['foto'] = $filename;
        }

        $santri->update($data);

        return redirect()->route('santri.index')->with('success', 'Data santri berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $santri = Santri::findOrFail($id);

        // Hapus foto jika ada
        if ($santri->foto && Storage::exists('public/santri/' . $santri->foto)) {
            Storage::delete('public/santri/' . $santri->foto);
        }

        $santri->delete();

        return redirect()->route('santri.index')->with('success', 'Data santri berhasil dihapus!');
    }
}
