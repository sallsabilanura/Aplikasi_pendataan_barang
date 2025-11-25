@extends('patrial.template')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
       
        .page-title {
            color: white;   /* Text judul */
            background-color: #007bff; /* Produk judul */
            padding: 20px; 
            border-radius: 10px; 
            font-size: 2.5rem; 
            font-weight: bold;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1); 
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3); 
        }

        .container-custom {
            background-color: #f7f9fc; /* bground */
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.1); 
            margin-top: 30px;
        }

        

        .btn {
            border-radius: 8px;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        .btn-primary {
            background-color: #008000; /* Box kecil cari */
            border: none;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .btn-success {
            background-color: #28a745; 
            border: none;
        }

        .btn-success:hover {
            background-color: #218838;
        }

        .btn-info {
            background-color: #17a2b8; 
            border: none;
        }

        .btn-info:hover {
            background-color: #138496;
        }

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

        @media (max-width: 768px) {
            .page-title {
                font-size: 1.8rem;
                padding: 15px;
            }
        }
    </style>
</head>
<body>

<div class="container container-custom">
    <h1 class="text-center page-title">Daftar Produk</h1>

    {{-- Menampilkan pesan sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Menampilkan pesan error --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row mb-4">
        <div class="col-md-8">
            <form method="GET" action="{{ route('products.index') }}" class="form-inline">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari..." value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-primary">Cari</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('products.create') }}" class="btn btn-success"><i class="fas fa-plus"></i> Tambah Produk</a>
            <a href="{{ route('products.export') }}" class="btn btn-info"><i class="fas fa-file-excel"></i> Export Excel</a>
        </div>
    </div>

    <table class="table table-hover table-bordered text-center mt-4">
        <thead class="thead-dark">
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Stok</th>
                <th>kadaluarsa</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
    @foreach ($products as $product)
        <tr class="{{ $product->Stock == 0 ? 'table-danger' : '' }}">
            <td>{{ $loop->iteration }}</td>
            <td>
                {{ $product->barangMasuk ? $product->barangMasuk->NamaBarang : 'Produk dihapus' }}
                @if (isset($product->expiring_soon) && $product->expiring_soon)
                    <span class="text-warning font-weight-bold"> (Mendekati Kadaluwarsa)</span>
                @endif
            </td>
            <td>{{ $product->Stock }}</td>
            <td>
                @if ($product->barangMasuk)
                    {{ $product->barangMasuk->TanggalKadaluwarsa }}
                @else
                    'Produk dihapus'
                @endif
            </td>
            <td>
                <form action="{{ route('products.destroy', $product->productID) }}" method="POST" style="display:inline;">
                    {{ csrf_field() }}
                    <input type="hidden" name="_method" value="delete" />
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Anda yakin ingin menghapus produk ini?')">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
</tbody>

    </table>

    @if($products->isEmpty())
        <div class="-info text-center">
            Tidak ada produk yang tersedia.
        </div>
    @endif
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
@endsection
