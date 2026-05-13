<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi -> Apotek Permata</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .content-wrapper {
            flex: 1;
        }
        footer {
            background-color: #212529;
            color: white;
        }
    </style>
</head>
<body>

    <div class="content-wrapper">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold" href="#">Apotek Permata</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('obat.index') }}">Data Obat</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('pelanggan.index') }}">Data Pelanggan</a>
                        </li>
                        {{-- <li class="nav-item">
                            <a class="nav-link" href="{{ route('transaksi.index') }}">Transaksi</a>
                        </li> --}}
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('detail_transaksi.index') }}">Detail Transaksi</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container mt-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-bold">Detail Transaksi</h5>
                    <a class="btn btn-primary btn-sm" href="{{ route('detail_transaksi.create') }}">
                        <i class="bi bi-plus-lg"></i> + Tambah Detail Transaksi
                    </a>
                </div>
                <div class="card-body">
                    <table class="table table-hover table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Pelanggan</th>
                                <th>Nama Obat</th>
                                <th>Tanggal</th> 
                                <th>Jumlah (Qty)</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($detail_transaksis as $detail)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $detail->pelanggan->nama ?? 'N/A' }}</td>
                                <td>{{ $detail->obat->nama ?? 'N/A' }}</td>
                                <td>{{ $detail->tanggal }}</td>
                                <td>{{ $detail->qty }}</td>
                                <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                <td>    
                                    <a href="{{ route('detail_transaksi.edit', $detail->id) }}" class="btn btn-sm btn-warning">Edit</a>

                                    <form action="{{ route('detail_transaksi.destroy', $detail->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <footer class="pt-2 pb-4 mt-2">           
            <div class="text-center mt-3 pt-3 border-secondary">
                <p class="small mb-0">&copy; 2026 Apotek Permata</p>
            </div>
    </footer>
</body>
</html>