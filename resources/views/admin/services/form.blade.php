<form action="{{ $action }}" method="POST">
    @csrf
    @if($method === 'PUT') @method('PUT') @endif

    <div class="mb-3">
        <label>Judul Service</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $service->title ?? '') }}">
    </div>

    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control">{{ old('description', $service->description ?? '') }}</textarea>
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $service->price ?? '') }}">
    </div>

    <div class="mb-3">
        <label>Icon (opsional)</label>
        <input type="text" name="icon" class="form-control" value="{{ old('icon', $service->icon ?? '') }}">
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
