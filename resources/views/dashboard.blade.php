@extends('layouts.app')
@section('content')
<div class="row mb-4">
  <div class="col-md-6">
    <div class="card p-3"><small>Total Karyawan</small><h3>{{ $totalKaryawan }}</h3></div>
  </div>
  <div class="col-md-6">
    <div class="card p-3"><small>Total Gaji Dibayar (tahun ini)</small>
      <h3>Rp {{ number_format($totalGaji, 0, ',', '.') }}</h3>
    </div>
  </div>
</div>
<h5>5 Penggajian Terbaru</h5>
<ul class="list-group">
  @forelse($terbaru as $p)
    <li class="list-group-item d-flex justify-content-between">
      {{ $p->karyawan->nama }} ({{ $p->periode }})
      <strong>Rp {{ number_format($p->gaji_bersih, 0, ',', '.') }}</strong>
    </li>
  @empty
    <li class="list-group-item">Belum ada data.</li>
  @endforelse
</ul>
@endsection