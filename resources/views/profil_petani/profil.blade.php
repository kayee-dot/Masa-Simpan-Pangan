
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patani - Profil Petani</title>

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
            padding: 35px 15px;
            min-height: 100vh;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #244761;
        }

        .header p {
            color: #60788B;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 16px;
            border: 1px solid #edf3f8;
            box-shadow: 0 4px 15px rgba(36,71,97,.06);
        }

        .btn-tambah {
            background: #B9C255;
            color: #244761;
            padding: 11px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
        }

        .btn-tambah:hover {
            background: #aab34b;
            color: #244761;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin: 20px 0;
            flex-wrap: wrap;
        }

        .search-form input {
            flex: 1;
            min-width: 220px;
            padding: 11px 15px;
            border: 1px solid #d5e4ef;
            border-radius: 8px;
        }

        .btn-cari {
            background: #5798D7;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 8px;
            font-weight: 600;
        }

        .btn-detail {
            background: #5798D7;
            color: white;
            padding: 7px 12px;
            border-radius: 7px;
            text-decoration: none;
        }

        .btn-edit {
            background: #B9C255;
            color: #244761;
            padding: 7px 12px;
            border-radius: 7px;
            text-decoration: none;
        }

        .btn-hapus {
            background: #D77B7B;
            color: white;
            padding: 7px 12px;
            border: none;
            border-radius: 7px;
        }

        table {
            min-width: 650px;
        }

        th {
            background: #E6F1FA !important;
            color: #244761 !important;
        }

        td, th {
            padding: 15px !important;
            vertical-align: middle;
        }

        @media(max-width: 600px) {
            .main {
                padding: 20px 10px;
            }

            .panel {
                padding: 15px;
            }
        }
    </style>
</head>

<body class="app-with-sidebar">

    @include('navbar')

    <main class="main container">

        <div class="header">
            <h1>Profil Petani</h1>
            <p>Kelola informasi dan data petani.</p>
        </div>

        <section class="panel">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h4 class="mb-0">Daftar Petani</h4>

                <a href="{{ route('profil_petani.tambah') }}" class="btn-tambah">
                    + Tambah Petani
                </a>
            </div>

            <form class="search-form" onsubmit="cariPetani(event)">
                <input
                    type="text"
                    id="kataKunci"
                    placeholder="Cari nama atau alamat petani..."
                >

                <button type="submit" class="btn-cari">
                    Cari
                </button>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Petani</th>
                            <th>Alamat</th>
                            <th>No. Telepon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="daftarPetani">
                        <tr>
                            <td>1</td>
                            <td>Budi Santoso</td>
                            <td>Bandung</td>
                            <td>081234567890</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('profil_petani.detail', 1) }}" class="btn-detail">Detail</a>

                                    <a href="{{ route('profil_petani.edit', 1) }}" class="btn-edit">Edit</a>

                                    <button type="button" class="btn-hapus" onclick="hapusPetani(this)">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>Siti Aminah</td>
                            <td>Garut</td>
                            <td>082345678901</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('profil_petani.detail', 2) }}" class="btn-detail">Detail</a>

                                    <a href="{{ route('profil_petani.edit', 2) }}" class="btn-edit">Edit</a>

                                    <button type="button" class="btn-hapus" onclick="hapusPetani(this)">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </section>

    </main>

    <script>
        function cariPetani(event) {
            event.preventDefault();

            const kataKunci = document
                .getElementById('kataKunci')
                .value.toLowerCase();

            const baris = document.querySelectorAll('#daftarPetani tr');

            baris.forEach(function(row) {
                const isi = row.innerText.toLowerCase();

                row.style.display = isi.includes(kataKunci) ? '' : 'none';
            });
        }

        function hapusPetani(button) {
            const yakin = confirm('Yakin ingin menghapus data petani ini?');

            if (yakin) {
                button.closest('tr').remove();
            }
        }
    </script>

</body>
</html>
