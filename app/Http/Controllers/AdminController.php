<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Kriteria;
use App\Models\HasilMoora;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalSiswa = Siswa::count();
        $totalKriteria = Kriteria::count();
        $totalHasil = HasilMoora::count();

        return view('admin.dashboard', compact('totalUsers', 'totalSiswa', 'totalKriteria', 'totalHasil'));
    }

    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('admin.users.index', compact('users'));
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,guru_bk,siswa',
            'nama_lengkap' => 'required',
            'email' => 'required|email|unique:users',
        ]);

        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
        ]);

        return redirect()->route('admin.users')->with('success', 'User berhasil ditambahkan');
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'username' => 'required|unique:users,username,' . $id,
            'role' => 'required|in:admin,guru_bk,siswa',
            'nama_lengkap' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
        ]);

        $data = [
            'username' => $request->username,
            'role' => $request->role,
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users')->with('success', 'User berhasil diupdate');
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User berhasil dihapus');
    }

    public function siswa()
    {
        $siswaList = Siswa::with('user')->orderBy('nama')->get();
        return view('admin.siswa.index', compact('siswaList'));
    }

    public function createSiswa()
    {
        $users = User::where('role', 'siswa')->whereDoesntHave('siswa')->get();
        return view('admin.siswa.create', compact('users'));
    }

    public function storeSiswa(Request $request)
    {
        $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'nisn' => 'required|unique:siswa',
            'nama' => 'required',
            'kelas' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'nullable',
        ]);

        Siswa::create($request->all());

        return redirect()->route('admin.siswa')->with('success', 'Data siswa berhasil ditambahkan');
    }

    public function editSiswa($id)
    {
        $siswa = Siswa::findOrFail($id);
        $users = User::where('role', 'siswa')
            ->where(function($q) use ($siswa) {
                $q->whereDoesntHave('siswa')
                  ->orWhere('id', $siswa->user_id);
            })
            ->get();
        return view('admin.siswa.edit', compact('siswa', 'users'));
    }

    public function updateSiswa(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'nisn' => 'required|unique:siswa,nisn,' . $id,
            'nama' => 'required',
            'kelas' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'nullable',
        ]);

        $siswa->update($request->all());

        return redirect()->route('admin.siswa')->with('success', 'Data siswa berhasil diupdate');
    }

    public function deleteSiswa($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('admin.siswa')->with('success', 'Data siswa berhasil dihapus');
    }

    public function kriteria()
    {
        $kriteriaList = Kriteria::orderBy('kode')->get();
        return view('admin.kriteria.index', compact('kriteriaList'));
    }

    public function createKriteria()
    {
        return view('admin.kriteria.create');
    }

    public function storeKriteria(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:kriteria',
            'nama' => 'required',
            'bobot' => 'required|numeric|min:0|max:1',
            'tipe' => 'required|in:benefit,cost',
            'keterangan' => 'nullable',
        ]);

        Kriteria::create($request->all());

        return redirect()->route('admin.kriteria')->with('success', 'Kriteria berhasil ditambahkan');
    }

    public function editKriteria($id)
    {
        $kriteria = Kriteria::findOrFail($id);
        return view('admin.kriteria.edit', compact('kriteria'));
    }

    public function updateKriteria(Request $request, $id)
    {
        $kriteria = Kriteria::findOrFail($id);

        $request->validate([
            'kode' => 'required|unique:kriteria,kode,' . $id,
            'nama' => 'required',
            'bobot' => 'required|numeric|min:0|max:1',
            'tipe' => 'required|in:benefit,cost',
            'keterangan' => 'nullable',
        ]);

        $kriteria->update($request->all());

        return redirect()->route('admin.kriteria')->with('success', 'Kriteria berhasil diupdate');
    }

    public function deleteKriteria($id)
    {
        $kriteria = Kriteria::findOrFail($id);
        $kriteria->delete();

        return redirect()->route('admin.kriteria')->with('success', 'Kriteria berhasil dihapus');
    }

    public function hasilMoora()
    {
        $hasil = HasilMoora::with('siswa')->orderBy('ranking')->get();
        return view('admin.hasil', compact('hasil'));
    }
}
