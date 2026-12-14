<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawans = Karyawan::orderBy('nama')->get();
        return view('karyawan.index', compact('karyawans'));
    }

    public function create()
    {
        return view('karyawan.create');
    }

    public function store(Request $r)
    {
        Karyawan::create($this->valid($r));
        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function edit(Karyawan $karyawan)
    {
        return view('karyawan.edit', compact('karyawan'));
    }

    public function update(Request $r, Karyawan $karyawan)
    {
        $karyawan->update($this->valid($r, $karyawan->id));
        return redirect()->route('karyawan.index')->with('success', 'Data karyawan diperbarui.');
    }

    public function destroy(Karyawan $karyawan)
    {
        $karyawan->delete();
        return redirect()->route('karyawan.index')->with('success', 'Karyawan dihapus.');
    }

    private function valid(Request $r, $id = null)
    {
        return $r->validate([
            'nip'        => 'required|unique:karyawans,nip,' . $id,
            'nama'       => 'required|string|max:100',
            'jabatan'    => 'required|in:Manager,Supervisor,Staff,Administrasi,Cleaning Service',
            'gaji_pokok' => 'required|integer|min:500000',
        ]);
    }
}