<div class="navbar-wrap">
    <nav class="navbar-main navbar navbar-expand-lg" id="mainNavbar">
        <div class="container-fluid px-2">
            <a class="navbar-brand d-flex align-items-center gap-2 me-4" href="{{ route('home') }}">
                <img src="{{ asset('assets/images/logo/logo.png') }}" alt="Logo HIMASIKOM" style="width:40px;height:40px;">
                <div>
                    <span class="brand-name">HIMASIKOM</span>
                    <span class="brand-sub d-none d-lg-block">Universitas Raharja</span>
                </div>
            </a>

            <button class="navbar-toggler border-0 shadow-none ms-auto me-2" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navMenu"
                    aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            Beranda
                        </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('about.*') ? 'active' : '' }}"
                           href="{{ route('about.index') }}" role="button" data-bs-toggle="dropdown">
                            Tentang
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('about.index') }}"><i class="bi bi-building"></i>Profil Organisasi</a></li>
                            <li><a class="dropdown-item" href="{{ route('about.visi-misi') }}"><i class="bi bi-flag"></i>Visi & Misi</a></li>
                            <li><a class="dropdown-item" href="{{ route('about.struktur-organisasi') }}"><i class="bi bi-diagram-3"></i>Struktur Organisasi</a></li>
                            <li><a class="dropdown-item" href="{{ route('about.sejarah') }}"><i class="bi bi-clock-history"></i>Sejarah</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('events.*', 'programs.*', 'prestasi.*', 'news.*') ? 'active' : '' }}"
                           href="{{ route('events.index') }}" role="button" data-bs-toggle="dropdown">Informasi</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('events.index') }}"><i class="bi bi-calendar-event"></i>Event</a></li>
                            <li><a class="dropdown-item" href="{{ route('programs.index') }}"><i class="bi bi-kanban"></i>Program Kerja</a></li>
                            <li><a class="dropdown-item" href="{{ route('prestasi.index') }}"><i class="bi bi-trophy"></i>Prestasi</a></li>
                            <li><a class="dropdown-item" href="{{ route('news.index') }}"><i class="bi bi-newspaper"></i>Berita</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}" href="{{ route('projects.index') }}">
                            Project
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('gallery.*') ? 'active' : '' }}" href="{{ route('gallery.index') }}">
                            Galeri
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact.*') ? 'active' : '' }}" href="{{ route('contact.index') }}">
                            Kontak
                        </a>
                    </li>
                </ul>

                <a class="btn-portal-nav ms-lg-3" href="{{ route('events.index') }}">
                    Daftar Event
                </a>
            </div>
        </div>
    </nav>
</div>
