@extends('admin.layouts.app')

@section('title', 'Edit Testimonial')

@section('content')
<h2>Edit Testimonial</h2>
@include('admin.testimonials.form', [
    'action' => route('admin.testimonials.update', $testimonial->id),
    'method' => 'PUT',
    'testimonial' => $testimonial
])
@endsection
