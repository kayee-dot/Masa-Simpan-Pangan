<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patani - Monitoring Expired</title>
    <link rel="icon" type="image/png" href="{{ asset('laravel-logo.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

   body {
    background: var(--palette-pale-blue);
    color: var(--text-color);
}

.pertanian-page {
    --palette-olive: #B9C255;
    --palette-pale-blue: #E6F1FA;
    --palette-blue: #5798D7;
    --text-color: #244761;
    min-height: 100vh;
    color: var(--text-color);
    background-color: var(--palette-pale-blue);
}

.site-nav {
    padding-block: 1rem;
    background-color: var(--palette-pale-blue);
}

.brand-mark {
    display: grid;
    width: 2.4rem;
    height: 2.4rem;
    place-items: center;
    border-radius: 0.8rem;
    color: var(--text-color);
    background-color: var(--palette-olive);
    font-size: 0.9rem;
    font-weight: 800;
}

.site-nav .navbar-brand {
    color: var(--text-color);
    font-size: 1.25rem;
    letter-spacing: -0.04em;
}

.site-nav .nav-link {
    color: var(--text-color);
    font-size: 0.92rem;
    font-weight: 600;
}

.site-nav .nav-link:hover,
.site-nav .nav-link.active {
    color: var(--palette-blue);
}

.btn-palette {
    border: 0;
    border-radius: 999px;
    padding: 0.7rem 1.2rem;
    color: var(--text-color);
    background-color: var(--palette-olive);
    font-weight: 700;
}


        .main {
    padding: 35px;
    min-height: 100vh;
    background: #E6F1FA;
}

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
    font-size: 27px;
    margin-bottom: 8px;
    color: #244761;
    font-weight: 700;
}

        .header p {
    color: #60788B;
    font-size: 15px;
}

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .card {
    height: 100%;
    background-color: #fff;
    padding: 24px;
    border: 1px solid rgb(87 152 215 / 12%);
    border-top: 4px solid #B9C255;
    border-radius: 16px;
    box-shadow: 0 0.5rem 1.5rem rgb(36 71 97 / 5%);
    transition: transform 160ms ease, box-shadow 160ms ease;
}

