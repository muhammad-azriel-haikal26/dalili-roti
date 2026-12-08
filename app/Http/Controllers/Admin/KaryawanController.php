<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawans = Karyawan::orderBy('role')->orderBy('nama')->get();

        return view('admin.karyawan.index', [
            'karyawans' => $karyawans,
        ]);
    }

    public function create()
    {
        return view('admin.karyawan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:karyawans,username',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,kasir',
        ]);

        Karyawan::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'aktif' => true,
        ]);

        return redirect()->route('admin.karyawan.index')->with('sukses', 'Karyawan berhasil ditambahkan.');
    }

    public function edit(Karyawan $karyawan)
    {
        return view('admin.karyawan.edit', [
            'karyawan' => $karyawan,
        ]);
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:karyawans,username,' . $karyawan->id,
            'role' => 'required|in:admin,kasir',
            'password' => 'nullable|string|min:6',
        ]);

        $data = [
            'nama' => $request->nama,
            'username' => $request->username,
            'role' => $request->role,
        ];

        // password cuma diganti kalau diisi — biarin kosong kalau nggak mau ubah password
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $karyawan->update($data);

        return redirect()->route('admin.karyawan.index')->with('sukses', 'Data karyawan berhasil diperbarui.');
    }

    public function nonaktifkan(Karyawan $karyawan)
    {
        $karyawan->update(['aktif' => false]);
        return redirect()->route('admin.karyawan.index')->with('sukses', 'Karyawan dinonaktifkan.');
    }

    public function aktifkan(Karyawan $karyawan)
    {
        $karyawan->update(['aktif' => true]);
        return redirect()->route('admin.karyawan.index')->with('sukses', 'Karyawan diaktifkan kembali.');
    }
}