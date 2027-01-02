<style>
    :root {
        --patani-sidebar-width: clamp(10rem, 16vw, 16rem);
    }

    .patani-sidebar {
        box-sizing: border-box;
        display: flex;
        width: 100%;
        min-width: 0;
        flex-direction: column;
        gap: 1.5rem;
        padding: 1.25rem;
        background-color: #5798D7;
        color: #FFFFFF;
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
    }

    .patani-sidebar-brand {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        color: #FFFFFF;
        font-size: 1.2rem;
        font-weight: 700;
        text-decoration: none;
    }

    .patani-sidebar-mark {
        display: grid;
        width: 2.6rem;
        height: 2.6rem;
        flex: 0 0 auto;
        place-items: center;
        border-radius: 0.8rem;
        background-color: #B9C255;
        color: #244761;
        font-size: 0.9rem;
        font-weight: 800;
    }

    .patani-sidebar-nav {
        display: flex;
        flex: 1;
        flex-direction: column;
        gap: 0.35rem;
    }

    .patani-sidebar-link,
    .patani-sidebar-cta {
        display: block;
        border-radius: 0.6rem;
        padding: 0.75rem;
        color: #FFFFFF;
        font-weight: 600;
        text-decoration: none;
    }

    .patani-sidebar-link:hover,
    .patani-sidebar-link.active {
        background-color: rgb(255 255 255 / 18%);
        color: #FFFFFF;
    }

    .patani-sidebar-cta {
        margin-top: auto;
        border-radius: 999px;
        background-color: #B9C255;
        color: #244761;
        text-align: center;
    }

    .patani-sidebar-cta:hover {
        background-color: #A3AC40;
        color: #244761;
    }

    .patani-sidebar-account {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: center;
        gap: 0.5rem;
        border-top: 1px solid rgb(255 255 255 / 24%);
        padding-top: 1rem;
    }

    .patani-sidebar-name {
        min-width: 0;
        overflow-wrap: anywhere;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .patani-sidebar-role {
        border-radius: 999px;
        padding: 0.25rem 0.5rem;
        background-color: #B9C255;
        color: #244761;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
    }

    .patani-sidebar-account form {
        grid-column: 1 / -1;
    }

    .patani-sidebar-logout {
        width: 100%;
        border: 0;
        border-radius: 0.6rem;
        padding: 0.65rem 0.75rem;
        background-color: #FFFFFF;
        color: #244761;
        font-weight: 600;
    }

    @media (min-width: 992px) {
        body.app-with-sidebar {
            margin: 0;
            padding-left: var(--patani-sidebar-width);
        }

        body.app-with-sidebar > .patani-sidebar {
            position: fixed;
            z-index: 1030;
            inset: 0 auto 0 0;
            width: var(--patani-sidebar-width);
            height: 100vh;
        }

        .pertanian-shell > .patani-sidebar {
            position: sticky;
            top: 0;
            width: auto;
            height: 100vh;
            align-self: start;
        }
    }

    @media (max-width: 991.98px) {
        body.app-with-sidebar {
            margin: 0;
        }

        .patani-sidebar {
            gap: 0.75rem;
            padding: 0.75rem 1rem;
        }

        .patani-sidebar-brand {
            margin-right: auto;
        }

        .patani-sidebar-nav {
            flex: 1 0 100%;
            flex-direction: row;
            flex-wrap: wrap;
            gap: 0.25rem;
        }

        .patani-sidebar-link {
            padding: 0.5rem 0.65rem;
        }

        .patani-sidebar-cta {
            margin-top: 0;
        }

        .patani-sidebar-account {
            flex: 1 0 100%;
            display: flex;
            flex-wrap: wrap;
        }

        .patani-sidebar-account form {
            flex: 1 0 100%;
        }
    }
</style>

<aside class="patani-sidebar" aria-label="Navigasi Patani">
    <a class="patani-sidebar-brand" href="{{ route('beranda.pertanian') }}">
        <span class="patani-sidebar-mark">PN</span>
        <span>Patani</span>
    </a>

    <nav class="patani-sidebar-nav" aria-label="Menu utama">
        <a class="patani-sidebar-link {{ request()->routeIs('beranda.pertanian') ? 'active' : '' }}" href="{{ route('beranda.pertanian') }}">
            Beranda
        </a>
        @auth
            <a class="patani-sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                Dashboard
            </a>
        @endauth
        <a class="patani-sidebar-link {{ request()->routeIs('stok.*') ? 'active' : '' }}" href="{{ route('stok.index') }}">
            Stok Barang
        </a>
        <a class="patani-sidebar-link {{ request()->routeIs('kontak.*') ? 'active' : '' }}" href="{{ route('kontak.index') }}">
            Kontak
        </a>
        <a class="patani-sidebar-link {{ request()->routeIs('expired.*') ? 'active' : '' }}" href="{{ route('expired.index') }}">
            Expired
        </a>
        <a class="patani-sidebar-link {{ request()->routeIs('profil_petani.*') ? 'active' : '' }}" href="{{ route('profil_petani.index') }}">
            Profil Petani
        </a>
        <a class="patani-sidebar-cta" href="{{ route('beranda.pertanian') }}#komoditas">Pantau Stok</a>
    </nav>

    @auth
        <div class="patani-sidebar-account">
            <span class="patani-sidebar-name">{{ auth()->user()->name }}</span>
            <span class="patani-sidebar-role">{{ auth()->user()->role }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="patani-sidebar-logout">Keluar</button>
            </form>
        </div>
    @endauth
</aside>
