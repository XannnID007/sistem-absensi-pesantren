<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Jadwal;
use App\Models\Santri;
use App\Models\Absensi;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class AbsensiController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'pengajar') {
            // PERBAIKAN: Pengajar HANYA melihat jadwal miliknya yang aktif
            $jadwal = Jadwal::with(['kelas', 'mataPelajaran', 'pengajar'])
                ->where('user_id', $user->user_id) // Filter by User ID Pengajar
                ->where('status', 'aktif')
                ->orderBy('hari')
                ->orderBy('jam_mulai')
                ->get();
        } else {
            // Pengurus bisa melihat SEMUA jadwal aktif (untuk monitoring atau input darurat)
            $jadwal = Jadwal::with(['kelas', 'mataPelajaran', 'pengajar'])
                ->where('status', 'aktif')
                ->orderBy('hari')
                ->orderBy('jam_mulai')
                ->get();
        }

        return view('absensi.index', compact('jadwal'));
    }

    public function input($jadwal_id)
    {
        $user = Auth::user();
        $jadwal = Jadwal::with(['kelas.santri' => function ($q) {
            $q->where('status', 'aktif')->orderBy('nama_lengkap');
        }, 'mataPelajaran', 'pengajar'])->findOrFail($jadwal_id);

        // SECURITY CHECK: Pastikan pengajar hanya bisa akses jadwalnya sendiri
        if ($user->role === 'pengajar' && $jadwal->user_id != $user->user_id) {
            return redirect()->route('absensi.index')->with('error', 'Anda tidak memiliki akses ke jadwal ini.');
        }

        $today = date('Y-m-d');

        // Cek apakah sudah ada absensi hari ini
        $absensi = Absensi::where('jadwal_id', $jadwal_id)
            ->where('tanggal', $today)
            ->get()
            ->keyBy('santri_id');

        return view('absensi.input', compact('jadwal', 'absensi', 'today'));
    }

    public function store(Request $request, $jadwal_id)
    {
        $user = Auth::user();

        // Cek Jadwal dulu sebelum validasi
        $jadwal = Jadwal::findOrFail($jadwal_id);

        // SECURITY CHECK: Validasi lagi saat submit form
        if ($user->role === 'pengajar' && $jadwal->user_id != $user->user_id) {
            return abort(403, 'Akses Ditolak');
        }

        $request->validate([
            'tanggal' => 'required|date',
            'status_kehadiran' => 'required|array',
            'status_kehadiran.*' => 'required|in:Hadir,Izin,Sakit,Alpha',
            'keterangan' => 'nullable|array',
        ]);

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
                        'user_id' => $user->user_id, // Mencatat siapa yang menginput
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
        // Ambil data untuk dropdown filter di halaman Form
        $kelas = Kelas::all();
        $santri = Santri::where('status', 'aktif')->orderBy('nama_lengkap')->get();

        // Tampilkan Halaman Form Filter
        return view('absensi.laporan', compact('kelas', 'santri'));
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

        $absensi = $query->orderBy('tanggal', 'asc')->get();
        $pengaturan = Pengaturan::first();

        $pdf = PDF::loadView('absensi.laporan_pdf', compact('absensi', 'request', 'pengaturan'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-absensi.pdf');
    }
}
