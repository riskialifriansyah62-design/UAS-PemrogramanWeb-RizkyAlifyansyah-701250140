@extends('layouts.app')
@section('content')

{{-- Banner --}}
<div class="card text-white mb-4" style="background: linear-gradient(135deg, #6366f1, #3b82f6);">
  <div class="card-body p-4 d-flex justify-content-between align-items-center">
    <div>
      <h3 class="fw-bold mb-1">Selamat datang 👋</h3>
      <p class="mb-3 opacity-75">Kelola data karyawan dan hitung gaji bulanan dengan mudah.</p>
      <a href="{{ route('penggajian.create') }}" class="btn btn-light text-primary">
        <i class="bi bi-calculator"></i> Hitung Gaji
      </a>
    </div>
    <i class="bi bi-bank2 d-none d-md-block" style="font-size:5rem; opacity:.35;"></i>
  </div>
</div>

{{-- Statistik --}}
<div class="row g-3 mb-4">
  <div class="col-md-6">
    <div class="card p-3 d-flex flex-row align-items-center gap-3">
      <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
      <div>
        <small class="text-muted">Total Karyawan</small>
        <h3 class="mb-0 fw-bold">{{ $totalKaryawan }}</h3>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card p-3 d-flex flex-row align-items-center gap-3">
      <div class="stat-icon"><i class="bi bi-cash-coin"></i></div>
      <div>
        <small class="text-muted">Total Gaji Dibayar (tahun ini)</small>
        <h3 class="mb-0 fw-bold">Rp {{ number_format($totalGaji, 0, ',', '.') }}</h3>
      </div>
    </div>
  </div>
</div>

{{-- Penggajian terbaru --}}
<h5 class="fw-bold mb-3">5 Penggajian Terbaru</h5>
<div class="card">
  <ul class="list-group list-group-flush rounded-4">
    @forelse($terbaru as $p)
      <li class="list-group-item d-flex justify-content-between align-items-center py-3">
        <span><i class="bi bi-person-circle text-primary"></i> {{ $p->karyawan->nama }}
          <small class="text-muted">({{ $p->periode }})</small></span>
        <strong>Rp {{ number_format($p->gaji_bersih, 0, ',', '.') }}</strong>
      </li>
    @empty
      <li class="list-group-item py-3 text-muted">Belum ada data.</li>
    @endforelse
  </ul>
</div>
@endsection