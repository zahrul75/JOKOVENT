<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lomba Kategori: {{ $kategori }} - Jokovent Pixel Edition</title>
    
    {{-- Link Font dan Bootstrap CSS dari CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400..700&display=swap" rel="stylesheet">
    
    {{-- Semua CSS Kustom "Pixel Edition" Diletakkan di Sini --}}
    <style>
        :root {
            --background-image-url: url("{{ asset('images/bg12.gif') }}"); /* Ganti jika perlu background lain */
            --pixel-font: 'Pixelify Sans', sans-serif;
            --dark-text-color: #2c3e50;
            --light-text-color: #f0f0f0;
            --pixel-border-color: rgba(0, 0, 0, 0.1);
            --accent-color: #80d0ff;
            --danger-color: #ff6b6b;
            --card-bg-transparent: rgba(255, 255, 255, 0.8);
            --navbar-bg: rgba(0, 0, 0, 0.85);
            --offcanvas-bg: rgba(0,0,0,0.95);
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

        /* --- Navbar & Offcanvas Pixel Style --- */
        .navbar {
            font-family: var(--pixel-font) !important;
            background-color: var(--navbar-bg) !important;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
            padding: 8px 0;
        }
        .navbar-brand {
            color: #ffffff !important;
            font-size: 1.6rem;
            text-shadow: 1px 1px 0px rgba(0,0,0,0.7);
        }
        .navbar .nav-link {
            color: #ffffff !important;
            font-size: 1.1rem;
            text-transform: uppercase;
            transition: all 0.2s ease-in-out;
        }
        .navbar .nav-link.active,
        .navbar .nav-link:hover {
            color: var(--accent-color) !important;
            transform: scale(1.05);
        }
        .navbar-toggler {
            border-color: rgba(255,255,255,0.4);
            border-radius: 0px;
        }
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
        
        .offcanvas {
             font-family: var(--pixel-font);
             background-color: var(--offcanvas-bg) !important;
             color: var(--light-text-color);
             border-right: 2px solid rgba(255,255,255,0.2);
        }
        .offcanvas-header { border-bottom: 1px solid rgba(255,255,255,0.1); }
        .offcanvas-title { color: var(--light-text-color); font-weight: bold; }
        .offcanvas .nav-link { font-size: 1.2rem; padding: 0.75rem 1rem; color: rgba(255, 255, 255, 0.8); }
        .offcanvas .nav-link:hover, .offcanvas .nav-link.active { background-color: rgba(255, 255, 255, 0.1); color: var(--light-text-color); border-radius: 0px; }
        .offcanvas .btn-link { color: var(--danger-color) !important; text-align: left; width: 100%; border-radius: 0px; padding-left:1rem; }
        .offcanvas .nav-link svg, .offcanvas .btn-link svg { margin-right: 0.75rem; vertical-align: middle; }

        /* --- Profile Dropdown & Circle --- */
        .profile-circle-navbar { width: 36px; height: 36px; background-color: #fff; color: var(--dark-text-color); border-radius: 0px; border: 1px solid var(--dark-text-color); display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.1em; overflow: hidden; }
        .profile-circle-navbar img { width: 100%; height: 100%; object-fit: cover; }
        .dropdown-menu { font-family: var(--pixel-font) !important; border-radius: 0px !important; border: 1px solid rgba(255,255,255,0.3) !important; background-color: var(--navbar-bg); width: 280px; /* Atur lebar dropdown */ }
        .dropdown-menu-dark .dropdown-item { color: var(--light-text-color); }
        .dropdown-menu-dark .dropdown-item:hover, .dropdown-menu-dark .dropdown-item:focus { background-color: rgba(255,255,255,0.15); color: var(--accent-color); }
        .dropdown-menu-dark .dropdown-item.active { background-color: rgba(255,255,255,0.2); color: var(--accent-color); }
        .dropdown-item svg { margin-right: 0.75rem; vertical-align: text-bottom; }
        
        /* --- Content Containers & Cards --- */
        .content-section {
            background-color: var(--card-bg-transparent);
            border-radius: 0px;
            border: 2px solid var(--pixel-border-color);
            padding: 30px;
            margin-bottom: 30px;
        }
        .content-section h4 {
            font-family: var(--pixel-font);
            color: var(--dark-text-color);
            text-transform: uppercase;
            font-weight: bold;
        }
        .lomba-card {
            background-color: rgba(255, 255, 255, 0.7);
            border: 1px solid rgba(0,0,0,0.1);
            border-radius: 0px;
            padding: 15px;
            margin-bottom: 20px;
            text-align: center;
            transition: background-color 0.2s ease, transform 0.2s ease-out; 
        }
        .lomba-card:hover {
            background-color: rgba(255, 255, 255, 0.9);
            transform: scale(1.03);
            z-index: 10;
        }
        .lomba-card .gambar {
            height: 200px;
            background-color: #e9ecef;
            border-radius: 0px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden; 
        }
        .lomba-card .gambar img {
            width: 100%;
            height: 100%; 
            object-fit: contain;
        }
        .lomba-card h6 {
            color: var(--dark-text-color);
            font-size: 1.1rem;
            text-transform: uppercase;
        }
        .lomba-card .text-muted {
             color: #6c757d !important;
        }
        .lomba-card .btn {
            font-family: var(--pixel-font);
            border-radius: 0px;
            text-transform: uppercase;
            background-color: var(--dark-text-color);
            border-color: var(--dark-text-color);
            color: #ffffff;
            font-weight: bold;
        }
         .lomba-card .btn:hover {
             background-color: #000;
             border-color: #000;
         }

        /* --- Footer --- */
        .footer {
            background-color: var(--navbar-bg);
            color: #aaa;
            padding: 20px 0;
            text-align: center;
            margin-top: auto;
            border-top: 2px solid rgba(255, 255, 255, 0.2);
        }
        .alert { border-radius: 0px; font-family: var(--pixel-font); }
        .pagination { --bs-pagination-border-radius: 0; } /* Pagination tanpa radius */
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
                <li><hr class="dropdown-divider bg-secondary"></li>
                <li><h6 class="dropdown-header text-muted ps-3">{{ $pengguna->nama ?? 'Pengguna' }}</h6></li>
                <li><a class="nav-link {{ request()->routeIs('pengguna.profile') ? 'active' : '' }}" href="{{ route('pengguna.profile') }}">Profile</a></li>
                <li><a class="nav-link {{ request()->routeIs('pengguna.riwayat_pendaftaran') ? 'active' : '' }}" href="{{ route('pengguna.riwayat_pendaftaran') }}">Riwayat Pendaftaran</a></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST"> @csrf
                        <button type="submit" class="btn btn-link nav-link ps-3" style="color: var(--danger-color) !important;">
                            <svg ...></svg> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>

    {{-- Contoh Navbar (kerangka) --}}
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid">
            {{-- Isi lengkap Navbar dari dashboard Anda, pastikan variabel $pengguna digunakan --}}
        </div>
    </nav>

    <main class="container mt-4">
        <div class="content-section">
            {{-- Judul Halaman Dinamis --}}
            <h4 class="mb-4 text-center">Lomba Kategori: <span style="color: #0056b3;">{{ $kategori }}</span></h4>
            
            <div class="row">
                @forelse ($lombaList as $lomba)
                    <div class="col-lg-4 col-md-6">
                        <div class="lomba-card">
                            <div class="gambar">
                                @if ($lomba->gambar)
                                    <img src="{{ asset('storage/' . $lomba->gambar) }}" alt="{{ $lomba->nama_lomba }}">
                                @else
                                    <div style="width:100%; height:100%; background-color:#e0e0e0; display:flex; align-items:center; justify-content:center;">
                                        <span>Gambar</span>
                                    </div>
                                @endif
                            </div>
                            <h6>{{ $lomba->nama_lomba }}</h6>
                            <p class="text-muted">{{ $lomba->kategori_lomba }}</p>
                            <a href="{{ route('pengguna.pendaftaran_lomba.form', ['id_lomba' => $lomba->id_lomba]) }}" class="btn btn-dark btn-sm mt-2">Daftar Lomba</a>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            Tidak ada lomba yang tersedia untuk kategori "{{ $kategori }}" saat ini.
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- Link Pagination --}}
            @if ($lombaList->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $lombaList->links() }}
            </div>
            @endif

            {{-- Tombol Kembali --}}
            <div class="text-center mt-4 pt-3 border-top border-secondary-subtle">
                <a href="{{ route('pengguna.dashboard') }}" class="btn btn-secondary" style="font-family: var(--pixel-font); border-radius:0px; text-transform:uppercase;">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </main>

    {{-- Contoh Footer (kerangka) --}}
    <footer class="footer">
        <div class="container">
            <p>&copy; {{ date('Y') }} Jokovent. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>