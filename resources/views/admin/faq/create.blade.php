@extends('layouts.admin')

@section('content')
<h2>Tambah FAQ</h2>

@include('admin.faq.form', [
    'action' => route('admin.faqs.store'),
    'method' => 'POST',
    'faq'    => null
])
@endsection
