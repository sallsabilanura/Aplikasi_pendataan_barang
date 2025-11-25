@extends('roles.template')
@section('content')
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}"> <!-- Pastikan Anda memiliki file CSS untuk styling -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> <!-- Tambahkan Font Awesome -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
   <style>
    /* Gaya untuk Judul Halaman */
        h1 {
            color: white;
            background-color: #007bff; /* Biru utama */
            padding: 30px;
            border-radius: 5px;
            text-align: center;
            margin-bottom: 20px;
        }

        /* Gaya untuk Tombol */
        .btn-primary {
            background-color: #008000; /* Biru utama */
            border: none;
        }

       

        /* Gaya untuk Tabel */
        .table {
            background-color: #f8f9fa; /* Putih untuk latar belakang tabel */
        }

        .table thead th {
            background-color: #3C3D37; /* Biru tua untuk sub judul */
            color: white;
        }

        .table tbody tr:nth-child(even) {
            background-color: #f8f9fa; /* Biru muda untuk baris genap */
        }

       

       


    </style>
</head>
<body>
<div class="container">
    <h1 class="text-center mt-5 page-title">Daftar produk</h1>
    <div class="row mb-0">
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
        
    </div>
</div>
        <table class="table table-bordered text-center" style="margin-top:40px;">
            <thead>
                <tr>
                    <th style="text-align:center;">No</th>
                    <th style="text-align:center;">Nama Barang</th>
                    <th style="text-align:center;">Stok</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->barangMasuk ? $product->barangMasuk->NamaBarang : 'N/A' }}</td>
                    
                    <td>{{ $product->Stock }}</td>
                    <td>
                        <a href="{{ route('products.edit', $product->productID) }}" class="btn btn-warning"><i class="fas fa-pencil-alt"></i></a>
                        <form action="{{ route('products.destroy', $product->productID) }}" method="POST" style="display:inline;">
                            {{ csrf_field() }}
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Anda yakin ingin menghapus produk ini?')"> <i class="fas fa-trash-alt"></i> </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <li class="nav-item">
  <a class="nav-link" href="{{ route('logout') }}" 
     onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
      <i class="ni ni-user-run text-danger text-sm opacity-10"></i> <!-- Ikon logout -->
    </div>  
    <span class="nav-link-text ms-1">Logout</span>
  </a>
</li>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.7/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>
@endsection