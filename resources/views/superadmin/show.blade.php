@extends('superadmin')

@section('title', 'Detail Laporan - Superadmin')

@section('content')
<style>
.table-borderless td {
    border: none !important;
    padding: 0.25rem 0.5rem;
}
details summary {
    cursor: pointer;
}
details[open] summary {
    margin-bottom: 10px;
}
.btn-group-sm .btn {
    font-size: 0.75rem;
}
#signatureCanvas {
    border: 2px dashed #ccc;
    cursor: crosshair;
    background: white;
}
.signature-container img {
    max-height: 80px;
    max-width: 150px;
    border: 1px solid #ddd;
    border-radius: 4px;
}
.signature-placeholder {
    min-height: 120px;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>

<div class="container-fluid">
    <!-- Header Section -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-clipboard-check mr-2"></i>Detail Laporan #{{ $report->id }}
        </h1>
        <a href="{{ route('superadmin.reports') }}" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50 mr-1"></i>Kembali
        </a>
    </div>

    {{-- Alert Messages --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('warning'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            {{ session('warning') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Main Report Info Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-gradient-primary">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fas fa-info-circle mr-2"></i>Informasi Laporan
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <td width="35%"><strong>Nama Pelapor:</strong></td>
                            <td>{{ $report->reporter_name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Kontak:</strong></td>
                            <td>{{ $report->contact }}</td>
                        </tr>
                        <tr>
                            <td><strong>Divisi:</strong></td>
                            <td>{{ $report->division ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Lokasi:</strong></td>
                            <td>{{ $report->location->name ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <td width="35%"><strong>Status:</strong></td>
                            <td>
                                @switch($report->status)
                                    @case('waiting')
                                        <span class="badge badge-warning">
                                            <i class="fas fa-clock"></i> Menunggu
                                        </span>
                                        @break
                                    @case('accepted')
                                        <span class="badge badge-info">
                                            <i class="fas fa-cog"></i> Dikerjakan
                                        </span>
                                        @break
                                    @case('completed')
                                        <span class="badge badge-success">
                                            <i class="fas fa-check"></i> Selesai
                                        </span>
                                        @break
                                    @default
                                        <span class="badge badge-secondary">{{ $report->status }}</span>
                                @endswitch
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Dilaporkan:</strong></td>
                            <td>{{ $report->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        @if($report->surat_jalan_date)
                        <tr>
                            <td><strong>Tanggal Surat Jalan:</strong></td>
                            <td>{{ \Carbon\Carbon::parse($report->surat_jalan_date)->format('d/m/Y') }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>

            <div class="mt-3">
                <strong>Deskripsi Masalah:</strong>
                <div class="border rounded p-3 mt-2 bg-light">
                    {{ $report->description }}
                </div>
            </div>

            {{-- Image Section --}}
            @if ($report->image)
                <div class="mt-4">
                    <strong>Gambar Laporan:</strong>
                    <div class="mt-2">
                        <a href="{{ asset('storage/reports/' . $report->image) }}" target="_blank" data-toggle="modal" data-target="#imageModal">
                            <img src="{{ asset('storage/reports/' . $report->image) }}"
                                 alt="Gambar Laporan"
                                 class="img-thumbnail"
                                 style="max-width: 300px; max-height: 200px; cursor: pointer;">
                        </a>
                        <small class="text-muted d-block mt-1">Klik untuk memperbesar</small>
                    </div>
                </div>

                {{-- Image Modal --}}
                <div class="modal fade" id="imageModal" tabindex="-1">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Gambar Laporan</h5>
                                <button type="button" class="close" data-dismiss="modal">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body text-center">
                                <img src="{{ asset('storage/reports/' . $report->image) }}" 
                                     alt="Gambar Laporan" 
                                     class="img-fluid">
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Action Buttons Section --}}
    @if (auth()->check())
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-gradient-warning">
                <h6 class="m-0 font-weight-bold text-white">
                    <i class="fas fa-cogs mr-2"></i>Aksi
                </h6>
            </div>
            <div class="card-body">
                {{-- Accept Button --}}
                @if ($report->status === 'waiting')
                    <form action="{{ route('superadmin.report.accept', $report->id) }}" method="POST" class="mb-4">
                        @csrf
                        @if(isset($allITSupports) && $allITSupports->count() > 1)
                            <div class="mb-3">
                                <label class="form-label">Tambahkan Tim (opsional):</label>
                                <div class="border rounded p-3 bg-light">
                                    <div class="row">
                                        @php $counter = 0; @endphp
                                        @foreach ($allITSupports as $it)
                                            @if ($it->id !== auth()->id())
                                                @php $counter++; @endphp
                                                <div class="col-md-6 col-lg-4 col-xl-3 mb-2">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="team[]" 
                                                            value="{{ $it->id }}" id="team_{{ $it->id }}">
                                                        <label class="form-check-label" for="team_{{ $it->id }}">
                                                            {{ $it->name }}
                                                        </label>
                                                    </div>
                                                </div>
                                                {{-- Pindah ke baris baru setelah 4 item --}}
                                                @if ($counter % 4 == 0 && !$loop->last)
                                                    </div>
                                                    <div class="row">
                                                @endif
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                                <small class="text-muted">Pilih satu atau lebih anggota tim untuk berkolaborasi</small>
                            </div>
                        @endif
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check mr-1"></i> Accept & Ambil Tugas
                        </button>
                    </form>
                @endif

                {{-- Add Detail Form --}}
                @if ($report->status === 'accepted')
                    <div class="card mt-4">
                        <div class="card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-tools mr-2"></i>Tambah Detail Perbaikan
                            </h6>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('report.addDetail', $report->id) }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="item_id" class="form-label">Item Rusak <span class="text-danger">*</span></label>
                                            <select name="item_id" class="form-control" required>
                                                <option value="">-- Pilih Item --</option>
                                                @if(isset($items))
                                                    @foreach ($items as $item)
                                                        @php
                                                            $count = isset($itemCounts) ? ($itemCounts[$item->id] ?? 0) : 0;
                                                            $label = $item->name . ($count > 0 ? " ({$count}x laporan)" : '');
                                                        @endphp
                                                        <option value="{{ $item->id }}">{{ $label }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            <small class="text-muted">Angka dalam kurung menunjukkan jumlah laporan untuk item tersebut</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="uraian_masalah" class="form-label">Uraian Masalah <span class="text-danger">*</span></label>
                                    <textarea name="uraian_masalah" class="form-control" rows="3" required 
                                              placeholder="Contoh: Keyboard tidak berfungsi pada tombol spasi dan enter, kemungkinan kerusakan pada switch keyboard">{{ old('uraian_masalah') }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="tindakan" class="form-label">Tindakan Perbaikan <span class="text-danger">*</span></label>
                                    <textarea name="tindakan" class="form-control" rows="3" required 
                                              placeholder="Contoh: Membersihkan keyboard, mengganti switch yang rusak, testing fungsi semua tombol">{{ old('tindakan') }}</textarea>
                                </div>

                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save mr-1"></i> Simpan Detail
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Item Management Section --}}
                    @if($report->details && $report->details->count() > 0)
                        <div class="card mt-4">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-list mr-2"></i>Item yang Sudah Dilaporkan ({{ $report->details->count() }} item)
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered">
                                        <thead class="thead-light">
                                            <tr>
                                                <th width="20%">Item</th>
                                                <th width="35%">Uraian Masalah</th>
                                                <th width="35%">Tindakan</th>
                                                <th width="10%">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($report->details as $detail)
                                                <tr>
                                                    <td><strong>{{ $detail->item->name ?? 'Tidak ada' }}</strong></td>
                                                    <td>{{ $detail->uraian_masalah }}</td>
                                                    <td>{{ $detail->tindakan }}</td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <button class="btn btn-sm btn-outline-primary" 
                                                                    onclick="editItem({{ $detail->id }}, @json($detail->item->name ?? ''), @json($detail->uraian_masalah), @json($detail->tindakan))"
                                                                    title="Edit">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            @if($report->details->count() > 1)
                                                                <button class="btn btn-sm btn-outline-danger" 
                                                                        onclick="removeItem({{ $detail->id }})"
                                                                        title="Hapus">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif
                @endif

                {{-- Date Input Form --}}
                @if ($report->status === 'accepted')
                    <form action="{{ route('report.simpanTanggalSurat', $report->id) }}" method="POST" class="mb-4">
                        @csrf
                        <div class="row align-items-end">
                            <div class="col-md-8">
                                <label for="surat_jalan_date" class="form-label">Tanggal Surat Jalan <span class="text-danger">*</span></label>
                                <input type="date" name="surat_jalan_date" class="form-control"
                                    value="{{ old('surat_jalan_date', $report->surat_jalan_date) }}" required>
                                <small class="text-muted">Wajib diisi sebelum mencetak surat tugas</small>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fas fa-save mr-1"></i> Simpan Tanggal
                                </button>
                            </div>
                        </div>
                    </form>
                @endif

                {{-- Next Day Button --}}
                @if (auth()->check() && auth()->user()->role === 'superadmin' && $report->status === 'accepted')
                    <form action="{{ route('report.nextDay', $report->id) }}" method="POST" class="d-inline mb-3">
                        @csrf
                        <button 
                            type="submit" 
                            class="btn btn-outline-warning"
                            onclick="return confirm('Next Day: kode/password akan di-reset, tanda tangan dihapus. Lanjutkan?')">
                            <i class="fas fa-sync-alt mr-1"></i> Next Day
                        </button>
                    </form>
                @endif

                {{-- Transfer to Other Division --}}
                @if ($report->status !== 'completed')
                    <details class="mb-3">
                        <summary class="btn btn-outline-warning btn-sm">
                            <i class="fas fa-exchange-alt mr-1"></i> Pindahkan ke Divisi Lain
                        </summary>
                        <div class="mt-3 p-3 border rounded bg-light">
                            <form action="{{ route('report.pindahDivisi', $report->id) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="catatan" class="form-label">Catatan Pemindahan <span class="text-danger">*</span></label>
                                    <textarea name="catatan" class="form-control" rows="2" required 
                                              placeholder="Alasan pemindahan ke divisi lain..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-paper-plane mr-1"></i> Pindahkan
                                </button>
                            </form>
                        </div>
                    </details>
                @endif

                {{-- Print PDF Button --}}
                <div class="d-flex gap-2 flex-wrap">
                    @if ($report->status === 'accepted' && auth()->user()->role === 'superadmin')
                        <a href="{{ route('superadmin.report.form-pemeriksaan', $report->id) }}" 
                           class="btn btn-info mr-2">
                            <i class="fas fa-clipboard-check mr-1"></i> Form Pemeriksaan
                        </a>
                        
                        <a href="{{ route('superadmin.surat-tugas', $report->id) }}" 
                           class="btn btn-primary mr-2" target="_blank">
                            <i class="fas fa-print mr-1"></i> Cetak Surat Tugas
                        </a>
                        
                        @if($report->merek_tipe && $report->dampak_ditimbulkan && $report->tindakan_dilakukan && $report->rekomendasi_teknis && $report->spesifikasi_pengadaan)
                            <a href="{{ route('report.surat-pemeriksaan', $report->id) }}" 
                               class="btn btn-success" target="_blank">
                                <i class="fas fa-file-pdf mr-1"></i> Surat Pemeriksaan PDF
                            </a>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- IT Support Team & Pelapor Section --}}
    @if ($report->users && $report->users->count())
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-gradient-info text-center">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fas fa-users-cog mr-2"></i>Tim IT Support & Pelapor
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                {{-- IT Support Signatures --}}
                @foreach ($report->users as $user)
                <div class="col-md-4 mb-3 text-center">
                    <p class="font-weight-bold mb-1">{{ $user->name }}</p>
                    @php
                    $signature = $report->getSignatureForUser($user->id);
                    @endphp

                    @if ($signature && $signature->signature_path)
                    <div class="signature-container my-2">
                        <img src="{{ asset('storage/' . $signature->signature_path) }}" alt="Tanda Tangan {{ $user->name }}" class="img-fluid border rounded" style="max-height: 80px; max-width: 150px;">
                        <p class="text-success small mt-1 mb-0"><i class="fas fa-check-circle"></i> Sudah Ditandatangani</p>
                        <p class="text-muted small">{{ $signature->signed_at ? $signature->signed_at->format('d/m/Y H:i') : $signature->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    @else
                    <div class="signature-placeholder my-2 d-flex align-items-center justify-content-center" style="min-height: 80px;">
                        <div class="border border-dashed rounded p-3 text-muted" style="width: 150px;">
                            <i class="fas fa-signature fa-2x mb-2"></i>
                            <p class="small mb-0">Tanda tangan belum tersedia</p>
                        </div>
                    </div>
                    @endif
                </div>
                @endforeach

                {{-- Separator --}}
                <div class="col-12"><hr class="my-3"></div>

                {{-- Pelapor Signature --}}
                @php
                $signaturePelapor = $report->signatureByRole('user');
                @endphp
                <div class="col-12 text-center">
                    <p class="font-weight-bold mb-1">Tanda Tangan Pelapor</p>
                    @if ($signaturePelapor && $signaturePelapor->signature_path)
                    <div class="signature-container my-2">
                        <img src="{{ asset('storage/' . $signaturePelapor->signature_path) }}" alt="TTD Pelapor" class="img-fluid border rounded" style="max-height: 80px; max-width: 150px;">
                        <p class="text-success small mt-1 mb-0"><i class="fas fa-check-circle"></i> Sudah Ditandatangani</p>
                        <p class="text-muted small">Ditandatangani pada: {{ \Carbon\Carbon::parse($signaturePelapor->signed_at)->format('d M Y H:i') }}</p>
                    </div>
                    @else
                    <div class="signature-placeholder my-2 d-flex align-items-center justify-content-center" style="min-height: 80px;">
                        <div class="border border-dashed rounded p-3 text-muted" style="width: 150px;">
                            <i class="fas fa-signature fa-2x mb-2"></i>
                            <p class="small mb-0">Tanda tangan belum tersedia</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Status tanda tangan --}}
        <div class="card-footer bg-light">
            @if($report->allITSigned())
            <div class="alert alert-success mb-0 text-center py-2">
                <i class="fas fa-check-circle mr-2"></i> Semua IT Support telah menandatangani laporan ini
            </div>
            @else
            <div class="alert alert-info mb-0 text-center py-2">
                <i class="fas fa-info-circle mr-2"></i> {{ $report->signatures()->where('role', 'it_supp')->count() }} dari {{ $report->users->count() }} IT Support telah menandatangani
            </div>
            @endif
        </div>
    </div>
    @endif

    {{-- Check if current user is assigned to this report --}}
    @php
        $isAssigned = $report->itSupports->contains(function ($it) {
            return $it->id === auth()->id();
        });
    @endphp

    

    {{-- Jika sudah tanda tangan --}}
    @if (auth()->check() && auth()->user()->role == 'superadmin' && $isAssigned && $report->hasUserSigned(auth()->id()))
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-gradient-success">
                <h6 class="m-0 font-weight-bold text-white">
                    <i class="fas fa-check-circle mr-2"></i>
                    Tanda Tangan Tersimpan
                </h6>
            </div>
            <div class="card-body">
                <div class="alert alert-success">
                    <i class="fas fa-check-circle mr-2"></i>
                    Anda telah menandatangani laporan ini.
                </div>
                @php
                    $userSignature = $report->getSignatureForUser(auth()->id());
                @endphp
                @if($userSignature)
                    <div class="text-center">
                        <p><strong>Tanda Tangan Anda:</strong></p>
                        <img src="{{ asset('storage/' . $userSignature->signature_path) }}" 
                             alt="Tanda Tangan Anda"
                             class="img-fluid border rounded"
                             style="max-height: 100px;">
                        <p class="text-muted small mt-2">
                            Ditandatangani pada: {{ $userSignature->signed_at ? $userSignature->signed_at->format('d/m/Y H:i') : $userSignature->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>
                @endif
                
                {{-- Tombol Done --}}
                @if($report->status !== 'done')
                    <div class="text-center mt-4">
                        <hr>
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-flag-checkered mr-2"></i>
                            Selesaikan Laporan
                        </h6>
                        <p class="text-muted small mb-3">
                            Klik tombol di bawah untuk menandai laporan sebagai <strong>SELESAI</strong> dan menambahkan tanda tangan Head Dept.
                        </p>
                        <form action="{{ route('it.reports.done', $report->id) }}" method="POST" 
                              onsubmit="return confirm('Yakin ingin menandai laporan ini sebagai SELESAI? Tanda tangan Head Dept akan ditambahkan secara otomatis.')">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-flag-checkered mr-2"></i>
                                DONE
                            </button>
                        </form>
                    </div>
                @else
                    <div class="alert alert-info text-center mt-4">
                        <i class="fas fa-flag-checkered mr-2"></i>
                        <strong>Laporan telah ditandai sebagai SELESAI</strong>
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- Detail Actions History --}}
    @if ($report->details && $report->details->count())
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-gradient-secondary">
                <h6 class="m-0 font-weight-bold text-white">
                    <i class="fas fa-history mr-2"></i>Riwayat Tindakan Perbaikan
                </h6>
            </div>
            <div class="card-body">
                @foreach ($report->details as $index => $detail)
                    <div class="border rounded p-3 mb-3 {{ $index % 2 == 0 ? 'bg-light' : '' }}">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="text-primary mb-0">
                                <i class="fas fa-wrench"></i> 
                                Tindakan #{{ $index + 1 }}
                            </h6>
                            @if(auth()->check())
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('report_detail.edit', $detail->id) }}" 
                                       class="btn btn-outline-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('report_detail.destroy', $detail->id) }}" 
                                          method="POST" 
                                          style="display:inline-block;" 
                                          onsubmit="return confirm('Yakin ingin menghapus detail ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Item:</strong> {{ $detail->item->name ?? '-' }}</p>
                                <p><strong>Masalah:</strong></p>
                                <div class="border-left border-warning pl-3 mb-2">
                                    {{ $detail->uraian_masalah }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Tindakan:</strong></p>
                                <div class="border-left border-success pl-3">
                                    {{ $detail->tindakan }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Unified Signature Section --}}
    @php
        $superadminSignature = $report->signatureByRole('superadmin');
        $itSupportSignature = $report->signatureByRole('it_supp');
        $hasSignedAsSuperadmin = $superadminSignature && $superadminSignature->user_id == auth()->id();
        $hasSignedAsITSupport = $itSupportSignature && $itSupportSignature->user_id == auth()->id();
        $hasSigned = $hasSignedAsSuperadmin || $hasSignedAsITSupport;
        $userHasSavedSignature = auth()->user()->signature_path !== null;
    @endphp
    
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-gradient-primary">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fas fa-signature mr-2"></i>Tanda Tangan Digital
            </h6>
        </div>
        <div class="card-body">
            <div class="alert alert-info mb-3">
                <i class="fas fa-info-circle mr-2"></i>
                <strong>Info:</strong> Tanda tangan Anda akan tercatat sebagai IT Support dan IT Manager sekaligus.
            </div>
            
            @if($hasSigned)
                <div class="alert alert-success">
                    <i class="fas fa-check-circle mr-2"></i>Anda telah menandatangani laporan ini.
                </div>
                
                {{-- Single signature display instead of two columns --}}
                <div class="text-center mb-3">
                    <p><strong>Tanda Tangan Digital:</strong></p>
                    @if($hasSignedAsSuperadmin)
                        <img src="{{ asset('storage/' . $superadminSignature->signature_path) }}" 
                             alt="Tanda Tangan Digital"
                             class="img-fluid border rounded"
                             style="max-height: 100px;">
                        <p class="text-muted small mt-2">
                            Ditandatangani pada: {{ $superadminSignature->signed_at ? $superadminSignature->signed_at->format('d/m/Y H:i') : $superadminSignature->created_at->format('d/m/Y H:i') }}
                        </p>
                    @elseif($hasSignedAsITSupport)
                        <img src="{{ asset('storage/' . $itSupportSignature->signature_path) }}" 
                             alt="Tanda Tangan Digital"
                             class="img-fluid border rounded"
                             style="max-height: 100px;">
                        <p class="text-muted small mt-2">
                            Ditandatangani pada: {{ $itSupportSignature->signed_at ? $itSupportSignature->signed_at->format('d/m/Y H:i') : $itSupportSignature->created_at->format('d/m/Y H:i') }}
                        </p>
                    @endif
                    <p class="text-info small mt-2">
                        <i class="fas fa-info-circle mr-1"></i>
                        Tanda tangan ini berlaku untuk IT Support dan IT Manager
                    </p>
                </div>
            @else
                <div class="alert alert-info mb-3">
                    <i class="fas fa-info-circle mr-2"></i>Silakan lakukan tanda tangan digital untuk menandai bahwa Anda telah menyetujui laporan ini.
                </div>
                
                <form action="{{ route('superadmin.signature.store', $report->id) }}" method="POST" id="unifiedSignatureForm">
                    @csrf
                    
                    @if($userHasSavedSignature)
                    <div class="mb-3">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="signature_method" id="signatureMethodDraw" value="draw" checked>
                            <label class="form-check-label" for="signatureMethodDraw">
                                Gambar tanda tangan baru
                            </label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="signature_method" id="signatureMethodSaved" value="saved">
                            <label class="form-check-label" for="signatureMethodSaved">
                                Gunakan tanda tangan tersimpan
                            </label>
                        </div>
                        
                        <div id="savedSignaturePreview" class="text-center mb-3 d-none">
                            <p><strong>Tanda Tangan Tersimpan:</strong></p>
                            <img src="{{ auth()->user()->signature_url }}" 
                                 alt="Tanda Tangan Tersimpan"
                                 class="img-fluid border rounded"
                                 style="max-height: 100px;">
                        </div>
                    </div>
                    @endif
                    
                    {{-- Canvas untuk tanda tangan --}}
                    <div class="mb-3" id="signatureCanvasContainer">
                        <label class="form-label">Area Tanda Tangan:</label>
                        <div class="border rounded p-3 bg-light text-center">
                            <canvas id="signatureCanvas" width="400" height="200"></canvas>
                            <div class="mt-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearSignature()">
                                    <i class="fas fa-eraser mr-1"></i> Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <input type="hidden" name="signature" id="signatureData">
                    <input type="hidden" name="use_saved_signature" id="useSavedSignature" value="0">
                    
                    <div id="saveForLaterOption" class="mb-3 {{ auth()->user()->signature_path ? 'd-none' : '' }}">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="save_for_later" id="saveForLater" value="1">
                            <label class="form-check-label" for="saveForLater">
                                Simpan tanda tangan ini untuk digunakan nanti
                            </label>
                        </div>
                    </div>
                    
                    <div class="d-flex">
                        <button type="submit" class="btn btn-primary mr-2" id="saveSignature">
                            <i class="fas fa-save mr-1"></i> Simpan Tanda Tangan
                        </button>
                        <button type="button" class="btn btn-outline-secondary" onclick="clearSignature()">
                            <i class="fas fa-undo mr-1"></i> Reset
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="mb-4">
        <a href="{{ route('superadmin.surat-tugas', $report->id) }}" class="btn btn-success" target="_blank">
            <i class="fas fa-file-pdf mr-1"></i> Lihat Surat Tugas
        </a>
        <a href="{{ route('superadmin.reports') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar
        </a>
    </div>
        
        @if(!$report->surat_jalan_date)
        <div class="alert alert-info mt-2" role="alert">
            <i class="fas fa-info-circle mr-1"></i> Tanggal surat jalan belum diisi oleh IT Support. Jika Anda melihat surat tugas sekarang, tanggal hari ini akan digunakan sebagai tanggal surat.
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let canvas = document.getElementById('signatureCanvas');
        if (!canvas) return; // Pastikan canvas ada
        
        // Atur ukuran canvas sesuai dengan container
        let container = canvas.parentElement;
        let containerWidth = container.clientWidth - 20; // Kurangi padding
        let canvasWidth = Math.min(containerWidth, 400); // Batasi lebar maksimum
        let canvasHeight = 200;
        
        // Atur ukuran tampilan canvas (CSS)
        canvas.style.width = canvasWidth + 'px';
        canvas.style.height = canvasHeight + 'px';
        
        // Atur ukuran canvas sebenarnya dengan mempertimbangkan pixel ratio
        let dpr = window.devicePixelRatio || 1;
        canvas.width = canvasWidth * dpr;
        canvas.height = canvasHeight * dpr;
        
        // Skala konteks sesuai dengan pixel ratio
        let ctx = canvas.getContext('2d');
        ctx.scale(dpr, dpr);
        
        // Inisialisasi SignaturePad dengan opsi yang memperbaiki sinkronisasi kursor
        let signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgb(255, 255, 255)',
            penColor: 'rgb(0, 0, 0)',
            velocityFilterWeight: 0.7,
            minWidth: 0.5,
            maxWidth: 2.5,
            throttle: 16, // Sinkronisasi dengan refresh rate layar
            minDistance: 5 // Jarak minimum antara titik-titik
        });
        
        // Fungsi untuk membersihkan tanda tangan
        window.clearSignature = function() {
            signaturePad.clear();
        };
        
        // Fungsi untuk menangani perubahan ukuran layar
        function resizeCanvas() {
            // Simpan tanda tangan saat ini
            let data = signaturePad.toData();
            
            // Perbarui ukuran canvas
            let containerWidth = container.clientWidth - 20;
            let canvasWidth = Math.min(containerWidth, 400);
            
            // Atur ukuran tampilan canvas (CSS)
            canvas.style.width = canvasWidth + 'px';
            canvas.style.height = canvasHeight + 'px';
            
            // Atur ukuran canvas sebenarnya
            canvas.width = canvasWidth * dpr;
            canvas.height = canvasHeight * dpr;
            
            // Skala konteks sesuai dengan pixel ratio
            ctx.scale(dpr, dpr);
            
            // Pulihkan tanda tangan jika ada
            signaturePad.clear();
            if (data && data.length > 0) {
                signaturePad.fromData(data);
            }
        }
        
        // Panggil resizeCanvas saat ukuran jendela berubah
        window.addEventListener('resize', resizeCanvas);
        
        // Menangani opsi tanda tangan tersimpan
         const signatureMethodDraw = document.getElementById('signatureMethodDraw');
         const signatureMethodSaved = document.getElementById('signatureMethodSaved');
         const savedSignaturePreview = document.getElementById('savedSignaturePreview');
         const signatureCanvasContainer = document.getElementById('signatureCanvasContainer');
         const useSavedSignature = document.getElementById('useSavedSignature');
         const saveForLaterOption = document.getElementById('saveForLaterOption');
         
         if (signatureMethodDraw && signatureMethodSaved) {
             // Fungsi untuk mengganti mode tanda tangan
             function toggleSignatureMethod() {
                 if (signatureMethodDraw.checked) {
                     // Mode gambar tanda tangan
                     if (savedSignaturePreview) savedSignaturePreview.classList.add('d-none');
                     if (signatureCanvasContainer) signatureCanvasContainer.classList.remove('d-none');
                     if (useSavedSignature) useSavedSignature.value = '0';
                     if (saveForLaterOption) saveForLaterOption.classList.remove('d-none');
                 } else if (signatureMethodSaved.checked) {
                     // Mode tanda tangan tersimpan
                     if (savedSignaturePreview) savedSignaturePreview.classList.remove('d-none');
                     if (signatureCanvasContainer) signatureCanvasContainer.classList.add('d-none');
                     if (useSavedSignature) useSavedSignature.value = '1';
                     if (saveForLaterOption) saveForLaterOption.classList.add('d-none');
                 }
             }
             
             // Tambahkan event listener untuk radio buttons
             signatureMethodDraw.addEventListener('change', toggleSignatureMethod);
             signatureMethodSaved.addEventListener('change', toggleSignatureMethod);
             
             // Inisialisasi tampilan berdasarkan pilihan awal
             toggleSignatureMethod();
         }
        
        // Fungsi untuk menyimpan tanda tangan
        let signatureForm = document.getElementById('signatureForm');
        if (signatureForm) {
            signatureForm.addEventListener('submit', function(e) {
                // Jika menggunakan tanda tangan tersimpan, tidak perlu validasi canvas
                if (useSavedSignature && useSavedSignature.value === '1') {
                    return true;
                }
                
                // Validasi jika menggunakan tanda tangan yang digambar
                if (signaturePad.isEmpty()) {
                    e.preventDefault();
                    alert('Silakan buat tanda tangan terlebih dahulu!');
                    return false;
                }
                
                // Simpan data tanda tangan ke input hidden
                let signatureData = document.getElementById('signatureData');
                if (signatureData) {
                    signatureData.value = signaturePad.toDataURL();
                }
                return true;
            });
        }
    });
</script>
@endpush