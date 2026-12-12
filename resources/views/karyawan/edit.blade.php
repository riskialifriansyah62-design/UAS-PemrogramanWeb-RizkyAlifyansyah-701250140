@extends('layouts.app')
@section('content')
<h4>Edit Karyawan</h4>
<form action="{{ route('karyawan.update', $karyawan) }}" method="POST">
  @method('PUT')
  @include('karyawan._form')
</form>
@endsection