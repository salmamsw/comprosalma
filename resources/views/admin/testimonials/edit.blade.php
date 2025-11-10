@extends('admin.layouts.app')

@section('title', 'Edit Testimoni')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h1>Edit Testimoni</h1>
            <form method="POST" enctype="multipart/form-data" action="{{ route('admin.testimonials.update', $testimonial) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nama *</label>
                    <input type="text" name="name" class="form-control" required value="{{ old('name', $testimonial->name) }}">
                </div>

                <div class="mb-3">
                    <label>Jabatan</label>
                    <input type="text" name="job_title" class="form-control" value="{{ old('job_title', $testimonial->job_title) }}">
                </div>

                <div class="mb-3">
                    <label>Isi Testimoni *</label>
                    <textarea name="content" class="form-control" rows="5" required>{{ old('content', $testimonial->content) }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Rating (1-5)</label>
                    <select name="rating" class="form-control" required>
                        <option value="1" {{ old('rating', $testimonial->rating) == 1 ? 'selected' : '' }}>1</option>
                        <option value="2" {{ old('rating', $testimonial->rating) == 2 ? 'selected' : '' }}>2</option>
                        <option value="3" {{ old('rating', $testimonial->rating) == 3 ? 'selected' : '' }}>3</option>
                        <option value="4" {{ old('rating', $testimonial->rating) == 4 ? 'selected' : '' }}>4</option>
                        <option value="5" {{ old('rating', $testimonial->rating) == 5 ? 'selected' : '' }}>5</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Foto Profil (Avatar)</label>
                    <input type="file" name="avatar" class="form-control">
                    @if($testimonial->avatar)
                        <div class="mt-2">
                            <small>Avatar saat ini:</small>
                            <img src="{{ $testimonial->avatar }}" width="60" class="rounded-circle mt-1">
                        </div>
                    @endif
                </div>

                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option value="active" {{ old('status', $testimonial->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ old('status', $testimonial->status) == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Perbarui Testimoni</button>
                <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection