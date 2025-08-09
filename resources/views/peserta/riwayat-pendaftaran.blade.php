<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pendaftaran - Jokovent</title> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400..700&display=swap" rel="stylesheet">
    <style>
        :root { /* Salin dari profile.blade.php atau dashboard.blade.php (Pixel Edition) */
            --background-image-url: url("{{ asset('images/bg2.gif') }}"); /* Ganti dengan background yang sesuai jika beda */
            --pixel-font: 'Pixelify Sans', sans-serif;
            --dark-text-color: rgb(0, 0, 0);
            --light-text-color: #f0f0f0;
            --pixel-border-color: rgba(0, 0, 0, 0.2);
            --accent-color: #80d0ff;
            --danger-color: #ff6b6b;
            --card-bg-transparent: rgba(255, 255, 255, 0.8);
            --navbar-bg: rgba(0, 0, 0, 0.85);
            --offcanvas-bg: rgba(0,0,0,0.95);
            /* Warna untuk badge status */
            --badge-success-bg: rgba(21, 135, 58, 0.8);
            --badge-danger-bg: rgba(176, 42, 55, 0.8);
            --badge-warning-bg: rgba(255, 193, 7, 0.8); /* Kuning dengan transparansi */
            --badge-warning-text: #000; /* Teks hitam untuk kontras di kuning */
            --badge-secondary-bg: rgba(108, 117, 125, 0.8);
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
        
        /* --- Navbar, Offcanvas, Profile Dropdown (Sama seperti di profile.blade.php) --- */
        .navbar { /* ... (Salin semua style .navbar dari profile.blade.php) ... */
            font-family: var(--pixel-font) !important;
            background-color: var(--navbar-bg) !important;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
            padding: 8px 0;
        }
        .navbar-brand { color: #ffffff !important; font-size: 1.6rem; text-shadow: 1px 1px 0px rgba(0,0,0,0.7); }
        .navbar .nav-link { color: #ffffff !important; font-size: 1.1rem; text-transform: uppercase; transition: all 0.2s ease-in-out; }
        .navbar .nav-link.active, .navbar .nav-link:hover { color: var(--accent-color) !important; transform: scale(1.05); }
        .navbar-toggler { border-color: rgba(255,255,255,0.4); border-radius: 0px; }
        .navbar-toggler-icon { background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e"); }
        
        .offcanvas { /* ... (Salin semua style .offcanvas dari profile.blade.php) ... */
            font-family: var(--pixel-font); background-color: var(--offcanvas-bg) !important; color: var(--light-text-color); border-right: 2px solid rgba(255,255,255,0.2);
        }
        .offcanvas-header { border-bottom: 1px solid rgba(255,255,255,0.1); }
        .offcanvas-title { color: var(--light-text-color); font-weight: bold; }
        .offcanvas .nav-link { font-size: 1.2rem; padding: 0.75rem 1rem; color: rgba(255, 255, 255, 0.8); }
        .offcanvas .nav-link:hover, .offcanvas .nav-link.active { background-color: rgba(255, 255, 255, 0.1); color: var(--light-text-color); border-radius: 0px; }
        .offcanvas .btn-link { color: var(--danger-color) !important; text-align: left; width: 100%; border-radius: 0px; }
        .offcanvas .nav-link svg, .offcanvas .btn-link svg { margin-right: 0.75rem; vertical-align: middle; }

        .profile-circle-navbar { /* ... (Salin style dari profile.blade.php) ... */
            width: 36px; height: 36px; background-color: #fff; color: var(--dark-text-color); border-radius: 0px; border: 1px solid var(--dark-text-color); display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.1em; overflow: hidden;
        }
        .profile-circle-navbar img { width: 100%; height: 100%; object-fit: cover; }
        .dropdown-menu { /* ... (Salin style dari profile.blade.php) ... */
            font-family: var(--pixel-font) !important; border-radius: 0px !important; border: 1px solid rgba(255,255,255,0.3) !important; background-color: var(--navbar-bg);
        }
        .dropdown-menu-dark .dropdown-item { color: var(--light-text-color); }
        .dropdown-menu-dark .dropdown-item:hover, .dropdown-menu-dark .dropdown-item:focus { background-color: rgba(255,255,255,0.15); color: var(--accent-color); }
        .dropdown-menu-dark .dropdown-item.active { background-color: rgba(255,255,255,0.2); color: var(--accent-color); }
        .dropdown-item svg { margin-right: 0.75rem; vertical-align: text-bottom; }


        /* --- Content Card Styling (Mirip .profile-card atau .content-section) --- */
        .content-card {
            background-color: var(--card-bg-transparent);
            border-radius: 0px;
            border: 2px solid var(--pixel-border-color);
            padding: 0; /* Padding akan diatur oleh .card-header dan .card-body */
            margin-top: 20px;
            margin-bottom: 30px;
            flex-grow: 1;
            /* box-shadow: 0 0 10px rgba(0,0,0,0.3); */
        }
        .content-card .card-header {
            font-family: var(--pixel-font);
            background-color: rgba(0,0,0,0.7); /* Latar header card lebih gelap */
            color: var(--light-text-color);
            border-bottom: 2px solid var(--pixel-border-color);
            border-radius: 0px !important; /* Pastikan tidak ada radius */
            padding: 1rem 1.5rem;
            text-transform: uppercase;
        }
        .content-card .card-header h4 {
            margin-bottom: 0;
            font-weight: bold;
        }
        .content-card .card-body {
            padding: 20px; /* Padding untuk isi tabel */
            font-family: var(--pixel-font);
            color: var(--dark-text-color); /* Teks di dalam body kartu */
        }
        .content-card .card-footer {
            background-color: rgba(255,255,255,0.7); /* Footer card sedikit beda */
            border-top: 2px solid var(--pixel-border-color);
            border-radius: 0px !important;
            padding: 1rem 1.5rem;
        }

        /* Table Styling */
        .table {
            background-color: transparent; /* Biarkan background dari .card-body */
            color: var(--dark-text-color); /* Warna teks tabel */
            border: 1px solid var(--pixel-border-color); /* Border tipis untuk tabel */
        }
        .table thead {
            background-color: rgba(0,0,0,0.1); /* Header tabel sedikit gelap */
            color: var(--dark-text-color);
            font-weight: bold;
            text-transform: uppercase;
        }
        .table th, .table td {
            vertical-align: middle;
            padding: 0.6rem 0.75rem; /* Padding sel tabel */
            border: 1px solid var(--pixel-border-color); /* Border untuk sel */
            font-size: 0.95rem;
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0,0,0,0.04); /* Warna striping halus */
        }
        .table-hover tbody tr:hover {
            background-color: rgba(0,0,0,0.08); /* Warna hover baris tabel */
        }

        /* Badge Styling */
        .badge {
            font-family: var(--pixel-font);
            border-radius: 0px; /* Badge tanpa lengkungan */
            font-size: 0.9em;
            padding: 0.4em 0.7em;
            font-weight: bold;
            text-transform: uppercase;
            border: 1px solid rgba(0,0,0,0.2); /* Border tipis untuk badge */
        }
        .badge.bg-success { background-color: var(--badge-success-bg) !important; color: white !important; }
        .badge.bg-danger  { background-color: var(--badge-danger-bg) !important; color: white !important; }
        .badge.bg-warning { background-color: var(--badge-warning-bg) !important; color: var(--badge-warning-text) !important; }
        .badge.bg-secondary{ background-color: var(--badge-secondary-bg) !important; color: white !important; }

        /* Tombol "Kembali ke Beranda" */
        .btn-back-pixel {
            font-family: var(--pixel-font);
            border-radius: 0px;
            text-transform: uppercase;
            background-color: var(--dark-text-color) !important;
            border: 2px solid var(--dark-text-color) !important;
            color: #ffffff !important;
            font-weight: bold;
            padding: 0.6rem 1.2rem;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }
        .btn-back-pixel:hover {
             background-color: lighten(var(--dark-text-color), 10%) !important;
             border-color: lighten(var(--dark-text-color), 10%) !important;
        }
        .btn-back-pixel svg { margin-bottom: 2px; }

        /* Alert Messages */
        .alert {
            border-radius: 0px;
            border-width: 2px;
            font-family: var(--pixel-font);
            background-color: rgba(255,255,255,0.85); /* Latar alert */
        }
        .alert-success {
            border-color: rgba(18, 105, 47, 0.9);
            color: #0c5460; /* Teks lebih gelap untuk kontras di bg terang */
        }
        .alert-danger {
            border-color: rgba(139, 33, 43, 0.9);
            color: #721c24;
        }
         .alert-info {
            border-color: rgba(23, 127, 160, 0.8);
            color: #0c5460;
        }
        .table-bukti-img {
            max-width: 100px;  /* Lebar maksimum thumbnail */
            max-height: 75px; /* Tinggi maksimum thumbnail */
            height: auto;     /* Jaga rasio aspek */
            width: auto;      /* Jaga rasio aspek */
            border-radius: 0px; /* Sesuai tema pixel */
            border: 1px solid var(--pixel-border-color, #ccc); /* Border konsisten */
            object-fit: cover; /* Atau 'contain' jika ingin seluruh gambar terlihat */
            cursor: pointer; /* Menandakan bisa diklik */
            transition: transform 0.2s ease;
        }
        .table-bukti-img:hover {
            transform: scale(1.1); /* Efek zoom kecil saat hover */
        }

        /* Style untuk tombol "Lihat Eksternal" jika bukti adalah URL */
        .btn-pixel-style-link { /* Buat kelas baru agar tidak bentrok */
            font-family: var(--pixel-font);
            border-radius: 0px;
            text-transform: uppercase;
            padding: 0.25rem 0.5rem; /* Lebih kecil dari tombol utama */
            font-size: 0.8em;
            font-weight: bold;
        }

        /* --- Footer Pixel Style (Sama seperti di profile.blade.php) --- */
        .footer {
            background-color: var(--navbar-bg);
            color: #aaa;
            padding: 20px 0;
            text-align: center;
            margin-top: auto;
            border-top: 2px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body>
    {{-- Salin HTML untuk Offcanvas dan Navbar dari dashboard.blade.php (Pixel Edition) atau profile.blade.php (Pixel Edition) ke sini --}}
    {{-- ATAU gunakan @include jika Anda membuat file partial --}}
    {{-- Pastikan variabel $pengguna tersedia dan diteruskan jika menggunakan partial --}}

    {{-- Contoh HTML Navbar & Offcanvas (ambil dari profile.blade.php yang sudah di-style): --}}
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasMenu" aria-labelledby="offcanvasMenuLabel">
        {{-- ... Isi Offcanvas dari profile.blade.php (sudah bergaya pixel) ... --}}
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
                        <button type="submit" class="btn btn-link nav-link ps-3" style="color: var(--danger-color) !important;">Logout</button>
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
            <div class="d-flex align-items-center ms-auto">
            <div class="dropdown profile-dropdown">
                <button class="btn btn-link p-0 d-flex align-items-center me-2" type="button" id="hamburgerRightDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="color: white;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-list" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5"/>
                    </svg>
                </button>
                <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow" aria-labelledby="hamburgerRightDropdown">
                    <li><h6 class="dropdown-header">{{ $pengguna->nama ?? 'Pengguna' }}</h6></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('pengguna.profile') ? 'active' : '' }}" href="{{ route('pengguna.profile') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                                <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                                <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
                            </svg>
                            Profile
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('pengguna.riwayat_pendaftaran') ? 'active' : '' }}" href="{{ route('pengguna.riwayat_pendaftaran') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-clock-history" viewBox="0 0 16 16">
                                <path d="M8.515 1.019A7 7 0 0 0 8 1V0a8 8 0 0 1 .589.022l.352.043a.5.5 0 0 1 .461.554l-.398 1.592A6.5 6.5 0 0 1 14.5 8h.5a.5.5 0 0 1 0 1h-.5a6.5 6.5 0 0 1-2.003 4.849l1.223 1.222a.5.5 0 0 1-.707.708l-1.223-1.222A6.501 6.501 0 0 1 8 14.5V16a8 8 0 0 1-6.411-3.053l-.223.222a.5.5 0 0 1-.707-.707l.223-.222A7.962 7.962 0 0 1 0 8c0-4.411 3.589-8 8-8a7.002 7.002 0 0 0 .515.019zM8.5 5.5a.5.5 0 0 0-1 0v3.362l-1.429 2.38a.5.5 0 1 0 .858.515l1.5-2.5A.5.5 0 0 0 8.5 9V5.5z"/>
                            </svg>
                            Riwayat Pendaftaran
                        </a>
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-right" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0z"/>
                                    <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z"/>
                                </svg>
                                Logout
                            </button>
                        </form>
                    </li>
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

    {{-- Konten Utama Halaman Riwayat Pendaftaran --}}
    <div class="container mt-4 mb-5">
        <div class="card content-card">
            <div class="card-header">
                <h4>Riwayat Pendaftaran Lomba Anda</h4>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('info'))
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        {{ session('info') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('error'))
                     <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if($riwayat && $riwayat->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Lomba</th>
                                    <th>Kategori</th>
                                    <th>Penyelenggara</th>
                                    <th>Tanggal</th>
                                    <th>Jam</th>
                                    <th>Biaya</th>
                                    <th>Status Pendaftaran</th>
                                    <th>Bukti Pembayaran</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($riwayat as $index => $pendaftaran)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $pendaftaran->nama_lomba ?? 'N/A' }}</td>
                                    <td>{{ $pendaftaran->kategori_lomba ?? 'N/A' }}</td>
                                    <td>{{ $pendaftaran->nama_penyelenggara ?? 'N/A' }}</td>
                                    <td>{{ $pendaftaran->tanggal_pelaksanaan ? \Carbon\Carbon::parse($pendaftaran->tanggal_pelaksanaan)->translatedFormat('d F Y') : 'N/A' }}</td>
                                    <td>{{ $pendaftaran->jam_pelaksanaan ? \Carbon\Carbon::parse($pendaftaran->jam_pelaksanaan)->format('H:i') : 'N/A' }} WIB</td>
                                    <td>Rp {{ number_format($pendaftaran->biaya_lomba ?? 0, 0, ',', '.') }}</td>
                                    <td>
                                        @if($pendaftaran->status_pendaftaran == 'Diterima')
                                            <span class="badge bg-success">{{ $pendaftaran->status_pendaftaran }}</span>
                                        @elseif($pendaftaran->status_pendaftaran == 'Ditolak')
                                            <span class="badge bg-danger">{{ $pendaftaran->status_pendaftaran }}</span>
                                        @elseif($pendaftaran->status_pendaftaran == 'Pending')
                                            <span class="badge bg-warning">{{ $pendaftaran->status_pendaftaran }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $pendaftaran->status_pendaftaran ?: 'N/A' }}</span>
                                        @endif
                                    </td>
                                    <td>
                                    @if($pendaftaran->bukti_pembayaran)
                                            {{-- Cek apakah file ada di storage public --}}
                                            @if(Storage::disk('public')->exists($pendaftaran->bukti_pembayaran))
                                                <a href="{{ asset('storage/' . $pendaftaran->bukti_pembayaran) }}" target="_blank" title="Lihat Bukti Pembayaran">
                                                    <img src="{{ asset('storage/' . $pendaftaran->bukti_pembayaran) }}" alt="Bukti Pembayaran {{ $pendaftaran->nama_lomba }}" class="table-bukti-img">
                                                </a>
                                            {{-- Cek apakah ini adalah URL eksternal --}}
                                            @elseif(filter_var($pendaftaran->bukti_pembayaran, FILTER_VALIDATE_URL) || Str::startsWith($pendaftaran->bukti_pembayaran, ['http://', 'https://']))
                                                <a href="{{ $pendaftaran->bukti_pembayaran }}" target="_blank" class="btn btn-sm btn-outline-info btn-pixel-style-link">
                                                    Lihat Link
                                                </a>
                                            @else
                                                <small class="text-muted"><em>Path tidak valid atau file tidak ditemukan</em></small>
                                            @endif
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info text-center mt-3">
                        Anda belum memiliki riwayat pendaftaran lomba.
                    </div>
                @endif
            </div>
            <div class="card-footer text-center">
                <a href="{{ route('pengguna.dashboard') }}" class="btn btn-back-pixel">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left-circle" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M1 8a7 7 0 1 0 14 0A7 7 0 0 0 1 8zm15 0A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-4.5-.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5z"/>
                    </svg>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <p>&copy; {{ date('Y') }} Jokovent. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>