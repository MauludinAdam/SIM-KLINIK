@extends('admin.master')

@section('title', $title)

@section('content')
<div class="card">
    <div class="col-lg-12">
        <div class="card-body">
            <form action="{{ route('medikasi.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="" class="form-label">Stock</label>
                <input type="number" name="stock" class="form-control @error('stock')
                    is-invalid
                @enderror" placeholder="Masukkan Stock Medication">
                <small class="text-danger">
                    @error('stock')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="form-group">
                <label for="type_id" class="form-label">Type</label>
                <select name="type_id" id="type_id" class="form-control @error('type_id')
                    is-invalid
                @enderror">
                    <option selected disabled>--- Select Type ---</option>
                    @foreach ($medication as $medications )
                        <option value="{{ $medications->id }}">{{ $medications->medication_type }}</option>
                    @endforeach
                </select>
                <small class="text-danger">
                    @error('type_id')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="form-group">
                <label for="" class="form-label">Name</label>
                <input type="text" name="name" class="form-control @error('name')
                    is-invalid
                @enderror" placeholder="Masukkan Name Medication">
                <small class="text-danger">
                    @error('name')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="form-group">
                <label for="" class="form-label">Dosage</label>
                <input type="text" name="dosage" class="form-control @error('dosage')
                    is-invalid
                @enderror" placeholder="Masukkan Dosage Medication">
                <small class="text-danger">
                    @error('dosage')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="form-group">
                <label for="" class="form-label">Price</label>
                <input type="number" name="price" class="form-control @error('price')
                    is-invalid
                @enderror" placeholder="Masukkan Price Medication">
                <small class="text-danger">
                    @error('price')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="form-group">
                <label for="" class="form-label">Expiration Date</label>
                <input type="date" name="expiration_date" class="form-control @error('expiration_date')
                    is-invalid
                @enderror" placeholder="Masukkan Expiration Date">
                <small class="text-danger">
                    @error('expiration_date')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="d-flex gap-2 mx-2">
                <a href="{{ route('medikasi.index') }}" class="btn btn-warning"><i class="fas fa-arrow-left"></i> Kembali</a>
                <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Simpan</button>
            </div>
            </form>
        </div>
    </div>
</div>
@endsection
