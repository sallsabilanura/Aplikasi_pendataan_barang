@extends('patrial.template')
@section('content')
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Barang Keluar</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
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

        .container-custom {
            background-color: #f7f9fc;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.1);
            margin-top: 30px;
        }

        .input-group {
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            padding: 5px;
            background-color: #fff;
        }

        .btn {
            border-radius: 8px;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        .btn-primary, .btn-success, .btn-warning, .btn-danger {
            font-weight: bold;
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
    <h1 class="text-center page-title">Daftar Barang Keluar</h1>
    <div class="row mb-4">
        <div class="col-md-8">
            <form method="GET" action="{{ route('barang_keluars.index') }}" class="form-inline">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari..." value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-primary">Cari</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('barang_keluars.create') }}" class="btn btn-success"><i class="fas fa-plus"></i> Tambah Barang Keluar</a>
        </div>
    </div>

    <table class="table table-hover table-bordered text-center mt-4">
        <thead class="thead-dark">
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Cabang</th>
                <th>Jumlah</th>
                <th>Barang Keluar</th>
                <th>Tanggal Keluar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barangKeluars as $barangKeluar)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $barangKeluar->products && $barangKeluar->products->barangMasuk ? $barangKeluar->products->barangMasuk->NamaBarang : 'Barang sudah dihapus' }}</td>
                    <td>{{ $barangKeluar->cabang ? $barangKeluar->cabang->NamaCabang : 'Cabang sudah dihapus' }}</td>
                    <td>{{ $barangKeluar->jBarang_Keluar }}</td>
                    <td>{{ $barangKeluar->BarangKeluar }}</td>
                    <td>{{ $barangKeluar->TanggalKeluar }}</td>

                    <td>
                        <a href="{{ route('barang_keluars.edit', $barangKeluar->BarangKeluarID) }}" class="btn btn-warning"><i class="fas fa-pencil-alt"></i></a>
                        <form action="{{ route('barang_keluars.destroy', $barangKeluar->BarangKeluarID) }}" method="POST" style="display:inline;">
                            {{ csrf_field() }}
                            <input type="hidden" name="_method" value="DELETE" />
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Anda yakin?')"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @if($barangKeluars->isEmpty())
        <div class="text-center">Tidak ada barang yang keluar.</div>
    @else
        {{ $barangKeluars->links() }}
    @endif
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.7/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
@endsection
