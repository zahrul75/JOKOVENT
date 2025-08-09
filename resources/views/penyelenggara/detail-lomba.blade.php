<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Lomba: {{ $lomba->nama_lomba }} - Penyelenggara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400..700&display=swap" rel="stylesheet">
    <style>
        :root { /* Salin/sesuaikan dari dashboard penyelenggara Anda */
            --background-image-url: url("{{ asset('images/bg5.gif') }}"); /* Atau background yang sesuai */
            --pixel-font: 'Pixelify Sans', sans-serif;
            --dark-text-color: rgb(0, 0, 0);
            --light-text-color: #f0f0f0;
            --pixel-border-color: rgba(0, 0, 0, 0.2);
            --accent-color: #80d0ff;
            --danger-color: #ff6b6b;
            --card-bg-transparent: rgba(255, 255, 255, 0.85);
            --navbar-bg: rgba(0, 0, 0, 0.85);
            --offcanvas-bg: rgba(0,0,0,0.95);
        }

        body { /* Style Body Pixel Edition */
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
        
        /* --- Navbar, Offcanvas, Dropdown, Footer Styles (Sama seperti dashboard penyelenggara) --- */
        /* SALIN SEMUA BLOK CSS UNTUK .navbar, .offcanvas, .profile-circle-navbar, .dropdown-menu, .footer DARI dashboard.blade.php (PENYELENGGARA) ANDA KE SINI */
        /* Pastikan konsisten */
        .navbar { font-family: var(--pixel-font) !important; background-color: var(--navbar-bg) !important; border-bottom: 2px solid rgba(255, 255, 255, 0.2); box-shadow: 0 0 15px rgba(0, 0, 0, 0.5); padding: 8px 0; }
        .navbar-brand { color: #ffffff !important; font-size: 1.6rem; text-shadow: 1px 1px 0px rgba(0,0,0,0.7); }
        .navbar .nav-link { color: #ffffff !important; font-size: 1.1rem; text-transform: uppercase; transition: all 0.2s ease-in-out; }
        .navbar .nav-link.active, .navbar .nav-link:hover { color: var(--accent-color) !important; transform: scale(1.05); }
        .navbar-toggler { border-color: rgba(255,255,255,0.4); border-radius: 0px;}
        .navbar-toggler-icon { background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");}
        
        .offcanvas { font-family: var(--pixel-font); background-color: var(--offcanvas-bg) !important; color: var(--light-text-color); border-right: 2px solid rgba(255,255,255,0.2);}
        .offcanvas-header { border-bottom: 1px solid rgba(255,255,255,0.1); }
        .offcanvas-title { color: var(--light-text-color); font-weight: bold; }
        .offcanvas .nav-link { font-size: 1.2rem; padding: 0.75rem 1rem; color: rgba(255, 255, 255, 0.8); }
        .offcanvas .nav-link:hover, .offcanvas .nav-link.active { background-color: rgba(255, 255, 255, 0.1); color: var(--light-text-color); border-radius: 0px; }
        .offcanvas .btn-link { color: var(--danger-color) !important; text-align: left; width: 100%; border-radius: 0px; padding-left:1rem; }
        .offcanvas .nav-link svg, .offcanvas .btn-link svg { margin-right: 0.75rem; vertical-align: middle; }

        .profile-circle-navbar { width: 36px; height: 36px; background-color: #fff; color: var(--dark-text-color); border-radius: 0px; border: 1px solid var(--dark-text-color); display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.1em; overflow: hidden; }
        .profile-circle-navbar img { width: 100%; height: 100%; object-fit: cover; }
        .dropdown-menu { font-family: var(--pixel-font) !important; border-radius: 0px !important; border: 1px solid rgba(255,255,255,0.3) !important; background-color: var(--navbar-bg); }
        .dropdown-menu-dark .dropdown-item { color: var(--light-text-color); }
        .dropdown-menu-dark .dropdown-item:hover, .dropdown-menu-dark .dropdown-item:focus { background-color: rgba(255,255,255,0.15); color: var(--accent-color); }
        .dropdown-menu-dark .dropdown-item.active { background-color: rgba(255,255,255,0.2); color: var(--accent-color); }
        .dropdown-item svg { margin-right: 0.75rem; vertical-align: text-bottom; }

        /* --- Detail Lomba Card Styling --- */
        .detail-lomba-card {
            background-color: var(--card-bg-transparent);
            border-radius: 0px;
            border: 2px solid var(--pixel-border-color);
            padding: 30px;
            margin-top: 20px;
            margin-bottom: 30px;
        }
        .detail-lomba-card .page-title {
            font-family: var(--pixel-font);
            color: var(--dark-text-color);
            text-transform: uppercase;
            font-weight: bold;
            text-align: center;
            margin-bottom: 10px;
            font-size: 2rem;
        }
        .detail-lomba-card .lomba-main-title {
            font-family: var(--pixel-font);
            color: var(--accent-color); /* Warna aksen untuk judul lomba */
            text-transform: uppercase;
            font-weight: bold;
            text-align: center;
            margin-bottom: 25px;
            font-size: 1.7rem;
        }
        .lomba-image-container {
            text-align: center;
            margin-bottom: 25px;
            border: 2px dashed var(--pixel-border-color);
            padding: 10px;
            background-color: rgba(0,0,0,0.03);
        }
        .lomba-image-container img {
            max-width: 100%;
            max-height: 400px; /* Batasi tinggi gambar utama */
            object-fit: contain;
            border-radius: 0px;
        }
        .lomba-image-placeholder {
            height: 300px; width: 100%; background-color: #e9ecef; display: flex; align-items: center; justify-content: center; color: #6c757d; border-radius: 0px; font-style: italic;
        }
        .detail-item {
            margin-bottom: 0.8rem;
            font-size: 1.1rem;
        }
        .detail-item strong {
            color: #333; /* Sedikit lebih gelap untuk label */
            min-width: 180px; /* Agar label rata */
            display: inline-block;
        }
        .status-badge {
            font-size: 1rem;
            padding: 0.4em 0.7em;
            border-radius: 0px;
            font-weight: bold;
        }
        .footer { background-color: var(--navbar-bg); color: #aaa; padding: 20px 0; text-align: center; margin-top: auto; border-top: 2px solid rgba(255, 255, 255, 0.2); }
    </style>
</head>
<body>
    {{-- PENTING: Salin atau @include HTML untuk Offcanvas dan Navbar --}}
    {{-- Ganti $pengguna menjadi $organizer, dan route ke penyelenggara.* --}}
    {{-- Offcanvas Menu (Contoh kerangka) --}}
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
                <li><h6 class="dropdown-header text-muted ps-3">{{ $organizer->nama ?? ($organizer->username ?? 'Penyelenggara') }}</h6></li>
                <li><a class="nav-link {{ request()->routeIs('penyelenggara.profile') ? 'active' : '' }}" href="{{ route('penyelenggara.profile') }}">Profile Saya</a></li>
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

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu" aria-controls="offcanvasMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <a class="navbar-brand" href="{{ route('pengguna.dashboard') }}">Jokovent</a>
            
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav mx-auto d-none d-lg-flex">
                    <li class="nav-item"><a class="nav-link active" href="{{ route('penyelenggara.dashboard') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('penyelenggara.tentang_kami') }}">Tentang Kami</a></li>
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

    <div class="container mt-4 mb-5">
        <div class="detail-lomba-card">
            <h3 class="page-title">Detail Lomba</h3>
            <h4 class="lomba-main-title">{{ $lomba->nama_lomba }}</h4>

            <div class="lomba-image-container">
                @if($lomba->gambar)
                    <img src="{{ asset('storage/' . $lomba->gambar) }}" alt="Gambar {{ $lomba->nama_lomba }}">
                @else
                    <div class="lomba-image-placeholder">
                        <span>Gambar Lomba Tidak Tersedia</span>
                    </div>
                @endif
            </div>

            <div class="row mt-4">
                <div class="col-md-6">
                    <p class="detail-item"><strong>Kategori:</strong> {{ $lomba->kategori_lomba ?? 'N/A' }}</p>
                    <p class="detail-item"><strong>Penyelenggara:</strong> {{ $lomba->nama_penyelenggara ?? 'N/A' }}</p>
                    <p class="detail-item"><strong>Email Kontak:</strong> {{ $lomba->email_penyelenggara ?? 'N/A' }}</p>
                    <p class="detail-item"><strong>Status Lomba:</strong> 
                        @if($lomba->status_lomba == 'Diterima')
                            <span class="badge bg-success status-badge">{{ $lomba->status_lomba }}</span>
                        @elseif($lomba->status_lomba == 'Ditolak')
                            <span class="badge bg-danger status-badge">{{ $lomba->status_lomba }}</span>
                        @else
                            <span class="badge bg-warning text-dark status-badge">{{ $lomba->status_lomba ?: 'Pending' }}</span>
                        @endif
                    </p>
                </div>
                <div class="col-md-6">
                    <p class="detail-item"><strong>Tanggal:</strong> {{ $lomba->tanggal_pelaksanaan ? \Carbon\Carbon::parse($lomba->tanggal_pelaksanaan)->translatedFormat('d F Y') : 'N/A' }}</p>
                    <p class="detail-item"><strong>Jam:</strong> {{ $lomba->jam_pelaksanaan ? \Carbon\Carbon::parse($lomba->jam_pelaksanaan)->format('H:i') : 'N/A' }} WIB</p>
                    <p class="detail-item"><strong>Biaya:</strong> Rp {{ number_format($lomba->biaya_lomba ?? 0, 0, ',', '.') }}</p>
                    <p class="detail-item"><strong>No. Rekening:</strong> {{ $lomba->no_rekening ?? 'N/A' }}</p>
                </div>
            </div>
            
            <hr class="my-4">
            
            {{-- Di sini Anda bisa menambahkan tombol aksi lain untuk penyelenggara, misalnya: --}}
            {{-- - Edit Lomba --}}
            {{-- - Lihat Daftar Peserta Lomba Ini --}}
            {{-- - Hapus Lomba --}}
            <div class="text-center">
                <a href="{{ route('penyelenggara.dashboard') }}" class="btn btn-primary" style="font-family: var(--pixel-font); border-radius:0px; background-color: var(--dark-text-color); border-color: var(--dark-text-color);">Kembali ke Dashboard</a>
                {{-- <a href="#" class="btn btn-warning ms-2" style="font-family: var(--pixel-font); border-radius:0px;">Edit Lomba Ini</a> --}}
            </div>

        </div>
    </div>

    {{-- PENTING: Salin atau @include HTML untuk Footer --}}
    <footer class="footer">
        <div class="container">
            <p>&copy; {{ date('Y') }} Jokovent. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>