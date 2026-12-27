<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patani | Pantauan Petani</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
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

        .site-nav .nav-link:hover {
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

        .btn-palette:hover {
            color: var(--text-color);
            background-color: #c5cd6b;
        }

        .hero-banner {
            position: relative;
            overflow: hidden;
            border-radius: 1.5rem;
            padding: clamp(1.5rem, 4vw, 3.5rem);
            color: #fff;
            background-color: var(--palette-blue);
        }

        .hero-banner::before {
            position: absolute;
            top: -10rem;
            right: 28%;
            width: 25rem;
            height: 25rem;
            border-radius: 50%;
            background-color: rgb(185 194 85 / 18%);
            content: "";
        }

        .hero-content,
        .hero-visual {
            position: relative;
            z-index: 1;
        }

        .hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: 1px solid rgb(255 255 255 / 35%);
            border-radius: 999px;
            padding: 0.45rem 0.8rem;
            color: #fff;
            background-color: rgb(255 255 255 / 12%);
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .hero-kicker::before {
            width: 0.5rem;
            height: 0.5rem;
            border-radius: 50%;
            background-color: var(--palette-olive);
            content: "";
        }

        .hero-title {
            max-width: 39rem;
            margin-block: 1.15rem;
            font-size: clamp(2.2rem, 4.5vw, 3.7rem);
            font-weight: 800;
            letter-spacing: -0.05em;
            line-height: 1.05;
        }

        .hero-description {
            max-width: 34rem;
            color: rgb(255 255 255 / 86%);
            font-size: 1.05rem;
            line-height: 1.7;
        }

        .hero-visual {
            min-height: 18rem;
        }

        .farm-illustration {
            position: absolute;
            inset: 0.3rem 0 0.3rem 0.3rem;
            overflow: hidden;
            border: 0.35rem solid rgb(255 255 255 / 35%);
            border-radius: 1.25rem;
            background: linear-gradient(180deg, var(--palette-pale-blue) 0 54%, var(--palette-olive) 54% 100%);
        }

        .farm-sun {
            position: absolute;
            top: 12%;
            right: 15%;
            width: 3.5rem;
            height: 3.5rem;
            border-radius: 50%;
            background-color: var(--palette-olive);
        }

        .farm-hill {
            position: absolute;
            right: -15%;
            bottom: 24%;
            left: -15%;
            height: 44%;
            border-radius: 50% 50% 0 0;
            background-color: rgb(87 152 215 / 40%);
            transform: rotate(-7deg);
        }

        .farm-hill-front {
            right: -20%;
            bottom: -7%;
            left: -10%;
            height: 42%;
            background-color: var(--palette-olive);
            transform: rotate(5deg);
        }

        .farm-field-lines {
            position: absolute;
            right: -8%;
            bottom: -20%;
            left: 18%;
            height: 48%;
            border-radius: 50% 50% 0 0;
            background: repeating-linear-gradient(165deg, transparent 0 0.8rem, rgb(255 255 255 / 26%) 0.85rem 0.95rem);
            transform: rotate(-4deg);
        }

        .farm-status-card {
            position: absolute;
            right: 1rem;
            bottom: 1rem;
            left: 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            border-radius: 0.9rem;
            padding: 0.85rem 1rem;
            color: var(--text-color);
            background-color: #fff;
            box-shadow: 0 0.75rem 2rem rgb(36 71 97 / 14%);
        }

        .farm-status-card small {
            display: block;
            color: #60788B;
        }

        .farm-status-value {
            color: var(--palette-blue);
            font-size: 1.5rem;
            font-weight: 800;
        }

        .section-block {
            padding-block: clamp(3rem, 6vw, 5rem);
        }

        .section-kicker {
            color: #687638;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .section-title {
            margin-block: 0.5rem;
            color: var(--text-color);
            font-size: clamp(1.7rem, 3vw, 2.35rem);
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .section-description,
        .text-muted {
            color: #60788B !important;
        }

        .summary-card,
        .feature-card,
        .inventory-card {
            height: 100%;
            border: 1px solid rgb(87 152 215 / 12%);
            border-radius: 1rem;
            background-color: #fff;
            box-shadow: 0 0.5rem 1.5rem rgb(36 71 97 / 5%);
        }

        .summary-card {
            border-top: 4px solid var(--palette-olive);
            transition: transform 160ms ease, box-shadow 160ms ease;
        }

        #ringkasan .row > div:nth-child(even) .summary-card {
            border-top-color: var(--palette-blue);
        }

        .summary-card:hover,
        .feature-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 0.8rem 1.8rem rgb(36 71 97 / 10%);
        }

        .summary-label {
            color: #60788B;
            font-size: 0.88rem;
        }

        .summary-value {
            margin-top: 0.4rem;
            color: var(--palette-blue);
            font-size: 1.65rem;
            font-weight: 800;
        }

        .feature-section {
            border-block: 1px solid rgb(87 152 215 / 10%);
            background-color: rgb(255 255 255 / 65%);
        }

        .feature-card {
            padding: 1.4rem;
            transition: transform 160ms ease, box-shadow 160ms ease;
        }

        .feature-number {
            display: grid;
            width: 2.6rem;
            height: 2.6rem;
            place-items: center;
            border-radius: 0.85rem;
            color: var(--text-color);
            background-color: var(--palette-olive);
            font-size: 0.9rem;
            font-weight: 800;
        }

        .feature-section .row > div:nth-child(even) .feature-number {
            color: #fff;
            background-color: var(--palette-blue);
        }

        .feature-title {
            margin-top: 1.1rem;
            color: var(--text-color);
            font-size: 1.05rem;
            font-weight: 750;
        }

        .inventory-card {
            overflow: hidden;
        }

        .inventory-toolbar {
            border-bottom: 1px solid rgb(87 152 215 / 12%);
            padding: 1.25rem;
            background-color: #fff;
        }

        .form-control,
        .form-select {
            min-height: 2.8rem;
            border-color: rgb(87 152 215 / 28%);
            border-radius: 0.7rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--palette-blue);
            box-shadow: 0 0 0 0.25rem rgb(87 152 215 / 18%);
        }

        .btn-filter {
            min-height: 2.8rem;
            border: 0;
            border-radius: 0.7rem;
            color: var(--text-color);
            background-color: var(--palette-olive);
            font-weight: 700;
        }

        .btn-filter:hover {
            color: var(--text-color);
            background-color: #c5cd6b;
        }

        .table {
            --bs-table-color: var(--text-color);
            --bs-table-hover-bg: rgb(230 241 250 / 65%);
        }

        .table thead th {
            padding-block: 0.95rem;
            color: var(--text-color);
            background-color: var(--palette-pale-blue);
            font-size: 0.78rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .table tbody td {
            padding-block: 0.9rem;
            white-space: nowrap;
        }

        .badge.bg-danger {
            background-color: var(--palette-blue) !important;
        }

        .badge.bg-warning {
            background-color: var(--palette-olive) !important;
        }

        .badge.bg-success {
            color: var(--text-color);
            background-color: var(--palette-pale-blue) !important;
        }

        .site-footer {
            padding-block: 1.5rem;
            color: #60788B;
            background-color: #fff;
        }

        @media (max-width: 767.98px) {
            .hero-banner {
                border-radius: 1.1rem;
            }

            .hero-visual {
                min-height: 15rem;
                margin-top: 1rem;
            }

            .farm-illustration {
                inset: 0;
            }

            .section-block {
                padding-block: 3rem;
            }
        }
    </style>
</head>
<body class="pertanian-page">
    <nav class="navbar navbar-expand-lg site-nav">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('beranda.pertanian') }}">
                <span class="brand-mark">PN</span>
                <span>Patani</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#primaryNav" aria-controls="primaryNav" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="primaryNav">
                <div class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                    <a class="nav-link" href="#ringkasan">Ringkasan</a>
                    <a class="nav-link" href="#panduan">Panduan</a>
                    <a class="nav-link" href="#komoditas">Komoditas</a>
                    <a class="btn btn-palette ms-lg-2" href="#komoditas">Pantau Stok</a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <section class="container" aria-labelledby="hero-title">
            <div class="hero-banner">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7 hero-content">
                        <span class="hero-kicker">Pantauan pertanian</span>
                        <h1 class="hero-title" id="hero-title">Panen lebih terpantau, nilai tetap terjaga.</h1>
                        <p class="hero-description mb-4">Kelola stok komoditas, cek masa simpan, dan lihat estimasi nilai panen dalam satu tempat.</p>
                        <a class="btn btn-palette" href="#komoditas">Lihat data panen <span aria-hidden="true">&rarr;</span></a>
                    </div>
                    <div class="col-lg-5 hero-visual" aria-hidden="true">
                        <div class="farm-illustration">
                            <span class="farm-sun"></span>
                            <span class="farm-hill"></span>
                            <span class="farm-hill farm-hill-front"></span>
                            <span class="farm-field-lines"></span>
                            <div class="farm-status-card">
                                <div>
                                    <strong>Komoditas terdata</strong>
                                    <small>Stok panen saat ini</small>
                                </div>
                                <span class="farm-status-value">{{ number_format($ringkasan['total_komoditas']) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="container section-block" id="ringkasan" aria-labelledby="summary-title">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <span class="section-kicker">Dashboard panen</span>
                    <h2 class="section-title" id="summary-title">Ringkasan kondisi saat ini</h2>
                    <p class="section-description mb-0">Gambaran cepat stok dan masa simpan komoditas.</p>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-6 col-lg-3">
                    <div class="summary-card p-3 p-lg-4">
                        <div class="summary-label">Jenis Komoditas</div>
                        <div class="summary-value">{{ number_format($ringkasan['total_komoditas']) }}</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="summary-card p-3 p-lg-4">
                        <div class="summary-label">Total Stok (kg)</div>
                        <div class="summary-value">{{ number_format($ringkasan['total_stok_kg']) }}</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="summary-card p-3 p-lg-4">
                        <div class="summary-label">Masa Simpan Kritis</div>
                        <div class="summary-value">{{ number_format($ringkasan['stok_kritis']) }}</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="summary-card p-3 p-lg-4">
                        <div class="summary-label">Estimasi Nilai</div>
                        <div class="summary-value fs-5">Rp {{ number_format($ringkasan['nilai_estimasi'], 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="feature-section" id="panduan" aria-labelledby="feature-title">
            <div class="container section-block">
                <div class="text-center mb-4 mb-lg-5">
                    <span class="section-kicker">Pantau lebih mudah</span>
                    <h2 class="section-title" id="feature-title">Semua informasi panen dalam satu langkah</h2>
                    <p class="section-description mb-0">Gunakan ringkasan dan daftar komoditas untuk mengambil keputusan dengan cepat.</p>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <article class="feature-card">
                            <span class="feature-number">01</span>
                            <h3 class="feature-title">Cek jumlah stok</h3>
                            <p class="text-muted mb-0">Lihat total komoditas dan stok panen yang tercatat di halaman ringkasan.</p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="feature-card">
                            <span class="feature-number">02</span>
                            <h3 class="feature-title">Pantau masa simpan</h3>
                            <p class="text-muted mb-0">Gunakan pilihan status untuk menemukan komoditas kritis, waspada, atau aman.</p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="feature-card">
                            <span class="feature-number">03</span>
                            <h3 class="feature-title">Cari data panen</h3>
                            <p class="text-muted mb-0">Cari berdasarkan nama komoditas atau kelompok tani dari daftar di bawah.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="container section-block" id="komoditas" aria-labelledby="inventory-title">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <span class="section-kicker">Data hasil panen</span>
                    <h2 class="section-title" id="inventory-title">Daftar komoditas</h2>
                    <p class="section-description mb-0">Cari stok berdasarkan komoditas, kelompok tani, atau masa simpan.</p>
                </div>
            </div>

            <div class="inventory-card">
                <form method="GET" action="{{ route('beranda.pertanian') }}" class="inventory-toolbar row g-2">
                    <div class="col-md-6">
                        <label class="visually-hidden" for="cari">Cari komoditas atau kelompok tani</label>
                        <input id="cari" type="text" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Cari komoditas atau kelompok tani...">
                    </div>
                    <div class="col-md-4">
                        <label class="visually-hidden" for="status">Status masa simpan</label>
                        <select id="status" name="status" class="form-select">
                            <option value="">Semua status masa simpan</option>
                            <option value="kritis" @selected(request('status') === 'kritis')>Kritis (kurang dari atau sama dengan 3 hari)</option>
                            <option value="waspada" @selected(request('status') === 'waspada')>Waspada (4-7 hari)</option>
                            <option value="aman" @selected(request('status') === 'aman')>Aman (lebih dari 7 hari)</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-filter">Terapkan filter</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Komoditas</th>
                                <th>Kelompok Tani</th>
                                <th>Tgl Panen</th>
                                <th class="text-end">Stok (kg)</th>
                                <th class="text-end">Harga/kg</th>
                                <th>Sisa Simpan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($komoditas as $item)
                                @php
                                    $badge = match($item->status_simpan) {
                                        'Kritis'  => 'danger',
                                        'Waspada' => 'warning text-dark',
                                        default   => 'success',
                                    };
                                @endphp
                                <tr>
                                    <td class="fw-semibold">{{ $item->nama_komoditas }}</td>
                                    <td>{{ $item->kelompok_tani }}</td>
                                    <td>{{ $item->tanggal_panen->format('d M Y') }}</td>
                                    <td class="text-end">{{ number_format($item->stok_kg) }}</td>
                                    <td class="text-end">Rp {{ number_format($item->harga_per_kg, 0, ',', '.') }}</td>
                                    <td>{{ $item->sisa_hari_simpan }} hari</td>
                                    <td><span class="badge bg-{{ $badge }}">{{ $item->status_simpan }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">Belum ada data komoditas yang cocok.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($komoditas->hasPages())
                    <div class="border-top p-3">
                        {{ $komoditas->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container d-flex flex-wrap justify-content-between gap-2">
            <span class="fw-semibold">Agrova</span>
            <span>Pantauan stok panen dan masa simpan komoditas.</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
