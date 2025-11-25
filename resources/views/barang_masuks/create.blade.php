@extends('patrial.template')
@section('content')
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang Masuk</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <style>
        /* Existing Styles */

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

        .btn-primary,
        .btn-secondary {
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

        .currency-input {
            text-align: right;
        }

        .remove-barang {
            margin-top: 32px;
        }
    </style>
</head>

<body>
    <div class="blur-background">
        <div class="container">
            <h1 class="text-center mt-4 page-title">Tambah Barang Masuk</h1>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        <li>Anda harus mengisi data dengan lengkap.</li>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('barang_masuks.store') }}" method="POST">
                @csrf

                <div class="form-row mt-4">
                    <div class="form-group col-md-12">
                        <label for="supplierID">Supplier:</label>
                        <select id="supplierID" name="SupplierID" class="form-control" required>
                            <option value="">Pilih Supplier</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->supplierID }}" {{ old('SupplierID') == $supplier->supplierID ? 'selected' : '' }}>
                                    {{ $supplier->NamaSupplier }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div id="barang-container">
                    <div class="barang-item form-row mt-3">
                        <div class="form-group col-md-3">
                            <label for="NamaBarang">Nama Barang:</label>
                            <input type="text" class="form-control" name="NamaBarang[]" value="{{ old('NamaBarang.0') }}" required>
                        </div>

                        <div class="form-group col-md-2">
                            <label for="Harga">Harga:</label>
                            <input type="text" class="form-control currency-input" name="Harga[]" value="{{ old('Harga.0') }}" required>
                        </div>

                        <div class="form-group col-md-2">
                            <label for="jumlahBarang">Jumlah Barang:</label>
                            <input type="number" class="form-control" name="jumlahBarang[]" min="1" value="{{ old('jumlahBarang.0') }}" required>
                        </div>

                        <div class="form-group col-md-2">
                            <label for="TanggalMasuk">Tanggal Masuk:</label>
                            <input type="date" class="form-control" name="TanggalMasuk[]" value="{{ old('TanggalMasuk.0', \Carbon\Carbon::now()->format('Y-m-d')) }}" required>
                        </div>

                        <div class="form-group col-md-2">
                            <label for="TanggalKadaluwarsa">Tanggal Kadaluwarsa:</label>
                            <input type="date" class="form-control" name="TanggalKadaluwarsa[]" value="{{ old('TanggalKadaluwarsa.0', \Carbon\Carbon::now()->addMonths(6)->format('Y-m-d')) }}" required>
                        </div>

                        <div class="form-group col-md-1 remove-barang">
                            <button type="button" class="btn btn-danger remove-item"><i class="fas fa-trash-alt"></i></button>
                        </div>
                    </div>
                </div>

                <button type="button" id="add-more" class="btn btn-secondary mt-3"><i class="fas fa-plus"></i> Tambah Barang</button>
                <button type="submit" class="btn btn-primary mt-3">Simpan</button>
                <a href="{{ route('barang_masuks.index') }}" class="btn btn-secondary ml-3 mt-3">Kembali</a>
            </form>
        </div>
    </div>

    <!-- Include FontAwesome for icons -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <!-- Note: Use the non-slim version of jQuery if you need AJAX or other functionalities -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.7/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#supplierID').select2({
                width: '100%',
                placeholder: 'Pilih Supplier',
                allowClear: true
            });

            // Fungsi untuk mendapatkan tanggal dalam format YYYY-MM-DD
            function getCurrentDate() {
                const today = new Date();
                const yyyy = today.getFullYear();
                let mm = today.getMonth() + 1; // Months start at 0!
                let dd = today.getDate();

                if (dd < 10) dd = '0' + dd;
                if (mm < 10) mm = '0' + mm;

                return yyyy + '-' + mm + '-' + dd;
            }

            function getExpirationDate() {
                const today = new Date();
                today.setMonth(today.getMonth() + 6); // Tambahkan 6 bulan
                const yyyy = today.getFullYear();
                let mm = today.getMonth() + 1; // Months start at 0!
                let dd = today.getDate();

                if (dd < 10) dd = '0' + dd;
                if (mm < 10) mm = '0' + mm;

                return yyyy + '-' + mm + '-' + dd;
            }

            // Tambahkan tanggal otomatis saat halaman dimuat untuk barang pertama
            $('input[name="TanggalMasuk[]"]').each(function(index, element) {
                if (!$(element).val()) {
                    $(element).val(getCurrentDate());
                }
            });

            $('input[name="TanggalKadaluwarsa[]"]').each(function(index, element) {
                if (!$(element).val()) {
                    $(element).val(getExpirationDate());
                }
            });

            // Add more items
            $('#add-more').click(function() {
                $('#barang-container').append(`
                    <div class="barang-item form-row mt-3">
                        <div class="form-group col-md-3">
                            <label for="NamaBarang">Nama Barang:</label>
                            <input type="text" class="form-control" name="NamaBarang[]" required>
                        </div>

                        <div class="form-group col-md-2">
                            <label for="Harga">Harga:</label>
                            <input type="text" class="form-control currency-input" name="Harga[]" required>
                        </div>

                        <div class="form-group col-md-2">
                            <label for="jumlahBarang">Jumlah Barang:</label>
                            <input type="number" class="form-control" name="jumlahBarang[]" min="1" required>
                        </div>

                        <div class="form-group col-md-2">
                            <label for="TanggalMasuk">Tanggal Masuk:</label>
                            <input type="date" class="form-control" name="TanggalMasuk[]" value="${getCurrentDate()}" required>
                        </div>

                        <div class="form-group col-md-2">
                            <label for="TanggalKadaluwarsa">Tanggal Kadaluwarsa:</label>
                            <input type="date" class="form-control" name="TanggalKadaluwarsa[]" value="${getExpirationDate()}" required>
                        </div>

                        <div class="form-group col-md-1 remove-barang">
                            <button type="button" class="btn btn-danger remove-item"><i class="fas fa-trash-alt"></i></button>
                        </div>
                    </div>
                `);
            });

            // Remove item
            $(document).on('click', '.remove-item', function() {
                $(this).closest('.barang-item').remove();
            });
        });
    </script>
</body>

</html>
@endsection
