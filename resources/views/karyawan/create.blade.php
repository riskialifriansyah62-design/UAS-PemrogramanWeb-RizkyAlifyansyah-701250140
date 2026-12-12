@extends('layouts.app')
@section('content')
<h4>Tambah Karyawan</h4>
<form action="{{ route('karyawan.store') }}" method="POST">
  @include('karyawan._form')
</form>
@endsection