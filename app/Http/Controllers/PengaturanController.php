<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::first();

        // Jika belum ada pengaturan, buat default
        if (!$pengaturan) {
            $pengaturan = Pengaturan::create([
                'nama_pesantren' => 'Pesantren Ruuhul Qur\'an Mumtaz',
                'alamat' => 'Kp. Cilengkrang 1 No.des, RT.01/03, Cilengkrang, Kec. Cilengkrang, Kab. Bandung, Jawa Barat',
                'telepon' => '022-1234567',
                'email' => 'info@rqm.ac.id',
                'tahun_ajaran' => '2024/2025',
                'semester' => 'Genap',
            ]);
        }

        return view('pengaturan.index', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $pengaturan = Pengaturan::first();

        $request->validate([
            'nama_pesantren' => 'required|string|max:100',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:15',
            'email' => 'nullable|email|max:50',
            'tahun_ajaran' => 'required|string|max:10',
            'semester' => 'required|in:Ganjil,Genap',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except('logo');

        if ($request->hasFile('logo')) {
            // Hapus logo lama
            if ($pengaturan->logo && Storage::exists('public/logo/' . $pengaturan->logo)) {
                Storage::delete('public/logo/' . $pengaturan->logo);
            }

            $logo = $request->file('logo');
            $filename = 'logo_' . time() . '.' . $logo->getClientOriginalExtension();
            $logo->storeAs('public/logo', $filename);
            $data['logo'] = $filename;
        }

        $pengaturan->update($data);

        return redirect()->route('pengaturan.index')->with('success', 'Pengaturan berhasil diperbarui!');
    }
}
