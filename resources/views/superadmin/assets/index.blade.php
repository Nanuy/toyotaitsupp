@extends('superadmin')

@section('title', 'Manajemen Asset - Superadmin')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-laptop mr-2"></i>Manajemen Asset
        </h1>
        <div>
            <a href="{{ route('superadmin.assets.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Asset
            </a>
            <a href="{{ route('superadmin.assets.export') }}" class="btn btn-success btn-sm">
                <i class="fas fa-download"></i> Export CSV
            </a>
        </div>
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

    <!-- Asset Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-gradient-primary">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fas fa-list mr-2"></i>Daftar Asset
            </h6>
        </div>
        <div class="card-body">
            <!-- Filter Form -->
            <div class="row mb-3">
                <div class="col-12">
                    <form method="GET" action="{{ route('superadmin.assets.index') }}" class="form-inline">
                        <div class="form-group mr-3">
                            <label for="search" class="mr-2">Pencarian:</label>
                            <input type="text" name="search" id="search" class="form-control" 
                                   placeholder="Cari asset..." value="{{ request('search') }}">
                        </div>
                        
                        <div class="form-group mr-3">
                            <label for="item_id" class="mr-2">Kategori:</label>
                            <select name="item_id" id="item_id" class="form-control">
                                <option value="">Semua Kategori</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}" 
                                            {{ request('item_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="form-group mr-3">
                            <label for="location_id" class="mr-2">Lokasi:</label>
                            <select name="location_id" id="location_id" class="form-control">
                                <option value="">Semua Lokasi</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->id }}" 
                                            {{ request('location_id') == $location->id ? 'selected' : '' }}>
                                        {{ $location->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="form-group mr-2">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fas fa-search"></i> Filter
                            </button>
                        </div>
                        
                        <div class="form-group">
                            <a href="{{ route('superadmin.assets.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-times"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Filter Status Info -->
            @if(request()->hasAny(['search', 'item_id', 'location_id']))
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <strong><i class="fas fa-filter mr-1"></i>Filter Aktif:</strong>
                            @if(request('search'))
                                <span class="badge badge-primary mr-1">Pencarian: "{{ request('search') }}"</span>
                            @endif
                            @if(request('item_id'))
                                @php
                                    $selectedItem = $items->where('id', request('item_id'))->first();
                                @endphp
                                <span class="badge badge-success mr-1">Kategori: {{ $selectedItem ? $selectedItem->name : 'Unknown' }}</span>
                            @endif
                            @if(request('location_id'))
                                @php
                                    $selectedLocation = $locations->where('id', request('location_id'))->first();
                                @endphp
                                <span class="badge badge-warning mr-1">Lokasi: {{ $selectedLocation ? $selectedLocation->name : 'Unknown' }}</span>
                            @endif
                            <span class="badge badge-secondary">{{ $assets->count() }} hasil ditemukan</span>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    </div>
                </div>
            @endif
            
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable">
                    <!-- Tambah kolom Divisi di header tabel -->
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Kode Asset</th>
                            <th>Jenis</th>
                            <th>Divisi</th>
                            <th>Brand</th>
                            <th>Serial Number</th>
                            <th>Lokasi</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($assets as $index => $asset)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $asset->asset_code }}</strong></td>
                                <td>{{ $asset->item ? $asset->item->name : '-' }}</td>
                                <td>{{ $asset->division ?: '-' }}</td>
                                <td>{{ $asset->brand }}</td>
                                <td>{{ $asset->serial_number ?: '-' }}</td>
                                <td>{{ $asset->location ? $asset->location->name : '-' }}</td>
                                <td>
                                    @if($asset->condition == 'baik')
                                        <span class="badge badge-success">Baik</span>
                                    @elseif($asset->condition == 'rusak')
                                        <span class="badge badge-danger">Rusak</span>
                                    @else
                                        <span class="badge badge-warning">Maintenance</span>
                                    @endif
                                </td>
                                <td>
                                    @if($asset->status == 'aktif')
                                        <span class="badge badge-primary">Aktif</span>
                                    @elseif($asset->status == 'non_aktif')
                                        <span class="badge badge-secondary">Non Aktif</span>
                                    @else
                                        <span class="badge badge-dark">Disposal</span>
                                    @endif
                                </td>
                                
                                <td>
                                    <a href="{{ route('superadmin.assets.show', $asset->id) }}" class="btn btn-sm btn-info mr-1" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('superadmin.assets.edit', $asset->id) }}" class="btn btn-sm btn-warning mr-1" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('superadmin.assets.label', $asset->id) }}" class="btn btn-sm btn-success mr-1" title="Cetak Label" target="_blank">
                                        <i class="fas fa-tags"></i>
                                    </a>
                                    @if($asset->status !== 'aktif')
                                        <form action="{{ route('superadmin.assets.destroy', $asset->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus asset ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">Belum ada data asset</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "pageLength": 25,
            "order": [[ 0, "desc" ]]
        });
    });
</script>
@endpush
@endsection