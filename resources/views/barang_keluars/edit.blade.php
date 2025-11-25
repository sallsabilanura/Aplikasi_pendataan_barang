@extends('patrial.template')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang Keluar</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="container">
    <h1>Edit Barang Keluar</h1>

    <form method="POST" action="{{ route('barang_keluars.update', $barangKeluar->BarangKeluarID) }}">
        {{ csrf_field() }}
        <input type="hidden" name="_method" value="put" />
        <div class="form-group">
            <label for="productID">Produk</label>
            <select name="productID" class="form-control">
                @foreach($products as $product)
                    <option value="{{ $product->productID }}" {{ $product->productID == $barangKeluar->productID ? 'selected' : '' }}>{{ $product->BarangMasuk->NamaBarang }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="CabangID">Cabang</label>
            <select name="CabangID" class="form-control">
                @foreach($cabangs as $cabang)
                    <option value="{{ $cabang->CabangID }}" {{ $cabang->CabangID == $barangKeluar->CabangID ? 'selected' : '' }}>{{ $cabang->NamaCabang }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="jBarang_Keluar">Jumlah Barang Keluar</label>
            <input type="number" name="jBarang_Keluar" class="form-control" value="{{ $barangKeluar->jBarang_Keluar }}">
        </div>

        <div class="form-group">
            <label for="BarangKeluar">Barang Keluar</label>
            <select name="BarangKeluar" class="form-control">
                <option value="terjual" {{ $barangKeluar->BarangKeluar == 'terjual' ? 'selected' : '' }}>Terjual</option>
                <option value="reject" {{ $barangKeluar->BarangKeluar == 'reject' ? 'selected' : '' }}>Reject</option>
            </select>
        </div>

        <div class="form-group">
            <label for="TanggalKeluar">Tanggal Keluar</label>
            <input type="date" name="TanggalKeluar" class="form-control" value="{{ $barangKeluar->TanggalKeluar }}">
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('barang_keluars.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
@endsection
