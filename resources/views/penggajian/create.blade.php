@extends('layouts.app')
@section('content')
<h4>Hitung Gaji</h4>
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
  <div class="mb-3">
    <label>Hari Hadir (maks 26)</label>
    <input type="number" name="hari_hadir" class="form-control" value="{{ old('hari_hadir') }}">
  </div>
  <div class="mb-3">
    <label>Jam Lembur</label>
    <input type="number" name="jam_lembur" class="form-control" value="{{ old('jam_lembur', 0) }}">
  </div>
  <button class="btn btn-primary">Hitung & Simpan</button>
  <a href="{{ route('penggajian.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection