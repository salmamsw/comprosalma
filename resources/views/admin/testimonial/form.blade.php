<form action="{{ $action }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($method === 'PUT') @method('PUT') @endif

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $testimonial->name ?? '') }}">
    </div>

    <div class="mb-3">
        <label>Jabatan / Posisi</label>
        <input type="text" name="position" class="form-control" value="{{ old('position', $testimonial->position ?? '') }}">
    </div>

    <div class="mb-3">
        <label>Pesan</label>
        <textarea name="message" class="form-control">{{ old('message', $testimonial->message ?? '') }}</textarea>
    </div>

    <div class="mb-3">
        <label>Foto</label>
        <input type="file" name="photo" class="form-control">
        @if(isset($testimonial) && $testimonial->photo)
            <img src="{{ asset('storage/' . $testimonial->photo) }}" alt="Foto" width="100" class="mt-2">
        @endif
    </div>

    <div class="form-check mb-3">
        <input type="checkbox" name="is_active" class="form-check-input" value="1"
            {{ old('is_active', $testimonial->is_active ?? true) ? 'checked' : '' }}>
        <label class="form-check-label">Tampilkan di Website</label>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
