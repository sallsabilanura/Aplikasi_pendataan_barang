@extends('patrial.template')
@section('content')
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang Masuk</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        /* Gaya untuk Judul Halaman */
        .page-title {
            color: white;
            background-color: #007bff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            font-size: 2.5rem;
            font-weight: bold;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        /* Gaya untuk Container */
        .container-custom {
            background-color: #f7f9fc;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.1);
            margin-top: 30px;
        }

        /* Gaya tombol */
        .btn {
            border-radius: 8px;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        .btn-primary {
            background-color: #007bff;
            border: none;
            font-weight: bold;
        }

        .btn-success {
            background-color: #28a745;
            border: none;
            font-weight: bold;
        }

        .btn-warning {
            background-color: #ffc107;
            border: none;
            font-weight: bold;
        }

        .btn-danger {
            background-color: #dc3545;
            border: none;
            font-weight: bold;
        }

        .btn:hover {
            background-color: #0056b3;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* Gaya untuk Tabel */
        table {
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
            background-color: #fff;
        }

        thead {
            background-color: #343a40;
            color: white;
        }

        tbody tr {
            transition: background-color 0.3s ease;
        }

        tbody tr:hover {
            background-color: #f1f1f1;
        }

        /* Gaya responsif */
        @media (max-width: 768px) {
            .page-title {
                font-size: 1.8rem;
                padding: 15px;
            }
        }

        /* Gaya notifikasi */
        .alert {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 9999;
            transition: opacity 0.5s ease;
        }
    </style>
</head>

<body>
<div class="container container-custom">
    <h1 class="text-center page-title">Daftar Barang Masuk</h1>
    
    <!-- Notifikasi -->
    @if(session('success'))
        <div class="alert alert-success" id="notification">
            {{ session('success') }}
        </div>
    @endif

    
    <div class="row mb-4">
        <div class="col-md-8">
            <form method="GET" action="{{ route('barang_masuks.index') }}" class="form-inline">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari..." value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-primary">Cari</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('barang_masuks.create') }}" class="btn btn-success"><i class="fas fa-plus"></i> Tambah Barang</a>
        </div>
    </div>
<div class="table-responsive">
    <table class="table table-hover table-bordered text-center mt-4">
    <thead class="thead-dark">
        <tr>
            <th>No</th>
            <th>Supplier</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Harga</th>
            <th>Jumlah Barang</th>
            <th>Tanggal Masuk</th>
            <th>Tanggal Kadaluwarsa</th>
            <th>Aksi</th>
        </tr>
    </thead>
   <tbody>
    @foreach ($barangMasuks as $barangMasuk)
        <tr class="{{ $barangMasuk->jumlahBarang == 0 ? 'table-danger' : '' }}">
            <td>{{ $loop->iteration }}</td>
            <td>{{ $barangMasuk->supplier->NamaSupplier }}</td>
            <td>{{ $barangMasuk->KodeBarang }}</td>
            <td>{{ $barangMasuk->NamaBarang }}</td>
            <!-- Format harga menjadi Rupiah dengan tambahan tulisan Rupiah -->
            <td>{{ 'Rp ' . number_format($barangMasuk->Harga, 0, ',', '.') }}</td>
            <td>{{ $barangMasuk->jumlahBarang }}</td>
            <td>{{ $barangMasuk->TanggalMasuk}}</td>
            <td>{{ $barangMasuk->TanggalKadaluwarsa}}
            
            <td>
                <form action="{{ route('barang_masuks.destroy', $barangMasuk->BarangMasukID) }}" method="POST" style="display:inline;">
                    {{ csrf_field() }}
                    <input type="hidden" name="_method" value="delete" />
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus barang masuk ini?')">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
</tbody>
    
    </table>
    </div>

    <!-- Pagination -->
    {{ $barangMasuks->links() }}
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.7/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
    $(document).ready(function() {
        // Check if notification exists and hide it after 5 seconds
        var notification = $('#notification');
        if (notification.length) {
            setTimeout(function() {
                notification.fadeOut('slow');
            }, 5000); // 5000 milliseconds = 5 seconds
        }
    });
</script>
</body>
</html>
@endsection
