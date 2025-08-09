<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Jokovent Pixel Edition</title>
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
            color: #ffffff; /* Default warna teks putih (untuk elemen di luar container terang) */
            padding-top: 70px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        main.container {
            flex-grow: 1;
        }

        /* --- Navbar & Offcanvas (Tetap Gelap) --- */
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

        /* --- KONTEN "TENTANG KAMI" DIUBAH JADI PUTIH TRANSPARAN --- */
        .content-section {
            background-color: rgba(255, 255, 255, 0.85); /* Latar belakang putih transparan */
            padding: 35px;
            border-radius: 0px;
            border: 1px solid rgba(0, 0, 0, 0.15); /* Border gelap tipis */
            color: var(--dark-text-color); /* Warna teks default di dalam container ini menjadi gelap */
        }
        .content-section h1 {
            font-size: 2.5rem;
            color: var(--dark-text-color); /* Warna judul gelap */
            text-transform: uppercase;
            text-shadow: none; /* Hapus shadow karena tidak perlu di background terang */
            margin-bottom: 20px;
            font-weight: bold;
        }
        .content-section h3 {
            font-size: 1.5rem;
            color: #0056b3; /* Warna sub-judul biru gelap */
            margin-top: 30px;
            margin-bottom: 15px;
            border-bottom: 1px solid rgba(0,0,0,0.1); /* Garis bawah gelap tipis */
            padding-bottom: 10px;
            font-weight: bold;
        }
        .content-section p {
            font-size: 1.1rem;
            line-height: 1.7;
            text-align: justify;
            color: #34495e; /* Warna paragraf sedikit lebih lembut dari judul */
        }

        /* --- Footer (Tetap Gelap) --- */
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
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('penyelenggara.dashboard') ? 'active' : '' }}" href="{{ route('penyelenggara.dashboard') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('penyelenggara.tentang_kami') ? 'active' : '' }}" href="{{ route('penyelenggara.tentang_kami') }}">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('penyelenggara.kontak') ? 'active' : '' }}" href="{{ route('penyelenggara.kontak') }}">Kontak</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><h6 class="dropdown-header">{{ $organizer->username ?? 'Penyelenggara' }}</h6></li>
                    <li><a class="nav-link" href="{{ route('pengguna.profile') }}">Profile</a></li>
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
                    <li class="nav-item"><a class="nav-link" href="{{ route('penyelenggara.dashboard') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link active" href="{{ route('penyelenggara.tentang_kami') }}">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('penyelenggara.kontak') }}">Kontak</a></li>
                </ul>
            </div>
            
            <div class="d-flex align-items-center ms-lg-auto">
                <div class="dropdown">
                    <button class="btn btn-link p-0 text-white me-2" type="button" id="profileMenuDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-list" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5"/>
                        </svg>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end text-small shadow" aria-labelledby="profileMenuDropdown">
                        <li><h6 class="dropdown-header">{{ $organizer->nama ?? ($organizer->username ?? 'Penyelenggara') }}</h6></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('penyelenggara.profile') }}"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16"><path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/><path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/></svg> Profile</a></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline w-100">
                                @csrf
                                <button type="submit" class="dropdown-item" style="color: #ff6b6b !important;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-right" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0z"/><path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z"/></svg> Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
                <div class="profile-circle-navbar" title="{{ $organizer->nama ?? ($organizer->username ?? 'Penyelenggara') }}">
                    @if($organizer && $organizer->profile_picture)
                        <img src="{{ asset('storage/' . $organizer->profile_picture) }}" alt="Profile">
                    @else
                        {{ strtoupper(substr($organizer->nama ?? $organizer->username ?? 'PN', 0, 2)) }}
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <main class="container mt-4">
        <div class="content-section">
            <h1 class="text-center">Tentang Jokovent</h1>
            <p>
                Selamat datang di Jokovent, platform terdepan yang didedikasikan untuk menyelenggarakan dan mempromosikan berbagai event serta kompetisi di seluruh Indonesia. Kami lahir dari semangat untuk menciptakan sebuah wadah di mana kreativitas, inovasi, dan bakat dapat bertemu, berkembang, dan diapresiasi.
            </p>
            <h3>Misi Kami</h3>
            <p>
                Misi kami adalah memberdayakan individu dan komunitas dengan menyediakan akses mudah ke berbagai acara berkualitas. Dari kompetisi coding, turnamen e-sports, festival seni, hingga seminar edukatif, Jokovent berkomitmen untuk menjadi jembatan antara para talenta dengan kesempatan mereka untuk bersinar.
            </p>
            <h3>Visi Kami</h3>
            <p>
                Kami bercita-cita menjadi ekosistem event terbesar dan paling terpercaya di Indonesia, tempat di mana setiap orang dapat menemukan, mengikuti, atau bahkan menciptakan acara impian mereka dengan mudah dan efisien. Kami percaya bahwa setiap event adalah sebuah cerita, dan kami ingin membantu Anda menulis cerita sukses Anda.
            </p>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; {{ date('Y') }} Jokovent. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html