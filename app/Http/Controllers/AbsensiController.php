<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Jadwal;
use App\Models\Santri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class AbsensiController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'pengurus') {
            $jadwal = Jadwal::with(['kelas', 'mataPelajaran', 'pengajar'])
                ->where('status', 'aktif')
                ->get();
        } else {
            $jadwal = Jadwal::with(['kelas', 'mataPelajaran'])
                ->where('user_id', $user->user_id)
                ->where('status', 'aktif')
                ->get();
        }

        return view('absensi.index', compact('jadwal'));
    }

    public function input($jadwal_id)
    {
        $jadwal = Jadwal::with(['kelas.santri', 'mataPelajaran', 'pengajar'])->findOrFail($jadwal_id);
        $today = date('Y-m-d');

        // Cek apakah sudah ada absensi hari ini
        $absensiExist = Absensi::where('jadwal_id', $jadwal_id)
            ->where('tanggal', $today)
            ->exists();

        if ($absensiExist) {
            $absensi = Absensi::where('jadwal_id', $jadwal_id)
                ->where('tanggal', $today)
                ->get()
                ->keyBy('santri_id');
        } else {
            $absensi = collect();
        }

        return view('absensi.input', compact('jadwal', 'absensi', 'today'));
    }

    public function store(Request $request, $jadwal_id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'status_kehadiran' => 'required|array',
            'status_kehadiran.*' => 'required|in:Hadir,Izin,Sakit,Alpha',
            'keterangan' => 'nullable|array',
        ]);

        $user = Auth::user();
        $tanggal = $request->tanggal;

        DB::beginTransaction();
        try {
            foreach ($request->status_kehadiran as $santri_id => $status) {
                Absensi::updateOrCreate(
                    [
                        'santri_id' => $santri_id,
                        'jadwal_id' => $jadwal_id,
                        'tanggal' => $tanggal,
                    ],
                    [
                        'status_kehadiran' => $status,
                        'keterangan' => $request->keterangan[$santri_id] ?? null,
                        'user_id' => $user->user_id,
                    ]
                );
            }

            DB::commit();
            return redirect()->route('absensi.index')->with('success', 'Absensi berhasil disimpan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function laporan()
    {
        return view('absensi.laporan');
    }

    public function generateLaporan(Request $request)
    {
        $request->validate([
            'jenis_laporan' => 'required|in:harian,mingguan,bulanan,per_santri,per_kelas',
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        $query = Absensi::with(['santri', 'jadwal.kelas', 'jadwal.mataPelajaran'])
            ->whereBetween('tanggal', [$request->tanggal_mulai, $request->tanggal_akhir]);

        if ($request->jenis_laporan === 'per_santri' && $request->santri_id) {
            $query->where('santri_id', $request->santri_id);
        }

        if ($request->jenis_laporan === 'per_kelas' && $request->kelas_id) {
            $query->whereHas('jadwal', function ($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }

        $absensi = $query->get();

        // Generate PDF
        $pdf = PDF::loadView('absensi.laporan_pdf', compact('absensi', 'request'));
        return $pdf->download('laporan-absensi-' . date('YmdHis') . '.pdf');
    }
}
