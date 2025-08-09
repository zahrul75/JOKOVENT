@extends('layouts.admin_app')

@section('title', 'Manajemen Kategori Lomba')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Manajemen Kategori Lomba</h1>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Tambah Kategori Baru</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.kategori.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-5">
                        <div class="mb-3">
                            <label for="kategori_lomba" class="form-label">Nama Kategori</label>
                            <input type="text" class="form-control @error('kategori_lomba') is-invalid @enderror" id="kategori_lomba" name="kategori_lomba" value="{{ old('kategori_lomba') }}" required>
                            @error('kategori_lomba')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="mb-3">
                            <label for="gambar_kategori" class="form-label">Gambar Kategori (Opsional)</label>
                            <input type="file" class="form-control @error('gambar_kategori') is-invalid @enderror" id="gambar_kategori" name="gambar_kategori">
                            @error('gambar_kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <div class="mb-3">
                            <button type="submit" class="btn btn-success w-100">Tambah</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Kategori</th>
                        <th>Gambar Saat Ini</th>
                        <th>Ganti Gambar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kategoriList as $kategori)
                        <tr>
                            <td>{{ $kategori->id_kategori }}</td>
                            <td>{{ $kategori->kategori_lomba }}</td>
                            <td>
                                @if ($kategori->gambar_kategori)
                                    <img src="{{ asset('storage/' . $kategori->gambar_kategori) }}" alt="{{ $kategori->kategori_lomba }}" width="150">
                                @else
                                    <span class="text-muted">Tidak ada gambar</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.kategori.update_gambar', $kategori->id_kategori) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="input-group">
                                        <input type="file" name="gambar_kategori" class="form-control form-control-sm" required>
                                        <button type="submit" class="btn btn-sm btn-primary">Upload</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection