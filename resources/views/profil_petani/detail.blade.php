
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patani - Detail Profil Petani</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #E6F1FA;
            color: #244761;
        }

        .main {
            min-height: 100vh;
            padding: 35px 15px;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 700;
        }

        .header p {
            color: #60788B;
        }

        .panel {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(36,71,97,.06);
            border: 1px solid #edf3f8;
        }

        .profile-icon {
            width: 85px;
            height: 85px;
            background: #B9C255;
            color: #244761;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .nama {
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .subjudul {
            color: #60788B;
            margin-bottom: 25px;
        }

        .data-item {
            padding: 15px 0;
            border-bottom: 1px solid #e5edf4;
        }

        .data-item:last-child {
            border-bottom: none;
        }

        .data-label {
            color: #60788B;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .data-value {
            color: #244761;
            font-size: 16px;
            font-weight: 600;
        }

        .btn-kembali {
            display: inline-block;
            background: #5798D7;
            color: white;
            padding: 11px 22px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            margin-top: 20px;
        }

        .btn-kembali:hover {
            background: #397DBB;
            color: white;
        }

        .btn-edit {
            display: inline-block;
            background: #B9C255;
            color: #244761;
            padding: 11px 22px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            margin-top: 20px;
        }

        .btn-edit:hover {
            background: #aab34b;
            color: #244761;
        }
    </style>
</head>

<body class="app-with-sidebar">

    @include('navbar')

    <main class="main container">

        <div class="header">
            <h1>Detail Profil Petani</h1>
            <p>Informasi lengkap mengenai petani.</p>
        </div>

        <section class="panel">

            <div class="text-center">
                <div class="profile-icon mx-auto">
                    B
                </div>

                <div class="nama">Budi Santoso</div>
                <div class="subjudul">Profil Petani Patani</div>
            </div>

            <div class="data-item">
                <div class="data-label">Nama Lengkap</div>
                <div class="data-value">Budi Santoso</div>
            </div>

            <div class="data-item">
                <div class="data-label">Alamat</div>
                <div class="data-value">Bandung, Jawa Barat</div>
            </div>

            <div class="data-item">
                <div class="data-label">Nomor Telepon</div>
                <div class="data-value">081234567890</div>
            </div>

            <div class="data-item">
                <div class="data-label">Jenis Kelamin</div>
                <div class="data-value">Laki-laki</div>
            </div>

            <div class="data-item">
                <div class="data-label">Jenis Komoditas</div>
                <div class="data-value">Padi</div>
            </div>

            <div class="data-item">
                <div class="data-label">Lama Bertani</div>
                <div class="data-value">10 Tahun</div>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('profil_petani.index') }}" class="btn-kembali">
                    Kembali
                </a>

                <a href="{{ route('profil_petani.edit', 1) }}" class="btn-edit">
                    Edit Profil
                </a>
            </div>

        </section>

    </main>

</body>
</html>