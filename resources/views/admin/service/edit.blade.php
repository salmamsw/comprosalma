@extends('admin.layout')

@section('title', 'Edit Service')

@section('content')
<div class="container-fluid">
    <h1 class="mb-3">Edit Service</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('service.update', $service->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group mb-3">
                    <label for="title">Judul</label>
                    <input type="text" name="title" class="form-control" value="{{ $service->title }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="description">Deskripsi</label>
                    <textarea name="description" class="form-control">{{ $service->description }}</textarea>
                </div>

                <div class="form-group mb-3">
                    <label for="icon">Icon (FontAwesome)</label>
                    <input type="text" name="icon" class="form-control" value="{{ $service->icon }}">
                </div>

                <div class="form-group mb-3">
                    <label for="image">Gambar</label><br>
                    @if($service->image)
                        <img src="{{ asset('images/'.$service->image) }}" alt="gambar" width="100" class="mb-2">
                    @endif
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="form-group mb-3">
                    <label for="status">Status</label>
                    <select name="status" class="form-control">
                        <option value="active" {{ $service->status == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ $service->status == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success">Update</button>
                <a href="{{ route('service.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
