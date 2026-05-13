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
        <h1>Edit Data Detail Transaksi</h1>
        <form action="{{ route('detail_transaksi.update', $detail_transaksi->id) }}" method="post">
            @csrf
            @method('PUT')
            <select class="form-control mt-2" name="pelanggan_id" required>
                <option value="">Pilih Pelanggan</option>
                @foreach($pelanggans as $p)
                    <option value="{{ $p->id }}" {{ $p->id == $detail_transaksi->pelanggan_id ? 'selected' : '' }}>
                        {{ $p->id }} ({{ $p->nama }})
                    </option>
                @endforeach
            </select>
            
            <select class="form-control mt-2" name="obat_id" required>
                <option value="">Pilih Nama Obat</option>
                @foreach($obats as $o)
                    <option value="{{ $o->id }}" {{ $o->id == $detail_transaksi->obat_id ? 'selected' : '' }}>
                        {{ $o->nama }} - Rp {{ number_format($o->harga) }}
                    </option>
                @endforeach
            </select>

            <input class="form-control mt-2" type="date" name="tanggal" value="{{ $detail_transaksi->tanggal }}" required>
            <input class="form-control mt-2" type="number" name="qty" placeholder="Jumlah (qty)" value="{{ $detail_transaksi->qty }}" required>
            <input class="form-control btn btn-primary mt-2" type="submit" value="update">
        </form>
    </div>
</body>
</html>