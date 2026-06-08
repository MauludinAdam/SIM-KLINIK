@extends('admin.master')

@section('title', $title)

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('clinic.update', $clinic->id) }}" method="POST" enctype="multipart/form-data">
            @method('PUT');
            @csrf
            <div class="form-group">
                <label for="" class="form-label">Name</label>
                <input type="text" name="name" class="form-control @error('name')
                    is-invalid
                @enderror" value="{{ old('name', $clinic->name) }}" placeholder="Masukkan Clinic">
                <small class="text-danger">
                    @error('name')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="d-flex gap-2 mx-3">
                <a href="{{ route('clinic.index') }}" class="btn btn-warning"><i class="fas fa-arrow-left"></i>Kembali</a>
                <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Update</button>
            </div>
            </form>
        </div>
    </div>
@endsection