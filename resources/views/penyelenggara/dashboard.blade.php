<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penyelenggara - Jokovent Pixel Edition</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400..700&display=swap" rel="stylesheet">
    <style>
        :root {
        --background-image-url: url("{{ asset('images/bg5.gif') }}");
        --pixel-font: 'Pixelify Sans', sans-serif;
        --dark-text-color:rgb(0, 0, 0);
        --pixel-border-color: rgba(134, 134, 134, 0.2); 
        --pixel-modal-bg: rgba(71, 71, 71, 0.9);
        --pixel-modal-header-bg: rgba(48, 48, 48, 0.85);
        --pixel-modal-content-bg: rgba(50, 50, 50, 0.45); 
        --pixel-modal-header-bg: rgba(58, 58, 58, 0.75);  
        --pixel-button-bg: rgba(74, 74, 74, 0.85);       
        --pixel-button-border: rgba(106, 106, 106, 0.85); 
        --pixel-button-text: #ffffff;
        --pixel-text-light: #e0e0e0;
    }
    .modal-content {
        font-family: var(--pixel-font) !important;
        border-radius: 0px !important; 
        border: 2px solid var(--pixel-border-color) !important;
        background-color: var(--pixel-modal-content-bg) !important;
        color: var(--pixel-text-light) !important; 
        box-shadow: 0 0 10px rgba(75, 75, 75, 0.5); 
    }

    .modal-header {
        background-color: var(--pixel-modal-header-bg) !important;
        color: var(--pixel-text-light) !important;
        border-bottom: 2px solid var(--pixel-border-color) !important;
        border-radius: 0px !important; /* Pastikan header juga tidak ada radius jika kontennya tidak */
        padding: 0.8rem 1rem; /* Sesuaikan padding */
    }

    .modal-header .modal-title {
        font-size: 1.5rem; /* Ukuran font judul modal */
        font-weight: bold;
        text-transform: uppercase; /* Mungkin cocok dengan tema pixel */
    }

    .modal-header .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%); /* Membuat tombol close menjadi putih */
        border: 1px solid white; /* Optional: border untuk tombol close */
        border-radius: 0px;
        opacity: 0.8;
    }
    .modal-header .btn-close:hover {
        opacity: 1;
    }

    .modal-body {
        font-size: 1.1rem; /* Ukuran font isi modal */
        padding: 20px;
        line-height: 1.6;
        background-color: transparent; /* Biarkan mengambil dari .modal-content atau set spesifik */
    }

    .modal-footer {
        background-color: var(--pixel-modal-header-bg) !important; /* Samakan dengan header atau bedakan sedikit */
        border-top: 2px solid var(--pixel-border-color) !important;
        border-radius: 0px !important;
        padding: 0.8rem 1rem;
    }
        body {
            font-family: var(--pixel-font) !important;
            background-image: var(--background-image-url);
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: var(--dark-text-color);
            padding-top: 70px;
        }
        
        /* --- Navbar Pixel Style --- */
        .navbar {
            font-family: var(--pixel-font) !important;
            background-color: rgba(0, 0, 0, 0.8) !important;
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

        /* --- Profile Dropdown & Circle --- */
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
        .dropdown-menu-dark .dropdown-item svg {
            margin-right: 0.75rem; 
            vertical-align: text-bottom; 
            width: 16px; 
            height: 16px; 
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

        /* --- Main Content Containers --- */
        .header-section, .content-section {
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 0px;
            border: 2px solid rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-bottom: 30px;
        }
        .header-section {
            text-align: center;
        }
        .header-section .display-5, .header-section .username-text, .header-section .lead {
            color: var(--dark-text-color);
            text-shadow: none;
        }
        .header-section .username-text {
            color: #0056b3;
            font-weight: bold;
        }
        .content-section h4 {
            font-family: var(--pixel-font);
            color: var(--dark-text-color);
            text-transform: uppercase;
            font-weight: bold;
        }

        .lomba-card, .kategori-card {
            background-color: rgba(255, 255, 255, 0.7);
            border: 1px solid rgba(0,0,0,0.1);
            border-radius: 0px;
            padding: 15px;
            margin-bottom: 20px;
            text-align: center;
            transition: background-color 0.2s ease, transform 0.2s ease-out; 
        }
        .lomba-card:hover, .kategori-card:hover {
            background-color: rgba(255, 255, 255, 0.9);
            transform: scale(1.03); 
            z-index: 10; 
        }
        .lomba-card .gambar, .kategori-card .gambar {
            height: 200px; /* Tinggi kontainer gambar Anda */
            background-color: #e9ecef; /* Warna latar jika ada ruang kosong karena 'contain' */
            border-radius: 0px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden; 
        }
        .gambar-placeholder-content {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: #6c757d;
        }
        .lomba-card .gambar img, .kategori-card .gambar img {
            width: 100%;
            height: 100%; 
            object-fit: cover; /* <<<<<< DIUBAH MENJADI CONTAIN */
        }
        .lomba-card h6, .kategori-card h6 {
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
                    <li><a class="nav-link {{ request()->routeIs('penyelenggara.profile') ? 'active' : '' }}" href="{{ route('penyelenggara.profile') }}">Profile </a></li>
                    <li><a class="nav-link {{ request()->routeIs('penyelenggara.riwayat_lomba') ? 'active' : '' }}" href="{{ route('penyelenggara.riwayat_lomba') }}">Lomba Saya</a></li>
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
                        <li>
                            <a class="dropdown-item" href="{{ route('penyelenggara.profile') }}"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16"><path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/><path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/></svg> Profile</a></li>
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
    <div class="container mt-4">
        <div class="header-section text-center">
            <h1 class="display-5">Selamat Datang</h1>
            <p class="username-text">{{ $organizer->nama ?? $organizer->username ?? 'Penyelenggara' }}!</p> 
            <p class="lead">Kelola dan promosikan lomba Anda melalui Jokovent.</p>
        </div>
        
        <div class="content-section text-center"> 
            <h4 class="mb-3">Kelola Lomba Anda</h4>
            <div class="d-flex justify-content-center align-items-center">
                <span style="font-size: 1.1rem; margin-right: 15px; color: var(--dark-text-color);">Ingin mengadakan lomba baru?</span>
                <a href="{{ route('penyelenggara.lomba.create') }}" class="btn btn-lg" style="background-color: var(--dark-text-color); color: white; border-radius: 0px; font-family: var(--pixel-font); text-transform:uppercase;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-plus-lg" viewBox="0 0 16 16" style="margin-bottom: 3px;">
                    <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2Z"/>
                    </svg>
                    Tambah Lomba
                </a>
            </div>
        </div>
        <div class="content-section">
            <h4 class="mb-4 text-center">Lomba yang Tersedia</h4>
            <div class="row">
                @forelse ($lombaTersedia as $lomba)
                    <div class="col-lg-4 col-md-6">
                        <div class="lomba-card">
                            <div class="gambar">
                                @if ($lomba->gambar)
                                    <img src="{{ asset('storage/' . $lomba->gambar) }}" alt="{{ $lomba->nama_lomba }}">
                                @else
                                    <span>gambar</span>
                                @endif
                            </div>
                            <h6>{{ $lomba->nama_lomba }}</h6>
                            <p class="text-muted">{{ $lomba->kategori_lomba }}</p>
                            <a href="{{ route('penyelenggara.lomba.show', ['id_lomba' => $lomba->id_lomba]) }}" class="btn btn-dark btn-sm mt-2">Detail Lomba</a>
                        </div>
                    </div>
                @empty
                    <p class="text-center">Tidak ada lomba yang tersedia saat ini.</p>
                @endforelse
            </div>
        </div>

        <div class="content-section">
            <h4 class="mb-4 text-center">Kategori Lomba</h4>
            <div class="row">
                @forelse ($kategoriLomba as $kategori)
                    <div class="col-lg-4 col-md-6">
                        <a href="{{ route('penyelenggara.lomba.by_kategori', ['kategori' => $kategori->kategori_lomba]) }}" class="text-decoration-none">
                            {{-- Gunakan kelas .kategori-card untuk pembungkus utama --}}
                            <div class="kategori-card">
                                {{-- Di dalamnya, buat div dengan kelas .gambar, sama seperti lomba-card --}}
                                <div class="gambar">
                                    @if ($kategori->gambar_kategori)
                                        <img src="{{ asset('storage/' . $kategori->gambar_kategori) }}" alt="{{ $kategori->kategori_lomba }}">
                                    @else
                                        {{-- Placeholder jika tidak ada gambar --}}
                                        <div class="gambar-placeholder-content">
                                            <span>{{ $kategori->kategori_lomba }}</span>
                                        </div>
                                    @endif
                                </div>
                                <h6>{{ $kategori->kategori_lomba }}</h6>
                            </div>
                        </a>
                    </div>
                @empty
                    <p class="text-center">Tidak ada kategori lomba yang tersedia.</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="modal fade" id="infoPopupModal" tabindex="-1" aria-labelledby="infoPopupModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="font-family: var(--pixel-font); border-radius: 0px; border: 2px solid rgba(0,0,0,0.2);"> {{-- Contoh styling inline untuk tema pixel --}}
      <div class="modal-header" style="background-color: rgba(0,0,0,0.8); color: white; border-bottom: 1px solid rgba(255,255,255,0.2);">
        <h5 class="modal-title" id="infoPopupModalLabel" style="font-size: 1.3rem;">Informasi Penting</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="infoPopupModalBody" style="background-color: rgba(255,255,255,0.9); color: var(--dark-text-color); font-size: 1.1rem; padding: 20px;">
        {{-- Pesan akan dimasukkan di sini oleh JavaScript --}}
      </div>
      <div class="modal-footer" style="background-color: rgba(240,240,240,0.85); border-top: 1px solid rgba(0,0,0,0.1);">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal" style="font-family: var(--pixel-font); border-radius: 0px; background-color: var(--dark-text-color); border-color: var(--dark-text-color); font-weight: bold;">OK</button>
      </div>
    </div>
  </div>
</div>
    <footer class="footer">
        <div class="container">
            <p>&copy; {{ date('Y') }} Jokovent. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        @if (session('popup_info'))
            // Ambil elemen modal
            var infoModalElement = document.getElementById('infoPopupModal');
            if (infoModalElement) {
                // Buat instance Bootstrap Modal
                var infoModal = new bootstrap.Modal(infoModalElement);
                // Masukkan pesan dari session ke dalam body modal
                document.getElementById('infoPopupModalBody').innerHTML = "{{ session('popup_info') }}"; 
            infoModal.show();
                // Tampilkan modal
                infoModal.show();
            }
        @endif

        // Anda bisa melakukan hal serupa untuk session('popup_error') atau session('popup_success') jika perlu modal berbeda
        @if (session('popup_error'))
            var errorModalElement = document.getElementById('infoPopupModal'); // Bisa gunakan modal yang sama atau buat modal khusus error
            if (errorModalElement) {
                var errorModal = new bootstrap.Modal(errorModalElement);
                document.getElementById('infoPopupModalLabel').innerText = "Error"; // Ganti judul jika perlu
                document.getElementById('infoPopupModalBody').innerText = "{{ htmlspecialchars(addslashes(session('popup_error'))) }}";
                errorModal.show();
            }
        @endif
    });
</script>
</body>
</html