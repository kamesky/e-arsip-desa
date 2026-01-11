@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-user-edit me-2"></i>Edit Profil
                    </h4>
                </div>

                <div class="card-body">
                    <!-- Update Profile Information -->
                    <div class="mb-5">
                        <h5 class="mb-4">
                            <i class="fas fa-user-circle me-2"></i>Informasi Profil
                        </h5>

                        <form method="POST" action="{{ route('profile.update') }}">
                            @csrf
                            @method('patch')

                            <!-- Nama -->
                            <div class="row mb-3">
                                <label for="name" class="col-md-4 col-form-label text-md-end">
                                    <i class="fas fa-user me-1"></i>Nama Lengkap
                                </label>
                                <div class="col-md-6">
                                    <input id="name" name="name" type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           value="{{ old('name', $user->name) }}" required autofocus>
                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="row mb-3">
                                <label for="email" class="col-md-4 col-form-label text-md-end">
                                    <i class="fas fa-envelope me-1"></i>Email
                                </label>
                                <div class="col-md-6">
                                    <input id="email" name="email" type="email" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- NIK -->
                            <div class="row mb-3">
                                <label for="nik" class="col-md-4 col-form-label text-md-end">
                                    <i class="fas fa-id-card me-1"></i>NIK
                                </label>
                                <div class="col-md-6">
                                    <input id="nik" name="nik" type="text" 
                                           class="form-control @error('nik') is-invalid @enderror" 
                                           value="{{ old('nik', $user->nik) }}">
                                    @error('nik')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- No HP -->
                            <div class="row mb-3">
                                <label for="phone" class="col-md-4 col-form-label text-md-end">
                                    <i class="fas fa-phone me-1"></i>No. HP
                                </label>
                                <div class="col-md-6">
                                    <input id="phone" name="phone" type="text" 
                                           class="form-control @error('phone') is-invalid @enderror" 
                                           value="{{ old('phone', $user->phone) }}">
                                    @error('phone')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Alamat -->
                            <div class="row mb-3">
                                <label for="address" class="col-md-4 col-form-label text-md-end">
                                    <i class="fas fa-home me-1"></i>Alamat
                                </label>
                                <div class="col-md-6">
                                    <textarea id="address" name="address" 
                                              class="form-control @error('address') is-invalid @enderror" 
                                              rows="3">{{ old('address', $user->address) }}</textarea>
                                    @error('address')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Role (readonly) -->
                            <div class="row mb-3">
                                <label class="col-md-4 col-form-label text-md-end">
                                    <i class="fas fa-user-tag me-1"></i>Role
                                </label>
                                <div class="col-md-6">
                                    <input type="text" class="form-control-plaintext" 
                                           value="{{ ucfirst($user->role) }}" readonly>
                                    <small class="text-muted">Role tidak dapat diubah</small>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="row mb-0">
                                <div class="col-md-6 offset-md-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                                    </button>
                                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times me-2"></i>Batal
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Update Password -->
                    <div class="mb-5">
                        <h5 class="mb-4">
                            <i class="fas fa-lock me-2"></i>Ubah Password
                        </h5>
                        @include('profile.partials.update-password-form')
                    </div>

                    <!-- Delete Account -->
                    <div>
                        <h5 class="mb-4 text-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>Hapus Akun
                        </h5>
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection