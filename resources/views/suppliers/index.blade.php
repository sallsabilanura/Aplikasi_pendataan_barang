@extends('patrial.template')

@section('content')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Gaya untuk judul */
        .page-title {
            color: white; 
            background-color: #007bff; 
            padding: 20px; 
            border-radius: 10px; 
            font-size: 2.5rem; 
            font-weight: bold;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1); 
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3); 
        }

        /* bground */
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

        .btn:hover {
            background-color: #0056b3;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* Gaya tabel */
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
    </style>
</head>

<body>

<div class="container container-custom">
    <h1 class="text-center page-title">Daftar Supplier</h1>

    <!-- Menampilkan pesan flash jika ada -->
    @if(session('success'))
        <div id="flash-message" class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row mb-4">
        <div class="col-md-8">
            <form method="GET" action="{{ route('suppliers.index') }}" class="form-inline">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari..." value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-primary">Cari</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('suppliers.create') }}" class="btn btn-success"><i class="fas fa-plus"></i> Tambah Supplier</a>
        </div>
    </div>

    <table class="table table-hover table-bordered text-center mt-4">
        <thead class="thead-dark">
            <tr>
                <th>No</th>
                <th>Nama Supplier</th>
                <th>Email</th>
                <th>No Telepon</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($suppliers as $supplier)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $supplier->NamaSupplier }}</td>
                    <td>{{ $supplier->Email }}</td>
                    <td>{{ $supplier->NoTelp }}</td>
                    <td>{{ $supplier->Alamat }}</td>
                    <td>
                        <a href="{{ route('suppliers.edit', $supplier->supplierID) }}" class="btn btn-warning"><i class="fas fa-pencil-alt"></i></a>
                        
                        <form action="{{ route('suppliers.destroy', $supplier->supplierID) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus supplier ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada supplier</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- Menghilangkan pesan flash setelah 5 detik -->
<script>
    setTimeout(function() {
        let flashMessage = document.getElementById('flash-message');
        if (flashMessage) {
            flashMessage.style.display = 'none';
        }
    }, 5000); // 5000ms = 5 detik
</script>

</body>
</html>

@endsection
