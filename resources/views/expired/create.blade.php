
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Lot Pangan</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 35px;
            background: #f2f7f5;
            color: #263b36;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 3px 15px #0000000d;
        }

        h2 {
            color: #315d50;
            margin-top: 0;
        }

        .subtitle {
            color: #71837d;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce5df;
            border-radius: 8px;
            font-size: 14px;
        }

        input:focus, textarea:focus {
            outline: 2px solid #a7c9ba;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        button, .back {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        button {
            background: #6eaa91;
            color: white;
        }

        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .back {
            background: #e9f0ec;
            color: #47665e;
        }

        .error {
            color: #b34d4d;
            font-size: 13px;
            margin-top: 5px;
        }

        .success {
            color: #28734e;
            background: #e8f5ed;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        @media(max-width: 600px) {
            body {
                padding: 15px;
            }

            .container {
                padding: 20px;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>

<body class="app-with-sidebar">
    @include('navbar')

<div class="container">

    <h2>Tambah Data Lot Pangan</h2>
    <p class="subtitle">Masukkan informasi barang dan masa simpannya.</p>

    <div id="pesan-error" class="error"></div>
    <div id="pesan-sukses" class="success" style="display:none;"></div>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="form-lot">

        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" required>
        </div>

        <div class="form-group">
            <label>Kode Lot</label>
            <input type="text" name="kode_lot" value="{{ old('kode_lot') }}" required>
        </div>

        <div class="form-group">
            <label>Tanggal Masuk</label>
            <input type="text" id="tanggal_masuk" name="tanggal_masuk" 
            value="{{ old('tanggal_masuk') }}" 
            placeholder="dd/mm/yyyy" required>
        </div>

        <div class="form-group">
    <label>Tanggal Kedaluwarsa</label>
    <input
        type="text"
        id="tanggal_kedaluwarsa"
        name="tanggal_kedaluwarsa"
        value="{{ old('tanggal_kedaluwarsa') }}"
        placeholder="dd/mm/yyyy"
        required
    >
</div>

        <div class="form-group">
            <label>Jumlah Awal</label>
            <input type="number" name="jumlah_awal" min="1" value="{{ old('jumlah_awal') }}" required>
        </div>

        <div class="form-group">
            <label>Stok Tersisa</label>
            <input type="number" name="stok_tersisa" min="0" value="{{ old('stok_tersisa') }}" required>
        </div>

        <div class="form-group">
            <label>Satuan</label>
            <input type="text" name="satuan" value="{{ old('satuan', 'pcs') }}" required>
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <textarea name="keterangan" rows="3">{{ old('keterangan') }}</textarea>
        </div>

        <div class="buttons">
            <button type="submit" id="tombol-simpan">Simpan Data</button>
            <a href="{{ route('expired.index') }}" class="back">Kembali</a>
        </div>

    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>

<script>
    flatpickr("#tanggal_masuk", {
        locale: "id",
        dateFormat: "Y-m-d",
        altInput: true,
        altFormat: "d/m/Y",
        allowInput: true
    });

    flatpickr("#tanggal_kedaluwarsa", {
        locale: "id",
        dateFormat: "Y-m-d",
        altInput: true,
        altFormat: "d/m/Y",
        allowInput: true
    });
</script>

<script>
    document.getElementById('form-lot').addEventListener('submit', function(event) {
        event.preventDefault();

        const form = this;
        const tombol = document.getElementById('tombol-simpan');
        const pesanError = document.getElementById('pesan-error');
        const pesanSukses = document.getElementById('pesan-sukses');

        pesanError.innerHTML = '';
        pesanSukses.style.display = 'none';

        const data = {
            nama_barang: form.nama_barang.value,
            kode_lot: form.kode_lot.value,
            tanggal_masuk: form.tanggal_masuk.value,
            tanggal_kedaluwarsa: form.tanggal_kedaluwarsa.value,
            jumlah_awal: Number(form.jumlah_awal.value),
            stok_tersisa: Number(form.stok_tersisa.value),
            satuan: form.satuan.value,
            keterangan: form.keterangan.value
        };

        tombol.disabled = true;
        tombol.textContent = 'Menyimpan...';

        axios.post('/api/lots', data)
            .then(function(response) {
                pesanSukses.textContent = response.data.message;
                pesanSukses.style.display = 'block';

                setTimeout(function() {
                    window.location.href = '/expired';
                }, 1000);
            })
            .catch(function(error) {
                if (error.response && error.response.status === 422) {
                    const errors = error.response.data.errors;
                    let daftarError = '<ul>';

                    Object.values(errors).forEach(function(item) {
                        item.forEach(function(pesan) {
                            daftarError += '<li>' + pesan + '</li>';
                        });
                    });

                    daftarError += '</ul>';
                    pesanError.innerHTML = daftarError;
                } else {
                    pesanError.textContent = 'Gagal menyimpan data. Silakan coba kembali.';
                }

                tombol.disabled = false;
                tombol.textContent = 'Simpan Data';
            });
    });
</script>

</body>
</html>
