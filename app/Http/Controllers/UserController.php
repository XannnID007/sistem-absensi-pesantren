<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'pengajar')->orderBy('nama')->paginate(10);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:50',
            'email' => 'required|email|max:50|unique:users,email',
            'username' => 'required|string|max:30|unique:users,username',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:pengurus,pengajar',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except('foto', 'password');
        $data['password'] = Hash::make($request->password);

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $filename = time() . '_' . $foto->getClientOriginalName();
            $foto->storeAs('public/users', $filename);
            $data['foto'] = $filename;
        }

        User::create($data);

        return redirect()->route('users.index')->with('success', 'Data ustadz/ustadzah berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:50',
            'email' => 'required|email|max:50|unique:users,email,' . $id . ',user_id',
            'username' => 'required|string|max:30|unique:users,username,' . $id . ',user_id',
            'password' => 'nullable|string|min:6|confirmed',
            'role' => 'required|in:pengurus,pengajar',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except('foto', 'password');

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($user->foto && Storage::exists('public/users/' . $user->foto)) {
                Storage::delete('public/users/' . $user->foto);
            }

            $foto = $request->file('foto');
            $filename = time() . '_' . $foto->getClientOriginalName();
            $foto->storeAs('public/users', $filename);
            $data['foto'] = $filename;
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Data ustadz/ustadzah berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Cek apakah user yang akan dihapus adalah admin terakhir
        if ($user->role === 'pengurus') {
            $totalPengurus = User::where('role', 'pengurus')->count();
            if ($totalPengurus <= 1) {
                return redirect()->route('users.index')->with('error', 'Tidak dapat menghapus pengurus terakhir!');
            }
        }

        // Hapus foto jika ada
        if ($user->foto && Storage::exists('public/users/' . $user->foto)) {
            Storage::delete('public/users/' . $user->foto);
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Data ustadz/ustadzah berhasil dihapus!');
    }
}
