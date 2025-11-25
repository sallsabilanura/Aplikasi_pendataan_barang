@extends('patrial.template')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}"> <!-- Pastikan Anda memiliki file CSS untuk styling -->
</head>
<body>
<div class="container">
    <h1>Edit Produk</h1>
    <form action="{{ route('products.update', $product->productID) }}" method="POST">
    {{ csrf_field () }}
    <input type="hidden" name="_method" value="put" />
        <div class="form-group">
            <label for="BarangMasukID">Nama Barang:</label>
            <select id="BarangMasukID" name="BarangMasukID" class="form-control" required>
                @foreach ($barangMasuks as $barangMasuk)
                <option value="{{ $barangMasuk->BarangMasukID }}" {{ $barangMasuk->BarangMasukID == $product->BarangMasukID ? 'selected' : '' }}>
                    {{ $barangMasuk->NamaBarang }}
                </option>
                @endforeach
            </select>
        </div>
        
        <div class="form-group">
            <label for="Stock">Stok:</label>
            <input type="number" class="form-control" id="Stock" name="Stock" value="{{ $product->Stock }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection