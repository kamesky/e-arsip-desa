@extends('layouts.app')

@section('title', 'Arsip Dokumen')

@section('content')
<div class="container-fluid p-0">
    <div class="row g-0">
        <!-- Collapsible Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-title">
                    <i class="fas fa-archive me-2"></i>Menu Arsip
                </div>
                <button class="toggle-btn" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            
            <ul class="nav flex-column mt-3">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link" data-tooltip="Kembali">
                        <i class="fas fa-arrow-left"></i>
                        <span>Kembali</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('dokumen.index') }}" class="nav-link active" data-tooltip="Semua Dokumen">
                        <i class="fas fa-list"></i>
                        <span>Semua Dokumen</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('dokumen.create') }}" class="nav-link" data-tooltip="Tambah Dokumen">
                        <i class="fas fa-plus-circle"></i>
                        <span>Tambah Dokumen</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('dokumen.index', ['kategori' => '']) }}" class="nav-link" data-tooltip="Dokumen PDF">
                        <i class="fas fa-file-pdf"></i>
                        <span>Dokumen PDF</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('dokumen.index', ['kategori' => '']) }}" class="nav-link" data-tooltip="Dokumen Word">
                        <i class="fas fa-file-word"></i>
                        <span>Dokumen Word</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('dokumen.index', ['kategori' => '']) }}" class="nav-link" data-tooltip="Dokumen Excel">
                        <i class="fas fa-file-excel"></i>
                        <span>Dokumen Excel</span>
                    </a>
                </li>
                
                <li class="nav-item mt-3" style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 15px;">
                    <h6 class="text-white-50 px-3 mb-2" style="font-size: 12px;">
                        <span>FILTER KATEGORI</span>
                    </h6>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('dokumen.index') }}" class="nav-link" data-tooltip="Semua Kategori">
                        <i class="fas fa-th"></i>
                        <span>Semua</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('dokumen.index', ['kategori' => 'Surat']) }}" class="nav-link" data-tooltip="Filter Surat">
                        <i class="fas fa-envelope"></i>
                        <span>Surat</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('dokumen.index', ['kategori' => 'SK']) }}" class="nav-link" data-tooltip="Filter SK">
                        <i class="fas fa-stamp"></i>
                        <span>SK</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('dokumen.index', ['kategori' => 'Laporan']) }}" class="nav-link" data-tooltip="Filter Laporan">
                        <i class="fas fa-chart-line"></i>
                        <span>Laporan</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('dokumen.index', ['kategori' => 'Peraturan']) }}" class="nav-link" data-tooltip="Filter Peraturan">
                        <i class="fas fa-gavel"></i>
                        <span>Peraturan</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('dokumen.index', ['kategori' => 'Lainnya']) }}" class="nav-link" data-tooltip="Filter Lainnya">
                        <i class="fas fa-folder"></i>
                        <span>Lainnya</span>
                    </a>
                </li>
                
                <li class="nav-item mt-3" style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 15px;">
                    <div class="px-3">
                        <h6 class="text-white-50 mb-2" style="font-size: 12px;">
                            <span>STATISTIK</span>
                        </h6>
                        <div class="small text-white-50">
                            <div class="d-flex justify-content-between mb-1">
                                <span>Total:</span>
                                <strong class="text-white">{{ $totalDokumen ?? 0 }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span>Aktif:</span>
                                <strong class="text-white">{{ $dokumenAktif ?? 0 }}</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Ukuran:</span>
                                <strong class="text-white">{{ $totalUkuran ?? '0 MB' }}</strong>
                            </div>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
        
        <!-- Main Content with adjustment -->
        <div class="page-content-wrapper" id="pageContent">
            <div class="p-4">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="mb-1">
                            <i class="fas fa-archive me-2"></i>Arsip Dokumen
                        </h2>
                        <p class="text-muted mb-0">Kelola semua dokumen desa di sini</p>
                    </div>
                    <a href="{{ route('dokumen.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah Dokumen
                    </a>
                </div>
                
                <!-- Search Bar -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <form action="{{ route('dokumen.index') }}" method="GET" class="row g-3">
                            <div class="col-md-8">
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-search"></i>
                                    </span>
                                    <input type="text" name="keyword" class="form-control" 
                                           placeholder="Cari judul, nomor dokumen, atau deskripsi..."
                                           value="{{ request('keyword') }}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <select name="kategori" class="form-select">
                                    <option value="">Semua Kategori</option>
                                    <option value="Surat" {{ request('kategori') == 'Surat' ? 'selected' : '' }}>Surat</option>
                                    <option value="SK" {{ request('kategori') == 'SK' ? 'selected' : '' }}>SK</option>
                                    <option value="Laporan" {{ request('kategori') == 'Laporan' ? 'selected' : '' }}>Laporan</option>
                                    <option value="Peraturan" {{ request('kategori') == 'Peraturan' ? 'selected' : '' }}>Peraturan</option>
                                    <option value="Lainnya" {{ request('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search me-2"></i>Cari
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Documents Table -->
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-file-alt me-2"></i>
                                Daftar Dokumen
                                @if(request('keyword'))
                                    <small class="text-muted">Hasil pencarian: "{{ request('keyword') }}"</small>
                                @endif
                            </h5>
                            <div class="text-muted">
                                Menampilkan {{ $dokumens->count() }} dari {{ $dokumens->total() }} dokumen
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="50">#</th>
                                        <th>Judul Dokumen</th>
                                        <th>Nomor</th>
                                        <th>Kategori</th>
                                        <th>File</th>
                                        <th>Tanggal</th>
                                        <th>Uploader</th>
                                        <th width="150" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($dokumens as $dokumen)
                                    <tr>
                                        <td>{{ $loop->iteration + ($dokumens->currentPage() - 1) * $dokumens->perPage() }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="fas {{ $dokumen->getFileIcon() }} me-3 fa-lg"></i>
                                                <div>
                                                    <strong class="d-block">{{ $dokumen->judul }}</strong>
                                                    <small class="text-muted">{{ Str::limit($dokumen->deskripsi, 50) }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $dokumen->nomor_dokumen }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $dokumen->kategori }}</span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <i class="fas fa-hdd me-1"></i>
                                                {{ $dokumen->getFormattedSize() }}
                                            </small>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ $dokumen->tanggal_dokumen->format('d/m/Y') }}
                                            </small>
                                        </td>
                                        <td>
                                            <small>{{ $dokumen->user->name ?? 'Unknown' }}</small>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('dokumen.show', $dokumen) }}" 
                                                   class="btn btn-outline-info" 
                                                   title="Lihat Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('dokumen.download', $dokumen) }}" 
                                                   class="btn btn-outline-success"
                                                   title="Download">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                                <a href="{{ route('dokumen.edit', $dokumen) }}" 
                                                   class="btn btn-outline-warning"
                                                   title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" 
                                                        class="btn btn-outline-danger"
                                                        title="Hapus"
                                                        onclick="showDeleteModal('{{ $dokumen->id }}', '{{ $dokumen->judul }}', '{{ $dokumen->nomor_dokumen }}')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <div class="py-5">
                                                <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                                                <h5 class="text-muted">Belum ada dokumen</h5>
                                                <p class="text-muted">Mulai dengan menambahkan dokumen pertama Anda</p>
                                                <a href="{{ route('dokumen.create') }}" class="btn btn-primary mt-2">
                                                    <i class="fas fa-plus me-2"></i>Tambah Dokumen Pertama
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Pagination -->
                    @if($dokumens->hasPages())
                    <div class="card-footer">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted">
                                Menampilkan {{ $dokumens->firstItem() }} - {{ $dokumens->lastItem() }} dari {{ $dokumens->total() }}
                            </div>
                            <div>
                                {{ $dokumens->links() }}
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                
                <!-- Quick Stats -->
                <div class="row mt-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center py-4">
                                <i class="fas fa-file-pdf fa-2x mb-3"></i>
                                <h3>{{ $countPDF ?? 0 }}</h3>
                                <p class="mb-0">Dokumen PDF</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center py-4">
                                <i class="fas fa-file-word fa-2x mb-3"></i>
                                <h3>{{ $countWord ?? 0 }}</h3>
                                <p class="mb-0">Dokumen Word</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center py-4">
                                <i class="fas fa-file-excel fa-2x mb-3"></i>
                                <h3>{{ $countExcel ?? 0 }}</h3>
                                <p class="mb-0">Dokumen Excel</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center py-4">
                                <i class="fas fa-file-image fa-2x mb-3"></i>
                                <h3>{{ $countImage ?? 0 }}</h3>
                                <p class="mb-0">Dokumen Gambar</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Delete -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-danger text-white border-0">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Konfirmasi Hapus Dokumen
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body p-4">
                <div class="text-center mb-4">
                    <div class="mx-auto d-flex align-items-center justify-content-center" 
                         style="width: 80px; height: 80px; background: #fee; border-radius: 50%;">
                        <i class="fas fa-trash-alt fa-3x text-danger"></i>
                    </div>
                </div>
                
                <h5 class="text-center mb-3">Yakin ingin menghapus dokumen ini?</h5>
                
                <div class="alert alert-warning">
                    <div class="mb-2">
                        <strong><i class="fas fa-file me-2"></i>Judul:</strong>
                        <span id="modalDokumenJudul"></span>
                    </div>
                    <div>
                        <strong><i class="fas fa-hashtag me-2"></i>Nomor:</strong>
                        <span id="modalDokumenNomor"></span>
                    </div>
                </div>
                
                <div class="alert alert-danger mb-0">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Peringatan:</strong> Tindakan ini tidak dapat dibatalkan! 
                    Dokumen akan dihapus permanen dari sistem.
                </div>
            </div>
            
            <div class="modal-footer border-0 bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Batal
                </button>
                <form id="deleteForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-2"></i>Ya, Hapus Dokumen
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function showDeleteModal(dokumenId, judulDokumen, nomorDokumen) {
    document.getElementById('modalDokumenJudul').textContent = judulDokumen;
    document.getElementById('modalDokumenNomor').textContent = nomorDokumen;
    document.getElementById('deleteForm').action = `/dokumen/${dokumenId}`;
    
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}
</script>

@endsection