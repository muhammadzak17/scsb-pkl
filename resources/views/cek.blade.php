<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cek Status Berkas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">

    <!-- BRAND -->
    <a class="navbar-brand fw-bold" href="/">
      🏛️ Notaris & PPAT Hj. Hani Mulyani, S.H.,S.P1
    </a>

    <!-- TOGGLE (HP) -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- MENU -->
    <div class="collapse navbar-collapse" id="navbarNav">

      <ul class="navbar-nav ms-auto align-items-center">

        <li class="nav-item">
          <a class="nav-link text-white me-2" href="/">🏠 Beranda</a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-white me-2" href="/cek">🔍 Cek Status</a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-white me-2" href="/syarat">📄 Syarat Dokumen</a>
        </li>
        <a href="/login" class="btn btn-outline-warning  fw-bold ms-2">Admin</a>
      </ul>

    </div>
  </div>
</nav>
<!-- HEADER -->
<div class="text-center p-4 bg-info bg-opacity-10">
    <h4 class="text-primary fw-bold">Cek Status Berkas</h4>
    <p class="text-muted">Masukkan nomor berkas untuk melihat status</p>
</div>

<!-- FORM -->
<div class="container mt-4">

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm">
                <div class="card-body">

                    <form method="GET" action="/cek">
                        <label class="form-label fw-bold">Nomor Berkas</label>
                        <input type="text" name="nomor_berkas" class="form-control mb-3" placeholder="Contoh: 001">

                        <button class="btn btn-primary w-100">
                            Cek Status
                        </button>
                    </form>

                </div>
            </div>

            <!-- HASIL -->
            @if(isset($berkas))
                <div class="card mt-4 shadow-sm">
                    <div class="card-body">

                        @if($berkas)

                            <p>Nomor Berkas: {{ $berkas->nomor_berkas }}</p>
                            <p>Nama Berkas: {{ $berkas->nama_berkas }}</p>
                            <p>Jenis Akta: {{ $berkas->jenis_akta }}</p>
                            <p>Nama Pemilik: {{ $berkas->nama_pemilik }}</p>

                            <p>Status:
                                @if($berkas->status == 'Selesai')
                                    <span class="badge bg-success">
                                        {{ $berkas->status }}
                                    </span>

                                @elseif($berkas->status == 'Diproses')
                                    <span class="badge bg-warning text-dark">
                                        {{ $berkas->status }}
                                    </span>

                                @elseif($berkas->status == 'Ditolak')
                                    <span class="badge bg-danger">
                                        {{ $berkas->status }}
                                    </span>

                                @else
                                    <span class="badge bg-secondary">
                                        {{ $berkas->status }}
                                    </span>
                                @endif
                            </p>

                        @else
                            <div class="alert alert-danger">
                                Data tidak ditemukan
                            </div>
                        @endif

                    </div>
                </div>
            @endif

        </div>
    </div>

</div>

</body>
</html>