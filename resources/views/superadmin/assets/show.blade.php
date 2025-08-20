@extends('superadmin')

@section('title', 'Detail Asset - Superadmin')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-laptop mr-2"></i>Detail Asset: {{ $asset->asset_code }}
        </h1>
        <div>
            <a href="{{ route('superadmin.assets.label', $asset->id) }}" class="btn btn-success btn-sm mr-2" target="_blank">
                <i class="fas fa-tags"></i> Cetak Label
            </a>
            <a href="{{ route('superadmin.assets.edit', $asset->id) }}" class="btn btn-warning btn-sm mr-2">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('superadmin.assets.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Basic Information -->
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-gradient-info">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-info-circle mr-2"></i>Informasi Dasar
                    </h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td width="40%"><strong>Kode Asset:</strong></td>
                            <td><span class="badge badge-primary badge-lg">{{ $asset->asset_code }}</span></td>
                        </tr>
                        <tr>
                            <td><strong>Jenis Asset:</strong></td>
                            <td>{{ $asset->item ? $asset->item->name : '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Brand/Merk:</strong></td>
                            <td>{{ $asset->brand }}</td>
                        </tr>
                        <tr>
                            <td><strong>Serial Number:</strong></td>
                            <td><code>{{ $asset->serial_number }}</code></td>
                        </tr>
                        <tr>
                            <td><strong>Asset Number:</strong></td>
                            <td>{{ $asset->asset_number ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Lokasi:</strong></td>
                            <td>{{ $asset->location ? $asset->location->name : '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Kondisi:</strong></td>
                            <td>
                                @if($asset->condition == 'baik')
                                    <span class="badge badge-success">Baik</span>
                                @elseif($asset->condition == 'rusak')
                                    <span class="badge badge-danger">Rusak</span>
                                @else
                                    <span class="badge badge-warning">Maintenance</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Status:</strong></td>
                            <td>
                                @if($asset->status == 'aktif')
                                    <span class="badge badge-primary">Aktif</span>
                                @elseif($asset->status == 'non_aktif')
                                    <span class="badge badge-secondary">Non Aktif</span>
                                @else
                                    <span class="badge badge-dark">Disposal</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Assigned User:</strong></td>
                            <td>{{ $asset->assigned_user ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Divisi:</strong></td>
                            <td>{{ $asset->division ?: '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Additional Information -->
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-gradient-success">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-cogs mr-2"></i>Informasi Tambahan
                    </h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td width="40%"><strong>Spesifikasi:</strong></td>
                            <td>{{ $asset->specifications ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal Pembelian:</strong></td>
                            <td>{{ $asset->purchase_date ? $asset->purchase_date->format('d/m/Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Harga Pembelian:</strong></td>
                            <td>{{ $asset->purchase_price ? 'Rp ' . number_format($asset->purchase_price, 0, ',', '.') : '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Akhir Garansi:</strong></td>
                            <td>
                                @if($asset->warranty_end)
                                    {{ $asset->warranty_end->format('d/m/Y') }}
                                    @if($asset->warranty_end->isPast())
                                        <span class="badge badge-danger ml-2">Expired</span>
                                    @else
                                        <span class="badge badge-success ml-2">Active</span>
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Catatan:</strong></td>
                            <td>{{ $asset->notes ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Dibuat:</strong></td>
                            <td>{{ $asset->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Diupdate:</strong></td>
                            <td>{{ $asset->updated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-body text-center">
                    <a href="{{ route('superadmin.assets.edit', $asset->id) }}" class="btn btn-warning mr-2">
                        <i class="fas fa-edit"></i> Edit Asset
                    </a>
                    @if($asset->status !== 'aktif')
                        <form action="{{ route('superadmin.assets.destroy', $asset->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus asset ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger mr-2">
                                <i class="fas fa-trash"></i> Hapus Asset
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('superadmin.assets.index') }}" class="btn btn-secondary">
                        <i class="fas fa-list"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection