<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apotek Permata -> create</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<body>
    <div class="container mt-4">
        <h1>Tambah Data Pelanggan</h1>
        <form action="{{ route('pelanggan.store') }}" method="post">
        @csrf
        <input class="form-control mt-2" type="text" name="nama" id="" placeholder="Nama Pelanggan" required>
        <input class="form-control mt-2" type="text" name="alamat" id="" placeholder="Alamat" required>
        <input class="form-control mt-2" type="number" name="no_telepon" id="" placeholder="No Telepon" required>
        <input class="form-control btn btn-primary mt-2" type="submit" value="Proses">
</div>
</body>
</html>