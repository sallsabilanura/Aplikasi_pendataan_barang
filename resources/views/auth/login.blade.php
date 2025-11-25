
<style>
    /* Styling untuk halaman login compact dan memanjang ke bawah */
    body {
        background-color: #f0f8ff;
        font-family: 'Arial', sans-serif;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0;
    }

    .container {
        width: 100%;
        max-width: 350px; /* Lebar form lebih kecil */
    }

    .card {
        width: 100%;
        border-radius: 10px;
        border: none;
        box-shadow: 0px 3px 10px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        background-color: #007bff;
        color: white;
        text-align: center;
        padding: 15px; /* Padding header sedikit dikurangi */
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
    }

    .card-header h3 {
        margin: 0;
        font-size: 1.25rem; /* Ukuran teks header sedikit lebih kecil */
    }

    .card-body {
        padding: 25px 20px; /* Padding body lebih kecil */
        background-color: white;
    }

    .form-label {
        font-weight: bold;
        font-size: 14px; /* Ukuran label lebih kecil */
    }

    .form-control {
        border-radius: 5px;
        padding: 10px; /* Input lebih ramping */
        font-size: 14px;
        margin-bottom: 15px; /* Jarak antar input lebih kecil */
    }

    .form-control:focus {
        border-color: #007bff;
        box-shadow: none;
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
        padding: 10px; /* Tinggi tombol lebih kecil */
        font-size: 14px;
        border-radius: 5px;
        transition: background-color 0.3s;
        width: 100%; /* Tombol lebar penuh */
    }

    .btn-primary:hover {
        background-color: #0056b3;
    }

    .form-check-input {
        margin-top: 3px;
    }

    .card-footer {
        background-color: transparent;
        text-align: center;
        padding: 15px 0; /* Padding footer lebih kecil */
    }

    .card-footer a {
        color: #007bff;
        font-weight: bold;
        text-decoration: none;
    }

    .card-footer a:hover {
        text-decoration: underline;
    }

    .button-wrapper {
        text-align: center; /* Untuk meletakkan tombol di tengah */
    }
</style>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-header bg-primary text-white">
                    <h3>{{ __('Masuk') }}</h3>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">{{ __('EMail') }}</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">{{ __(' Sandi') }}</label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">{{ __('Ingat Saya') }}</label>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">{{ __('Masuk') }}</button> <!-- Lebar tombol otomatis 100% -->
                        </div>
                    </form>
                </div>
               
            </div>
        </div>
    </div>
</div>

