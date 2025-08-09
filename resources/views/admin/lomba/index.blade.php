@extends('layouts.admin_app')

@section('title', 'Manajemen Lomba')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Manajemen Lomba</h1>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            Daftar Semua Lomba
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Lomba</th>
                            <th>Penyelenggara</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lombaList as $lomba)
                            <tr>
                                <td>{{ $lomba->id_lomba }}</td>
                                <td>{{ $lomba->nama_lomba }}</td>
                                <td>{{ $lomba->nama_penyelenggara }}</td>
                                <td>{{ \Carbon\Carbon::parse($lomba->tanggal_pelaksanaan)->format('d M Y') }}</td>
                                <td>
                                    <span class="badge 
                                        @if($lomba->status_lomba == 'Diterima') bg-success 
                                        @elseif($lomba->status_lomba == 'Ditolak') bg-danger 
                                        @else bg-warning text-dark @endif">
                                        {{ $lomba->status_lomba ?: 'Pending' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        {{-- Form untuk Update Status --}}
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                Ubah Status
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <form action="{{ route('admin.lomba.update_status', $lomba->id_lomba) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status_lomba" value="Diterima">
                                                        <button type="submit" class="dropdown-item">Diterima</button>
                                                    </form>
                                                </li>
                                                <li>
                                                    <form action="{{ route('admin.lomba.update_status', $lomba->id_lomba) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status_lomba" value="Ditolak">
                                                        <button type="submit" class="dropdown-item">Ditolak</button>
                                                    </form>
                                                </li>
                                                <li>
                                                    <form action="{{ route('admin.lomba.update_status', $lomba->id_lomba) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status_lomba" value="Pending">
                                                        <button type="submit" class="dropdown-item">Pending</button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-danger"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteLombaModal"
                                                data-delete-url="{{ route('admin.lomba.destroy', $lomba->id_lomba) }}"
                                                title="Hapus Lomba">
                                            <i class="bi bi-trash-fill"></i> Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada data lomba.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center">
                {{ $lombaList->links() }}
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteLombaModal" tabindex="-1" aria-labelledby="deleteLombaModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="deleteLombaModalLabel"><i class="bi bi-exclamation-triangle-fill"></i> Konfirmasi Hapus Lomba</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Apakah Anda yakin ingin menghapus lomba ini?
        <p class="text-danger small mt-2">Semua data pendaftaran yang terkait dengan lomba ini juga akan ikut terhapus secara permanen.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <form id="deleteLombaForm" action="#" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Ya, Hapus Lomba</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var deleteModal = document.getElementById('deleteLombaModal');
    if(deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget; 
            var deleteUrl = button.getAttribute('data-delete-url');
            var deleteForm = document.getElementById('deleteLombaForm');
            deleteForm.action = deleteUrl;
        });
    }
});
</script>
@endsection