# Sistem Penggajian Karyawan

Aplikasi web untuk mengelola data karyawan dan menghitung gaji bulanan.
Dibuat untuk Ujian Akhir Semester **Pemrograman Web 2** (UIN Sulthan Thaha Saifuddin Jambi).

**Pembuat:** Rizky Alifyansyah (NIM 701250140)

## Fitur
- CRUD data karyawan (tambah, ubah, hapus, daftar)
- Lima jabatan: Manager, Supervisor, Staff, Administrasi, Cleaning Service
- Perhitungan gaji otomatis: gaji pokok, tunjangan jabatan, lembur, potongan absen, dan pajak
- Slip gaji per karyawan per periode
- Dashboard ringkasan (total karyawan dan total gaji)

## Logika yang dipakai
- **switch-case**: tunjangan berdasarkan jabatan
- **if / elseif / else**: tarif pajak dan validasi (hari hadir maksimal 26, gaji ganda per periode)
- **for**: daftar 12 periode bulan
- **foreach**: total gaji di dashboard dan tabel

## Teknologi
Laravel, PHP 8.2+, SQLite, Bootstrap 5, Bootstrap Icons

## Cara menjalankan
```bash
git clone https://github.com/riskialifriansyah62-design/UAS-PemrogramanWeb-RizkyAlifyansyah-701250140.git
cd UAS-PemrogramanWeb-RizkyAlifyansyah-701250140
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```
Buka `http://127.0.0.1:8000`.