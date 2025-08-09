<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Penyelenggara - Jokovent Pixel Edition</title> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400..700&display=swap" rel="stylesheet">
    <style>
        :root { /* Salin dari dashboard.blade.php (Pixel Edition) */
            --background-image-url: url("{{ asset('images/bg6.gif') }}"); /* Sesuaikan path jika perlu */
            --pixel-font: 'Pixelify Sans', sans-serif;
            --dark-text-color: rgb(0, 0, 0); /* Warna teks utama gelap */
            --light-text-color: #f0f0f0; /* Warna teks terang untuk kontras di bg gelap */
            --pixel-border-color: rgba(0, 0, 0, 0.2);
            --accent-color: #80d0ff; /* Biru muda pixel */
            --danger-color: #ff6b6b; /* Merah pixel */
            --card-bg-transparent: rgba(255, 255, 255, 0.8); /* Latar kartu transparan */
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
            padding-top: 70px; /* Sesuaikan dengan tinggi navbar Anda */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        /* --- Navbar Pixel Style (Ambil dari dashboard.blade.php atau gunakan partial) --- */
        .navbar {
            font-family: var(--pixel-font) !important;
            background-color: var(--navbar-bg) !important;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
            padding: 8px 0; /* Sesuaikan padding navbar */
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
        
        /* --- Offcanvas Pixel Style (Ambil dari dashboard.blade.php atau gunakan partial) --- */
        .offcanvas {
             font-family: var(--pixel-font);
             background-color: var(--offcanvas-bg) !important;
             color: var(--light-text-color);
             border-right: 2px solid rgba(255,255,255,0.2);
        }
        .offcanvas-header {
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .offcanvas-title {
            color: var(--light-text-color);
            font-weight: bold;
        }
        .offcanvas .nav-link {
            font-size: 1.2rem;
            padding: 0.75rem 1rem;
            color: rgba(255, 255, 255, 0.8);
        }
        .offcanvas .nav-link:hover, .offcanvas .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: var(--light-text-color);
            border-radius: 0px;
        }
        .offcanvas .btn-link { /* Untuk tombol logout di offcanvas */
             color: var(--danger-color) !important;
             text-align: left;
             width: 100%;
             border-radius: 0px;
        }
        .offcanvas .nav-link svg, .offcanvas .btn-link svg { /* Style ikon di offcanvas */
            margin-right: 0.75rem;
            vertical-align: middle;
        }

        /* --- Profile Dropdown & Circle (Ambil dari dashboard.blade.php atau gunakan partial) --- */
        .profile-circle-navbar {
            width: 36px; height: 36px;
            background-color: #fff; color: var(--dark-text-color);
            border-radius: 0px; border: 1px solid var(--dark-text-color);
            display: flex; align-items: center; justify-content: center;
            font-weight: bold; font-size: 1.1em; overflow: hidden;
        }
        .profile-circle-navbar img { width: 100%; height: 100%; object-fit: cover; }
        .dropdown-menu {
            font-family: var(--pixel-font) !important;
            border-radius: 0px !important;
            border: 1px solid rgba(255,255,255,0.3) !important;
            background-color: var(--navbar-bg); /* Samakan dengan navbar atau sedikit beda */
        }
        .dropdown-menu-dark .dropdown-item { color: var(--light-text-color); }
        .dropdown-menu-dark .dropdown-item:hover,
        .dropdown-menu-dark .dropdown-item:focus {
             background-color: rgba(255,255,255,0.15); /* Hover lebih terang sedikit */
             color: var(--accent-color);
        }
         .dropdown-menu-dark .dropdown-item.active {
            background-color: rgba(255,255,255,0.2);
            color: var(--accent-color);
        }
        .dropdown-item svg { margin-right: 0.75rem; vertical-align: text-bottom; }

        /* --- Profile Card Styling --- */
        .profile-card-container { /* Wrapper untuk card agar bisa di tengah */
            display: flex;
            justify-content: center;
            align-items: flex-start; /* Agar tidak stretch jika konten pendek */
            padding-top: 20px;
            padding-bottom: 20px;
        }
        .profile-card {
            background-color: var(--card-bg-transparent); /* Latar kartu transparan */
            border-radius: 0px; /* Tepi tajam */
            border: 2px solid var(--pixel-border-color);
            padding: 30px;
            margin-bottom: 30px;
            width: 100%;
            max-width: 700px; /* Batasi lebar maksimum card profil */
            /* box-shadow: 0 0 10px rgba(0,0,0,0.3); /* Opsional: shadow untuk efek pixel */
        }
        .profile-card h3 {
            font-family: var(--pixel-font);
            color: var(--dark-text-color);
            text-transform: uppercase;
            font-weight: bold;
            text-align: center;
            margin-bottom: 25px;
        }
        .profile-img-container {
            width: 150px;
            height: 150px;
            border-radius: 0px; /* Tepi tajam */
            overflow: hidden;
            margin: 0 auto 25px auto;
            border: 2px solid var(--dark-text-color); /* Border pixel */
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5em; /* Ukuran inisial lebih besar */
            color: var(--dark-text-color);
            background-color: rgba(255,255,255,0.5); /* Latar placeholder gambar */
        }
        .profile-img-container img {
            width: 100%; height: 100%;
            object-fit: cover;
            image-rendering: pixelated; /* Membuat gambar terlihat pixelated jika di-scale */
        }

        /* Form elements styling */
        .form-label {
            font-weight: bold; /* Label lebih tebal */
            color: var(--dark-text-color);
            margin-bottom: .3rem;
        }
        .form-control {
            font-family: var(--pixel-font);
            border-radius: 0px; /* Input tanpa lengkungan */
            border: 2px solid var(--pixel-border-color);
            background-color: rgba(255,255,255,0.7);
            color: var(--dark-text-color);
            padding: 0.5rem 0.75rem;
        }
        .form-control:focus {
            background-color: rgba(255,255,255,0.9);
            border-color: var(--accent-color);
            box-shadow: none; /* Hilangkan shadow default bootstrap */
        }
        .form-control[disabled] {
            background-color: rgba(200,200,200,0.5);
            opacity: 0.7;
        }
        .form-text.text-muted {
            color: #555 !important; /* Warna teksmuted sedikit lebih gelap */
            font-size: 0.9em;
        }
        /* Tombol Update Profil */
        .btn-update-profile {
            font-family: var(--pixel-font);
            border-radius: 0px;
            text-transform: uppercase;
            background-color: var(--dark-text-color) !important;
            border: 2px solid var(--dark-text-color) !important;
            color: #ffffff !important;
            font-weight: bold;
            padding: 0.6rem 1.5rem;
            width: 100%; /* Tombol full width */
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }
        .btn-update-profile:hover {
             background-color: lighten(var(--dark-text-color), 10%) !important; /* Warna lebih terang saat hover */
             border-color: lighten(var(--dark-text-color), 10%) !important;
        }

        /* --- Footer Pixel Style (Ambil dari dashboard.blade.php atau gunakan partial) --- */
        .footer {
            background-color: var(--navbar-bg); /* Samakan dengan navbar */
            color: #aaa;
            padding: 20px 0;
            text-align: center;
            margin-top: auto; /* Mendorong footer ke bawah */
            border-top: 2px solid rgba(255, 255, 255, 0.2);
        }
        .alert {
            border-radius: 0px;
            border-width: 2px;
            font-family: var(--pixel-font);
        }
        .alert-success {
            background-color: rgba(21, 135, 58, 0.7); /* Warna hijau sukses transparan */
            border-color: rgba(18, 105, 47, 0.9);
            color: #fff;
        }
        .alert-danger {
            background-color: rgba(176, 42, 55, 0.7); /* Warna merah error transparan */
            border-color: rgba(139, 33, 43, 0.9);
            color: #fff;
        }

    </style>
</head>
<body>
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasMenuPenyelenggara" aria-labelledby="offcanvasMenuPenyelenggaraLabel">
        <div class="offcanvas-header border-bottom border-secondary">
            <h5 class="offcanvas-title" id="offcanvasMenuPenyelenggaraLabel">Jokovent Menu</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('penyelenggara.dashboard') ? 'active' : '' }}" href="{{ route('penyelenggara.dashboard') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('penyelenggara.tentang_kami') ? 'active' : '' }}" href="{{ route('penyelenggara.tentang_kami') }}">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('penyelenggara.kontak') ? 'active' : '' }}" href="{{ route('penyelenggara.kontak') }}">Kontak</a></li>
                <li><hr class="dropdown-divider bg-secondary"></li>
                {{-- Ganti $pengguna menjadi $organizer --}}
                <li><h6 class="dropdown-header text-muted ps-3">{{ $organizer->nama ?? ($organizer->username ?? 'Penyelenggara') }}</h6></li>
                <li><a class="nav-link {{ request()->routeIs('penyelenggara.profile') ? 'active' : '' }}" href="{{ route('penyelenggara.profile') }}">Profile Saya</a></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST"> @csrf
                        <button type="submit" class="btn btn-link nav-link ps-3" style="color: var(--danger-color) !important;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-right" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0z"/><path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z"/></svg>
                            Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenuPenyelenggara" aria-controls="offcanvasMenuPenyelenggara">
                <span class="navbar-toggler-icon"></span>
            </button>
            <a class="navbar-brand" href="{{ route('penyelenggara.dashboard') }}">Jokovent</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav mx-auto d-none d-lg-flex">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('penyelenggara.dashboard') ? 'active' : '' }}" href="{{ route('penyelenggara.dashboard') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('penyelenggara.tentang_kami') ? 'active' : '' }}" href="{{ route('penyelenggara.tentang_kami') }}">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('penyelenggara.kontak') ? 'active' : '' }}" href="{{ route('penyelenggara.kontak') }}">Kontak</a></li>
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
                        <li>
                            <a class="dropdown-item {{ request()->routeIs('penyelenggara.profile') ? 'active' : '' }}" href="{{ route('penyelenggara.profile') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                                    <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                                        <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
                                    </svg>
                                    Profile
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item {{ request()->routeIs('penyelenggara.riwayat_lomba') ? 'active' : '' }}" href="{{ route('penyelenggara.riwayat_lomba') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trophy-fill" viewBox="0 0 16 16">
                                    <path d="M2.5.5A.5.5 0 0 1 3 .5h10a.5.5 0 0 1 .5.5c0 .538-.012 1.05-.034 1.536a3 3 0 1 1-1.133 5.89c-.79 1.865-1.878 2.777-2.833 3.011v2.173l1.425.356c.194.048.377.135.537.255L13.3 15.1a.5.5 0 0 1-.3.9H3a.5.5 0 0 1-.3-.9l1.838-1.379c.16-.12.343-.207.537-.255L6.5 13.11v-2.173c-.955-.234-2.043-1.146-2.833-3.012a3 3 0 1 1-1.132-5.89A33.076 33.076 0 0 1 2.5 1.5a.5.5 0 0 1 0-1zM.5 2.424c.034.486.08.958.14 1.412a2 2 0 1 0 .932 3.431c.24.983.62 1.733 1.152 2.32.443.501.95 1.008 1.587 1.385.636.377 1.29.588 1.953.665v1.399h-.116a.5.5 0 0 0-.495.418l-1.034 1.034a.5.5 0 0 0 .164.707l2.404 1.803a.5.5 0 0 0 .596 0l2.404-1.803a.5.5 0 0 0 .164-.707l-1.034-1.034a.5.5 0 0 0-.495-.418h-.116v-1.4c.663-.077 1.317-.288 1.953-.665.637-.377 1.144-.884 1.587-1.385.532-.587.912-1.337 1.152-2.32a2 2 0 1 0 .932-3.43c.06-.455.107-.927.14-1.413H.5z"/>
                                </svg>
                                Lomba Saya
                            </a>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline w-100">
                                @csrf
                                <button type="submit" class="dropdown-item" style="color: #ff6b6b !important;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-right" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0z"/><path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z"/></svg> Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
                {{-- Ganti $pengguna menjadi $organizer --}}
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

    <div class="container mt-4 mb-5">
        <div class="profile-card-container">
            <div class="profile-card">
                <h3>Profil Penyelenggara</h3>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Ubah action route ke route update profil penyelenggara --}}
                <form action="{{ route('penyelenggara.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="text-center mb-4">
                        <div class="profile-img-container">
                            {{-- Ganti $pengguna menjadi $organizer --}}
                            @if($organizer->profile_picture)
                                <img src="{{ asset('storage/' . $organizer->profile_picture) }}" alt="Profile Picture">
                            @else
                                <span>{{ strtoupper(substr($organizer->nama ?? ($organizer->username ?? 'PN'), 0, 2)) }}</span>
                            @endif
                        </div>
                        <label for="profile_picture" class="form-label mt-2">Ganti Foto Profil (Opsional)</label>
                        <input type="file" class="form-control form-control-sm @error('profile_picture') is-invalid @enderror" id="profile_picture" name="profile_picture">
                        <small class="form-text text-muted">Maksimal 2MB (JPG, PNG, GIF, WEBP)</small>
                        @error('profile_picture') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        {{-- Ganti $pengguna menjadi $organizer --}}
                        <input type="text" class="form-control" id="username" value="{{ $organizer->username }}" readonly disabled>
                    </div>
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        {{-- Ganti $pengguna menjadi $organizer --}}
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $organizer->nama) }}" required>
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        {{-- Ganti $pengguna menjadi $organizer --}}
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $organizer->email) }}" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="no_telpon" class="form-label">Nomor Telepon</label>
                        {{-- Ganti $pengguna menjadi $organizer --}}
                        <input type="text" class="form-control @error('no_telpon') is-invalid @enderror" id="no_telpon" name="no_telpon" value="{{ old('no_telpon', $organizer->no_telpon) }}" required>
                        @error('no_telpon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    {{-- Anda bisa menambahkan field khusus penyelenggara di sini jika ada --}}
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-update-profile">Update Profil</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- PENTING: Salin atau @include HTML untuk Footer dari penyelenggara/dashboard.blade.php Anda --}}
    <footer class="footer">
        <div class="container">
            <p>&copy; {{ date('Y') }} Jokovent. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>