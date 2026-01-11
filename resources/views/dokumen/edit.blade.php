@extends('layouts.app')

@section('title', 'Edit Dokumen')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 px-0">
            <div class="sidebar p-3">
                <h5 class="mb-4">
                    <i class="fas fa-edit me-2"></i>Edit Dokumen
                </h5>
                
                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a class="nav-link py-2 rounded" href="{{ route('dokumen.index') }}">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Arsip
                        </a>
                    </li>
                    @if(isset($dokumen) && $dokumen && $dokumen->id)
                        <li class="nav-item mb-2">
                            <a class="nav-link py-2 rounded" href="{{ route('dokumen.show', $dokumen->id) }}">
                                <i class="fas fa-eye me-2"></i>Lihat Detail
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link py-2 rounded" href="{{ route('dokumen.download', $dokumen->id) }}">
                                <i class="fas fa-download me-2"></i>Download Dokumen
                            </a>
                        </li>
                    @endif
                </ul>
                
                <hr class="my-4">
                
                <!-- Dokumen Info -->
                <div class="mt-4">
                    <h6><i class="fas fa-info-circle me-2"></i>Info Dokumen</h6>
                    <div class="small">
                        <div class="mb-2">
                            <strong>Upload pada:</strong><br>
                           {{ optional($dokumen->created_at)->format('d M Y H:i') ?? 'Tanggal tidak tersedia' }}
                        </div>
                        <div class="mb-2">
                            <strong>Diupload oleh:</strong><br>
                            {{ $dokumen->user->name ?? 'Unknown' }}
                        </div>
                        <div class="mb-2">
                            <strong>Ukuran File:</strong><br>
                            {{ $dokumen->getFormattedSize() }}
                        </div>
                        <div class="mb-2">
                            <strong>Status:</strong><br>
                            @if($dokumen->status == 'aktif')
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-warning">Arsip</span>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Current File -->
                <hr class="my-4">
                <div class="mt-4">
                    <h6><i class="fas fa-file me-2"></i>File Saat Ini</h6>
                    <div class="card mt-2">
                        <div class="card-body text-center p-3">
                            <i class="fas {{ $dokumen->getFileIcon() }} fa-2x mb-2"></i>
                            <p class="mb-1 small">{{ $dokumen->judul }}</p>
                            <small class="text-muted">{{ $dokumen->getFormattedSize() }}</small><br>
                            @if(isset($dokumen) && $dokumen && $dokumen->id)
                                <a href="{{ route('dokumen.download', $dokumen->id) }}" class="btn btn-sm btn-outline-primary mt-2">
                                    <i class="fas fa-download me-1"></i>Download
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 p-4">
            <div class="card shadow">
                <div class="card-header bg-warning text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2"></i>Edit Dokumen: {{ $dokumen->judul }}
                    </h4>
                </div>
                
                <div class="card-body">
                   <form action="{{ route('dokumen.update', $dokumen->id) }}" 
      method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
                        
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <!-- Judul Dokumen -->
                                <div class="mb-3">
                                    <label for="judul" class="form-label">
                                        <i class="fas fa-heading me-1"></i>Judul Dokumen <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('judul') is-invalid @enderror" 
                                           id="judul" name="judul" value="{{ old('judul', $dokumen->judul) }}" 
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
                                           id="nomor_dokumen" name="nomor_dokumen" 
                                           value="{{ old('nomor_dokumen', $dokumen->nomor_dokumen) }}"
                                           placeholder="Contoh: SK/001/VI/2024" required>
                                    @error('nomor_dokumen')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Nomor dokumen harus unik</small>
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
                                        <option value="{{ $kategori }}" 
                                            {{ old('kategori', $dokumen->kategori) == $kategori ? 'selected' : '' }}>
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
                                           value="{{ old('tanggal_dokumen', $dokumen->tanggal_dokumen->format('Y-m-d')) }}" 
                                           required>
                                    @error('tanggal_dokumen')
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
                                               id="status_aktif" value="aktif" 
                                               {{ old('status', $dokumen->status) == 'aktif' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status_aktif">
                                            <span class="badge bg-success">Aktif</span> - Dokumen dapat diakses
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status" 
                                               id="status_arsip" value="arsip"
                                               {{ old('status', $dokumen->status) == 'arsip' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status_arsip">
                                            <span class="badge bg-warning">Arsip</span> - Dokumen disimpan sebagai arsip
                                        </label>
                                    </div>
                                    @error('status')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <!-- Right Column -->
                            <div class="col-md-6">
                                <!-- Upload File Baru (Opsional) -->
                                <div class="mb-4">
                                    <label for="file" class="form-label">
                                        <i class="fas fa-file-upload me-1"></i>Ganti File (Opsional)
                                    </label>
                                    <div class="input-group">
                                        <input type="file" class="form-control @error('file') is-invalid @enderror" 
                                               id="file" name="file" 
                                               accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png"
                                               onchange="previewNewFile()">
                                    </div>
                                    @error('file')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    
                                    <!-- New File Preview -->
                                    <div id="newFilePreview" class="mt-3 d-none">
                                        <div class="card border-primary">
                                            <div class="card-body text-center">
                                                <i class="fas fa-file fa-3x mb-2 text-primary" id="newFileIcon"></i>
                                                <h6 id="newFileName">Nama File Baru</h6>
                                                <small class="text-muted" id="newFileSize">Ukuran: 0 KB</small>
                                                <div class="mt-2">
                                                    <small class="text-danger">
                                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                                        File lama akan diganti dengan file baru ini
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- File Info -->
                                    <div class="mt-2">
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Kosongkan jika tidak ingin mengganti file. 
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
                                              id="deskripsi" name="deskripsi" rows="6"
                                              placeholder="Deskripsi singkat tentang dokumen ini...">{{ old('deskripsi', $dokumen->deskripsi) }}</textarea>
                                    @error('deskripsi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <!-- Info Current File -->
                                <div class="alert alert-info">
                                    <h6><i class="fas fa-file-alt me-2"></i>File Saat Ini:</h6>
                                    <div class="d-flex align-items-center">
                                        <i class="fas {{ $dokumen->getFileIcon() }} me-3 fa-lg"></i>
                                        <div>
                                            <strong class="d-block">{{ $dokumen->judul }}</strong>
                                            <small class="text-muted">
                                                {{ $dokumen->getFormattedSize() }} • 
                                                Diupload: {{ $dokumen->created_at->diffForHumans() }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Submit Buttons -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <a href="{{ route('dokumen.index') }}" class="btn btn-outline-secondary">
                                            <i class="fas fa-times me-2"></i>Batal
                                        </a>
                                        @if(isset($dokumen) && $dokumen && $dokumen->id)
                                            <a href="{{ route('dokumen.show', $dokumen->id) }}" class="btn btn-outline-info ms-2">
                                                <i class="fas fa-eye me-2"></i>Lihat Detail
                                            </a>
                                        @endif
                                    </div>
                                    <div>
                                        <button type="submit" class="btn btn-warning">
                                            <i class="fas fa-save me-2"></i>Update Dokumen
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Danger Zone -->
            <div class="card border-danger mt-4">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>Zona Berbahaya
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">
                        Tindakan ini tidak dapat dibatalkan. Dokumen akan dihapus permanen dari sistem.
                    </p>
                    @if(isset($dokumen) && $dokumen && $dokumen->id)
                        <form action="{{ route('dokumen.update', $dokumen->id) }}" 
      method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-2"></i>Hapus Permanen Dokumen Ini
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewNewFile() {
    const fileInput = document.getElementById('file');
    const filePreview = document.getElementById('newFilePreview');
    const fileIcon = document.getElementById('newFileIcon');
    const fileName = document.getElementById('newFileName');
    const fileSize = document.getElementById('newFileSize');
    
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

// Validasi ukuran file
document.querySelector('form').addEventListener('submit', function(e) {
    const fileInput = document.getElementById('file');
    const maxSize = 10 * 1024 * 1024; // 10MB
    
    if (fileInput.files.length > 0) {
        const file = fileInput.files[0];
        
        if (file.size > maxSize) {
            e.preventDefault();
            alert('Ukuran file melebihi 10MB! Silakan pilih file yang lebih kecil.');
            fileInput.value = '';
            document.getElementById('newFilePreview').classList.add('d-none');
        }
    }
});
</script>
@endsection