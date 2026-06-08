@extends('admin.master')

@section('title', $title)

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="" class="form-label">Name</label>
                <input type="text" name="name" class="form-control @error('name')
                    is-invalid
                @enderror" value="{{ old('name') }}" placeholder="Enter Name Employees">
                <small class="text-danger">
                    @error('name')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="form-group">
                <label for="address" class="form-label">Address</label>
                <input type="text" name="address" class="form-control @error('address')
                    is-invalid
                @enderror" value="{{ old('address') }}" placeholder="Enter Address">
                <small class="text-danger">
                    @error('address')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="form-group">
                <label for="address" class="form-label">Gender</label>
                <select name="gender" id="" class="form-control @error('gender')
                    is-invalid
                @enderror">
                    <option Selected disabled>--- Select Gender ---</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
                <small class="text-danger">
                    @error('gender')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="form-group">
                <label for="phone" class="form-label">Phone</label>
                <input type="number" name="phone" class="form-control @error('phone')
                    is-invalid
                @enderror" value="{{ old('phone') }}" placeholder="Enter Phone">
                <small class="text-danger">
                    @error('phone')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="form-group">
                <label for="religion" class="form-label">Religion</label>
                <select name="religion" id="" class="form-control @error('religion')
                    is-invalid
                @enderror">
                    <option selected disabled>--- Select Religion ---</option>
                    <option value="Islam">Islam</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Budha">Budha</option>
                    <option value="Kristen">Kristen</option>
                    <option value="Katolik">Katolik</option>
                    <option value="Konghucu">Konghucu</option>
                </select>
                <small class="text-danger">
                    @error('religion')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="form-group">
                <label for="position" class="form-label">Position</label>
                <select name="position" id="" class="form-control @error('position')
                    is-invalid
                @enderror">
                    <option selected disabled>--- Select Position ---</option>
                    <option value="Nurse">Nurse</option>
                    <option value="Pharmacist">Pharmacist</option>
                    <option value="Doctor">Doctor</option>
                    <option value="Finance">Finance</option>
                    <option value="Security">Security</option>
                </select>
                <small class="text-danger">
                    @error('position')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="d-flex gap-2 mx-3 mt-2">
                <a href="{{ route('employees.index') }}" class="btn btn-warning"><i class="fas fa-arrow-left"></i>Kembali</a>
                <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Simpan</button>
            </div>
            </form>
        </div>
    </div>
@endsection