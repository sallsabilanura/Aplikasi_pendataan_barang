@extends('patrial.template')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Cabang</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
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
        .container-custom {
            background-color: #f7f9fc;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.1);
            margin-top: 30px;
        }
        
        .btn {
            border-radius: 8px;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }
        .btn:hover {
            background-color: #0056b3;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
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
    <h1 class="text-center page-title">Daftar Cabang</h1>

    <!-- Pesan Success -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" id="successMessage">
            {{ session('success') }}
        </div>
    @endif

    <div class="row mb-4">
        <div class="col-md-8">
            <form method="GET" action="{{ route('cabangs.index') }}" class="form-inline">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari..." value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-primary">Cari</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('cabangs.create') }}" class="btn btn-success"><i class="fas fa-plus"></i> Tambah Cabang</a>
        </div>
    </div>

    <table class="table table-hover table-bordered text-center mt-4">
        <thead class="thead-dark">
            <tr>
                <th>No</th>
                <th>Nama Cabang</th>
                <th>Alamat Cabang</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($cabangs as $cabang)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $cabang->NamaCabang }}</td>
                <td>{{ $cabang->AlamatCabang }}</td>
                <td>
                    <a href="{{ route('cabangs.edit', $cabang->CabangID) }}" class="btn btn-warning">
                        <i class="fas fa-pencil-alt"></i>
                    </a>
                    <form action="{{ route('cabangs.destroy', $cabang->CabangID) }}" method="POST" style="display:inline;">
                        {{ csrf_field() }}
                        <input type="hidden" name="_method" value="delete" />
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus cabang ini?')">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- Tambahkan script untuk menghilangkan pesan success setelah 5 detik -->
<script>
    setTimeout(function() {
        document.getElementById('successMessage').style.display = 'none';
    }, 5000); // Hilangkan setelah 5000ms atau 5 detik
</script>
</body>
</html>
@endsection
