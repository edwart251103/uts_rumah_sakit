<!DOCTYPE html>
<html>
<head>
    <title>SIMRS - Universitas Hang Tuah Pekanbaru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #006400;">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">SIMRS UNIVERSITAS HANG TUAH PEKANBARU</a>
    <div>
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="/home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/rekam_medis">Rekam Medis</a></li>
        <li class="nav-item"><a class="nav-link" href="/jadwal-dokter">Jadwal Dokter</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

<footer class="text-center text-white py-3 mt-4" style="background-color: #006400;">
    © 2025 Universitas Hang Tuah Pekanbaru - SIMRS
</footer>
</body>
</html>
