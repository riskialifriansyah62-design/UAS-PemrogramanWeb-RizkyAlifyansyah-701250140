@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
  <h4>Data Karyawan</h4>
  <a href="{{ route('karyawan.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
<table class="table table-bordered bg-white">
  <thead>
    <tr><th>#</th><th>NIP</th><th>Nama</th><th>Jabatan</th><th>Gaji Pokok</th><th>Aksi</th></tr>
  </thead>
  <tbody>
  @foreach($karyawans as $k)
    <tr>
      <td>{{ $loop->iteration }}</td>
      <td>{{ $k->nip }}</td>
      <td>{{ $k->nama }}</td>
      <td>{{ $k->jabatan }}</td>
      <td>Rp {{ number_format($k->gaji_pokok, 0, ',', '.') }}</td>
      <td>
        <a href="{{ route('karyawan.edit', $k) }}" class="btn btn-sm btn-warning">Edit</a>
        <form action="{{ route('karyawan.destroy', $k) }}" method="POST" class="d-inline"
              onsubmit="return confirm('Hapus karyawan ini?')">
          @csrf
          @method('DELETE')
          <button class="btn btn-sm btn-danger">Hapus</button>
        </form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
@endsection