.card:hover {
    transform: translateY(-3px);
    box-shadow: 0 0.8rem 1.8rem rgb(36 71 97 / 10%);
}

        .card p {
    color: #60788B;
    font-size: 14px;
    margin-bottom: 13px;
}

        .card h2 {
    font-size: 28px;
    color: #244761;
    font-weight: 700;
}
        .blue {
    border-left: 5px solid #5798D7;
}

        .green {
    border-left: 5px solid #8DBB9D;
}


        .yellow {
    border-left: 5px solid #D9B65D;
}


        .red {
    border-left: 5px solid #D77B7B;
}

        .panel {
    background: white;
    padding: 25px;
    border-radius: 16px;
    box-shadow: 0 4px 15px rgba(36, 71, 97, 0.06);
    border: 1px solid #edf3f8;
}

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th, td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #e5edf4;
            font-size: 14px;
        }

        th {
    color: #244761;
    background: #E6F1FA;
    font-weight: 600;
}
        .status {
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .aman {
            background: #e0f1e4;
            color: #39764c;
        }

        .mendekati {
            background: #fff2d2;
            color: #a8791d;
        }

        .expired {
            background: #fbe1e1;
            color: #b34d4d;
        }

        .btn-detail {
    background: #5798D7;
    color: white;
    padding: 8px 13px;
    border-radius: 8px;
    text-decoration: none;
    display: inline-block;
    font-weight: 600;
    transition: 0.2s;
}
        .btn-detail:hover {
    background: #397DBB;
    color: white;
}

        .btn-edit {
            background: #B9C255;
            color: #244761;
            padding: 8px 13px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
        }

        .btn-hapus {
            background: #D77B7B;
            color: white;
            padding: 8px 13px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-hapus: hover {
            background: #BD6262;
        }

        .btn-hapus:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .search-form input {
            flex: 1;
            min-width: 220px;
            padding: 12px 15px;
            border: 1px solid #dce5df;
            border-radius: 8px;
            outline: none;
        }

        .btn-cari {
    background: #5798D7;
    color: white;
    padding: 11px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    transition: 0.2s;
}

        .btn-cari:hover {
    background: #397DBB;
}

        .btn-reset {
    background: #E6F1FA;
    color: #244761;
    padding: 11px 18px;
    border: 1px solid #d5e4ef;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.2s;
}

<a href="{{ route('dashboard') }}" class="menu">Dashboard</a>
<a href="{{ route('stok.index') }}" class="menu">Stok Barang</a>
<a href="{{ route('expired.index') }}" class="menu active">Expired</a>

        .notifikasi {
            padding: 16px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .notifikasi p {
            margin-top: 6px;
        }

        .notifikasi-merah {
            background: #fbe1e1;
            border-left: 5px solid #d98c8c;
            color: #9d3f3f;
        }

        .notifikasi-kuning {
            background: #fff2d2;
            border-left: 5px solid #e5c778;
            color: #8c681c;
        }

        .notifikasi-hijau {
            background: #e0f1e4;
            border-left: 5px solid #8dbb9d;
            color: #39764c;
        }

        @media (max-width: 900px) {
    .cards {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .main {
        margin-left: 0;
        padding: 20px;
    }
}

@media (max-width: 550px) {
    .cards {
        grid-template-columns: 1fr;
    }

    .main {
        padding: 15px;
    }

    .panel {
        padding: 15px;
        overflow-x: auto;
    }

    .header h1 {
        font-size: 22px;
    }
}
    </style>
</head>

<body class="pertanian-page">

    @include('navbar')

    <main class="main container py-4">

        <div class="header">
            <h1>Monitoring Masa Simpan Pangan</h1>
            <p>Pantau kondisi dan tanggal kedaluwarsa setiap lot pangan.</p>
        </div>

        <!-- Kartu Ringkasan -->
        <section class="cards">

            <div class="card blue">
                <p>Total Lot</p>
                <h2 id="total-lot">{{ $totalLot }}</h2>
            </div>

            <div class="card green">
                <p>Lot Aman</p>
                <h2 id="lot-aman">{{ $aman }}</h2>
            </div>

            <div class="card yellow">
                <p>Mendekati Expired</p>
                <h2 id="lot-mendekati">{{ $mendekati }}</h2>
            </div>

            <div class="card red">
                <p>Sudah Expired</p>
                <h2 id="lot-expired">{{ $expired }}</h2>
            </div>

        </section>

        <!-- Notifikasi Otomatis -->
        <section>

            @if($jenisPeringatan == 'expired')

                <div class="notifikasi notifikasi-merah">
                    <strong>⚠️ {{ $pesanPeringatan }}</strong>
                    <p>Segera periksa dan pisahkan barang yang sudah kedaluwarsa.</p>
                </div>

            @elseif($jenisPeringatan == 'mendekati')

                <div class="notifikasi notifikasi-kuning">
                    <strong>⏳ {{ $pesanPeringatan }}</strong>
                    <p>Segera periksa barang dengan masa simpan 7 hari atau kurang.</p>
                </div>

            @else

                <div class="notifikasi notifikasi-hijau">
                    <strong>✓ {{ $pesanPeringatan }}</strong>
                    <p>Belum ada barang yang mendekati atau melewati tanggal kedaluwarsa.</p>
                </div>

            @endif

        </section>

        <!-- Tabel Daftar Lot -->
        <section class="panel">

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; gap:12px; flex-wrap:wrap;">

                <h2 style="margin:0;">Daftar Masa Simpan Lot</h2>

                <a href="{{ route('expired.create') }}"
                   style="background:#6eaa91; color:white; padding:11px 18px; border-radius:8px; text-decoration:none;">
                    + Tambah Data Lot
                </a>

                <a href="{{ route('expired.riwayat') }}"
                   style="display:inline-block; padding:12px 18px; background:#e3edf7; color:#426987; border-radius:8px; text-decoration:none; font-weight:bold; margin-left:8px;">
                    Riwayat Lot
                </a>

            </div>

            <!-- Pencarian dan Filter -->
            <form action="{{ route('expired.index') }}" method="GET"
                  class="search-form">

                <input
                    type="text"
                    name="search"
                    value="{{ $search ?? '' }}"
                    placeholder="Cari nama barang atau kode lot...">

                <select name="status"
                        style="padding:12px 15px; border:1px solid #dce5df; border-radius:8px; color:#47665e; background:white;">

                    <option value="">Semua Status</option>

                    <option value="aman"
                        {{ ($statusFilter ?? '') == 'aman' ? 'selected' : '' }}>
                        Aman
                    </option>

                    <option value="mendekati"
                        {{ ($statusFilter ?? '') == 'mendekati' ? 'selected' : '' }}>
                        Mendekati Expired
                    </option>

                    <option value="expired"
                        {{ ($statusFilter ?? '') == 'expired' ? 'selected' : '' }}>
                        Sudah Expired
                    </option>

                </select>

                <button type="submit" class="btn-cari">Cari</button>

                <a href="{{ route('expired.index') }}" class="btn-reset">Reset</a>

            </form>

            <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">

                <thead>
                    <tr>
                        <th>Kode Lot</th>
                        <th>Nama Barang</th>
                        <th>Stok</th>
                        <th>Tanggal Kedaluwarsa</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="tabel-lot">
                    <tr>
                        <td colspan="6" style="text-align:center; padding:25px;">
                            Memuat data lot...
                        </td>
                    </tr>
                </tbody>

            </table>
</div>

        </section>

    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Axios CDN -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <script>
        const params = new URLSearchParams(window.location.search);

axios.get('/api/lots', {
    params: {
        search: params.get('search') || '',
        status: params.get('status') || ''
    },
    headers: {
        'Accept': 'application/json'
    }
})
        .then(function (response) {

            const dataLot = response.data.data;

            let aman = 0;
            let mendekati = 0;
            let expired = 0;

            const hariIni = new Date();
            hariIni.setHours(0, 0, 0, 0);

            dataLot.forEach(function (lot) {

                const tanggalExpired = new Date(lot.tanggal_kedaluwarsa);
                tanggalExpired.setHours(0, 0, 0, 0);

                const selisihHari = Math.round(
                    (tanggalExpired - hariIni) / (1000 * 60 * 60 * 24)
                );

                if (selisihHari < 0) {
                    expired++;
                } else if (selisihHari <= 7) {
                    mendekati++;
                } else {
                    aman++;
                }
            });

            document.getElementById('total-lot').textContent = dataLot.length;
            document.getElementById('lot-aman').textContent = aman;
            document.getElementById('lot-mendekati').textContent = mendekati;
            document.getElementById('lot-expired').textContent = expired;

            console.log('Data lot dari API:', response.data);

            // Menampilkan data ke tabel
            const tabel = document.getElementById('tabel-lot');
            tabel.innerHTML = '';

            dataLot.forEach(function (lot) {

                const tanggalExpired = new Date(lot.tanggal_kedaluwarsa);
                tanggalExpired.setHours(0, 0, 0, 0);

                const selisihHari = Math.round(
                    (tanggalExpired - hariIni) / (1000 * 60 * 60 * 24)
                );

                let status = '';
                let kelas = '';

                if (selisihHari < 0) {
                    status = 'Expired';
                    kelas = 'expired';
                } else if (selisihHari <= 7) {
                    status = 'Mendekati';
                    kelas = 'mendekati';
                } else {
                    status = 'Aman';
                    kelas = 'aman';
                }

                const tanggalTampil = tanggalExpired.toLocaleDateString('id-ID');

                const baris = document.createElement('tr');

                baris.innerHTML = `
                    <td>${lot.kode_lot}</td>
                    <td>${lot.nama_barang}</td>
                    <td>${lot.stok_tersisa} ${lot.satuan}</td>
                    <td>${tanggalTampil}</td>
                    <td><span class="status ${kelas}">${status}</span></td>
                    <td>
                        <div style="display:flex; gap:8px; align-items:center;">
                            <a href="/expired/${lot.id}" class="btn-detail">Detail</a>
                            <a href="/expired/${lot.id}/edit" class="btn-edit">Edit</a>
                            <button type="button" class="btn-hapus"
                                    onclick="hapusLot(${lot.id}, this)">
                                Hapus
                            </button>
                        </div>
                    </td>
                `;

                tabel.appendChild(baris);
            });

            if (dataLot.length === 0) {
                tabel.innerHTML = `
                    <tr>
                        <td colspan="6" style="text-align:center; padding:25px;">
                            Belum ada data lot pangan.
                        </td>
                    </tr>
                `;
            }

        })
        .catch(function (error) {
            console.error('Gagal mengambil data lot:', error);

            document.getElementById('tabel-lot').innerHTML = `
                <tr>
                    <td colspan="6" style="text-align:center; padding:25px; color:#b34d4d;">
                        Gagal memuat data lot dari API.
                    </td>
                </tr>
            `;
        });

        // Fungsi menghapus lot melalui API DELETE
        function hapusLot(id, tombol) {

            const konfirmasi = confirm(
                'Yakin ingin menghapus data lot ini?'
            );

            if (!konfirmasi) {
                return;
            }

            tombol.disabled = true;
            tombol.textContent = 'Menghapus...';

            axios.delete('/api/lots/' + id, {
                headers: {
                    'Accept': 'application/json'
                }
            })
            .then(function (response) {

                alert(response.data.message);

                // Memuat ulang halaman setelah berhasil
                window.location.reload();

            })
            .catch(function (error) {

                console.error('Gagal menghapus data lot:', error);

                alert('Gagal menghapus data lot. Silakan coba kembali.');

                tombol.disabled = false;
                tombol.textContent = 'Hapus';

            });
        }
    </script>

</body>
</html>
