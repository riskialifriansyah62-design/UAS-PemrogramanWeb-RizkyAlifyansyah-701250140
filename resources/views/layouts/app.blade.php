<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Penggajian Karyawan</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    :root {
      --brand-1: #6366f1;
      --brand-2: #3b82f6;
      --bg: #f4f6fb;
      --ink: #1e293b;
    }
    body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--ink); }

    /* Navbar */
    .navbar-modern { background: #fff; box-shadow: 0 2px 12px rgba(30,41,59,.08); }
    .navbar-modern .navbar-brand { font-weight: 700; color: var(--brand-1); }
    .navbar-modern .nav-link { color: #64748b; font-weight: 500; border-radius: 8px; padding: .5rem .9rem; transition: .2s; }
    .navbar-modern .nav-link:hover { background: #eef2ff; color: var(--brand-1); }

    /* Kartu */
    .card { border: 0; border-radius: 16px; box-shadow: 0 4px 16px rgba(30,41,59,.06); }
    .stat-icon { width: 52px; height: 52px; border-radius: 14px; display: grid; place-items: center;
                 font-size: 1.5rem; color: #fff; background: linear-gradient(135deg, var(--brand-1), var(--brand-2)); }

    /* Tombol */
    .btn { border-radius: 10px; font-weight: 500; padding: .5rem 1.1rem; transition: .2s; }
    .btn-primary { border: 0; background: linear-gradient(135deg, var(--brand-1), var(--brand-2)); }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(99,102,241,.35); }
    .btn-sm { padding: .3rem .7rem; }

    /* Form dan tabel */
    .form-control, .form-select { border-radius: 10px; padding: .6rem .9rem; border-color: #e2e8f0; }
    .form-control:focus, .form-select:focus { border-color: var(--brand-1); box-shadow: 0 0 0 .2rem rgba(99,102,241,.15); }
    label { font-weight: 500; margin-bottom: .3rem; }
    .table-modern { border-radius: 16px; overflow: hidden; background: #fff; box-shadow: 0 4px 16px rgba(30,41,59,.06); }
    .table-modern thead th { background: #eef2ff; color: var(--brand-1); border: 0; font-weight: 600; }
    .table-modern td, .table-modern th { padding: .85rem 1rem; vertical-align: middle; }

    .alert { border: 0; border-radius: 12px; }
    footer { color: #94a3b8; font-size: .85rem; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand navbar-modern mb-4">
  <div class="container">
    <a class="navbar-brand" href="{{ route('dashboard') }}">
      <i class="bi bi-wallet2"></i> Penggajian
    </a>
    <div class="navbar-nav">
      <a class="nav-link" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a class="nav-link" href="{{ route('karyawan.index') }}"><i class="bi bi-people"></i> Karyawan</a>
      <a class="nav-link" href="{{ route('penggajian.index') }}"><i class="bi bi-cash-stack"></i> Gaji</a>
    </div>
  </div>
</nav>

<div class="container">
  @if(session('success'))
    <div class="alert alert-success"><i class="bi bi-check-circle"></i> {{ session('success') }}</div>
  @endif
  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @yield('content')
</div>

<footer class="text-center py-4 mt-4">
  Sistem Penggajian Karyawan &middot; UAS Pemrograman Web 2
</footer>
</body>
</html>