@extends('layouts.admin')

@section('title', 'Edit Profile')

@section('content')
<div class="card mt-4">
  <div class="card-body">
    <form action="{{ route('admin.profile.store') }}" method="POST">
      @csrf
      <div class="form-group">
        <label>Nama</label>
        <input type="text" name="name" class="form-control" value="DigiSparks">
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="digisparks@gmail.com">
      </div>
      <div class="form-group">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control" rows="5">DigiSparks hadir untuk menjadi mitra strategis...</textarea>
      </div>
      <button type="submit" class="btn btn-success">Simpan</button>
    </form>
  </div>
</div>
@endsection
