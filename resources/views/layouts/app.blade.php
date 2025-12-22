<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="PPID Portal - Pejabat Pengelola Informasi dan Dokumentasi untuk penyediaan informasi publik yang transparan">
    <meta name="keywords" content="PPID, Informasi Publik, Transparan, Portal">
    <title>@yield('title') - PPID Portal</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/apple-touch-icon.png') }}">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- Main CSS -->
    @vite(['resources/css/app.css'])

    @yield('additional-css')
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('public.landing') }}">
                <img src="{{ asset('assets/images/Logo-putih-PPID-400x185.png') }}" alt="PPID Portal Logo"
                    class="logo-img">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.landing') ? 'active' : '' }}"
                            href="{{ route('public.landing') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.news.*') ? 'active' : '' }}"
                            href="{{ route('public.news.index') }}">Berita</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('public.information.*') ? 'active' : '' }}"
                            href="#" id="informasiDropdown" role="button" data-bs-toggle="dropdown">
                            Informasi Publik
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="informasiDropdown">
                            <li><a class="dropdown-item"
                                    href="{{ route('public.information.index', 'berkala') }}">Informasi Berkala</a>
                            </li>
                            <li><a class="dropdown-item"
                                    href="{{ route('public.information.index', 'setiap_saat') }}">Informasi Setiap
                                    Saat</a></li>
                            <li><a class="dropdown-item"
                                    href="{{ route('public.information.index', 'serta_merta') }}">Informasi Serta
                                    Merta</a></li>
                            <li><a class="dropdown-item"
                                    href="{{ route('public.information.index', 'dikecualikan') }}">Informasi
                                    Dikecualikan</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.about') ? 'active' : '' }}"
                            href="{{ route('public.about') }}">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.contact') ? 'active' : '' }}"
                            href="{{ route('public.contact') }}">Kontak</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-3">
                <div class="col-md-4 mb-2">
                    <h5>Tentang PPID Portal</h5>
                    <p>Portal Pejabat Pengelola Informasi dan Dokumentasi untuk penyediaan informasi publik yang
                        transparan dan dapat diakses oleh masyarakat luas.</p>
                </div>
                <div class="col-md-4 mb-2">
                    <h5>Menu Cepat</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('public.news.index') }}">Berita Terbaru</a></li>
                        <li><a href="{{ route('public.information.index', 'berkala') }}">Informasi Berkala</a></li>
                        <li><a href="{{ route('public.information.index', 'setiap_saat') }}">Informasi Setiap Saat</a>
                        </li>
                        <li><a href="{{ route('public.events.index') }}">Event Kota</a></li>
                        <li><a href="{{ route('public.services.index') }}">Layanan Publik</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-2">
                    <h5>Hubungi Kami</h5>
                    <p>
                        <i class="bi bi-telephone"></i> +62 xxx xxxx xxxx<br>
                        <i class="bi bi-envelope"></i> info@ppid.gov.id<br>
                        <i class="bi bi-geo-alt"></i> Alamat Kantor
                    </p>
                </div>
            </div>
            <hr class="bg-secondary">
            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="mb-0">&copy; {{ date('Y') }} PPID Portal. Semua Hak Dilindungi.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('additional-js')
</body>

</html>
