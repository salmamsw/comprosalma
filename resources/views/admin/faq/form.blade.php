<form action="{{ $action }}" method="POST">
    @csrf
    @if($method === 'PUT')
        @method('PUT')
    @endif

    <div class="mb-3">
        <label for="question" class="form-label">Pertanyaan</label>
        <input type="text" name="question" id="question" class="form-control"
               value="{{ old('question', $faq->question ?? '') }}" required>
    </div>

    <div class="mb-3">
        <label for="answer" class="form-label">Jawaban</label>
        <textarea name="answer" id="answer" class="form-control" rows="4" required>{{ old('answer', $faq->answer ?? '') }}</textarea>
    </div>

    <div class="form-check mb-3">
        <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1"
               {{ old('is_active', $faq->is_active ?? true) ? 'checked' : '' }}>
        <label for="is_active" class="form-check-label">Tampilkan di Website</label>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
