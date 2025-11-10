@extends('layouts.admin')

@section('content')
<h2>Tambah Testimonial</h2>
@include('admin.testimonials.form', [
    'action' => route('admin.testimonials.store'),
    'method' => 'POST',
    'testimonial' => null
])
@endsection
