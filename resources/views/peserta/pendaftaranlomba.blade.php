<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Lomba: {{ $lomba->nama_lomba }} - Jokovent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400..700&display=swap" rel="stylesheet">
    <style>
        :root {
            --background-image-url: url("{{ asset('images/bg9.gif') }}"); /* Menggunakan bg9.gif */
            --pixel-font: 'Pixelify Sans', sans-serif;
            --dark-text-color: #2c3e50;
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
        .navbar-brand { font-size: 1.6rem; text-shadow: 1px 1px 0px rgba(0,0,0,0.7); }
        .navbar .nav-link { font-size: 1.1rem; text-transform: uppercase; transition: all 0.2s ease-in-out; }
        .navbar .nav-link.active, .navbar .nav-link:hover { color: #80d0ff !important; transform: scale(1.05); }
        .navbar-toggler { border-color: rgba(255,255,255,0.4); }
        .navbar-toggler-icon { background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e"); }
        .offcanvas { font-family: var(--pixel-font); background-color: rgba(0,0,0,0.95) !important; color: white; border-right: 2px solid rgba(255,255,255,0.2); }
        .offcanvas .nav-link { font-size: 1.2rem; padding: 0.75rem 1rem; color: rgba(255, 255, 255, 0.8); }
        .offcanvas .nav-link:hover, .offcanvas .nav-link.active { background-color: rgba(255, 255, 255, 0.1); color: white; border-radius: 0px; }
        .offcanvas .btn-link { color: #ff6b6b !important; text-align: left; width: 100%; }

        /* --- Profile Dropdown --- */
        .profile-circle-navbar { width: 36px; height: 36px; background-color: #fff; color: #343a40; border-radius: 0px; border: 1px solid #343a40; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.1em; overflow: hidden; }
        .profile-circle-navbar img { width: 100%; height: 100%; object-fit: cover; }
        .dropdown-menu { font-family: var(--pixel-font) !important; border-radius: 0px !important; border: 1px solid rgba(255,255,255,0.3) !important; }
        .dropdown-menu-dark .dropdown-item { color: #e9ecef; }
        .dropdown-menu-dark .dropdown-item:hover, .dropdown-menu-dark .dropdown-item:focus { background-color: #495057; color: white; }
        .dropdown-item svg { margin-right: 0.75rem; vertical-align: text-bottom; }

        /* --- Main Registration Form Container --- */
        .content-section {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 35px;
            border-radius: 0px;
            border: 1px solid rgba(0, 0, 0, 0.15);
            color: var(--dark-text-color);
        }
        .content-section h3, .content-section h5 {
            font-weight: bold;
            text-transform: uppercase;
        }
        .lomba-image-display {
            text-align: center;
            margin-bottom: 25px;
            padding: 10px;
            background-color: rgba(0,0,0,0.05);
            border-radius: 0px;
            border: 1px solid rgba(0,0,0,0.1);
        }
        .lomba-image-display img {
            max-height: 300px;
            max-width: 100%;
            object-fit: contain;
            border-radius: 0px;
        }
        .lomba-info-group {
            background-color: rgba(0,0,0,0.03);
            border: 1px solid rgba(0,0,0,0.1);
            padding: 20px;
            border-radius: 0px;
            margin-bottom: 25px;
        }
        .lomba-info p {
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }
        .form-control, .btn {
            border-radius: 0px !important;
            font-family: var(--pixel-font);
        }
        .form-control {
            border: 1px solid #555;
            padding: .5rem .75rem;
        }
        .btn-primary {
            background-color: var(--dark-text-color);
            border-color: var(--dark-text-color);
            color: #ffffff;
            font-weight: bold;
            padding: 0.75rem;
        }
        .btn-primary:hover {
            background-color: #000;
            border-color: #000;
        }
        .btn-outline-secondary {
            border-color: var(--dark-text-color);
            color: var(--dark-text-color);
            font-weight: bold;
            padding: 0.75rem;
        }
        .btn-outline-secondary:hover {
            background-color: var(--dark-text-color);
            color: #ffffff;
        }
        .preview-image {
            max-width: 200px;
            max-height: 200px;
            margin-top: 10px;
            border: 2px solid rgba(0,0,0,0.2);
            padding: 5px;
            display: none;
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
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu" aria-controls="offcanvasMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <a class="navbar-brand" href="{{ route('pengguna.dashboard') }}">Jokovent</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav mx-auto d-none d-lg-flex">
                    <li class="nav-item"><a class="nav-link" href="{{ route('pengguna.dashboard') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('pengguna.tentang_kami') }}">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('pengguna.cara_ikut') }}">Cara Ikut</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('pengguna.kontak') }}">Kontak</a></li>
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
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasMenu" aria-labelledby="offcanvasMenuLabel">
         </div>

    <main class="container mt-4">
        <div class="content-section">
            <h3 class="text-center">Formulir Pendaftaran Lomba</h3>
            <hr class="mb-4">

            <div class="lomba-image-display">
                @if($lomba->gambar)
                    <img src="{{ asset('storage/' . $lomba->gambar) }}" alt="Gambar {{ $lomba->nama_lomba }}">
                @else
                    <div class="lomba-image-placeholder p-5">
                        <span>Gambar Lomba Tidak Tersedia</span>
                    </div>
                @endif
            </div>

            @if ($errors->any())
                <div class="alert alert-danger border-0 rounded-0">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="lomba-info-group">
                <h5>Detail Lomba</h5>
                <div class="row">
                    <div class="col-md-6 lomba-info">
                        <p><strong>Nama Lomba:</strong> {{ $lomba->nama_lomba }}</p>
                        <p><strong>Kategori:</strong> {{ $lomba->kategori_lomba }}</p>
                        <p><strong>Penyelenggara:</strong> {{ $lomba->nama_penyelenggara }}</p>
                        <p><strong>Email:</strong> {{ $lomba->email_penyelenggara }}</p>
                    </div>
                    <div class="col-md-6 lomba-info">
                        <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($lomba->tanggal_pelaksanaan)->translatedFormat('d F Y') }}</p>
                        <p><strong>Jam:</strong> {{ \Carbon\Carbon::parse($lomba->jam_pelaksanaan)->format('H:i') }} WIB</p>
                        <p><strong>Biaya:</strong> Rp {{ number_format($lomba->biaya_lomba, 0, ',', '.') }}</p>
                        <p><strong>No. Rekening:</strong> {{ $lomba->no_rekening }}</p>
                    </div>
                </div>
            </div>

            <form action="{{ route('pengguna.pendaftaran_lomba.submit', ['id_lomba' => $lomba->id_lomba]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <h5>Data Peserta</h5>
                <div class="mb-3">
                    <label for="nama_peserta" class="form-label">Nama Lengkap Peserta <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nama_peserta" name="nama_peserta" value="{{ old('nama_peserta', $pengguna->nama) }}" required>
                </div>

                <div class="mb-3">
                    <label for="email_peserta" class="form-label">Email Peserta <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email_peserta" name="email_peserta" value="{{ old('email_peserta', $pengguna->email) }}" required>
                </div>

                <div class="mb-3">
                    <label for="bukti_pembayaran" class="form-label">Unggah Bukti Pembayaran <span class="text-danger">*</span></label>
                    <input type="file" class="form-control" id="bukti_pembayaran" name="bukti_pembayaran" required onchange="previewFile()">
                    <small class="form-text text-muted">Format: JPG, PNG. Maks: 2MB.</small>
                    <img id="imagePreview" src="#" alt="Preview Bukti Pembayaran" class="preview-image"/>
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">Daftar Lomba Ini</button>
                    <a href="{{ route('pengguna.dashboard') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; {{ date('Y') }} Jokovent. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function previewFile() {
            const preview = document.getElementById('imagePreview');
            const file = document.querySelector('input[type=file]').files[0];
            const reader = new FileReader();

            reader.addEventListener("load", function () {
                preview.src = reader.result;
                preview.style.display = 'block';
            }, false);

            if (file) {
                reader.readAsDataURL(file);
            } else {
                preview.src = '#';
                preview.style.display = 'none';
            }
        }
    </script>
</body>
</html>