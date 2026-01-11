@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid p-0">
    <div class="row g-0">
        <!-- Collapsible Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-title">
                    <i class="fas fa-tachometer-alt me-2"></i>Menu Utama
                </div>
                <button class="toggle-btn" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            
            <ul class="nav flex-column mt-3">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link active" data-tooltip="Dashboard">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('dokumen.index') }}" class="nav-link" data-tooltip="Arsip Dokumen">
                        <i class="fas fa-folder"></i>
                        <span>Arsip Dokumen</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('dokumen.create') }}" class="nav-link" data-tooltip="Upload Dokumen">
                        <i class="fas fa-upload"></i>
                        <span>Upload Dokumen</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('dokumen.index') }}" class="nav-link" data-tooltip="Cari Arsip">
                        <i class="fas fa-search"></i>
                        <span>Cari Arsip</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{ route('profile.edit') }}" class="nav-link" data-tooltip="Pengaturan Akun">
                        <i class="fas fa-user-cog"></i>
                        <span>Pengaturan Akun</span>
                    </a>
                </li>
                
                <li class="nav-item mt-3" style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 15px;">
                    <div class="px-3">
                        <form method="POST" action="{{ route('logout') }}" class="w-100">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                <i class="fas fa-sign-out-alt me-2"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </li>
            </ul>
        </div>
        
        <!-- Main Content with adjustment -->
        <div class="page-content-wrapper" id="pageContent">
            <div class="p-4">
                <!-- Welcome Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h2 class="card-title">
                            <i class="fas fa-user-circle me-2 text-primary"></i>
                            Selamat Datang, {{ Auth::user()->name }}!
                        </h2>
                        <p class="card-text">
                            Anda login sebagai <strong>{{ ucfirst(Auth::user()->role ?? 'Administrator') }}</strong> e-Arsip Desa.
                            Sistem ini memiliki <strong>{{ $totalDokumen }} dokumen</strong> yang terarsip dengan baik.
                        </p>
                    </div>
                </div>
            
                <!-- Stats Cards -->
                <div class="row">
                    <div class="col-md-3 mb-4">
                        <div class="card card-hover text-center py-4">
                            <div class="card-body">
                                <i class="fas fa-file-pdf fa-3x text-danger mb-3"></i>
                                <h3 class="card-title">{{ $countPDF }}</h3>
                                <p class="card-text">Dokumen PDF</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card card-hover text-center py-4">
                            <div class="card-body">
                                <i class="fas fa-file-word fa-3x text-primary mb-3"></i>
                                <h3 class="card-title">{{ $countWord }}</h3>
                                <p class="card-text">Dokumen Word</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card card-hover text-center py-4">
                            <div class="card-body">
                                <i class="fas fa-file-excel fa-3x text-success mb-3"></i>
                                <h3 class="card-title">{{ $countExcel }}</h3>
                                <p class="card-text">Dokumen Excel</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-4">
                        <div class="card card-hover text-center py-4">
                            <div class="card-body">
                                <i class="fas fa-file-image fa-3x text-warning mb-3"></i>
                                <h3 class="card-title">{{ $countImage }}</h3>
                                <p class="card-text">Dokumen Gambar</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Activity -->
                <div class="row">
                    <div class="col-md-8 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-history me-2"></i>Aktivitas Terbaru
                                </h5>
                            </div>
                            <div class="card-body">
                                @if($recentActivities->count() > 0)
                                    <ul class="list-group list-group-flush">
                                        @foreach($recentActivities as $activity)
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                <span>
                                                    <i class="fas fa-upload text-success me-2"></i>
                                                    {{ $activity->judul }} diupload
                                                </span>
                                                <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-muted text-center py-4">Belum ada aktivitas terbaru</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-bolt me-2"></i>Aksi Cepat
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <a href="{{ route('dokumen.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i>Tambah Dokumen Baru
                                    </a>
                                    <a href="{{ route('dokumen.index') }}" class="btn btn-outline-primary">
                                        <i class="fas fa-search me-2"></i>Cari Dokumen
                                    </a>
                                    <a href="{{ route('dokumen.index') }}" class="btn btn-outline-success">
                                        <i class="fas fa-folder me-2"></i>Lihat Semua Arsip
                                    </a>
                                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-info">
                                        <i class="fas fa-user-edit me-2"></i>Edit Profile
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection