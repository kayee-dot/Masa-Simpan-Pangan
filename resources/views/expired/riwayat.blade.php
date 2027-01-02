<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patani - Riwayat Lot</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f2f7f4;
            padding: 35px;
            color: #263b31;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            color: #315b45;
            margin-bottom: 8px;
        }

        .header p {
            color: #718078;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            overflow-x: auto;
        }

        .btn {
            display: inline-block;
            background: #dcebe2;
            color: #315b45;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            margin-bottom: 20px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e8eee9;
        }

        th {
            background: #eaf3ed;
            color: #315b45;
        }

        .aktivitas {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .Ditambahkan {
            background: #e0f3e6;
            color: #267342;
        }

        .Diperbarui {
            background: #e2efff;
            color: #2863a5;
        }

        .Dihapus {
            background: #fde5e5;
            color: #b33a3a;
        }

        .kosong {
            text-align: center;
            padding: 30px;
            color: #87948b;
        }

        @media(max-width: 600px) {
            body {
                padding: 18px;
            }

            .panel {
                padding: 15px;
            }
        }
    </style>
</head>

<body class="app-with-sidebar">
    @include('navbar')

<div class="container">

    <div class="header">
        <h1>Riwayat Perubahan Data Lot</h1>
        <p>Catatan aktivitas penambahan, pembaruan, dan penghapusan data lot.</p>
    </div>

    <div class="panel">

        <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px;">

    <a href="{{ route('expired.index') }}" class="btn" style="margin-bottom:0;">
        ← Kembali ke Monitoring Expired
    </a>

    <a href="{{ route('expired.ekspor') }}"
       style="display:inline-block; background:#315b45; color:white; padding:10px 16px; border-radius:8px; text-decoration:none; font-weight:bold;">
        ↓ Unduh Riwayat CSV
    </a>

</div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Lot</th>
                    <th>Nama Barang</th>
                    <th>Aktivitas</th>
                    <th>Keterangan</th>
                    <th>Waktu</th>
                </tr>
            </thead>

            <tbody>
                @forelse($riwayat as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->kode_lot ?? '-' }}</td>
                        <td>{{ $item->nama_barang }}</td>
                        <td>
                            <span class="aktivitas {{ $item->aktivitas }}">
                                {{ $item->aktivitas }}
                            </span>
                        </td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
                        <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="kosong">
                            Belum ada riwayat perubahan data lot.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

</body>
</html>