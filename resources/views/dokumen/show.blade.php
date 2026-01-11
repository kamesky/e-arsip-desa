{{-- DEBUG - Tambahkan di baris paling atas file --}}
@php
    echo "<!-- DEBUG: Dokumen ID = " . ($dokumen->id ?? 'NULL') . " -->";
    echo "<!-- DEBUG: Dokumen Class = " . (get_class($dokumen) ?? 'NOT OBJECT') . " -->";
@endphp

@extends('layouts.app')

@section('title', 'Detail Dokumen')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 px-0">
            <div class="sidebar p-3">
                <h5 class="mb-4">
                    <i class="fas fa-file-alt me-2"></i>Detail Dokumen
                </h5>
                
                <ul class="nav flex-column">
    <li class="nav-item mb-2">
        <a class="nav-link py-2 rounded" href="{{ route('dokumen.index') }}">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Arsip
        </a>
    </li>

    @if(isset($dokumen) && $dokumen && $dokumen->id)
        <li class="nav-item mb-2">
            <a class="nav-link py-2 rounded" href="{{ route('dokumen.edit', $dokumen->id) }}">
                <i class="fas fa-edit me-2"></i>Edit Dokumen
            </a>
        </li>

        <li class="nav-item mb-2">
            <a class="nav-link py-2 rounded" href="{{ route('dokumen.download', $dokumen->id) }}">
                <i class="fas fa-download me-2"></i>Download
            </a>
        </li>
    @else
        <li class="nav-item mb-2">
            <span class="nav-link py-2 rounded text-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>Data tidak tersedia
            </span>
        </li>
    @endif

    <li class="nav-item mb-2">
        <button class="nav-link py-2 rounded text-start w-100 border-0 bg-transparent"
                onclick="window.print()">
            <i class="fas fa-print me-2"></i>Cetak
        </button>
    </li>
