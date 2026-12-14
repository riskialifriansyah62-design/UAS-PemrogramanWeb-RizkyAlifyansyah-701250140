@extends('layouts.app')
@section('content')
@php $rp = fn($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp
<div class="card mx-auto overflow-hidden" style="max-width:540px">
  <div class="text-white p-4" style="background: linear-gradient(135deg, #6366f1, #3b82f6);">
    <small class="opacity-75">SLIP GAJI</small>
    <h4 class="fw-bold mb-0">Periode {{ $p->periode }}</h4>
  </div>
  <div class="card-body p-4">
    <div class="d-flex align-items-center gap-3 mb-4">
      <div class="stat-icon"><i class="bi bi-person-fill"></i></div>
      <div>
        <h5 class="mb-0 fw-bold">{{ $p->karyawan->nama }}</h5>
        <small class="text-muted">{{ $p->karyawan->nip }} &middot; {{ $p->karyawan->jabatan }}</small>
      </div>
    </div>

    <table class="table table-borderless mb-0">
      <tr><td>Gaji Pokok</td><td class="text-end">{{ $rp($p->karyawan->gaji_pokok) }}</td></tr>
      <tr><td>Tunjangan Jabatan</td><td class="text-end text-success">+ {{ $rp($p->tunjangan) }}</td></tr>
      <tr><td>Lembur ({{ $p->jam_lembur }} jam)</td><td class="text-end text-success">+ {{ $rp($p->lembur) }}</td></tr>
      <tr><td>Potongan Absen</td><td class="text-end text-danger">- {{ $rp($p->potongan_absen) }}</td></tr>
      <tr><td>Pajak</td><td class="text-end text-danger">- {{ $rp($p->pajak) }}</td></tr>
      <tr style="border-top:2px dashed #cbd5e1">
        <th class="pt-3 fs-5">Gaji Bersih</th>
        <th class="pt-3 fs-5 text-end text-primary">{{ $rp($p->gaji_bersih) }}</th>
      </tr>
    </table>

    <a href="{{ route('penggajian.index') }}" class="btn btn-outline-secondary mt-4">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
  </div>
</div>
@endsection