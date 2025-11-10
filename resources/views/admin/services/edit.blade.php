@extends('layouts.admin')
@section('content')
<h2>Edit Service</h2>
@include('admin.services.form', ['action' => route('services.update', $service->id), 'method' => 'PUT', 'service' => $service])
@endsection
