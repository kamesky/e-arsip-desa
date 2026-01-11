@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="container">
    <!-- Hero Section -->
    <div class="row align-items-center min-vh-75">
        <div class="col-lg-6">
            <h1 class="display-4 fw-bold mb-4">
                Selamat Datang di <span class="text-primary">e-Arsip Desa</span>
            </h1>
            <p class="lead mb-4">
                Sistem pengarsipan digital terpadu untuk mengelola dokumen desa secara efisien, aman, dan terstruktur.
            </p>
            
            <!-- Tombol Hanya untuk Guest (Hide jika sudah login) -->
            @guest
            <div class="d-grid gap-3 d-md-flex">
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-5">
                    <i class="fas fa-sign-in-alt me-2"></i>Login
                </a>
                <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg px-5">
                    <i class="fas fa-user-plus me-2"></i>Registrasi
                </a>
            </div>
            @else
            <!-- Jika sudah login, tampilkan tombol dashboard -->
            <div class="d-grid gap-3 d-md-flex">
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg px-5">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </a>
                <a href="{{ url('/') }}" class="btn btn-outline-primary btn-lg px-5">
                    <i class="fas fa-home me-2"></i>Kembali ke Beranda
                </a>
            </div>
            @endguest
        </div>
        
        <div class="col-lg-6">
            <img src="https://via.placeholder.com/600x400/2c3e50/ffffff?text=e-Arsip+Desa" 
                 alt="e-Arsip Desa" class="img-fluid rounded shadow-lg">
        </div>
    </div>

    <!-- Features Section -->
    <div class="row mt-5">
        <h2 class="text-center mb-5">Fitur Unggulan</h2>
        
        <div class="col-md-4 mb-4">
            <div class="card card-hover h-100 text-center p-4">
                <div class="card-body">
                    <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                    <h4 class="card-title">Keamanan Terjamin</h4>
                    <p class="card-text">Dokumen desa terlindungi dengan sistem keamanan berlapis.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card card-hover h-100 text-center p-4">
                <div class="card-body">
                    <i class="fas fa-search fa-3x text-primary mb-3"></i>
                    <h4 class="card-title">Pencarian Cepat</h4>
                    <p class="card-text">Temukan dokumen dengan mudah menggunakan fitur pencarian canggih.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card card-hover h-100 text-center p-4">
                <div class="card-body">
                    <i class="fas fa-chart-line fa-3x text-primary mb-3"></i>
                    <h4 class="card-title">Manajemen Lengkap</h4>
                    <p class="card-text">Kelola arsip dengan sistem kategorisasi yang terstruktur.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection