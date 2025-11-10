@extends('admin.layouts.app')

@section('title', 'Tambah Testimoni')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h1>Tambah Testimoni Baru</h1>
            <form method="POST" enctype="multipart/form-data" action="{{ route('admin.testimonials.store') }}">
                @csrf

                <div class="mb-3">
                    <label>Nama *</label>
                    <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
                </div>

                <div class="mb-3">
                    <label>Jabatan</label>
                    <input type="text" name="job_title" class="form-control" value="{{ old('job_title') }}">
                </div>

                <div class="mb-3">
                    <label>Isi Testimoni *</label>
                    <textarea name="content" class="form-control" rows="5" required>{{ old('content') }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Rating (1-5)</label>
                    <select name="rating" class="form-control" required>
                        <option value="1" {{ old('rating') == 1 ? 'selected' : '' }}>1</option>
                        <option value="2" {{ old('rating') == 2 ? 'selected' : '' }}>2</option>
                        <option value="3" {{ old('rating') == 3 ? 'selected' : '' }}>3</option>
                        <option value="4" {{ old('rating') == 4 ? 'selected' : '' }}>4</option>
                        <option value="5" {{ old('rating') == 5 ? 'selected' : '' }}>5</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Foto Profil (Avatar)</label>
                    <input type="file" name="avatar" class="form-control">
                    <small class="text-muted">Format: JPG, PNG, maks 2MB</small>
                </div>

                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Testimoni</button>
                <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection