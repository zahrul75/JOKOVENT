@extends('layouts.admin_app')

@section('title', 'Manajemen Pengguna')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Manajemen Pengguna (Peserta & Penyelenggara)</h1>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            Daftar Semua Pengguna
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-sm">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>No. Telepon</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($penggunaList as $pengguna)
                            <tr>
                                <td>{{ $pengguna->id_pengguna }}</td>
                                <td>{{ $pengguna->username }}</td>
                                <td>{{ $pengguna->nama }}</td>
                                <td>{{ $pengguna->email }}</td>
                                <td>{{ $pengguna->no_telpon }}</td>
                                <td>
                                    @if($pengguna->role == 'penyelenggara')
                                    <span class="badge bg-primary">{{ $pengguna->role }}</span>
                                    @else
                                    <span class="badge bg-secondary">{{ $pengguna->role }}</span>
                                    @endif
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-danger" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#deleteConfirmationModal" 
                                            data-delete-url="{{ route('admin.pengguna.destroy', $pengguna->id_pengguna) }}" 
                                            title="Hapus Pengguna">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                    {{-- <a href="#" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a> --}}
                                    {{-- <button type="button" class="btn btn-sm btn-danger"><i class="bi bi-trash-fill"></i></button> --}}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data pengguna.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{-- Link Pagination --}}
            <div class="d-flex justify-content-center">
                {{ $penggunaList->links() }}
            </div>
        </div>
    </div>
    {{-- Letakkan di bagian bawah file resources/views/admin/pengguna/index.blade.php --}}

<div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="deleteModalLabel"><i class="bi bi-exclamation-triangle-fill"></i> Konfirmasi Penghapusan</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Apakah Anda yakin ingin menghapus pengguna ini?
        <p class="text-danger small mt-2">Semua data terkait (seperti riwayat pendaftaran) juga akan ikut terhapus secara permanen. Tindakan ini tidak dapat dibatalkan.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        {{-- Form ini action-nya akan diisi oleh JavaScript --}}
        <form id="deleteForm" action="#" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Ya, Hapus</button>
        </form>
      </div>
    </div>
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var deleteModal = document.getElementById('deleteConfirmationModal');
    if(deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function (event) {
            // Tombol yang memicu modal
            var button = event.relatedTarget; 
            
            // Ambil URL hapus dari atribut data-delete-url pada tombol
            var deleteUrl = button.getAttribute('data-delete-url');
            
            // Cari form di dalam modal
            var deleteForm = document.getElementById('deleteForm');
            
            // Set action pada form di dalam modal dengan URL yang benar
            deleteForm.action = deleteUrl;
        });
    }
});
</script>
@endsection