@extends('layouts.app')
@section('content')
<div class="card mx-auto" style="max-width:560px">
  <div class="card-body p-4">
    <h4 class="fw-bold mb-4"><i class="bi bi-pencil-square text-primary"></i> Edit Karyawan</h4>
    <form action="{{ route('karyawan.update', $karyawan) }}" method="POST">
      @method('PUT')
      @include('karyawan._form')
    </form>
  </div>
</div>
@endsection