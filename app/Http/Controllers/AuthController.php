<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Pengaturan;

class AuthController extends Controller
{
    public function showLogin()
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

        return view('auth.login', compact('pengaturan'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->status !== 'aktif') {
                Auth::logout();
                return back()->withErrors(['error' => 'Akun Anda tidak aktif.']);
            }

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'error' => 'Username atau password salah.',
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
