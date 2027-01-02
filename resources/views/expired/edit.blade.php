
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Lot - Masa Simpan Pangan</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f2f7f5;
            color: #263b36;
            padding: 35px 20px;
        }

        .container {
            max-width: 750px;
            margin: auto;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #548c73;
            text-decoration: none;
            font-weight: bold;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 3px 15px #0000000a;
        }

        h1 {
            color: #315d50;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #7b8b84;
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

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce7e1;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #79aa91;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        .error {
            color: #c64f4f;
            font-size: 13px;
            margin-top: 5px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-save {
            background: #6eaa91;
            color: white;
        }

        .btn-save:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .btn-cancel {
            background: #edf2ef;
            color: #52675d;
        }

        @media(max-width: 550px) {
            .row {
                grid-template-columns: 1fr;
            }

            .form-card {
                padding: 22px;
            }
        }
    </style>
</head>

<body class="app-with-sidebar">
    @include('navbar')

<div class="container">

    <a href="{{ route('expired.index') }}" class="back">
        ← Kembali ke Daftar Lot
    </a>

    <div class="form-card">

        <h1>Edit Data Lot</h1>
        <p class="subtitle">Perbarui informasi persediaan pangan.</p>

        <div id="pesan-error" class="error"></div>
        <div id="pesan-sukses" style="display:none; background:#e8f5ed; color:#28734e; padding:12px; border-radius:8px; margin-bottom:15px;"></div>

        @if ($errors->any())
            <div style="background:#fbe1e1; color:#a94444; padding:12px; border-radius:8px; margin-bottom:20px;">
                Periksa kembali data yang kamu masukkan.
            </div>
        @endif

        <form id="form-edit-lot">

            <div class="form-group">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang"
                       value="{{ old('nama_barang', $lot->nama_barang) }}" required>
                @error('nama_barang')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Kode Lot</label>
                <input type="text" name="kode_lot"
                       value="{{ old('kode_lot', $lot->kode_lot) }}" required>
                @error('kode_lot')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="form-group">
                    <label>Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk"
                           value="{{ old('tanggal_masuk', $lot->tanggal_masuk->format('Y-m-d')) }}" required>
                    @error('tanggal_masuk')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Tanggal Kedaluwarsa</label>
                    <input type="date" name="tanggal_kedaluwarsa"
                           value="{{ old('tanggal_kedaluwarsa', $lot->tanggal_kedaluwarsa->format('Y-m-d')) }}" required>
                    @error('tanggal_kedaluwarsa')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="form-group">
                    <label>Jumlah Awal</label>
                    <input type="number" name="jumlah_awal"
                           value="{{ old('jumlah_awal', $lot->jumlah_awal) }}" min="1" required>
                    @error('jumlah_awal')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Stok Tersisa</label>
                    <input type="number" name="stok_tersisa"
                           value="{{ old('stok_tersisa', $lot->stok_tersisa) }}" min="0" required>
                    @error('stok_tersisa')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label>Satuan</label>
                <input type="text" name="satuan"
                       value="{{ old('satuan', $lot->satuan) }}" required>
                @error('satuan')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan">{{ old('keterangan', $lot->keterangan) }}</textarea>
                @error('keterangan')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="buttons">
                <button type="submit" id="tombol-simpan" class="btn btn-save">
                    Simpan Perubahan
                </button>

                <a href="{{ route('expired.index') }}" class="btn btn-cancel">
                    Batal
                </a>
            </div>

        </form>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
    document.getElementById('form-edit-lot').addEventListener('submit', function(event) {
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

        axios.put('/api/lots/{{ $lot->id }}', data)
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
                    pesanError.textContent = 'Gagal memperbarui data. Silakan coba kembali.';
                }

                tombol.disabled = false;
                tombol.textContent = 'Simpan Perubahan';
            });
    });
</script>

</body>
</html>
