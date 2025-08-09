@extends('layouts.admin_app') {{-- Menggunakan layout utama admin --}}

@section('title', 'Manajemen Pendaftaran')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Manajemen Pendaftaran Lomba</h1>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            Daftar Semua Peserta yang Mendaftar
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-sm">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Lomba</th>
                            <th>Nama Peserta</th>
                            <th>Bukti Bayar</th>
                            <th>Status Pendaftaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pendaftaranList as $pendaftaran)
                            <tr>
                                <td>{{ $pendaftaran->id_pendaftaran }}</td>
                                <td>{{ $pendaftaran->nama_lomba }}</td>
                                <td>{{ $pendaftaran->nama_peserta }}</td>
                                <td>
                                    @if($pendaftaran->bukti_pembayaran)
                                        {{-- Pastikan Anda sudah menjalankan 'php artisan storage:link' --}}
                                        <a href="{{ asset('storage/' . $pendaftaran->bukti_pembayaran) }}" target="_blank" class="btn btn-sm btn-info">Lihat</a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge 
                                        @if($pendaftaran->status_pendaftaran == 'Diterima') bg-success 
                                        @elseif($pendaftaran->status_pendaftaran == 'Ditolak') bg-danger 
                                        @else bg-warning text-dark @endif">
                                        {{ $pendaftaran->status_pendaftaran }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        {{-- Form untuk Update Status --}}
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                Aksi
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <form action="{{ route('admin.pendaftaran.update_status', $pendaftaran->id_pendaftaran) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status_pendaftaran" value="Diterima">
                                                        <button type="submit" class="dropdown-item">Terima</button>
                                                    </form>
                                                </li>
                                                <li>
                                                    <form action="{{ route('admin.pendaftaran.update_status', $pendaftaran->id_pendaftaran) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status_pendaftaran" value="Ditolak">
                                                        <button type="submit" class="dropdown-item">Tolak</button>
                                                    </form>
                                                </li>
                                                <li>
                                                    <form action="{{ route('admin.pendaftaran.update_status', $pendaftaran->id_pendaftaran) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status_pendaftaran" value="Pending">
                                                        <button type="submit" class="dropdown-item">Set Pending</button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                        
                                        <button type="button" class="btn btn-sm btn-danger"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deletePendaftaranModal"
                                                data-delete-url="{{ route('admin.pendaftaran.destroy', $pendaftaran->id_pendaftaran) }}"
                                                title="Hapus Pendaftaran">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada data pendaftaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{-- Link Pagination --}}
            <div class="d-flex justify-content-center">
                {{ $pendaftaranList->links() }}
            </div>
        </div>
    </div>

    <div class="modal fade" id="deletePendaftaranModal" tabindex="-1" aria-labelledby="deletePendaftaranModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="deletePendaftaranModalLabel"><i class="bi bi-exclamation-triangle-fill"></i> Konfirmasi Hapus Pendaftaran</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Apakah Anda yakin ingin menghapus data pendaftaran ini? Tindakan ini tidak dapat dibatalkan.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <form id="deletePendaftaranForm" action="#" method="POST" class="d-inline">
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
    var deleteModal = document.getElementById('deletePendaftaranModal');
    if(deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget; 
            var deleteUrl = button.getAttribute('data-delete-url');
            var deleteForm = document.getElementById('deletePendaftaranForm');
            deleteForm.action = deleteUrl;
        });
    }
});
</script>

@endsection