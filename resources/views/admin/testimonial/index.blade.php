@extends('admin.layouts.app')

@section('title', 'Manajemen Testimoni')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h1>Daftar Testimoni</h1>
            <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary mb-3">+ Tambah Testimoni</a>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('danger'))
                <div class="alert alert-danger">{{ session('danger') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>Rating</th>
                            <th>Avatar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead> 
                    <tbody>
                        @foreach($testimonials as $key => $t)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $t->name }}</td>
                            <td>{{ $t->job_title ?? '-' }}</td>
                            <td>
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas {{ $i <= $t->rating ? 'fa-star text-warning' : 'fa-star-o text-muted' }}"></i>
                                @endfor
                            </td>
                            <td>
                                @if($t->avatar)
                                    <img src="{{ $t->avatar }}" width="50" class="rounded-circle">
                                @else
                                    <span>-</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $t->status == 'active' ? 'success' : 'danger' }}">
                                    {{ ucfirst($t->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.testimonials.edit', $t) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form method="POST" action="{{ route('admin.testimonials.destroy', $t) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus testimoni ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $testimonials->links() }}
            </div>
        </div>
    </div>
</div>
@endsection