@extends('admin.master')

@section('title', $title)

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('medication.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="" class="form-label">Medication Type</label>
                <input type="text" name="medication_type" class="form-control @error('medication_type')
                    is-invalid
                @enderror" placeholder="Masukkan Medication Type">
                <small class="text-danger">
                    @error('medication_type')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="d-flex gap-2 mx-3">
                <a href="{{ route('medication.index') }}" class="btn btn-warning"><i class="fas fa-arrow-left"></i>Kembali</a>
                <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Simpan</button>
            </div>
            </form>
        </div>
    </div>
@endsection

