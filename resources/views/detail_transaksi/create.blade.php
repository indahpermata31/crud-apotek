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
        <form action="{{ route('detail_transaksi.store') }}" method="post">
        @csrf
        <select class="form-control mt-2" name="pelanggan_id" required>
        <option value="">Pilih Nama Pelanggan</option>
        @foreach($pelanggans as $p)
        <option value="{{ $p->id }}">{{ $p->nama }}</option>
        @endforeach
        </select>
    
        <select class="form-control mt-2" name="obat_id" required>
        <option value="">Pilih Nama Obat</option>
        @foreach($obats as $o)
            <option value="{{ $o->id }}">{{ $o->nama }} - Rp {{ number_format($o->harga) }}</option>
        @endforeach
        </select>

        <input class="form-control mt-2" type="date" name="tanggal" required>
        <input class="form-control mt-2" type="number" name="qty" placeholder="Jumlah (qty)" required>
        <input class="form-control btn btn-primary mt-2" type="submit" value="Proses">
        </form>
</div>
</body>
</html>