@extends('patrial.template')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Supplier Baru</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}"> <!-- Pastikan Anda memiliki file CSS untuk styling -->
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .page-title {
            color: white;
            background-color: rgba(0, 123, 255, 0.8);
            padding: 15px;
            border-radius: 10px;
            font-size: 2.5rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        .blur-background {
            background-color: #f7f9fc;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.1);
            margin-top: 30px;
        }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0px 0px 8px rgba(0, 123, 255, 0.5);
        }
        .btn-primary, .btn-secondary {
            font-weight: bold;
            border-radius: 5px;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2);
        }
        .btn-secondary:hover {
            background-color: #6c757d;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
<div class="blur-background">
    <div class="container">
        <h1 class="text-center mt-4 page-title">Tambah Supplier Baru</h1>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('suppliers.store') }}" method="POST">
            {{ csrf_field() }}
            <div class="form-row mt-4">
                <div class="form-group col-md-4">
                    <label for="NamaSupplier">Nama Supplier:</label>
                    <input type="text" class="form-control" id="NamaSupplier" name="NamaSupplier" value="{{ old('NamaSupplier') }}" required>
                </div>
                <div class="form-group col-md-4">
                    <label for="Email">Email:</label>
                    <input type="email" class="form-control" id="Email" name="Email" value="{{ old('Email') }}" required>
                </div>
                <div class="form-group col-md-4">
                    <label for="NoTelp">No Telp:</label>
                    <input type="number" class="form-control" id="NoTelp" name="NoTelp" value="{{ old('NoTelp') }}" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="Alamat">Alamat:</label>
                    <textarea class="form-control" id="Alamat" rows="5" name="Alamat" required>{{ old('Alamat') }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Tambah Supplier</button>
            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary ml-3">Kembali</a>
        </form>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
@endsection
