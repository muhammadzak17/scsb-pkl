<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-4">

            <div class="card shadow-sm">

                <div class="card-body">

                    <h4 class="text-center mb-3">Login Admin</h4>

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form method="POST" action="/login">
                        @csrf

                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control mb-3" placeholder="Masukkan username">

                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control mb-3" placeholder="Masukkan password">

                        <button class="btn btn-primary w-100 mb-2">
                            Login
                        </button>

                        <!-- TOMBOL KEMBALI -->
                        <a href="/" class="btn btn-secondary w-100">
                            Kembali ke Beranda
                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>