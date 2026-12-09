<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'CBIR Gambar') - Praktikum Database Multimedia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root{--ink:#16324f;--blue:#0878c9;--soft:#eff6fb;--line:#dce7ef}
    body{background:#f5f8fb;color:#203246;font-family:Inter,'Segoe UI',Arial,sans-serif}
    .navbar{background:linear-gradient(100deg,#0878c9,#19a8db)}.navbar-brand{font-weight:700;letter-spacing:.02em}
    .hero{background:#fff;border:1px solid var(--line);border-radius:18px;padding:1.6rem 1.8rem;box-shadow:0 8px 24px #16324f0a}
    .card{border:1px solid var(--line);border-radius:14px;overflow:hidden;box-shadow:0 6px 18px #16324f0b}
    .card-img-top{height:210px;object-fit:cover;background:#eaf1f6}.btn-primary{background:#0878c9;border-color:#0878c9}
    .small-label{font-size:.78rem;color:#6d7d8e;text-transform:uppercase;letter-spacing:.06em}
    .feature-badge{background:#e4f5e9;color:#16743a;border-radius:999px;padding:.25rem .6rem;font-size:.78rem;font-weight:700}
    .table thead{background:#e6f2fb;color:var(--ink)}.query-image{max-height:240px;max-width:100%;object-fit:contain;border-radius:12px;background:#edf3f8}
    footer{color:#8392a0} .error-text{color:#b42318;font-size:.88rem}
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark"><div class="container">
  <a class="navbar-brand" href="{{ route('images.index') }}">CBIR Gambar</a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="navMain"><div class="navbar-nav ms-auto">
    <a class="nav-link" href="{{ route('images.index') }}">Daftar Gambar</a>
    <a class="nav-link" href="{{ route('images.create') }}">Tambah Gambar</a>
    <a class="nav-link" href="{{ route('images.search.form') }}">Cari Gambar</a>
  </div></div>
</div></nav>
<main class="container py-4 py-lg-5">
  @if(session('success'))<div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>@endif
  @if($errors->any())<div class="alert alert-danger border-0 shadow-sm"><strong>Periksa kembali:</strong><ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
  @yield('content')
</main>
<footer class="container pb-4 small">Praktikum Database Multimedia - Pencarian gambar berbasis fitur warna HSV</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
