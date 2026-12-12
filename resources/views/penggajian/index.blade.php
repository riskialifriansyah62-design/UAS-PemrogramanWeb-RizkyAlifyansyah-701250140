@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
  <h4>Riwayat Penggajian</h4>
  <a href="{{ route('penggajian.create') }}" class="btn btn-primary">+ Hitung Gaji</a>
</div>

@php $total = 0; @endphp
<table class="table table-bordered bg-white">
  <thead>
    <tr><th>Periode</th><th>Nama</th><th>Gaji Bersih</th><th>Aksi</th></tr>
  </thead>
  <tbody>
  @foreach($penggajians as $p)
    @php $total += $p->gaji_bersih; @endphp
    <tr>
      <td>{{ $p->periode }}</td>
      <td>{{ $p->karyawan->nama }}</td>
      <td>Rp {{ number_format($p->gaji_bersih, 0, ',', '.') }}</td>
      <td>
        <a href="{{ route('penggajian.show', $p) }}" class="btn btn-sm btn-info">Slip</a>
        <form action="{{ route('penggajian.destroy', $p) }}" method="POST" class="d-inline"
              onsubmit="return confirm('Hapus data gaji ini?')">
          @csrf
          @method('DELETE')
          <button class="btn btn-sm btn-danger">Hapus</button>
        </form>
      </td>
    </tr>
  @endforeach
  </tbody>
  <tfoot>
    <tr>
      <th colspan="2">Total</th>
      <th colspan="2">Rp {{ number_format($total, 0, ',', '.') }}</th>
    </tr>
  </tfoot>
</table>
@endsection