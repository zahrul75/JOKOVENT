<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lomba Kategori: {{ $kategori }} - Penyelenggara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400..700&display=swap" rel="stylesheet">
    <style>

        :root {
            --background-image-url: url("{{ asset('images/bg12.gif') }}");
            --pixel-font: 'Pixelify Sans', sans-serif;
            --dark-text-color:rgb(0, 0, 0);
  
        }
        body {
            font-family: var(--pixel-font) !important;
            background-image: var(--background-image-url);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        main.container {
            flex-grow: 1;
        }

        .content-section {
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 0px;
            border: 2px solid rgba(0, 0, 0, 0.1);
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
            transition: transform 0.2s ease-out; 
        }
        .lomba-card:hover {
            transform: scale(1.03);
            z-index: 10;
        }
        .lomba-card .gambar {
            height: 200px;
            background-color: #e9ecef;
            overflow: hidden; 
        }
        .lomba-card .gambar img {
            width: 100%; height: 100%; object-fit: contain;
        }
        .lomba-card .btn {
            font-family: var(--pixel-font);
            border-radius: 0px;
            text-transform: uppercase;
        }
        .footer {
            margin-top: auto;
        }
        .pagination { --bs-pagination-border-radius: 0; }
    </style>
</head>
<body>
    {{-- PENTING: Salin atau @include HTML untuk Navbar & Offcanvas dari dashboard penyelenggara --}}
    {{-- Pastikan variabel $organizer digunakan --}}

    <main class="container mt-4">
        <div class="content-section">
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
                            <p class="text-muted">{{ $lomba->nama_penyelenggara }}</p> {{-- Menampilkan nama penyelenggara --}}
                            
                            {{-- Tombol diubah menjadi "Detail Lomba" dan mengarah ke route detail penyelenggara --}}
                            <a href="{{ route('penyelenggara.lomba.show', ['id_lomba' => $lomba->id_lomba]) }}" class="btn btn-dark btn-sm mt-2">Detail Lomba</a>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center" style="border-radius: 0px;">
                            Tidak ada lomba untuk kategori "{{ $kategori }}" saat ini.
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
                <a href="{{ route('penyelenggara.dashboard') }}" class="btn btn-secondary" style="font-family: var(--pixel-font); border-radius:0px; text-transform:uppercase;">
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </main>

    {{-- PENTING: Salin atau @include HTML untuk Footer --}}

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>