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
            <div class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <a class="nav-link {{ request()->routeIs('beranda.pertanian') ? 'active fw-bold' : '' }}" href="{{ route('beranda.pertanian') }}">Beranda</a>
                <a class="nav-link {{ request()->routeIs('stok.*') ? 'active fw-bold' : '' }}" href="{{ route('stok.index') }}">Stok_barang</a>
                <a class="nav-link {{ request()->routeIs('kontak.*') ? 'active fw-bold' : '' }}" href="{{ route('kontak.index') }}">Kontak</a>
                <a class="nav-link {{ request()->routeIs('expired.*') ? 'active fw-bold' : '' }}" href="{{ route('expired.index') }}">Expired</a>
                <a class="nav-link {{ request()->routeIs('profil_petani.*') ? 'active fw-bold' : '' }}" href="{{ route('profil_petani.index') }}">Profil_petani</a>
                <a class="btn btn-palette ms-lg-2" href="{{ route('beranda.pertanian') }}#komoditas">Pantau Stok</a>
            </div>
        </div>
    </div>
</nav>
