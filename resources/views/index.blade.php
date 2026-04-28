<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Sistem cek berkas notaris</title>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/">
      🏛️ Notaris & PPAT Hj. Hani Mulyani, S.H., S.P1
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link text-white" href="/">🏠 Beranda</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="/cek">🔍 Cek Status</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="/syarat">📄 Syarat Dokumen</a></li>
        <a href="/login" class="btn btn-outline-warning  fw-bold ms-2">Admin</a>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-body text-center">
            <h1 class="mb-3">Selamat Datang di Sistem Cek Berkas Notaris</h1>
            <p class="text-muted mb-4">
                Gunakan menu di atas untuk memeriksa status berkas Anda atau melihat syarat dokumen.
            </p>
            <a href="/cek" class="btn btn-primary me-2">Cek Status Berkas</a>
            <a href="/syarat" class="btn btn-secondary">Lihat Syarat Dokumen</a>
        </div>
    </div>
</div>

<!-- FITUR -->
<div class="container mt-5">
    <div class="row text-center g-4">

        <div class="col-md-4">
            <div class="card shadow p-3 h-100">
                <h5>📄 Syarat Dokumen</h5>
                <h6 class="text-muted">Informasi persyaratan pengurusan akta</h6>

                <ul class="list-unstyled text-start mt-3 mx-auto" style="max-width: 220px;">
                    <li>✔ AJB (Akta Jual Beli)</li>
                    <li>✔ Hibah</li>
                    <li>✔ Pendirian PT</li>
                    <li>✔ Pendirian CV</li>
                </ul>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow p-3 h-100">
                <h5>🔍 Cek Status</h5>
            <h6 class="text-muted mb-3">Cek progres berkas Anda</h6>
        <ul class="text-start small text-muted">
        <li>✔ Masukkan nomor berkas</li>
        <li>✔ Lihat status proses</li>
        <li>✔ Update secara real-time</li>
        </ul>
        <a href="/cek" class="btn btn-primary btn-sm mt-2">Mulai Cek</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow p-3 h-100">
                <h5>🏢 Manajemen Berkas</h5>
        <h6 class="text-muted mb-3">Pengelolaan dokumen internal</h6>
        <ul class="list-unstyled text-start mt-1 mx-auto" style="max-width: 220px;">
                    <li>✔ Kelola data berkas</li>
                    <li>✔ Lihat riwayat proses</li>
                    <li>✔ Validasi dokumen</li>
                    <li>✔ Monitoring proses</li>
                </ul>
            </div>
        </div>
    </div>
</div>

</body>
</html>