</ul>
                
                <hr class="my-4">
                
                <!-- Quick Actions -->
                <div class="mt-4">
                    <h6><i class="fas fa-bolt me-2"></i>Aksi Cepat</h6>
                    <div class="d-grid gap-2 mt-3">
                        @if(isset($dokumen) && $dokumen && $dokumen->id)
                            <a href="{{ route('dokumen.download', $dokumen->id) }}" class="btn btn-success btn-sm">
                                <i class="fas fa-download me-2"></i>Download
                            </a>
                            <a href="{{ route('dokumen.edit', $dokumen->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit me-2"></i>Edit
                            </a>
                        @endif
                        <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#shareModal">
                            <i class="fas fa-share me-2"></i>Bagikan
                        </button>
                    </div>
                </div>
                
                <!-- File Info -->
                <hr class="my-4">
                <div class="mt-4">
                    <h6><i class="fas fa-info-circle me-2"></i>Info File</h6>
                    <div class="small">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Jenis File:</span>
                            <strong class="text-uppercase">{{ $dokumen->jenis_file }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Ukuran:</span>
                            <strong>{{ $dokumen->getFormattedSize() }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Status:</span>
                            @if($dokumen->status == 'aktif')
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-warning">Arsip</span>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>ID Dokumen:</span>
                            <strong>#{{ $dokumen->id }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 p-4">
            <!-- Document Header -->
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            <i class="fas {{ $dokumen->getFileIcon() }} fa-5x mb-3"></i>
                        </div>
                        <div class="col-md-8">
                            <h1 class="card-title mb-2">{{ $dokumen->judul }}</h1>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="badge bg-primary">{{ $dokumen->kategori }}</span>
                                <span class="badge bg-secondary">{{ strtoupper($dokumen->jenis_file) }}</span>
                                <span class="badge bg-info">{{ $dokumen->getFormattedSize() }}</span>
                                @if($dokumen->status == 'aktif')
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-warning">Arsip</span>
                                @endif
                            </div>
                            <p class="card-text text-muted">
                                <i class="fas fa-file-alt me-1"></i>
                                {{ $dokumen->deskripsi ?: 'Tidak ada deskripsi' }}
                            </p>
                        </div>
                        <div class="col-md-2 text-end">
                            <div class="d-grid gap-2">
                                <a href="{{ route('dokumen.download', $dokumen->id) }}" class="btn btn-primary">
                                    <i class="fas fa-download me-2"></i>Download
                                </a>
                                <a href="{{ route('dokumen.edit', $dokumen->id) }}" class="btn btn-warning">
                                    <i class="fas fa-edit me-2"></i>Edit
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Document Details -->
            <div class="row">
                <!-- Left Column - Document Info -->
                <div class="col-md-6">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle me-2"></i>Informasi Dokumen
                            </h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%"><i class="fas fa-hashtag me-2"></i>Nomor Dokumen</th>
                                    <td>
                                        <span class="badge bg-dark">{{ $dokumen->nomor_dokumen }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-folder me-2"></i>Kategori</th>
                                    <td>
                                        <span class="badge bg-primary">{{ $dokumen->kategori }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-calendar me-2"></i>Tanggal Dokumen</th>
                                    <td>
                                        <i class="fas fa-calendar-day me-1"></i>
                                        {{ $dokumen->tanggal_dokumen->format('d F Y') }}
                                    </td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-upload me-2"></i>Tanggal Upload</th>
                                    <td>
                                        <i class="fas fa-clock me-1"></i>
                                        {{ $dokumen->created_at->format('d F Y H:i') }}
                                        <small class="text-muted">({{ $dokumen->created_at->diffForHumans() }})</small>
                                    </td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-user me-2"></i>Diupload Oleh</th>
                                    <td>
                                        <i class="fas fa-user-circle me-1"></i>
                                        {{ $dokumen->user->name ?? 'Unknown' }}
                                        <small class="text-muted">({{ $dokumen->user->email ?? '' }})</small>
                                    </td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-hdd me-2"></i>Ukuran File</th>
                                    <td>
                                        <i class="fas fa-database me-1"></i>
                                        {{ $dokumen->getFormattedSize() }}
                                    </td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-file me-2"></i>Jenis File</th>
                                    <td>
                                        <i class="fas {{ $dokumen->getFileIcon() }} me-1"></i>
                                        {{ strtoupper($dokumen->jenis_file) }}
                                    </td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-toggle-on me-2"></i>Status</th>
                                    <td>
                                        @if($dokumen->status == 'aktif')
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i>Aktif
                                            </span>
                                        @else
                                            <span class="badge bg-warning">
                                                <i class="fas fa-archive me-1"></i>Arsip
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Right Column - File Preview & Actions -->
                <div class="col-md-6">
                    <!-- File Preview -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-eye me-2"></i>Pratinjau File
                            </h5>
                        </div>
                        <div class="card-body text-center">
                            @if(in_array($dokumen->jenis_file, ['pdf']))
                            <div class="ratio ratio-16x9">
                                <iframe src="{{ route('dokumen.preview', $dokumen->id) }}" 
                                        class="border rounded" 
                                        title="Preview {{ $dokumen->judul }}">
                                </iframe>
                            </div>
                            <small class="text-muted mt-2 d-block">
                                <i class="fas fa-info-circle me-1"></i>
                                Scroll untuk melihat isi dokumen PDF
                            </small>
                            @elseif(in_array($dokumen->jenis_file, ['jpg', 'jpeg', 'png']))
                            <img src="{{ asset('storage/' . $dokumen->file_path) }}" 
                                 alt="{{ $dokumen->judul }}" 
                                 class="img-fluid rounded border" 
                                 style="max-height: 300px;">
                            <small class="text-muted mt-2 d-block">
                                <i class="fas fa-info-circle me-1"></i>
                                Preview gambar dokumen
                            </small>
                            @else
                            <div class="py-5">
                                <i class="fas {{ $dokumen->getFileIcon() }} fa-5x mb-3"></i>
                                <h5>Tidak ada preview yang tersedia</h5>
                                <p class="text-muted">
                                    File {{ strtoupper($dokumen->jenis_file) }} tidak dapat dipratinjau di browser.
                                    Silakan download untuk melihat isinya.
                                </p>
                            </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-bolt me-2"></i>Aksi Cepat
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <a href="{{ route('dokumen.download', $dokumen->id) }}" 
                                       class="btn btn-success w-100">
                                        <i class="fas fa-download me-2"></i>Download
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <a href="{{ route('dokumen.edit', $dokumen->id) }}" 
                                       class="btn btn-warning w-100">
                                        <i class="fas fa-edit me-2"></i>Edit
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <button type="button" class="btn btn-info w-100" 
                                            data-bs-toggle="modal" data-bs-target="#shareModal">
                                        <i class="fas fa-share me-2"></i>Bagikan
                                    </button>
                                </div>
                                <div class="col-md-6">
                                    <button class="btn btn-outline-secondary w-100" 
                                            onclick="window.print()">
                                        <i class="fas fa-print me-2"></i>Cetak
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Share Modal -->
                            <div class="modal fade" id="shareModal" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">
                                                <i class="fas fa-share-alt me-2"></i>Bagikan Dokumen
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Link Bagikan</label>
                                                <div class="input-group">
                                                    <input type="text" class="form-control" 
                                                           id="shareLink" 
                                                           value="{{ url('/dokumen/' . $dokumen->id) }}" 
                                                           readonly>
                                                    <button class="btn btn-primary" 
                                                            onclick="copyShareLink()">
                                                        <i class="fas fa-copy"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Download Link</label>
                                                <div class="input-group">
                                                    <input type="text" class="form-control" 
                                                           id="downloadLink" 
                                                           value="{{ route('dokumen.download', $dokumen->id) }}" 
                                                           readonly>
                                                    <button class="btn btn-success" 
                                                            onclick="copyDownloadLink()">
                                                        <i class="fas fa-copy"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Activity Log (Optional) -->
            <div class="card shadow-sm mt-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-history me-2"></i>Riwayat Dokumen
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="timeline">
                        <li class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6>Dokumen Diupload</h6>
                                <p class="text-muted mb-0">
                                    Oleh: {{ $dokumen->user->name ?? 'Unknown' }} • 
                                    {{ $dokumen->created_at->format('d M Y H:i') }}
                                </p>
                            </div>
                        </li>
                        <li class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6>Terakhir Diperbarui</h6>
                                <p class="text-muted mb-0">
                                    {{ $dokumen->updated_at->format('d M Y H:i') }}
                                    <small>({{ $dokumen->updated_at->diffForHumans() }})</small>
                                </p>
                            </div>
                        </li>
                        <li class="timeline-item">
                            <div class="timeline-marker bg-info"></div>
                            <div class="timeline-content">
                                <h6>Status: {{ ucfirst($dokumen->status) }}</h6>
                                <p class="text-muted mb-0">
                                    Dokumen saat ini dalam status 
                                    @if($dokumen->status == 'aktif')
                                        <span class="badge bg-success">Aktif</span> dan dapat diakses
                                    @else
                                        <span class="badge bg-warning">Arsip</span>
                                    @endif
                                </p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyShareLink() {
    const link = document.getElementById('shareLink');
    link.select();
    document.execCommand('copy');
    alert('Link berhasil disalin!');
}

function copyDownloadLink() {
    const link = document.getElementById('downloadLink');
    link.select();
    document.execCommand('copy');
    alert('Download link berhasil disalin!');
}

// Print styles
@media print {
    .sidebar, .card-header, .btn, .modal, .timeline-marker {
        display: none !important;
    }
    
    .container-fluid {
        padding: 0 !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
}
</script>
@endsection