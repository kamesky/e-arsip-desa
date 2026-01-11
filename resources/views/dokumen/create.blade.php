@extends('layouts.app')

@section('title', 'Tambah Dokumen Baru')

@section('content')
<div class="container-fluid p-0">
    <div class="row g-0">
        <!-- Collapsible Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-title">
                    <i class="fas fa-upload me-2"></i>Upload Dokumen
                </div>
                <button class="toggle-btn" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            
            <ul class="nav flex-column mt-3">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link" data-tooltip="Kembali ke Dashboard">
                        <i class="fas fa-arrow-left"></i>
                        <span>Kembali ke Dashboard</span>
                    </a>
                </li>
                
                <li class="nav-item mt-3" style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 15px;">
                    <div class="px-3">
                        <div class="alert alert-info mb-0">
                            <h6 class="small mb-2">
                                <i class="fas fa-info-circle me-1"></i>
                                <span>Petunjuk Upload:</span>
                            </h6>
                            <ul class="mb-0 small ps-3">
                                <li>Maks 10MB</li>
                                <li>PDF, DOC, XLS, JPG, PNG</li>
                                <li>Nomor unik</li>
                                <li>Isi deskripsi</li>
                            </ul>
                        </div>
                    </div>
                </li>
                
                <li class="nav-item mt-3" style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 15px;">
                    <div class="px-3">
                        <h6 class="text-white-50 mb-2" style="font-size: 12px;">
                            <i class="fas fa-history me-1"></i>
                            <span>UPLOAD TERBARU</span>
                        </h6>
                        <div class="small text-white-50">
                            @forelse($recentUploads ?? [] as $recent)
                            <div class="mb-2">
                                <i class="fas {{ $recent->getFileIcon() }} me-1"></i>
                                <span>{{ Str::limit($recent->judul, 20) }}</span>
                            </div>
                            @empty
                            <p class="mb-0">Belum ada upload</p>
                            @endforelse
                        </div>
                    </div>
                </li>
            </ul>
        </div>
        
        <!-- Main Content with adjustment -->
        <div class="page-content-wrapper" id="pageContent">
            <div class="p-4">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="fas fa-plus-circle me-2"></i>Tambah Dokumen Baru
                        </h4>
                    </div>
                    
                    <div class="card-body">
                        <form action="{{ route('dokumen.store') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                            @csrf
                            
                            <div class="row">
                                <!-- Left Column -->
                                <div class="col-md-6">
                                    <!-- Judul Dokumen -->
                                    <div class="mb-3">
                                        <label for="judul" class="form-label">
                                            <i class="fas fa-heading me-1"></i>Judul Dokumen <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control @error('judul') is-invalid @enderror" 
                                               id="judul" name="judul" value="{{ old('judul') }}" 
                                               placeholder="Contoh: Surat Keputusan Kepala Desa" required>
                                        @error('judul')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <!-- Nomor Dokumen -->
                                    <div class="mb-3">
                                        <label for="nomor_dokumen" class="form-label">
                                            <i class="fas fa-hashtag me-1"></i>Nomor Dokumen <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control @error('nomor_dokumen') is-invalid @enderror" 
                                               id="nomor_dokumen" name="nomor_dokumen" value="{{ old('nomor_dokumen') }}"
                                               placeholder="Contoh: SK/001/VI/2024" required>
                                        @error('nomor_dokumen')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <!-- Kategori -->
                                    <div class="mb-3">
                                        <label for="kategori" class="form-label">
                                            <i class="fas fa-folder me-1"></i>Kategori <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select @error('kategori') is-invalid @enderror" 
                                                id="kategori" name="kategori" required>
                                            <option value="">Pilih Kategori</option>
                                            @foreach($kategoris as $kategori)
                                            <option value="{{ $kategori }}" {{ old('kategori') == $kategori ? 'selected' : '' }}>
                                                {{ $kategori }}
                                            </option>
                                            @endforeach
                                        </select>
                                        @error('kategori')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <!-- Tanggal Dokumen -->
                                    <div class="mb-3">
                                        <label for="tanggal_dokumen" class="form-label">
                                            <i class="fas fa-calendar me-1"></i>Tanggal Dokumen <span class="text-danger">*</span>
                                        </label>
                                        <input type="date" class="form-control @error('tanggal_dokumen') is-invalid @enderror" 
                                               id="tanggal_dokumen" name="tanggal_dokumen" 
                                               value="{{ old('tanggal_dokumen', date('Y-m-d')) }}" required>
                                        @error('tanggal_dokumen')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <!-- Right Column -->
                                <div class="col-md-6">
                                    <!-- Upload File -->
                                    <div class="mb-4">
                                        <label for="file" class="form-label">
                                            <i class="fas fa-file-upload me-1"></i>File Dokumen <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <input type="file" class="form-control @error('file') is-invalid @enderror" 
                                                   id="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png" 
                                                   onchange="previewFile()" required>
                                        </div>
                                        @error('file')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                        
                                        <!-- File Preview -->
                                        <div id="filePreview" class="mt-3 d-none">
                                            <div class="card">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-file fa-3x mb-2 text-primary" id="fileIcon"></i>
                                                    <h6 id="fileName">Nama File</h6>
                                                    <small class="text-muted" id="fileSize">Ukuran: 0 KB</small>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- File Info -->
                                        <div class="mt-2">
                                            <small class="text-muted">
                                                <i class="fas fa-info-circle me-1"></i>
                                                Maksimal 10MB. Format: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG
                                            </small>
                                        </div>
                                    </div>
                                    
                                    <!-- Deskripsi -->
                                    <div class="mb-3">
                                        <label for="deskripsi" class="form-label">
                                            <i class="fas fa-align-left me-1"></i>Deskripsi
                                        </label>
                                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                                  id="deskripsi" name="deskripsi" rows="4"
                                                  placeholder="Deskripsi singkat tentang dokumen ini...">{{ old('deskripsi') }}</textarea>
                                        @error('deskripsi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <!-- Status -->
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-toggle-on me-1"></i>Status
                                        </label>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="status" 
                                                   id="status_aktif" value="aktif" checked>
                                            <label class="form-check-label" for="status_aktif">
                                                <span class="badge bg-success">Aktif</span> - Dokumen dapat diakses
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="status" 
                                                   id="status_arsip" value="arsip">
                                            <label class="form-check-label" for="status_arsip">
                                                <span class="badge bg-warning">Arsip</span> - Dokumen disimpan sebagai arsip
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Submit Buttons -->
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between">
                                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                                            <i class="fas fa-times me-2"></i>Batal
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Simpan Dokumen
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Recent Documents -->
                <div class="card shadow-sm mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-history me-2"></i>Dokumen Terakhir Diupload
                        </h5>
                    </div>
                    <div class="card-body">
                        @if(isset($recentDocuments) && $recentDocuments->count() > 0)
                        <div class="row">
                            @foreach($recentDocuments as $doc)
                            <div class="col-md-3 mb-3">
                                <div class="card card-hover h-100">
                                    <div class="card-body text-center">
                                        <i class="fas {{ $doc->getFileIcon() }} fa-2x mb-2"></i>
                                        <h6 class="card-title">{{ Str::limit($doc->judul, 25) }}</h6>
                                        <small class="text-muted">{{ $doc->kategori }}</small><br>
                                        <small class="text-muted">{{ $doc->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="text-center py-4">
                            <i class="fas fa-file-import fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada dokumen yang diupload</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript untuk Preview File -->
<script>
function previewFile() {
    const fileInput = document.getElementById('file');
    const filePreview = document.getElementById('filePreview');
    const fileIcon = document.getElementById('fileIcon');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    
    if (fileInput.files.length > 0) {
        const file = fileInput.files[0];
        const fileType = file.type;
        const fileSizeKB = (file.size / 1024).toFixed(2);
        
        // Set icon berdasarkan tipe file
        if (fileType.includes('pdf')) {
            fileIcon.className = 'fas fa-file-pdf fa-3x mb-2 text-danger';
        } else if (fileType.includes('word') || fileType.includes('document')) {
            fileIcon.className = 'fas fa-file-word fa-3x mb-2 text-primary';
        } else if (fileType.includes('excel') || fileType.includes('spreadsheet')) {
            fileIcon.className = 'fas fa-file-excel fa-3x mb-2 text-success';
        } else if (fileType.includes('image')) {
            fileIcon.className = 'fas fa-file-image fa-3x mb-2 text-warning';
        } else {
            fileIcon.className = 'fas fa-file fa-3x mb-2 text-secondary';
        }
        
        // Set nama dan ukuran file
        fileName.textContent = file.name;
        fileSize.textContent = `Ukuran: ${fileSizeKB} KB`;
        
        // Tampilkan preview
        filePreview.classList.remove('d-none');
    } else {
        filePreview.classList.add('d-none');
    }
}

// Validasi sebelum submit
document.getElementById('uploadForm').addEventListener('submit', function(e) {
    const fileInput = document.getElementById('file');
    const maxSize = 10 * 1024 * 1024; // 10MB
    
    if (fileInput.files.length > 0) {
        const file = fileInput.files[0];
        
        if (file.size > maxSize) {
            e.preventDefault();
            alert('Ukuran file melebihi 10MB! Silakan pilih file yang lebih kecil.');
            fileInput.value = '';
            document.getElementById('filePreview').classList.add('d-none');
        }
    }
});
</script>
@endsection