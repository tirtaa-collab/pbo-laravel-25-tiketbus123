<ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

    <li class="nav-item">
        <a class="nav-link" href="{{ route('home') }}">
            Beranda
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('home') }}#jadwal">
            Cari Tiket
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('home') }}#tentang">
            Tentang Kami
        </a>
    </li>

    @guest
        <li class="nav-item mt-2 mt-lg-0">
            <a href="{{ route('login') }}"
               class="btn btn-orange rounded-pill px-4">
                Login
            </a>
        </li>
    @else
        <li class="nav-item">
            <span class="nav-link">
                Halo, {{ auth()->user()->name }}
            </span>
        </li>

        <li class="nav-item mt-2 mt-lg-0">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="btn btn-orange rounded-pill px-4">
                    Logout
                </button>
            </form>
        </li>
    @endguest

</ul>
