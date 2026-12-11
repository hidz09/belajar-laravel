<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Udacoding Academy</a>
        <ul class="navbar-nav ms-auto flex-row gap-3">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('home') ? 'active fw-bold' : '' }}"
                   href="{{ route('home') }}">Beranda</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('tentang') ? 'active fw-bold' : '' }}"
                   href="{{ route('tentang') }}">Tentang</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('kelas.*') ? 'active fw-bold' : '' }}"
                   href="{{ route('kelas.index') }}">Kelas</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('artikel.*') ? 'active fw-bold' : '' }}"
                   href="{{ route('artikel.index') }}">Artikel</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('kontak') ? 'active fw-bold' : '' }}"
                   href="{{ route('kontak') }}">Kontak</a>
            </li>
        </ul>
    </div>
</nav>