
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Masa Simpan</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f7f4;
            padding: 35px 20px;
            color: #33483d;
        }

        .container {
            max-width: 750px;
            margin: auto;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #548c70;
            text-decoration: none;
            font-weight: bold;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        h1 {
            margin-bottom: 8px;
            color: #426b55;
        }

        .subtitle {
            color: #84968a;
            margin-bottom: 25px;
        }

        .status {
            padding: 12px 16px;
            border-radius: 9px;
            margin-bottom: 25px;
            font-weight: bold;
            background: #e5f3e9;
            color: #43835d;
        }

        .info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .item {
            background: #f5f9f7;
            padding: 16px;
            border-radius: 10px;
        }

        .item span {
            display: block;
            color: #87988d;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .item strong {
            font-size: 16px;
        }

        .description {
            margin-top: 18px;
            padding: 18px;
            background: #edf5fa;
            border-radius: 10px;
        }

        .description span {
            display: block;
            color: #8295a2;
            font-size: 13px;
            margin-bottom: 8px;
        }

        @media (max-width: 550px) {
            .info {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 22px;
            }
        }
    </style>
</head>

<body class="app-with-sidebar">
    @include('navbar')
    <div class="container">

        <a href="{{ route('expired.index') }}" class="back">
            ← Kembali ke Daftar Expired
        </a>

        <div class="card">

            <h1>Detail Masa Simpan</h1>
            <p class="subtitle">Informasi lengkap data persediaan pangan</p>

            <div class="status">
                Status: {{ $status }}

                @if ($sisaHari < 0)
                    (Sudah melewati masa kedaluwarsa)
                @elseif ($sisaHari == 0)
                    (Kedaluwarsa hari ini)
                @else
                    (Sisa {{ $sisaHari }} hari)
                @endif
            </div>

            <div class="info">

                <div class="item">
                    <span>Nama Barang</span>
                    <strong>{{ $lot->nama_barang }}</strong>
                </div>

                <div class="item">
                    <span>Kode Lot</span>
                    <strong>{{ $lot->kode_lot }}</strong>
                </div>

                <div class="item">
                    <span>Tanggal Masuk</span>
                    <strong>{{ $lot->tanggal_masuk->format('d-m-Y') }}</strong>
                </div>

                <div class="item">
                    <span>Tanggal Kedaluwarsa</span>
                    <strong>{{ $lot->tanggal_kedaluwarsa->format('d-m-Y') }}</strong>
                </div>

                <div class="item">
                    <span>Jumlah Awal</span>
                    <strong>{{ $lot->jumlah_awal }} {{ $lot->satuan }}</strong>
                </div>

                <div class="item">
                    <span>Stok Tersisa</span>
                    <strong>{{ $lot->stok_tersisa }} {{ $lot->satuan }}</strong>
                </div>

            </div>

            <div class="description">
                <span>Keterangan</span>
                {{ $lot->keterangan ?: 'Tidak ada keterangan.' }}
            </div>

        </div>
    </div>
</body>
</html>
