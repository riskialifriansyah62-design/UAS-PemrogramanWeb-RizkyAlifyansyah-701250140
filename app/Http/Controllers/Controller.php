<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Penggajian;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKaryawan = Karyawan::count();

        // perulangan foreach: menjumlahkan gaji bersih tahun ini
        $totalGaji = 0;
        foreach (Penggajian::whereYear('created_at', now()->year)->get() as $p) {
            $totalGaji += $p->gaji_bersih;
        }

        $terbaru = Penggajian::with('karyawan')->latest()->take(5)->get();

        return view('dashboard', compact('totalKaryawan', 'totalGaji', 'terbaru'));
    }
}