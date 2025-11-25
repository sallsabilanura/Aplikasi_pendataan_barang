@extends('patrial.template')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang Keluar</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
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
        .btn-danger:hover {
            background-color: #dc3545;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
<div class="blur-background">
    <div class="container">
        <h1 class="text-center page-title">Barang Keluar</h1>
        <form method="POST" action="{{ route('barang_keluars.store') }}">
            {{ csrf_field() }}
            <div id="barang-keluar-fields">
                <div class="barang-keluar-field">
                    <div class="form-group">
                        <label for="productID[]">Nama Produk yang dikeluarkan</label>
                        <select name="productID[]" class="form-control">
                            <option value="">Pilih</option>
                            @foreach($products as $product)
                                <option value="{{ $product->productID }}">{{ $product->BarangMasuk ? $product->BarangMasuk->NamaBarang : '~~ Pilih Nama Barang ~~' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="CabangID[]">Cabang Tujuan</label>
                        <select name="CabangID[]" class="form-control">
                            <option value="">Pilih</option>
                            @foreach($cabangs as $cabang)
                                <option value="{{ $cabang->CabangID }}">{{ $cabang->NamaCabang }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="jBarang_Keluar[]">Jumlah Barang Keluar</label>
                        <input type="number" name="jBarang_Keluar[]" class="form-control" min="1">
                        @if($errors->has('jBarang_Keluar'))
                            <span class="error-text">{{ $errors->first('jBarang_Keluar') }}</span>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="BarangKeluar[]">Jenis Barang Keluar</label>
                        <select name="BarangKeluar[]" class="form-control">
                            <option value="">~~ jenis keluar  ~~</option>
                            <option value="terjual">Terjual</option>
                            <option value="reject">Reject</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="TanggalKeluar[]">Tanggal Keluar</label>
                        <input type="date" name="TanggalKeluar[]" class="form-control tanggal-keluar" required>
                    </div>

                    <button type="button" class="btn btn-danger remove-field">Hapus</button>
                    <hr>
                </div>
            </div>

            <button type="button" id="add-more" class="btn btn-secondary">Tambah Barang Keluar</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('barang_keluars.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>



<script>
    // Fungsi untuk mengatur tanggal hari ini pada semua input tanggal
    function setTanggalHariIni() {
        var today = new Date();
        var day = String(today.getDate()).padStart(2, '0');
        var month = String(today.getMonth() + 1).padStart(2, '0'); // Januari = 0
        var year = today.getFullYear();
        var formattedDate = year + '-' + month + '-' + day;

        document.querySelectorAll('.tanggal-keluar').forEach(function(input) {
            input.value = formattedDate;
        });
    }

    // Panggil fungsi saat halaman dimuat
    window.onload = function() {
        setTanggalHariIni();
    };

    // Menambahkan barang keluar baru dan otomatis mengisi tanggal
    document.getElementById('add-more').addEventListener('click', function () {
        var container = document.getElementById('barang-keluar-fields');
        var newField = document.querySelector('.barang-keluar-field').cloneNode(true);

        // Bersihkan field input dan isi tanggal hari ini
        newField.querySelectorAll('input').forEach(function(input) {
            input.value = '';
        });
        newField.querySelector('.tanggal-keluar').value = new Date().toISOString().split('T')[0];

        container.appendChild(newField);
    });

    // Menghapus barang keluar
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-field')) {
            e.target.closest('.barang-keluar-field').remove();
        }
    });
</script>
</body>
</html>
@endsection
