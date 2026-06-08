@extends('admin.master')

@section('title', $title)

@section('content')
<div class="card">
    <div class="col-lg-12">
        <div class="card-body">
            <form action="{{ route('medikasi.add_stock', $medikasi->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label for="" class="form-label">Stock Before</label>
                <input type="number" name="stock" class="form-control" value="{{ old('medikasi', $medikasi->stock) }}" placeholder="Masukkan Stock Medication" readonly>
            </div>
            <div class="form-group">
                <label for="add_stock" class="form-label">Stock New</label>
                <input type="number" name="add_stock" class="form-control" placeholder="Masukkan Stock Medication">
            </div>

            <div class="form-group">
                <label for="" class="form-label">Expiration Date Before</label>
                <input type="date" name="expiration_date" class="form-control" value="{{ old('expiration_date', $medikasi->expiration_date) }}" placeholder="Masukkan Expiration Date" readonly>
            </div>

            <div class="form-group">
                <label for="" class="form-label">Expiration Date New</label>
                <input type="date" name="expiration_date" class="form-control" placeholder="Masukkan Expiration Date">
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


