<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Patani</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --patani-pistachio: #B9C255;
            --patani-frost: #E6F1FA;
            --patani-iced-denim: #5798D7;
            --patani-teks-gelap: #1E293B;
        }
        body {
            background-color: var(--patani-frost);
            color: var(--patani-teks-gelap);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .header-login {
            background-color: var(--patani-iced-denim);
            color: #FFFFFF;
            border-radius: 1rem 1rem 0 0;
        }
        .btn-masuk {
            background-color: var(--patani-iced-denim);
            border-color: var(--patani-iced-denim);
            color: #FFFFFF;
            font-weight: 600;
        }
        .btn-masuk:hover {
            background-color: #4281BE;
            color: #FFFFFF;
        }
        .kotak-info-uji {
            background-color: rgba(185, 194, 85, 0.25);
            border-left: 4px solid var(--patani-pistachio);
            color: var(--patani-teks-gelap);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card border-0 shadow-lg rounded-4">
                    <div class="header-login p-4 text-center">
                        <i class="bi bi-flower1 display-5"></i>
                        <h2 class="fw-bold mb-1 mt-2">Patani</h2>
                        <p class="mb-0 small opacity-75">Sistem Stok Barang Hasil Panen</p>
                    </div>
                    <div class="card-body p-4 bg-white rounded-bottom-4">
                        @if ($errors->any())
                            <div class="alert alert-danger py-2 small">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form action="{{ route('login.proses') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                       class="form-control" placeholder="nama@patani.id" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">Password</label>
                                <input type="password" id="password" name="password"
                                       class="form-control" placeholder="Masukkan password" required>
                            </div>
                            <button type="submit" class="btn btn-masuk w-100 py-2">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Masuk ke Patani
                            </button>
                        </form>

                        <div class="kotak-info-uji p-3 rounded-3 mt-4 small">
                            <div class="fw-bold mb-1">Akun Uji:</div>
                            <div><strong>Petugas:</strong> petugas@patani.id / password123</div>
                            <div><strong>Pimpinan:</strong> pimpinan@patani.id / password123</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
