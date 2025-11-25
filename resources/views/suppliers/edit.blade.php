@extends('patrial.template')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Supplier</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"> <!-- Tambahkan Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> <!-- Tambahkan Font Awesome -->
    <style>
        /* Gaya untuk judul */
        .page-title {
            color: white; /* Set warna teks judul menjadi putih */
            background-color: rgba(0, 123, 255, 0.7); /* Background semi-transparan untuk kontras */
            padding: 15px; /* Tambahkan padding untuk jarak */
            border-radius: 5px; /* Tambahkan border-radius untuk sudut melengkung */
            font-size: 2.5rem; /* Set ukuran teks judul menjadi lebih besar */
            font-weight: bold; /* Set teks menjadi tebal */
            text-align: center; /* Align text to center */
        }

        /* Gaya untuk card layout */
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }

        .card-header {
            background-color: rgba(0, 123, 255, 0.7);
            color: #fff;
            font-weight: bold;
            border-bottom: 0;
            border-radius: 10px 10px 0 0;
        }

        /* Gaya untuk form dan tombol */
        .btn-primary, .btn-secondary {
            font-weight: bold;
            border-radius: 5px;
            transition: background-color 0.3s, box-shadow 0.3s;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .btn-secondary:hover {
            background-color: #6c757d;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .form-control {
            border-radius: 5px;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .form-control:focus {
            border-color: rgba(0, 123, 255, 0.7);
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.5);
        }

        .btn-group {
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="container">
    <h1 class="page-title"></h1>
    <div class="card">
        <div class="card-header">
             Edit Supplier
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li class="font-weight-bold">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('suppliers.update', $supplier->supplierID) }}" method="POST">
                {{ csrf_field() }}
                <input type="hidden" name="_method" value="put" />
                <input type="hidden" name="supplierID" value="{{ $supplier->supplierID }}"/>

                <div class="form-group">
                    <label for="NamaSupplier" class="font-weight-bold">Nama Supplier:</label>
                    <input type="text" class="form-control" id="NamaSupplier" name="NamaSupplier" value="{{ $supplier->NamaSupplier }}" required>
                </div>
                <div class="form-group">
                    <label for="Email" class="font-weight-bold">Email:</label>
                    <input type="email" class="form-control" id="Email" name="Email" value="{{ $supplier->Email }}" required>
                </div>
                <div class="form-group">
                    <label for="NoTelp" class="font-weight-bold">No Telp:</label>
                    <input type="text" class="form-control" id="NoTelp" name="NoTelp" value="{{ $supplier->NoTelp }}" required>
                </div>
                <div class="form-group">
                    <label for="Alamat" class="font-weight-bold">Alamat:</label>
                    <textarea class="form-control" id="Alamat" rows="3" name="Alamat" required>{{ $supplier->Alamat }}</textarea>
                </div>
                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
@endsection
