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
        <h1>Tambah Transaksi</h1>
        <form action="{{ route('transaksi.store') }}" method="post">
        @csrf  
        <select class="form-control mt-2" name="pelanggan_id" required>
            <option value="">Pilih nama Pelanggan</option>
            @foreach($pelanggans as $p)
                <option value="{{ $p->id }}">{{ $p->nama }}</option>
            @endforeach
        </select>

        <input class="form-control mt-2" type="number" name="total_harga" id="" placeholder="Total harga" required>
        <input class="form-control mt-2" type="date" name="tanggal" id="" placeholder="Tanggal" required>
        <input class="form-control btn btn-primary mt-2" type="submit" value="Proses">
</div>
</body>
</html>