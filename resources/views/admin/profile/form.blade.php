<form action="{{ $action }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($method === 'PUT') @method('PUT') @endif

    <div class="mb-3">
        <label>Company Name</label>
        <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $profile->company_name ?? '') }}">
    </div>

    <div class="mb-3">
        <label>Tagline</label>
        <input type="text" name="tagline" class="form-control" value="{{ old('tagline', $profile->tagline ?? '') }}">
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control">{{ old('description', $profile->description ?? '') }}</textarea>
    </div>

    <div class="mb-3">
        <label>Logo</label>
        <input type="file" name="logo" class="form-control">
        @if(isset($profile) && $profile->logo)
            <img src="{{ asset('storage/' . $profile->logo) }}" alt="Logo" width="100" class="mt-2">
        @endif
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
