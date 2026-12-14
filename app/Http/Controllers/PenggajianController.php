<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Penggajian;
use Illuminate\Http\Request;

class PenggajianController extends Controller
{
    public function index()
    {
        $penggajians = Penggajian::with('karyawan')->latest()->get();
        return view('penggajian.index', compact('penggajians'));
    }

    public function create()
    {
        $karyawans = Karyawan::orderBy('nama')->get();

        // perulangan for: 12 bulan terakhir untuk dropdown periode
        $periodes = [];
        for ($i = 0; $i < 12; $i++) {
            $periodes[] = now()->subMonths($i)->format('Y-m');
        }

        return view('penggajian.create', compact('karyawans', 'periodes'));
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'karyawan_id' => 'required|exists:karyawans,id',
            'periode'     => 'required',
            'hari_hadir'  => 'required|integer|min:0',
            'jam_lembur'  => 'nullable|integer|min:0',
        ]);
        $jamLembur = (int) ($data['jam_lembur'] ?? 0);

        // LOGIKA 1 (if): hari hadir maksimal 26 hari
        if ($data['hari_hadir'] > 26) {
            return back()->withInput()->withErrors(['hari_hadir' => 'Hari hadir maksimal 26 hari.']);
        }

        // LOGIKA 2 (if): satu karyawan hanya boleh digaji sekali per periode
        $sudahAda = Penggajian::where('karyawan_id', $data['karyawan_id'])
            ->where('periode', $data['periode'])->exists();
        if ($sudahAda) {
            return back()->withInput()->withErrors(['periode' => 'Gaji periode ini sudah diproses.']);
        }

        $k = Karyawan::findOrFail($data['karyawan_id']);

        // LOGIKA 3 (switch-case): tunjangan berdasarkan jabatan
        switch ($k->jabatan) {
            case 'Manager':
                $tunjangan = 2000000;
                break;
            case 'Supervisor':
                $tunjangan = 1000000;
                break;
            case 'Staff':
                $tunjangan = 500000;
                break;
            case 'Administrasi':
                $tunjangan = 750000;
                break;
            case 'Cleaning Service':
                $tunjangan = 300000;
                break;
            default:
                $tunjangan = 0;
        }

        $lembur = $jamLembur * 20000;
        $potonganAbsen = (26 - $data['hari_hadir']) * round($k->gaji_pokok / 26);
        $bruto = $k->gaji_pokok + $tunjangan + $lembur - $potonganAbsen;

        // LOGIKA 4 (if-elseif): pajak progresif sederhana
        if ($bruto > 10000000) {
            $pajak = $bruto * 0.05;
        } elseif ($bruto > 5000000) {
            $pajak = $bruto * 0.025;
        } else {
            $pajak = 0;
        }

        Penggajian::create([
            'karyawan_id'    => $k->id,
            'periode'        => $data['periode'],
            'hari_hadir'     => $data['hari_hadir'],
            'jam_lembur'     => $jamLembur,
            'tunjangan'      => $tunjangan,
            'lembur'         => $lembur,
            'potongan_absen' => $potonganAbsen,
            'pajak'          => round($pajak),
            'gaji_bersih'    => round($bruto - $pajak),
        ]);

        return redirect()->route('penggajian.index')->with('success', 'Gaji berhasil dihitung.');
    }

    public function show(Penggajian $penggajian)
    {
        return view('penggajian.show', ['p' => $penggajian->load('karyawan')]);
    }

    public function destroy(Penggajian $penggajian)
    {
        $penggajian->delete();
        return redirect()->route('penggajian.index')->with('success', 'Data gaji dihapus.');
    }
}