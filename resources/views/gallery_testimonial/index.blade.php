<div class="container my-5">
    <h2 class="text-center mb-4">Galeri Produk</h2>
    <div class="row">
        @forelse($galleries as $gallery)
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm">
                    <div class="gallery-img-wrapper">
                        <img src="{{ asset('images/' . $gallery['image']) }}" 
                             class="card-img-top" 
                             alt="{{ $gallery['title'] }}">
                    </div>
                    <div class="card-body text-center">
                        <h5 class="card-title">{{ $gallery['title'] }}</h5>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center">Belum ada galeri tersedia.</p>
        @endforelse
    </div>

    <h2 class="text-center mt-5 mb-4">Testimoni</h2>
    <div class="row">
        @forelse($testimonials as $testimonial)
            <div class="col-md-6 mb-3">
                <div class="card shadow-sm p-3">
                    <div class="d-flex align-items-center mb-3">
                        <img src="{{ asset('images/' . $testimonial['photo']) }}" 
                             class="rounded-circle me-3" 
                             width="50" height="50" 
                             alt="{{ $testimonial['name'] }}">
                        <div>
                            <h6 class="mb-0">{{ $testimonial['name'] }}</h6>
                            <small>{{ $testimonial['position'] }}</small>
                        </div>
                    </div>
                    <p class="mb-0">"{{ $testimonial['message'] }}"</p>
                </div>
            </div>
        @empty
            <p class="text-center">Belum ada testimoni tersedia.</p>
        @endforelse
    </div>
</div>
