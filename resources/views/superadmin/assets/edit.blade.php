@extends('superadmin')

@section('title', 'Edit Asset - Superadmin')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-edit mr-2"></i>Edit Asset: {{ $asset->asset_code }}
        </h1>
        <div>
            <a href="{{ route('superadmin.assets.show', $asset->id) }}" class="btn btn-info btn-sm mr-2">
                <i class="fas fa-eye"></i> Lihat Detail
            </a>
            <a href="{{ route('superadmin.assets.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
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
        <div class="card-header py-3 bg-gradient-warning">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fas fa-laptop mr-2"></i>Form Edit Asset
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('superadmin.assets.update', $asset->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <!-- Basic Information -->
                    <div class="col-md-6">
                        <h5 class="text-warning mb-3">Informasi Dasar</h5>
                        
                        <div class="form-group">
                            <label for="item_id">Jenis Asset <span class="text-danger">*</span></label>
                            <select name="item_id" id="item_id" class="form-control" required>
                                <option value="">Pilih Jenis Asset</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}" {{ (old('item_id') ?? $asset->item_id) == $item->id ? 'selected' : '' }}>
                                        {{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="name">Nama Asset <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') ?? $asset->name }}" required>
                            <small class="form-text text-muted">Contoh: Printer Canon LBP2900, Mouse Logitech G102, dll.</small>
                        </div>

                        <div class="form-group">
                            <label for="division">Divisi</label>
                            <input type="text" name="division" id="division" class="form-control" value="{{ old('division') ?? $asset->division }}" placeholder="Masukkan divisi">
                        </div>

                        <div class="form-group">
                            <label for="location_id">Lokasi <span class="text-danger">*</span></label>
                            <select name="location_id" id="location_id" class="form-control" required>
                                <option value="">Pilih Lokasi</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->id }}" {{ (old('location_id') ?? $asset->location_id) == $location->id ? 'selected' : '' }}>
                                        {{ $location->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="brand">Brand/Merk <span class="text-danger">*</span></label>
                            <input type="text" name="brand" id="brand" class="form-control" value="{{ old('brand') ?? $asset->brand }}" required>
                        </div>

                        <div class="form-group">
                            <label for="serial_number">Serial Number</label>
                            <input type="text" name="serial_number" id="serial_number" class="form-control" value="{{ old('serial_number') ?? $asset->serial_number }}" placeholder="Masukkan serial number (opsional)">
                        </div>

                        <div class="form-group">
                            <label for="asset_number">Asset Number</label>
                            <input type="text" name="asset_number" id="asset_number" class="form-control" value="{{ old('asset_number') ?? $asset->asset_number }}">
                        </div>

                        <div class="form-group">
                            <label>Kode Asset (Auto-generated)</label>
                            <input type="text" class="form-control" value="{{ $asset->asset_code }}" readonly>
                            <small class="form-text text-muted">Kode ini di-generate otomatis dan tidak dapat diubah</small>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div class="col-md-6">
                        <h5 class="text-warning mb-3">Informasi Tambahan</h5>
                        
                        <div class="form-group">
                            <label for="specs">Spesifikasi</label>
                            <textarea name="specs" id="specs" class="form-control" rows="3">{{ old('specs') ?? $asset->specifications }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="purchase_date">Tanggal Pembelian</label>
                            <input type="date" name="purchase_date" id="purchase_date" class="form-control" value="{{ old('purchase_date') ?? ($asset->purchase_date ? $asset->purchase_date->format('Y-m-d') : '') }}">
                        </div>

                        <div class="form-group">
                            <label for="purchase_price">Harga Pembelian</label>
                            <input type="number" name="purchase_price" id="purchase_price" class="form-control" step="0.01" min="0" value="{{ old('purchase_price') ?? $asset->purchase_price }}">
                        </div>

                        <div class="form-group">
                            <label for="warranty_end">Akhir Garansi</label>
                            <input type="date" name="warranty_end" id="warranty_end" class="form-control" value="{{ old('warranty_end') ?? ($asset->warranty_end ? $asset->warranty_end->format('Y-m-d') : '') }}">
                        </div>

                        <div class="form-group">
                            <label for="condition">Kondisi <span class="text-danger">*</span></label>
                            <select name="condition" id="condition" class="form-control" required>
                                <option value="">Pilih Kondisi</option>
                                <option value="baik" {{ (old('condition') ?? $asset->condition) == 'baik' ? 'selected' : '' }}>Baik</option>
                                <option value="rusak" {{ (old('condition') ?? $asset->condition) == 'rusak' ? 'selected' : '' }}>Rusak</option>
                                <option value="maintenance" {{ (old('condition') ?? $asset->condition) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="status">Status <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="">Pilih Status</option>
                                <option value="aktif" {{ (old('status') ?? $asset->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="non_aktif" {{ (old('status') ?? $asset->status) == 'non_aktif' ? 'selected' : '' }}>Non Aktif</option>
                                <option value="disposal" {{ (old('status') ?? $asset->status) == 'disposal' ? 'selected' : '' }}>Disposal</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="assigned_user">Assigned User</label>
                            <input type="text" name="assigned_user" id="assigned_user" class="form-control" value="{{ old('assigned_user') ?? $asset->assigned_user }}" placeholder="Masukkan nama user yang ditugaskan">
                        </div>

                        <div class="form-group">
                            <label for="assigned_to">Assigned User</label>
                            <select name="assigned_to" id="assigned_to" class="form-control">
                                <option value="">Pilih User</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ (old('assigned_to') ?? $asset->assigned_to) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="notes">Catatan</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3">{{ old('notes') ?? $asset->notes }}</textarea>
                        </div>
                    </div>
                </div>

                <hr>
                <div class="text-right">
                    <a href="{{ route('superadmin.assets.index') }}" class="btn btn-secondary mr-2">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save"></i> Update Asset
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection