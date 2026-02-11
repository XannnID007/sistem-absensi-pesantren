<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JadwalController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'pengurus') {
            $jadwal = Jadwal::with(['kelas', 'mataPelajaran', 'pengajar'])
                ->orderBy('hari')
                ->orderBy('jam_mulai')
                ->paginate(15);
        } else {
            $jadwal = Jadwal::with(['kelas', 'mataPelajaran'])
                ->where('user_id', $user->user_id)
                ->orderBy('hari')
                ->orderBy('jam_mulai')
                ->paginate(15);
        }

        return view('jadwal.index', compact('jadwal'));
    }

    public function create()
    {
        $kelas = Kelas::where('status', 'aktif')->get();
        $mataPelajaran = MataPelajaran::where('status', 'aktif')->get();
        $pengajar = User::where('role', 'pengajar')->where('status', 'aktif')->get();

        return view('jadwal.create', compact('kelas', 'mataPelajaran', 'pengajar'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,kelas_id',
            'mapel_id' => 'required|exists:mata_pelajaran,mapel_id',
            'user_id' => 'required|exists:users,user_id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'ruangan' => 'nullable|string|max:20',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Jadwal::create($request->all());

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $kelas = Kelas::where('status', 'aktif')->get();
        $mataPelajaran = MataPelajaran::where('status', 'aktif')->get();
        $pengajar = User::where('role', 'pengajar')->where('status', 'aktif')->get();

        return view('jadwal.edit', compact('jadwal', 'kelas', 'mataPelajaran', 'pengajar'));
    }

    public function update(Request $request, $id)
    {
        $jadwal = Jadwal::findOrFail($id);

        $request->validate([
            'kelas_id' => 'required|exists:kelas,kelas_id',
            'mapel_id' => 'required|exists:mata_pelajaran,mapel_id',
            'user_id' => 'required|exists:users,user_id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'ruangan' => 'nullable|string|max:20',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $jadwal->update($request->all());

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $jadwal = Jadwal::findOrFail($id);

        // Cek apakah jadwal sudah memiliki data absensi
        if ($jadwal->absensi()->count() > 0) {
            return redirect()->route('jadwal.index')->with('error', 'Tidak dapat menghapus jadwal yang sudah memiliki data absensi!');
        }

        $jadwal->delete();

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil dihapus!');
    }
}
