@extends('superadmin')

@section('title', 'Tambah Asset - Superadmin')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-plus mr-2"></i>Tambah Asset Baru
        </h1>
        <a href="{{ route('superadmin.assets.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Form Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-gradient-primary">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fas fa-laptop mr-2"></i>Form Tambah Asset
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('superadmin.assets.store') }}" method="POST">
                @csrf
                
                <div class="row">
                    <!-- Basic Information -->
                    <div class="col-md-6">
                        <h5 class="text-primary mb-3">Informasi Dasar</h5>
                        
                        <div class="form-group">
                            <label for="item_id">Jenis Asset <span class="text-danger">*</span></label>
                            <select name="item_id" id="item_id" class="form-control" required>
                                <option value="">Pilih Jenis Asset</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}" {{ old('item_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="name">Nama Asset <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                            <small class="form-text text-muted">Contoh: Printer Canon LBP2900, Mouse Logitech G102, dll.</small>
                        </div>

                        <div class="form-group">
                            <label for="division">Divisi</label>
                            <input type="text" name="division" id="division" class="form-control" value="{{ old('division') }}" placeholder="Masukkan divisi">
                        </div>

                        <div class="form-group">
                            <label for="location_id">Lokasi <span class="text-danger">*</span></label>
                            <select name="location_id" id="location_id" class="form-control" required>
                                <option value="">Pilih Lokasi</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->id }}" {{ old('location_id') == $location->id ? 'selected' : '' }}>
                                        {{ $location->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="brand">Brand/Merk <span class="text-danger">*</span></label>
                            <input type="text" name="brand" id="brand" class="form-control" value="{{ old('brand') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="serial_number">Serial Number</label>
                            <input type="text" name="serial_number" id="serial_number" class="form-control" value="{{ old('serial_number') }}" placeholder="Masukkan serial number (opsional)">
                        </div>

                        <div class="form-group">
                            <label for="asset_number">Asset Number</label>
                            <input type="text" name="asset_number" id="asset_number" class="form-control" value="{{ old('asset_number') }}">
                            <small class="form-text text-muted">Opsional - akan di-generate otomatis jika kosong</small>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div class="col-md-6">
                        <h5 class="text-primary mb-3">Informasi Tambahan</h5>
                        
                        <div class="form-group">
                            <label for="specs">Spesifikasi</label>
                            <textarea name="specs" id="specs" class="form-control" rows="3">{{ old('specs') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="purchase_date">Tanggal Pembelian</label>
                            <input type="date" name="purchase_date" id="purchase_date" class="form-control" value="{{ old('purchase_date') }}">
                        </div>

                        <div class="form-group">
                            <label for="purchase_price">Harga Pembelian</label>
                            <input type="number" name="purchase_price" id="purchase_price" class="form-control" step="0.01" min="0" value="{{ old('purchase_price') }}">
                        </div>

                        <div class="form-group">
                            <label for="warranty_end">Akhir Garansi</label>
                            <input type="date" name="warranty_end" id="warranty_end" class="form-control" value="{{ old('warranty_end') }}">
                        </div>

                        <div class="form-group">
                            <label for="condition">Kondisi <span class="text-danger">*</span></label>
                            <select name="condition" id="condition" class="form-control" required>
                                <option value="">Pilih Kondisi</option>
                                <option value="baik" {{ old('condition') == 'baik' ? 'selected' : '' }}>Baik</option>
                                <option value="rusak" {{ old('condition') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                                <option value="maintenance" {{ old('condition') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="status">Status <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="">Pilih Status</option>
                                <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="non_aktif" {{ old('status') == 'non_aktif' ? 'selected' : '' }}>Non Aktif</option>
                                <option value="disposal" {{ old('status') == 'disposal' ? 'selected' : '' }}>Disposal</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="assigned_user">Assigned User</label>
                            <input type="text" name="assigned_user" id="assigned_user" class="form-control" value="{{ old('assigned_user') }}" placeholder="Masukkan nama user yang ditugaskan">
                        </div>

                        <div class="form-group">
                            <label for="notes">Catatan</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <hr>
                <div class="text-right">
                    <a href="{{ route('superadmin.assets.index') }}" class="btn btn-secondary mr-2">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Asset
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection