@extends('layouts.app')
@section('content')
@php $rp = fn($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp
<div class="card mx-auto" style="max-width:520px">
  <div class="card-header"><strong>Slip Gaji - {{ $p->periode }}</strong></div>
  <div class="card-body">
    <p class="mb-1">{{ $p->karyawan->nama }} ({{ $p->karyawan->nip }})</p>
    <p class="text-muted">{{ $p->karyawan->jabatan }}</p>
    <table class="table table-sm">
      <tr><td>Gaji Pokok</td><td class="text-end">{{ $rp($p->karyawan->gaji_pokok) }}</td></tr>
      <tr><td>Tunjangan Jabatan</td><td class="text-end">{{ $rp($p->tunjangan) }}</td></tr>
      <tr><td>Lembur ({{ $p->jam_lembur }} jam)</td><td class="text-end">{{ $rp($p->lembur) }}</td></tr>
      <tr><td>Potongan Absen</td><td class="text-end">- {{ $rp($p->potongan_absen) }}</td></tr>
      <tr><td>Pajak</td><td class="text-end">- {{ $rp($p->pajak) }}</td></tr>
      <tr class="table-primary"><th>Gaji Bersih</th><th class="text-end">{{ $rp($p->gaji_bersih) }}</th></tr>
    </table>
    <a href="{{ route('penggajian.index') }}" class="btn btn-secondary">Kembali</a>
  </div>
</div>
@endsection