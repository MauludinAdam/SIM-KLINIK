@extends('admin.master')

@section('title', $title)

@section('content')
<div class="card">
    <div class="col-lg-12">
        <div class="card-body">
            <form action="{{ route('medikasi.update', $medikasi->id) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="" class="form-label">Medication Code</label>
                <input type="text" name="medication_code" class="form-control" value="{{ old('medication_code', $medikasi->medication_code) }}" placeholder="Masukkan Code Medication" readonly>
            </div>
            <div class="form-group">
                <label for="" class="form-label">Stock</label>
                <input type="number" name="stock" class="form-control" value="{{ old('medikasi', $medikasi->stock) }}" placeholder="Masukkan Stock Medication">
            </div>
            <div class="form-group">
                <label for="type_id" class="form-label">Type</label>
                <select name="type_id" id="type_id" class="form-control">
                    
                    @foreach ($medication as $medications )
                       <option value="{{ $medications->id }}" @if($medikasi->type_id == $medications->id) selected @endif>{{ $medications->medication_type }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="" class="form-label">Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $medikasi->name) }}" placeholder="Masukkan Name Medication">
            </div>
            <div class="form-group">
                <label for="" class="form-label">Dosage</label>
                <input type="text" name="dosage" class="form-control" value="{{ old('dosage', $medikasi->dosage) }}" placeholder="Masukkan Dosage Medication">
            </div>
            <div class="form-group">
                <label for="" class="form-label">Price</label>
                <input type="number" name="price" class="form-control" value="{{ old('price', $medikasi->price) }}" placeholder="Masukkan Price Medication">
            </div>
            <div class="form-group">
                <label for="" class="form-label">Expiration Date</label>
                <input type="date" name="expiration_date" class="form-control" value="{{ old('expiration_date', $medikasi->expiration_date) }}" placeholder="Masukkan Expiration Date">
            </div>
            <div class="d-flex gap-2 mx-2">
                <a href="{{ route('medikasi.index') }}" class="btn btn-warning"><i class="fas fa-arrow-left"></i> Kembali</a>
                <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Update</button>
            </div>
            </form>
        </div>
    </div>
</div>
@endsection

