@extends('layouts.public')

@section('content')
<div class="container py-5">
    <h2 class="text-center mb-4">Layanan Kami</h2>
    <div class="row">
        @forelse($services as $service)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                @if($service->icon)
                <div class="card-header text-center">
                    <i class="{{ $service->icon }}"></i>
                </div>
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $service->title }}</h5>
                    <p class="card-text">{{ Str::limit($service->description, 100) }}</p>
                    @if($service->price)
                        <p class="text-primary fw-bold">Rp {{ number_format($service->price, 0, ',', '.') }}</p>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center">Belum ada layanan tersedia.</div>
        </div>
        @endforelse
    </div>
</div>
@endsection