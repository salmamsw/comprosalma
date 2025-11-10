@extends('layouts.admin')

@section('content')
<h2>Tambah Reason</h2>
@include('admin.reasons.form', [
    'action' => route('admin.reasons.store'),
    'method' => 'POST',
    'reason' => null
])
@endsection
