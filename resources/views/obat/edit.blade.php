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
        <h1>Edit Data Obat</h1>
        <form action="{{ route('obat.update', $obat->id) }}" method="post">
        @csrf
        @method('PUT')
        <input class="form-control mt-2" type="text" name="nama" id="" value="{{ $obat->nama }}" placeholder="Nama Obat" required>
        
        <select class="form-control mt-2" name="kategori_id" required>
        <option value="">Pilih Kategori Obat</option>
        @foreach($kategoris as $k)
            <option value="{{ $k->id }}" {{ $k->id == $obat->kategori_id ? 'selected' : '' }}>
                {{ $k->nama }}
            </option>
        @endforeach
        </select>

        <input class="form-control mt-2" type="number" name="harga" id="" value="{{ $obat->harga }}" placeholder="Harga" required>
        <input class="form-control mt-2" type="number" name="stok" id=""  value="{{ $obat->stok }}" placeholder="Stok" required>
        <input class="form-control btn btn-primary mt-2" type="submit" value="update">
</div>
</body>
</html>