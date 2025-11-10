@extends('layouts.admin')
@section('content')
<h2>Tambah Service</h2>
@include('admin.services.form', ['action' => route('services.store'), 'method' => 'POST', 'service' => null])
@endsection
