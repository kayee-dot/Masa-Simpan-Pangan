
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patani - Tambah Petani</title>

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

        .form-label {
            font-weight: 600;
            color: #244761;
        }

        .form-control {
            padding: 11px 13px;
            border: 1px solid #d5e4ef;
            border-radius: 8px;
        }

        .btn-simpan {
            background: #B9C255;
            color: #244761;
            border: none;
            padding: 11px 22px;
            border-radius: 8px;
            font-weight: 700;
        }

        .btn-simpan:hover {
            background: #aab34b;
        }

        .btn-kembali {
            background: #5798D7;
            color: white;
            padding: 11px 22px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-kembali:hover {
            background: #397DBB;
            color: white;
        }
    </style>
</head>

<body class="app-with-sidebar">

    @include('navbar')

    <main class="main container">

        <div class="header">
            <h1>Tambah Profil Petani</h1>
            <p>Masukkan informasi petani yang ingin didaftarkan.</p>
        </div>

        <section class="panel">

            <form id="formPetani">

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea class="form-control" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="tel" class="form-control" placeholder="Contoh: 081234567890" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select class="form-control" required>
                        <option value="">Pilih jenis kelamin</option>
                        <option>Laki-laki</option>
                        <option>Perempuan</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Komoditas</label>
                    <input type="text" class="form-control" placeholder="Contoh: Padi, Jagung, Sayuran" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Lama Bertani</label>
                    <input type="number" min="0" class="form-control" placeholder="Berapa tahun?" required>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('profil_petani.index') }}" class="btn-kembali">
                        Kembali
                    </a>

                    <button type="submit" class="btn-simpan">
                        Simpan Profil
                    </button>
                </div>

            </form>

        </section>

    </main>

    <script>
        document.getElementById('formPetani').addEventListener('submit', function(event) {
            event.preventDefault();

            alert('Formulir berhasil diisi. Penyimpanan database akan dibuat pada tahap berikutnya.');

            window.location.href = "{{ route('profil_petani.index') }}";
        });
    </script>

</body>
</html>

