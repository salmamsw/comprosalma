<form action="{{ $action }}" method="POST">
    @csrf
    @if(strtoupper($method) === 'PUT')
        @method('PUT')
    @endif

    <div class="mb-3">
        <label for="title">Judul</label>
        <input type="text" name="title" id="title" class="form-control"
               value="{{ old('title', $reason->title ?? '') }}" required>
    </div>

    <div class="mb-3">
        <label for="description">Deskripsi</label>
        <textarea name="description" id="description" class="form-control">{{ old('description', $reason->description ?? '') }}</textarea>
    </div>

    <div class="mb-3">
        <label for="icon">Icon</label>
        <input type="text" name="icon" id="icon" class="form-control"
               value="{{ old('icon', $reason->icon ?? '') }}">
    </div>

    <div class="mb-3">
        <label for="order">Urutan</label>
        <input type="number" name="order" id="order" class="form-control"
               value="{{ old('order', $reason->order ?? 0) }}">
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
