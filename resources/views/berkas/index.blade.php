<!DOCTYPE html>
<html>
<head>
    <title>Admin Berkas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h4>Data Berkas</h4>
        <a href="/logout" class="btn btn-danger btn-sm">Logout</a>
    </div>

    <!-- FORM TAMBAH -->
    <div class="card mb-3">
        <div class="card-body">

            <form method="POST" action="/berkas">
                @csrf

                <input type="text" name="nomor_berkas" class="form-control mb-2" placeholder="Nomor Berkas">
                <input type="text" name="nama_berkas" class="form-control mb-2" placeholder="Nama Berkas">
                <input type="text" name="jenis_akta" class="form-control mb-2" placeholder="Jenis Akta">
                <input type="text" name="nama_pemilik" class="form-control mb-2" placeholder="Nama Pemilik">
                <input type="text" name="status" class="form-control mb-2" placeholder="Status">

                <button class="btn btn-primary w-100">Tambah</button>
            </form>

        </div>
    </div>

    <!-- TABEL DATA -->
    <div class="card">
        <div class="card-body">

            <table class="table table-bordered">
                <tr>
                    <th>Nomor</th>
                    <th>Nama</th>
                    <th>Jenis</th>
                    <th>Pemilik</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>

                @foreach($berkas as $b)
                <tr>
                    <td>{{ $b->nomor_berkas }}</td>
                    <td>{{ $b->nama_berkas }}</td>
                    <td>{{ $b->jenis_akta }}</td>
                    <td>{{ $b->nama_pemilik }}</td>
                    <td>{{ $b->status }}</td>
                    <td>
                        <form method="POST" action="/berkas/{{ $b->id }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach

            </table>

        </div>
    </div>

</div>

</body>
</html>