@extends('layouts.admin_app') {{-- Menggunakan layout utama admin --}}

@section('title', 'Dashboard Admin')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Dashboard</h1>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-hourglass-split"></i> Lomba Pending</h5>
                    <p class="card-text fs-2 fw-bold">{{ $jumlah_lomba_pending }}</p>
                    <a href="{{ route('admin.lomba.index') }}" class="text-white">Lihat Detail &raquo;</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-person-plus-fill"></i> Pendaftar Pending</h5>
                    <p class="card-text fs-2 fw-bold">{{ $jumlah_pendaftaran_pending }}</p>
                    <a href="{{ route('admin.pendaftaran.index') }}" class="text-white">Lihat Detail &raquo;</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-trophy-fill"></i> Total Lomba</h5>
                    <p class="card-text fs-2 fw-bold">{{ $total_lomba }}</p>
                    <a href="{{ route('admin.lomba.index') }}" class="text-white">Kelola Lomba</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card text-white bg-secondary">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-people-fill"></i> Total Pengguna</h5>
                    <p class="card-text fs-2 fw-bold">{{ $total_pengguna }}</p>
                    <a href="{{ route('admin.pengguna.index') }}" class="text-white">Kelola Pengguna</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Anda bisa menambahkan ringkasan atau grafik lain di sini --}}
    <h2 class="mt-4">Selamat Datang Admin!</h2>
    <p>Gunakan menu di samping untuk mengelola konten website Jokovent.</p>
@endsection