@extends('superadmin')

@section('title', 'Manajemen Kategori & Kode Item - Superadmin')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-tags mr-2"></i>Manajemen Kategori & Kode Item
        </h1>
        <a href="{{ route('superadmin.manage.branches') }}" class="btn btn-success">
            <i class="fas fa-map-marker-alt mr-2"></i>Kelola Cabang
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @elseif (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-gradient-primary">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-tags mr-2"></i>Manajemen Kategori & Kode Item
                    </h6>
                </div>
                <div class="card-body">
                    <!-- Form Tambah Kategori/Item -->
                    <form id="addItemForm" action="{{ route('superadmin.items.store') }}" method="POST" class="mb-4">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="input-group mb-2">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                    </div>
                                    <input type="text" name="name" class="form-control" placeholder="Nama kategori/item..." required value="{{ old('name') }}">
                                </div>
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-2">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-code"></i></span>
                                    </div>
                                    <input type="text" name="code" class="form-control" placeholder="Kode (contoh: PRN)" required value="{{ old('code') }}" maxlength="10" style="text-transform: uppercase;">
                                </div>
                                @error('code')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="fas fa-plus"></i> Tambah
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Daftar Kategori/Item -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="35%">Nama Kategori/Item</th>
                                    <th width="15%">Kode</th>
                                    <th width="15%">Jumlah Laporan</th>
                                    <th width="15%">Jumlah Asset</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($items as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <strong>{{ $item->name }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge badge-primary">{{ $item->code }}</span>
                                        </td>
                                        <td>
                                            <span class="badge badge-info">
                                                {{ \DB::table('report_details')
                                                    ->join('reports', 'report_details.report_id', '=', 'reports.id')
                                                    ->where('report_details.item_id', $item->id)
                                                    ->distinct('reports.id')
                                                    ->count('reports.id') }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-success">
                                                {{ $item->assets()->count() ?? 0 }}
                                            </span>
                                        </td>
                                        <td>
                                            <!-- Tombol Edit -->
                                            <button type="button" class="btn btn-sm btn-warning mr-1" data-toggle="modal" data-target="#editItemModal{{ $item->id }}" title="Edit Item">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            
                                            @if($item->reports()->count() == 0 && ($item->assets()->count() ?? 0) == 0)
                                                <form action="{{ route('superadmin.items.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus item ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus Item">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-muted small">Tidak dapat dihapus</span>
                                            @endif
                                        </td>
                                    </tr>

                                    <!-- Modal Edit Item -->
                                    <div class="modal fade" id="editItemModal{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="editItemModalLabel{{ $item->id }}" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editItemModalLabel{{ $item->id }}">
                                                        <i class="fas fa-edit mr-2"></i>Edit Item & Kode
                                                    </h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <form action="{{ route('superadmin.items.update', $item->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <label for="itemName{{ $item->id }}">
                                                                <i class="fas fa-tag mr-1"></i>Nama Item/Kategori
                                                            </label>
                                                            <input type="text" class="form-control" id="itemName{{ $item->id }}" name="name" value="{{ $item->name }}" required>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="itemCode{{ $item->id }}">
                                                                <i class="fas fa-code mr-1"></i>Kode Item
                                                            </label>
                                                            <input type="text" class="form-control" id="itemCode{{ $item->id }}" name="code" value="{{ $item->code }}" required maxlength="10" style="text-transform: uppercase;">
                                                            <small class="form-text text-muted">Maksimal 10 karakter, akan otomatis diubah ke huruf besar</small>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                            <i class="fas fa-times mr-1"></i>Batal
                                                        </button>
                                                        <button type="submit" class="btn btn-primary">
                                                            <i class="fas fa-save mr-1"></i>Simpan Perubahan
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            <div class="py-4">
                                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                                <p class="text-muted">Belum ada kategori/item yang terdaftar.</p>
                                                <p class="text-muted small">Silakan tambahkan kategori/item baru menggunakan form di atas.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Info Section -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <h6><i class="fas fa-info-circle mr-2"></i>Informasi:</h6>
                                <ul class="mb-0">
                                    <li><strong>Nama Item:</strong> Nama kategori atau jenis perangkat (contoh: Printer, Computer/CPU)</li>
                                    <li><strong>Kode Item:</strong> Kode singkat untuk identifikasi (contoh: PRN untuk Printer, CPU untuk Computer)</li>
                                    <li><strong>Hapus Item:</strong> Item hanya dapat dihapus jika tidak digunakan dalam laporan atau asset</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);

        // Auto uppercase for code inputs
        $('input[name="code"]').on('input', function() {
            this.value = this.value.toUpperCase();
        });

        // Form validation - Only for the main add form
        $('#addItemForm').on('submit', function(e) {
            var name = $(this).find('input[name="name"]').val().trim();
            var code = $(this).find('input[name="code"]').val().trim();
            
            if (name === '' || code === '') {
                alert('Nama item dan kode harus diisi!');
                e.preventDefault();
                return false;
            }
            
            if (code.length > 10) {
                alert('Kode maksimal 10 karakter!');
                e.preventDefault();
                return false;
            }
        });

        // Form validation for edit modals
        $('form[action*="items"][method="POST"]').not('#addItemForm').on('submit', function(e) {
            var name = $(this).find('input[name="name"]').val().trim();
            var code = $(this).find('input[name="code"]').val().trim();
            
            if (name === '' || code === '') {
                alert('Nama item dan kode harus diisi!');
                e.preventDefault();
                return false;
            }
            
            if (code.length > 10) {
                alert('Kode maksimal 10 karakter!');
                e.preventDefault();
                return false;
            }
        });

        // Clear main form after successful modal operations
        $('.modal').on('hidden.bs.modal', function() {
            // Reset main form when any modal is closed
            $('#addItemForm')[0].reset();
        });
    });
</script>
@endpush