<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak | Patani</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .kontak-page {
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
            text-decoration: none;
        }

        .btn-palette:hover {
            color: var(--text-color);
            background-color: #c5cd6b;
        }

        .contact-hero {
            overflow: hidden;
            border-radius: 1.5rem;
            padding: clamp(2rem, 5vw, 4.5rem);
            color: #fff;
            background: linear-gradient(135deg, var(--palette-blue), #3f84c3);
        }

        .contact-kicker {
            display: inline-block;
            border: 1px solid rgb(255 255 255 / 35%);
            border-radius: 999px;
            padding: 0.45rem 0.8rem;
            background-color: rgb(255 255 255 / 12%);
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .contact-title {
            max-width: 42rem;
            margin-block: 1rem;
            font-size: clamp(2.2rem, 5vw, 4rem);
            font-weight: 800;
            letter-spacing: -0.05em;
            line-height: 1.05;
        }

        .contact-description {
            max-width: 38rem;
            color: rgb(255 255 255 / 86%);
            line-height: 1.7;
        }

        .contact-section {
            padding-block: clamp(3rem, 6vw, 5rem);
        }

        .section-kicker {
            color: #687638;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .section-title {
            margin-top: 0.45rem;
            font-size: clamp(1.8rem, 3vw, 2.5rem);
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .contact-card {
            height: 100%;
            border: 1px solid rgb(87 152 215 / 12%);
            border-radius: 1.1rem;
            padding: 1.35rem;
            background-color: #fff;
            box-shadow: 0 0.75rem 2rem rgb(36 71 97 / 8%);
        }

        .contact-icon {
            display: grid;
            width: 3rem;
            height: 3rem;
            place-items: center;
            border-radius: 0.9rem;
            color: var(--text-color);
            background-color: var(--palette-olive);
            font-weight: 800;
        }

        .contact-card h3 {
            margin-block: 1rem 0.35rem;
            font-size: 1.05rem;
            font-weight: 800;
        }

        .contact-card p {
            color: #60788B;
            margin-bottom: 0;
        }

        .service-card {
            border-radius: 1.25rem;
            padding: clamp(1.5rem, 4vw, 2.5rem);
            background-color: #fff;
        }

        .site-footer {
            padding-block: 1.5rem;
            color: #60788B;
            background-color: #fff;
        }

        @media (max-width: 991.98px) {
            .contact-hero {
                border-radius: 1rem;
            }
        }
    </style>
</head>
<body class="kontak-page">
    @include('navbar')

    <main>
        <section class="container" aria-labelledby="contact-title">
            <div class="contact-hero">
                <span class="contact-kicker">Hubungi Patani</span>
                <h1 class="contact-title" id="contact-title">Kami siap membantu pantauan hasil panen Anda.</h1>
                <p class="contact-description mb-4">Temukan informasi layanan, bantuan penggunaan aplikasi, atau diskusi mengenai pengelolaan stok komoditas melalui kontak Patani.</p>
                <a class="btn btn-palette" href="{{ route('beranda.pertanian') }}#komoditas">Kembali ke data panen <span aria-hidden="true">&rarr;</span></a>
            </div>
        </section>

        <section class="container contact-section" aria-labelledby="contact-list-title">
            <div class="mb-4">
                <span class="section-kicker">Layanan bantuan</span>
                <h2 class="section-title" id="contact-list-title">Informasi Kontak</h2>
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <article class="contact-card">
                        <span class="contact-icon" aria-hidden="true">E</span>
                        <h3>Email</h3>
                        <p>Keluhan dan pertanyaan dapat dikirim melalui email layanan aplikasi.</p>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="contact-card">
                        <span class="contact-icon" aria-hidden="true">K</span>
                        <h3>Jam Layanan</h3>
                        <p>Senin sampai Jumat, pukul 08.00–16.00 waktu setempat.</p>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="contact-card">
                        <span class="contact-icon" aria-hidden="true">L</span>
                        <h3>Lokasi</h3>
                        <p>Informasi alamat kantor akan ditampilkan sesuai wilayah pengelola layanan.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="container pb-5" aria-labelledby="help-title">
            <div class="service-card">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="section-kicker">Butuh bantuan cepat?</span>
                        <h2 class="section-title mb-2" id="help-title">Mulai dari ringkasan komoditas</h2>
                        <p class="text-muted mb-0">Gunakan pencarian dan filter status masa simpan untuk menemukan data panen yang perlu ditindaklanjuti.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a class="btn btn-palette" href="{{ route('beranda.pertanian') }}#ringkasan">Lihat ringkasan</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container d-flex flex-wrap justify-content-between gap-2">
            <span class="fw-semibold">Patani</span>
            <span>Pantauan stok panen dan masa simpan komoditas.</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>