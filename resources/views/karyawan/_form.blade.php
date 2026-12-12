@csrf
<div class="mb-3">
  <label>NIP</label>
  <input name="nip" class="form-control" value="{{ old('nip', $karyawan->nip ?? '') }}">
</div>
<div class="mb-3">
  <label>Nama</label>
  <input name="nama" class="form-control" value="{{ old('nama', $karyawan->nama ?? '') }}">
</div>
<div class="mb-3">
  <label>Jabatan</label>
  <select name="jabatan" class="form-select">
    @foreach(['Manager','Supervisor','Staff'] as $j)
      <option value="{{ $j }}" @selected(old('jabatan', $karyawan->jabatan ?? '') == $j)>{{ $j }}</option>
    @endforeach
  </select>
</div>
<div class="mb-3">
  <label>Gaji Pokok (Rp)</label>
  <input type="number" name="gaji_pokok" class="form-control" value="{{ old('gaji_pokok', $karyawan->gaji_pokok ?? '') }}">
</div>
<button class="btn btn-primary">Simpan</button>
<a href="{{ route('karyawan.index') }}" class="btn btn-secondary">Batal</a>