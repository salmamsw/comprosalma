@extends('layouts.admin')
@section('content')
<h2>Edit Reason</h2>
@include('admin.reason.form', ['action' => route('reasons.update', $reason->id), 'method' => 'PUT', 'reason' => $reason])
@endsection
