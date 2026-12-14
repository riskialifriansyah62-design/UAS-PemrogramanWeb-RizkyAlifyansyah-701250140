@csrf
<div class="mb-3">
  <label>NIP</label>
  <div class="input-group">
    <span class="input-group-text bg-white"><i class="bi bi-person-badge"></i></span>
    <input name="nip" class="form-control" placeholder="Contoh: 001"
           value="{{ old('nip', $karyawan->nip ?? '') }}">
  </div>
</div>
<div class="mb-3">
  <label>Nama</label>
  <div class="input-group">
    <span class="input-group-text bg-white"><i class="bi bi-person"></i></span>
    <input name="nama" class="form-control" placeholder="Nama lengkap"
           value="{{ old('nama', $karyawan->nama ?? '') }}">
  </div>
</div>
<div class="mb-3">
  <label>Jabatan</label>
  <div class="input-group">
    <span class="input-group-text bg-white"><i class="bi bi-briefcase"></i></span>
    <select name="jabatan" class="form-select">
      @foreach(['Manager','Supervisor','Staff','Administrasi','Cleaning Service'] as $j)
        <option value="{{ $j }}" @selected(old('jabatan', $karyawan->jabatan ?? '') == $j)>{{ $j }}</option>
      @endforeach
    </select>
  </div>
</div>
<div class="mb-4">
  <label>Gaji Pokok (Rp)</label>
  <div class="input-group">
    <span class="input-group-text bg-white">Rp</span>
    <input type="number" name="gaji_pokok" class="form-control" placeholder="Minimal 1000000"
           value="{{ old('gaji_pokok', $karyawan->gaji_pokok ?? '') }}">
  </div>
</div>
<button class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan</button>
<a href="{{ route('karyawan.index') }}" class="btn btn-outline-secondary">Batal</a>