<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Patani - Stok Barang Hasil Panen')</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --patani-pistachio: #B9C255;
            --patani-frost: #E6F1FA;
            --patani-iced-denim: #5798D7;
            --patani-teks-gelap: #1E293B;
            --patani-putih: #FFFFFF;
            --patani-denim-gelap: #4281BE;
            --patani-pistachio-gelap: #A3AC40;
        }

        body {
            background-color: var(--patani-frost);
            color: var(--patani-teks-gelap);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            min-height: 100vh;
        }

        /* Navbar Patani */
        .navbar-patani {
            background-color: var(--patani-iced-denim);
            box-shadow: 0 2px 10px rgba(30, 41, 59, 0.12);
        }

        .navbar-patani .navbar-brand,
        .navbar-patani .nav-link,
        .navbar-patani .navbar-text {
            color: var(--patani-putih);
        }

        .navbar-patani .nav-link.active,
        .navbar-patani .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.18);
            border-radius: 0.5rem;
            color: var(--patani-putih);
        }

        /* Heading & kartu */
        .judul-patani {
            color: var(--patani-iced-denim);
            font-weight: 700;
        }

        .kartu-patani {
            background-color: var(--patani-putih);
            border: 1px solid rgba(87, 152, 215, 0.22);
            border-radius: 0.9rem;
            box-shadow: 0 3px 12px rgba(30, 41, 59, 0.05);
        }

        .kartu-lembut {
            background-color: var(--patani-frost);
            border: 1px solid rgba(87, 152, 215, 0.3);
            border-radius: 0.9rem;
        }

        .kartu-menu-stok {
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
            border: 2px solid transparent;
            text-decoration: none;
            color: var(--patani-teks-gelap);
        }

        .kartu-menu-stok:hover {
            transform: translateY(-4px);
            border-color: var(--patani-pistachio);
            box-shadow: 0 8px 20px rgba(87, 152, 215, 0.18);
            color: var(--patani-teks-gelap);
        }

        /* Override tombol Bootstrap 5 */
        .btn-primary,
        .btn-patani-utama {
            background-color: var(--patani-iced-denim);
            border-color: var(--patani-iced-denim);
            color: var(--patani-putih);
            font-weight: 600;
        }

        .btn-primary:hover,
        .btn-patani-utama:hover {
            background-color: var(--patani-denim-gelap);
            border-color: var(--patani-denim-gelap);
            color: var(--patani-putih);
        }

        .btn-pistachio {
            background-color: var(--patani-pistachio);
            border-color: var(--patani-pistachio);
            color: var(--patani-teks-gelap);
            font-weight: 600;
        }

        .btn-pistachio:hover {
            background-color: var(--patani-pistachio-gelap);
            border-color: var(--patani-pistachio-gelap);
            color: var(--patani-teks-gelap);
        }

        /* Header tabel lembut */
        .table-patani thead th {
            background-color: var(--patani-frost);
            color: var(--patani-teks-gelap);
            border-bottom: 2px solid rgba(87, 152, 215, 0.35);
            font-weight: 700;
            white-space: nowrap;
        }

        /* Badge status detektor pembusukan */
        .badge-aman {
            background-color: var(--patani-pistachio);
            color: var(--patani-teks-gelap);
            font-weight: 600;
        }

        .badge-mendekati {
            background-color: #F59E0B;
            color: #1E293B;
            font-weight: 600;
        }

        .badge-busuk {
            background-color: #DC2626;
            color: #FFFFFF;
            font-weight: 600;
        }

        .badge-role {
            background-color: var(--patani-pistachio);
            color: var(--patani-teks-gelap);
            font-weight: 600;
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-patani sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
                <i class="bi bi-flower1"></i>
                <span>Patani</span>
            </a>
            <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#menuPatani">
                <i class="bi bi-list fs-2"></i>
            </button>

            <div class="collapse navbar-collapse" id="menuPatani">
                <ul class="navbar-nav me-auto gap-1 mt-2 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link px-3 {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-house-door me-1"></i>Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 {{ request()->routeIs('stok.*') ? 'active' : '' }}" href="{{ route('stok.index') }}">
                            <i class="bi bi-box-seam me-1"></i>Stok Barang
                        </a>
                    </li>
                </ul>

                @auth
                <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                    <span class="navbar-text small d-none d-md-inline">
                        {{ auth()->user()->name }}
                    </span>
                    <span class="badge badge-role text-uppercase">
                        {{ auth()->user()->role }}
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-light fw-semibold">
                            <i class="bi bi-box-arrow-right me-1"></i>Keluar
                        </button>
                    </form>
                </div>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <div id="areaPesanGlobal"></div>
        @yield('content')
    </main>

    <!-- Bootstrap 5 JS & Axios CDN (Tanpa Node.js/npm) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios@1.7.7/dist/axios.min.js"></script>

    <script>
        // Konfigurasi global Axios untuk mengirim CSRF & Cookie session ke API Laravel
        const tokenCsrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
        axios.defaults.headers.common['Accept'] = 'application/json';
        if (tokenCsrf) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = tokenCsrf;
        }
        axios.defaults.withCredentials = true;

        window.PATANI = {
            peran: @json(auth()->user()->role ?? ''),
            adalahPetugas: @json(auth()->check() && auth()->user()->adalahPetugas()),

            tampilkanPesan(pesan, tipe = 'success', targetId = 'areaPesanGlobal') {
                const wadah = document.getElementById(targetId);
                if (!wadah) return;

                const kelasAlert = tipe === 'error' ? 'alert-danger' : (tipe === 'warning' ? 'alert-warning' : 'alert-success');
                wadah.innerHTML = `
                    <div class="alert ${kelasAlert} alert-dismissible fade show shadow-sm" role="alert">
                        ${pesan}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>`;
            },

            badgeStatus(status) {
                if (status === 'Kedaluwarsa/Busuk') {
                    return `<span class="badge badge-busuk">${status}</span>`;
                }
                if (status === 'Mendekati Busuk') {
                    return `<span class="badge badge-mendekati">${status}</span>`;
                }
                return `<span class="badge badge-aman">${status}</span>`;
            },

            formatAngka(nilai) {
                return Number(nilai ?? 0).toLocaleString('id-ID', { maximumFractionDigits: 2 });
            },

            ambilPesanError(error) {
                const res = error?.response?.data;
                if (res?.errors) {
                    const daftar = Object.values(res.errors).flat().join('<br>');
                    if (daftar) return `<strong>${res.message || 'Terjadi kesalahan.'}</strong><br>${daftar}`;
                }
                return res?.message || 'Terjadi kesalahan saat menghubungi server.';
            }
        };
    </script>
    @stack('scripts')
</body>
</html>
