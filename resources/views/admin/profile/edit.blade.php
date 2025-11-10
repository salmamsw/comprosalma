@extends('layouts.admin')

@section('title', 'Edit Profile Perusahaan')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <h1 class="h3">Edit Company Profile</h1>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="card-title">Form Edit Profile</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('profile.update', $profile->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Nama Perusahaan --}}
                <div class="form-group">
                    <label for="company_name">Nama Perusahaan</label>
                    <input type="text" 
                           class="form-control @error('company_name') is-invalid @enderror" 
                           id="company_name" 
                           name="company_name" 
                           value="{{ old('company_name', $profile->company_name) }}" 
                           required>
                    @error('company_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- About --}}
                <div class="form-group">
                    <label for="about">About</label>
                    <textarea class="form-control @error('about') is-invalid @enderror" 
                              id="about" 
                              name="about" 
                              rows="4" 
                              required>{{ old('about', $profile->about) }}</textarea>
                    @error('about')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Alamat --}}
                <div class="form-group">
                    <label for="address">Alamat</label>
                    <input type="text" 
                           class="form-control @error('address') is-invalid @enderror" 
                           id="address" 
                           name="address" 
                           value="{{ old('address', $profile->address) }}" 
                           required>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" 
                           class="form-control @error('email') is-invalid @enderror" 
                           id="email" 
                           name="email" 
                           value="{{ old('email', $profile->email) }}" 
                           required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Telepon --}}
                <div class="form-group">
                    <label for="phone">Telepon</label>
                    <input type="text" 
                           class="form-control @error('phone') is-invalid @enderror" 
                           id="phone" 
                           name="phone" 
                           value="{{ old('phone', $profile->phone) }}" 
                           required>
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Logo --}}
                <div class="form-group">
                    <label for="logo">Logo</label>
                    <input type="file" 
                           class="form-control-file @error('logo') is-invalid @enderror" 
                           id="logo" 
                           name="logo">
                    @error('logo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if($profile->logo)
                        <div class="mt-2">
                            <p>Logo saat ini:</p>
                            <img src="{{ asset('storage/'.$profile->logo) }}" alt="Logo" class="img-thumbnail" style="max-height:100px;">
                        </div>
                    @endif
                </div>

                {{-- Tombol Aksi --}}
                <div class="form-group mt-3">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('profile.adminIndex') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
