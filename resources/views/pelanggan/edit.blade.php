<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apotek Permata -> edit</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<body>
    <div class="container mt-4">
        <h1>Edit Data Pelanggan</h1>
        <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="post">
        @csrf
        @method('PUT')
        <input class="form-control mt-2" type="text" name="nama" id="" value="{{ $pelanggan->nama }}" placeholder="Nama Pelanggan" required>
        <input class="form-control mt-2" type="text" name="alamat" id="" value="{{ $pelanggan->alamat }}" placeholder="Alamat" required>
        <input class="form-control mt-2" type="number" name="no_telepon" id="" value="{{ $pelanggan->no_telepon }}" placeholder="No Telepon" required>
        <input class="form-control btn btn-primary mt-2" type="submit" value="update">
</div>
</body>
</html>