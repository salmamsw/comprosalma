@extends('layouts.admin')

@section('content')
<h2>Edit FAQ</h2>

@include('admin.faq.form', [
    'action' => route('admin.faqs.update', $faq->id),
    'method' => 'PUT',
    'faq'    => $faq
])
@endsection
