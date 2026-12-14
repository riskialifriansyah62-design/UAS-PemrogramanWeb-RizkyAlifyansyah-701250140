@extends('layouts.app')
@section('content')
<div class="card mx-auto" style="max-width:560px">
  <div class="card-body p-4">
    <h4 class="fw-bold mb-4"><i class="bi bi-calculator text-primary"></i> Hitung Gaji</h4>
    <form action="{{ route('penggajian.store') }}" method="POST">
      @csrf
      <div class="mb-3">
        <label>Karyawan</label>
        <select name="karyawan_id" class="form-select">
          @foreach($karyawans as $k)
            <option value="{{ $k->id }}" @selected(old('karyawan_id') == $k->id)>
              {{ $k->nama }} - {{ $k->jabatan }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="mb-3">
        <label>Periode</label>
        <select name="periode" class="form-select">
          @foreach($periodes as $p)
            <option value="{{ $p }}" @selected(old('periode') == $p)>{{ $p }}</option>
          @endforeach
        </select>
      </div>
      <div class="row">
        <div class="col-6 mb-4">
          <label>Hari Hadir (maks 26)</label>
          <input type="number" name="hari_hadir" class="form-control" value="{{ old('hari_hadir') }}">
        </div>
        <div class="col-6 mb-4">
          <label>Jam Lembur</label>
          <input type="number" name="jam_lembur" class="form-control" value="{{ old('jam_lembur', 0) }}">
        </div>
      </div>
      <button class="btn btn-primary"><i class="bi bi-check2-circle"></i> Hitung &amp; Simpan</button>
      <a href="{{ route('penggajian.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
  </div>
</div>
@endsection