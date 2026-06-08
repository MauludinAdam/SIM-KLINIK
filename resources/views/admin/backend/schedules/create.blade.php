@extends('admin.master')

@section('title', $title)

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('schedule.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="" class="form-label">Name</label>
                <input type="text" name="practice_schedule" class="form-control @error('practice_schedule')
                    is-invalid
                @enderror" placeholder="Masukkan Schedule">
                <small class="text-danger">
                    @error('practice_schedule')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="d-flex gap-2 mx-3">
                <a href="{{ route('schedule.index') }}" class="btn btn-warning"><i class="fas fa-arrow-left"></i>Kembali</a>
                <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Simpan</button>
            </div>
            </form>
        </div>
    </div>
@endsection
