<header class="container-xl pt-4 pb-3">
    <nav class="navbar navbar-expand">
        <div class="container-fluid px-2">
            <a class="navbar-brand text-white fw-bolder fs-2" href="{{ auth()->check() ? route('dashboard') : route('beranda') }}">
                PACU!
            </a>

            <ul class="navbar-nav ms-auto align-items-center gap-3 gap-md-4 flex-wrap">
                @auth
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link text-white fw-semibold {{ request()->routeIs('dashboard') ? 'text-decoration-underline' : '' }}">
                            Leaderboard
                        </a>
                    </li>

                    @if (Auth::user()->id_role == 1)
                        <li class="nav-item">
                            <a href="{{ route('pegawai.index') }}" class="nav-link text-white fw-semibold {{ request()->is('pegawai*') ? 'text-decoration-underline' : '' }}">
                                Manajemen &amp; Status Pegawai
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('verifikasi.index') }}" class="nav-link text-white fw-semibold {{ request()->is('verifikasi*') ? 'text-decoration-underline' : '' }}">
                                Verifikasi
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white fw-semibold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Lainnya
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item {{ request()->is('kategori*') ? 'active' : '' }}" href="{{ route('kategori.index') }}">Kategori Properti</a></li>
                                <li><a class="dropdown-item {{ request()->is('aturan-poin*') ? 'active' : '' }}" href="{{ route('aturan-poin.index') }}">Aturan Poin</a></li>
                                <li><a class="dropdown-item {{ request()->is('banding*') ? 'active' : '' }}" href="{{ route('banding.index') }}">Banding</a></li>
                                <li><a class="dropdown-item {{ request()->is('periode*') ? 'active' : '' }}" href="{{ route('periode.index') }}">Tutup Periode</a></li>
                                <li><a class="dropdown-item {{ request()->is('klaim-reward*') ? 'active' : '' }}" href="{{ route('klaim.index') }}">Klaim Reward</a></li>
                                <li><a class="dropdown-item {{ request()->is('laporan*') ? 'active' : '' }}" href="{{ route('laporan.rekap') }}">Laporan Rekap</a></li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('progress.create') }}" class="nav-link text-white fw-semibold {{ request()->is('progress*') ? 'text-decoration-underline' : '' }}">
                                Input
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('history.index') }}" class="nav-link text-white fw-semibold {{ request()->is('history*') ? 'text-decoration-underline' : '' }}">
                                History
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('reward.index') }}" class="nav-link text-white fw-semibold {{ request()->is('reward*') ? 'text-decoration-underline' : '' }}">
                                Reward
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('kategori.index') }}" class="nav-link text-white fw-semibold {{ request()->is('kategori*') ? 'text-decoration-underline' : '' }}">
                                Kategori
                            </a>
                        </li>
                    @endif

                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-light btn-sm rounded-pill px-3 fw-semibold text-warning">
                                Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a href="{{ route('beranda') }}" class="nav-link text-white fw-semibold text-decoration-underline">Leaderboard</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="nav-link text-white fw-semibold">Log In</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('register') }}" class="btn btn-light btn-sm rounded-pill px-3 fw-semibold text-warning">Sign Up</a>
                    </li>
                @endauth
            </ul>
        </div>
    </nav>
</header>
