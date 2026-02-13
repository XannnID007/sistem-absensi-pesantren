<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Santri;
use App\Models\User;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Absensi;
use App\Models\Jadwal;
use App\Models\Pengaturan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'pengurus') {
            return $this->dashboardPengurus();
        } else {
            return $this->dashboardPengajar();
        }
    }

    private function dashboardPengurus()
    {
        $totalSantri = Santri::where('status', 'aktif')->count();
        $totalPengajar = User::where('role', 'pengajar')->where('status', 'aktif')->count();
        $totalKelas = Kelas::where('status', 'aktif')->count();
        $totalMapel = MataPelajaran::where('status', 'aktif')->count();

        // Statistik kehadiran hari ini
        $today = date('Y-m-d');
        $absensiHariIni = Absensi::where('tanggal', $today)
            ->select('status_kehadiran', DB::raw('count(*) as total'))
            ->groupBy('status_kehadiran')
            ->pluck('total', 'status_kehadiran')
            ->toArray();

        $totalAbsensiHariIni = array_sum($absensiHariIni);

        return view('dashboard.pengurus', compact(
            'totalSantri',
            'totalPengajar',
            'totalKelas',
            'totalMapel',
            'absensiHariIni',
            'totalAbsensiHariIni'
        ));
    }

    private function dashboardPengajar()
    {
        $user = Auth::user();

        // Jadwal yang diampu
        $totalJadwal = Jadwal::where('user_id', $user->user_id)
            ->where('status', 'aktif')
            ->count();

        // Kelas yang diampu
        $kelasYangDiampu = Jadwal::where('user_id', $user->user_id)
            ->where('status', 'aktif')
            ->with('kelas')
            ->distinct()
            ->pluck('kelas_id')
            ->count();

        // Absensi hari ini dari kelas yang diampu
        $today = date('Y-m-d');
        $jadwalIds = Jadwal::where('user_id', $user->user_id)
            ->where('status', 'aktif')
            ->pluck('jadwal_id');

        $absensiHariIni = Absensi::whereIn('jadwal_id', $jadwalIds)
            ->where('tanggal', $today)
            ->select('status_kehadiran', DB::raw('count(*) as total'))
            ->groupBy('status_kehadiran')
            ->pluck('total', 'status_kehadiran')
            ->toArray();

        $totalAbsensiHariIni = array_sum($absensiHariIni);

        return view('dashboard.pengajar', compact(
            'totalJadwal',
            'kelasYangDiampu',
            'absensiHariIni',
            'totalAbsensiHariIni'
        ));
    }
}
