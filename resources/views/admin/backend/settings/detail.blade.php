@extends('admin.master')

@section('title', $title)

@section('content')
<div class="col-lg-12">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('setting.detail', $setting->id) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="row">
                <div class="col-lg-4">
                    @if (empty($setting))
                    <img src="{{ asset('image/img.jpg') }}" width="320" height="320" alt="">
                    @else
                     <img src="{{ asset('image/img.jpg') }}" width="320" height="320" alt="">
                    @endif
                    <div class="form-group">
                        <label for="inputImage" class="form-label">Ganti Logo</label>
                        <input type="file" name="logo" class="form-control">
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="form-group">
                        <label for="inputName" class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="">
                    </div>
                    <div class="form-group">
                        <label for="inputPhone" class="form-label">Phone</label>
                        <input type="number" name="phone" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="inputEmail" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="inputAlamat" class="form-label">Alamat</label>
                        <textarea name="alamat" id="alamat" rows="3" class="form-control"></textarea>
                    </div>
                    <div class="button mx-3">
                        <a href="" class="btn btn-success"><i class="fas fa-paper-plane"></i> Simpan</a>
                    </div>
                </div>
            </div>
            </form>
        </div>
    </div>
</div>
@endsection