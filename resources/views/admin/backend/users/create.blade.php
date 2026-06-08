@extends('admin.master')

@section('title', $title)

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="card-title"><h5 class="fs-5">{{ $subtitle }}</h5></div>
        </div>
        <div class="card-body">
            <form action="{{ route('user.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="" class="form-label">Name</label>
                <input type="text" name="name" class="form-control @error('name')
                    is-invalid
                @enderror" placeholder="Enter User Name">
                <small class="text-danger">
                    @error('name')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="form-group">
                <label for="" class="form-label">Email</label>
                <input type="email" name="email" class="form-control @error('email')
                    is-invalid
                @enderror" placeholder="Enter User Email">
                <small class="text-danger">
                    @error('email')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="form-group">
                <label for="" class="form-label">Password</label>
                <input type="password" name="password" class="form-control @error('password')
                    is-invalid
                @enderror" placeholder="Enter User Password">
                <small class="text-danger">
                    @error('password')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="form-group">
                <label for="" class="form-label">Is Super Admin ?</label>
                <select name="is_super_admin" id="is_super_admin" class="form-control @error('is_super_admin')
                    is-invalid
                @enderror">
                    <option selected disabled>--- Select ---</option>
                    <option value="0">Yes</option>
                    <option value="1">No</option>
                </select>
                <small class="text-danger">
                    @error('is_super_admin')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="form-group">
                <label for="" class="form-label">Is Admin ?</label>
                <select name="is_admin" id="is_admin" class="form-control @error('is_admin')
                    is-invalid
                @enderror">
                    <option selected disabled>--- Select ---</option>
                    <option value="0">Yes</option>
                    <option value="1">No</option>
                </select>
                <small class="text-danger">
                    @error('is_admin')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="d-flex gap-2 mx-3 mt-3">
                <a href="{{ route('user.index') }}" class="btn btn-warning"><i class="fas fa-arrow-left"></i>Kembali</a>
                <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Simpan</button>
            </div>
            </form>
        </div>
    </div>
@endsection