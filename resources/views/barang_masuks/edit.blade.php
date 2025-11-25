@extends('patrial.template')
@section('content')
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang Masuk</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}"> <!-- Pastikan Anda memiliki file CSS untuk styling -->
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container">
        <h1>Edit Barang Masuk</h1>
        <form action="{{ route('barang_masuks.update', $barangMasuk->BarangMasukID) }}" method="POST">
            {{ csrf_field() }}
            <input type="hidden" name="_method" value="put" />

            

            <div class="form-group">
                <label for="SupplierID">Supplier:</label>
                <select name="SupplierID" class="form-control" required>
                    @foreach ($suppliers as $supplier)
                    <option value="{{ $supplier->supplierID }}" {{ $supplier->SupplierID == $barangMasuk->SupplierID ? 'selected' : '' }}>
                        {{ $supplier->NamaSupplier }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="NamaBarang">Nama Barang:</label>
                <input type="text" class="form-control" id="NamaBarang" name="NamaBarang" value="{{ $barangMasuk->NamaBarang }}" required>
            </div>

            <div class="form-group">
                <label for="Harga">Harga:</label>
                <input type="number" step="0.01" class="form-control" id="Harga" name="Harga" value="{{ $barangMasuk->Harga }}" required>
            </div>

            <div class="form-group">
                <label for="jumlahBarang">Jumlah Barang:</label>
                <input type="number" class="form-control" id="jumlahBarang" name="jumlahBarang" value="{{ $barangMasuk->jumlahBarang }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('barang_masuks.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.7/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>
@endsection