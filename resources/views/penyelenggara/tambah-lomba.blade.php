<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Lomba Baru - Penyelenggara Jokovent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400..700&display=swap" rel="stylesheet">
    <style>
        :root {
            --background-image-url: url("{{ asset('images/bg6.gif') }}");
            --pixel-font: 'Pixelify Sans', sans-serif;
            --dark-text-color: #2c3e50;
            --light-text-color: #f0f0f0;
            --pixel-border-color: rgba(0, 0, 0, 0.2);
            --accent-color: #0d6efd; /* Biru Bootstrap sebagai aksen */
            --navbar-bg: rgba(0, 0, 0, 0.85);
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

        /* --- Navbar, Offcanvas, Dropdown Styles --- */
        .navbar { font-family: var(--pixel-font) !important; background-color: var(--navbar-bg) !important; border-bottom: 2px solid rgba(255, 255, 255, 0.2); box-shadow: 0 0 15px rgba(0, 0, 0, 0.5); padding: 8px 0; }
        .navbar-brand { color: #ffffff !important; font-size: 1.6rem; text-shadow: 1px 1px 0px rgba(0,0,0,0.7); }
        .navbar .nav-link { color: #ffffff !important; font-size: 1.1rem; text-transform: uppercase; transition: all 0.2s ease-in-out; }
        .navbar .nav-link.active, .navbar .nav-link:hover { color: #80d0ff !important; transform: scale(1.05); }
        .navbar-toggler { border-color: rgba(255,255,255,0.4); border-radius: 0px; }
        .navbar-toggler-icon { background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e"); }
        .offcanvas { font-family: var(--pixel-font); background-color: rgba(0,0,0,0.95) !important; color: white; border-right: 2px solid rgba(255,255,255,0.2); }
        .profile-circle-navbar { width: 36px; height: 36px; background-color: #fff; color: #343a40; border-radius: 0px; border: 1px solid #343a40; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.1em; overflow: hidden; }
        .profile-circle-navbar img { width: 100%; height: 100%; object-fit: cover; }
        .dropdown-menu { font-family: var(--pixel-font) !important; border-radius: 0px !important; border: 1px solid rgba(255,255,255,0.3) !important; background-color: var(--navbar-bg); }
        .dropdown-menu-dark .dropdown-item { color: var(--light-text-color); }
        .dropdown-menu-dark .dropdown-item:hover, .dropdown-menu-dark .dropdown-item:focus { background-color: rgba(255,255,255,0.15); color: #80d0ff; }
        .dropdown-item svg { margin-right: 0.75rem; vertical-align: text-bottom; }

        /* --- Content Form Styling --- */
        .form-container-card {
            background-color: rgba(255, 255, 255, 0.8); /* DIBUAT LEBIH TRANSPARAN (80% Opacity) */
            border-radius: 0px;
            border: 2px solid var(--pixel-border-color);
            padding: 35px;
            margin-bottom: 30px;
            margin-top: 20px;
        }
        .form-container-card h3 {
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
            margin-bottom: 30px;
            font-size: 2rem;
        }
        .form-label {
            font-weight: bold;
            margin-bottom: .4rem;
            font-size: 1.1rem;
        }
        .form-control, .form-select {
            border-radius: 0px;
            border: 2px solid var(--pixel-border-color);
            background-color: rgba(255,255,255,0.7);
            padding: 0.6rem 0.85rem;
            font-size: 1.1rem;
            margin-bottom: 5px;
        }
        .form-control:focus, .form-select:focus {
            background-color: #ffffff;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.25);
        }
        .form-text.text-muted {
            color: #555 !important;
            font-size: 0.9em;
        }
        .btn {
            font-family: var(--pixel-font);
            border-radius: 0px;
            text-transform: uppercase;
            font-weight: bold;
            padding: 0.75rem 1.5rem;
            border-width: 2px;
            width: 100%;
            margin-top: 10px;
        }
        .btn-primary {
            background-color: var(--dark-text-color) !important;
            border-color: var(--dark-text-color) !important;
            color: #ffffff !important;
        }
        .btn-primary:hover {
            background-color: #000 !important;
            border-color: #000 !important;
        }
        .btn-outline-secondary {
            background-color: transparent !important;
            border-color: #6c757d !important;
            color: #6c757d !important;
        }
        .btn-outline-secondary:hover {
            background-color: #6c757d !important;
            color: #ffffff !important;
        }
        .preview-image-lomba {
            max-width: 100%;
            max-height: 250px;
            margin-top: 10px;
            border: 2px dashed var(--pixel-border-color);
            padding: 5px;
            display: none;
            object-fit: contain;
        }
        .alert { border-radius: 0px; border-width: 2px; font-family: var(--pixel-font); }

        /* --- Footer Style --- */
        .footer { background-color: var(--navbar-bg); color: #aaa; padding: 20px 0; text-align: center; margin-top: auto; border-top: 2px solid rgba(255, 255, 255, 0.2); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Penyelenggara</a>
            </div>
    </nav>
    
    <main class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                <div class="form-container-card">
                    <h3>Tambah Lomba Baru</h3>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('penyelenggara.lomba.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nama_lomba" class="form-label">Nama Lomba <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_lomba" name="nama_lomba" value="{{ old('nama_lomba') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="kategori_lomba" class="form-label">Kategori Lomba <span class="text-danger">*</span></label>
                                <select class="form-select" id="kategori_lomba" name="kategori_lomba" required>
                                    <option value="" disabled selected>Pilih Kategori...</option>
                                    @if(isset($kategoriLombaList) && $kategoriLombaList->count() > 0)
                                        @foreach($kategoriLombaList as $kategori)
                                            <option value="{{ $kategori->kategori_lomba }}" {{ old('kategori_lomba') == $kategori->kategori_lomba ? 'selected' : '' }}>{{ $kategori->kategori_lomba }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nama_penyelenggara" class="form-label">Nama Penyelenggara <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_penyelenggara" name="nama_penyelenggara" value="{{ old('nama_penyelenggara', $organizer->nama ?? '') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email_penyelenggara" class="form-label">Email Kontak Event <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email_penyelenggara" name="email_penyelenggara" value="{{ old('email_penyelenggara', $organizer->email ?? '') }}" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_pelaksanaan" class="form-label">Tanggal Pelaksanaan <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal_pelaksanaan" name="tanggal_pelaksanaan" value="{{ old('tanggal_pelaksanaan') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="jam_pelaksanaan" class="form-label">Jam Pelaksanaan <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" id="jam_pelaksanaan" name="jam_pelaksanaan" value="{{ old('jam_pelaksanaan') }}" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="biaya_lomba" class="form-label">Biaya Pendaftaran (Rp) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="biaya_lomba" name="biaya_lomba" value="{{ old('biaya_lomba', 0) }}" required min="0">
                                <small class="form-text text-muted">Isi 0 jika gratis.</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="no_rekening" class="form-label">Nomor Rekening Pembayaran <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="no_rekening" name="no_rekening" value="{{ old('no_rekening') }}" required>
                                <small class="form-text text-muted">Misal: BCA 123456 a/n Jokovent.</small>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="status_lomba" class="form-label">Status Lomba Awal <span class="text-danger">*</span></label>
                            <select class="form-select" id="status_lomba" name="status_lomba" required>
                                <option value="Pending" {{ old('status_lomba', 'Pending') == 'Pending' ? 'selected' : '' }}>Pending (Menunggu Persetujuan)</option>
                                <option value="Diterima" {{ old('status_lomba') == 'Diterima' ? 'selected' : '' }}>Diterima (Langsung Publikasi)</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="gambar" class="form-label">Gambar Lomba (Poster/Banner)</label>
                            <input type="file" class="form-control" id="gambar" name="gambar" onchange="previewLombaImage()">
                            <small class="form-text text-muted">Format: JPG, PNG, WEBP. Maks: 2MB.</small>
                            <img id="lombaImagePreview" src="#" alt="Preview Gambar Lomba" class="preview-image-lomba"/>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('penyelenggara.dashboard') }}" class="btn btn-outline-secondary order-md-1">Batal</a>
                            <button type="submit" class="btn btn-primary order-md-2">Simpan Lomba</button>
                        </div>
                    </form>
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
    <script>
        function previewLombaImage() {
            const preview = document.getElementById('lombaImagePreview');
            const fileInput = document.getElementById('gambar');
            const file = fileInput.files[0];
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