<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - Jokovent Pixel Edition</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400..700&display=swap" rel="stylesheet">
    <style>
        :root {
            --background-image-url: url("{{ asset('images/bg2.gif') }}");
            --pixel-font: 'Pixelify Sans', sans-serif;
            --dark-text-color: #2c3e50; /* Warna teks gelap utama */
        }

        body {
            font-family: var(--pixel-font) !important;
            background-image: var(--background-image-url);
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: var(--dark-text-color);
            padding-top: 70px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        main.container {
            flex-grow: 1;
        }

        /* --- Navbar & Offcanvas --- */
        .navbar {
            font-family: var(--pixel-font) !important;
            background-color: rgba(0, 0, 0, 0.8) !important;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
            padding: 8px 0;
        }
        .navbar-brand, .navbar .nav-link {
            color: #ffffff !important;
        }
        .navbar-brand {
            font-size: 1.6rem;
            text-shadow: 1px 1px 0px rgba(0,0,0,0.7);
        }
        .navbar .nav-link {
            font-size: 1.1rem;
            text-transform: uppercase;
            transition: all 0.2s ease-in-out;
        }
        .navbar .nav-link.active,
        .navbar .nav-link:hover {
            color: #80d0ff !important;
            transform: scale(1.05);
        }
        .navbar-toggler {
            border-color: rgba(255,255,255,0.4);
        }
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
        
        .offcanvas {
             font-family: var(--pixel-font);
             background-color: rgba(0,0,0,0.95) !important;
             color: white;
             border-right: 2px solid rgba(255,255,255,0.2);
        }
        .offcanvas .nav-link {
            font-size: 1.2rem;
            padding: 0.75rem 1rem;
            color: rgba(255, 255, 255, 0.8);
        }
        .offcanvas .nav-link:hover, .offcanvas .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border-radius: 0px;
        }
        .offcanvas .btn-link {
             color: #ff6b6b !important;
             text-align: left;
             width: 100%;
        }

        /* --- Profile Dropdown --- */
        .profile-dropdown .dropdown-toggle::after {
            display: none;
        }
        .profile-circle-navbar {
            width: 36px;
            height: 36px;
            background-color: #fff;
            color: #343a40;
            border-radius: 0px;
            border: 1px solid #343a40;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.1em;
            overflow: hidden;
        }
        .profile-circle-navbar img {
            width: 100%; height: 100%; object-fit: cover;
        }
        .dropdown-menu {
            font-family: var(--pixel-font) !important;
            border-radius: 0px !important;
            border: 1px solid rgba(255,255,255,0.3) !important;
        }
        .dropdown-menu-dark .dropdown-item {
            color: #e9ecef;
        }
        .dropdown-menu-dark .dropdown-item:hover,
        .dropdown-menu-dark .dropdown-item:focus {
             background-color: #495057;
             color: white;
        }
        .dropdown-item svg {
             margin-right: 0.75rem;
             vertical-align: text-bottom;
        }

        /* --- Main Content "Kontak" --- */
        .content-section {
            background-color: rgba(255, 255, 255, 0.85);
            padding: 35px;
            border-radius: 0px;
            border: 1px solid rgba(0, 0, 0, 0.15);
            color: var(--dark-text-color);
        }
        .content-section h1 {
            font-size: 2.5rem;
            color: var(--dark-text-color);
            text-transform: uppercase;
            margin-bottom: 25px;
            font-weight: bold;
        }
        
        .contact-item {
            margin-bottom: 25px;
        }
        .contact-item h3 {
            font-size: 1.5rem;
            color: #0056b3;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .contact-item h3 svg {
            margin-right: 10px;
        }
        .contact-item a {
            font-size: 1.2rem;
            color: var(--dark-text-color);
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            padding: 8px 15px;
            border: 2px solid var(--dark-text-color);
            transition: all 0.2s ease;
        }
        .contact-item a:hover {
            background-color: var(--dark-text-color);
            color: white;
        }

        /* --- Footer --- */
        .footer {
            background-color: rgba(0, 0, 0, 0.8);
            color: #aaa;
            padding: 20px 0;
            text-align: center;
            margin-top: 40px;
            border-top: 2px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body>
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasMenu" aria-labelledby="offcanvasMenuLabel">
        <div class="offcanvas-header border-bottom border-secondary">
            <h5 class="offcanvas-title" id="offcanvasMenuLabel">Jokovent Menu</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('pengguna.dashboard') ? 'active' : '' }}" href="{{ route('pengguna.dashboard') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('pengguna.tentang_kami') ? 'active' : '' }}" href="{{ route('pengguna.tentang_kami') }}">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('pengguna.cara_ikut') ? 'active' : '' }}" href="{{ route('pengguna.cara_ikut') }}">Cara Ikut</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('pengguna.kontak') ? 'active' : '' }}" href="{{ route('pengguna.kontak') }}">Kontak</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><h6 class="dropdown-header text-muted">{{ $pengguna->nama ?? 'Pengguna' }}</h6></li>
                <li><a class="nav-link" href="{{ route('pengguna.profile') }}">Profile</a></li>
                <li><a class="nav-link" href="{{ route('pengguna.riwayat_pendaftaran') }}">Riwayat Pendaftaran</a></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-link nav-link ps-0" style="color: #ff6b6b !important;">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu" aria-controls="offcanvasMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <a class="navbar-brand" href="{{ route('pengguna.dashboard') }}">Jokovent</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav mx-auto d-none d-lg-flex">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('pengguna.dashboard') ? 'active' : '' }}" href="{{ route('pengguna.dashboard') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('pengguna.tentang_kami') ? 'active' : '' }}" href="{{ route('pengguna.tentang_kami') }}">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('pengguna.cara_ikut') ? 'active' : '' }}" href="{{ route('pengguna.cara_ikut') }}">Cara Ikut</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('pengguna.kontak') ? 'active' : '' }}" href="{{ route('pengguna.kontak') }}">Kontak</a></li>
                </ul>
            </div>
            <div class="d-flex align-items-center ms-lg-auto">
                <div class="dropdown">
                    <button class="btn btn-link p-0 text-white me-2" type="button" id="profileMenuDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-list" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5"/></svg>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end text-small shadow" aria-labelledby="profileMenuDropdown">
                        <li><h6 class="dropdown-header">{{ $pengguna->nama ?? 'Pengguna' }}</h6></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('pengguna.profile') }}"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16"><path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/><path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/></svg> Profile</a></li>
                        <li><a class="dropdown-item" href="{{ route('pengguna.riwayat_pendaftaran') }}"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-clock-history" viewBox="0 0 16 16"><path d="M8.515 1.019A7 7 0 0 0 8 1V0a8 8 0 0 1 .585 15.981zm.952 14.938c-.5.054-.99.117-1.48.18A8 8 0 0 1 0 8a8 8 0 0 1 7.584-7.999h.889c.266.085.526.18.78.285z"/><path d="M13.443 12.585A6.5 6.5 0 1 0 6.5 2.404v-.777a.5.5 0 0 1 .834-.37l2.88 2.304a.5.5 0 0 1 0 .75l-2.88 2.304a.5.5 0 0 1-.834-.37v-.777A6.5 6.5 0 0 0 13.443 12.585Z"/></svg> Riwayat</a></li>
                        <li><form action="{{ route('logout') }}" method="POST"><button type="submit" class="dropdown-item" style="color: #ff6b6b !important;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-right" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0z"/><path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z"/></svg> Logout</button></form></li>
                    </ul>
                </div>
                <div class="profile-circle-navbar" title="{{ $pengguna->nama ?? 'Pengguna' }}">
                     @if($pengguna && $pengguna->profile_picture)
                        <img src="{{ asset('storage/' . $pengguna->profile_picture) }}" alt="Profile">
                    @else
                        {{ strtoupper(substr($pengguna->nama ?? 'P', 0, 1)) }}
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <main class="container mt-4">
        <div class="content-section">
            <h1 class="text-center">Hubungi Kami</h1>
            <p class="lead text-center mb-5">
                Punya pertanyaan atau butuh bantuan? Jangan ragu untuk menghubungi kami melalui saluran di bawah ini.
            </p>
            
            <div class="row text-center">
                <div class="col-md-6 contact-item">
                    <h3>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-telephone-fill" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.28 1.465l-2.088 2.088a12.18 12.18 0 0 0 5.626 5.626l2.088-2.088c.49-.165 1.042-.048 1.465.28l2.298 1.798a1.745 1.745 0 0 1 .163 2.611l-1.034 1.034a1.076 1.076 0 0 1-1.416-.164l-2.042-2.042a.58.58 0 0 0-.828 0l-1.414 1.414a.5.5 0 0 1-.707 0l-3.536-3.536a.5.5 0 0 1 0-.707l1.414-1.414a.58.58 0 0 0 0-.828L2.05 1.945a1.076 1.076 0 0 1-.164-1.416z"/></svg>
                        Admin (WA)
                    </h3>
                    <a href="https://wa.me/6281229520024" target="_blank">+62 812-295-200-24</a>
                </div>
                <div class="col-md-6 contact-item">
                    <h3>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-instagram" viewBox="0 0 16 16"><path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8s.01 2.444.048 3.297c.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.445.01 10.173 0 8 0zm0 1.442c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.282.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.282.11-.705.24-1.485.276-.843.038-1.096.047-3.232.047s-2.389-.009-3.232-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.231s.008-2.389.046-3.232c.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.281-.11.705-.24 1.485-.276.843-.038 1.096-.047 3.232-.047z"/><path d="M8 12.152a4.152 4.152 0 1 1 0-8.304 4.152 4.152 0 0 1 0 8.304zm0-6.865a2.713 2.713 0 1 0 0 5.426 2.713 2.713 0 0 0 0-5.426z"/><path d="M12.949 3.551a1.2 1.2 0 1 1-2.4 0 1.2 1.2 0 0 1 2.4 0z"/></svg>
                        Instagram
                    </h3>
                    <a href="https://www.instagram.com/toriqaef" target="_blank">@toriqaef</a>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; {{ date('Y') }} Jokovent. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>