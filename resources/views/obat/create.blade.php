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
        <h1>Tambah Data Obat</h1>
        <form action="{{ route('obat.store') }}" method="post">
        @csrf
        <input class="form-control mt-2" type="text" name="nama" id="" placeholder="Nama Obat" required>
        
        <select class="form-control mt-2" name="kategori_id" required>
            <option value="">Pilih Kategori Obat</option>
            @foreach($kategoris as $k)
                <option value="{{ $k->id }}">{{ $k->nama }}</option>
            @endforeach
        </select>

        <input class="form-control mt-2" type="number" name="harga" id="" placeholder="Harga" required>
        <input class="form-control mt-2" type="number" name="stok" id="" placeholder="Stok" required>
        <input class="form-control btn btn-primary mt-2" type="submit" value="Proses">
</div>
</body>
</html>