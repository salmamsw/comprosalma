@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Gallery</h1>
    <a href="{{ route('gallery.create') }}" class="btn btn-primary mb-3">Tambah Gallery</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($galleries as $g)
            <tr>
                <td>{{ $g->title }}</td>
                <td>{{ $g->description }}</td>
                <td>
                    <img src="{{ asset('storage/'.$g->image) }}" width="80">
                </td>
                <td>
                    <a href="{{ route('gallery.edit', $g->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('gallery.destroy', $g->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
