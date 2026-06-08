@extends('admin.master')

@section('title', $title)

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('employees.update', $employes->id) }}" method="POST" enctype="multipart/form-data">
                @method('PUT')
            @csrf
            <div class="form-group">
                <label for="employese_code" class="form-label">Employees Code</label>
                <input type="text" name="employees_code" class="form-control @error('employees_code')
                    is-invalid
                @enderror" value="{{ old('employees_code', $employes->employees_code) }}" placeholder="Enter Employee Code">
                <small class="text-danger">
                    @error('employees_code')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="form-group">
                <label for="" class="form-label">Name</label>
                <input type="text" name="name" class="form-control @error('name')
                    is-invalid
                @enderror" value="{{ old('name', $employes->name) }}" placeholder="Enter Name Employees">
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
                @enderror" value="{{ old('address', $employes->address) }}" placeholder="Enter Address">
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
                    @foreach (['Male','Female'] as $gender)
                        <option value="{{ $gender }}"
                         @if ($employes->gender == $gender) selected @endif>{{ $gender }}
                    </option>
                    @endforeach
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
                @enderror" value="{{ old('phone', $employes->phone) }}" placeholder="Enter Phone">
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
                    @foreach (['Islam','Hindu','Budha','Kristen','Katolik','Konghucu'] as $religion )
                        <option value="{{ $religion }}" @if ($employes->religion == $religion)
                            selected @endif>
                            {{ $religion }}
                    </option>
                    @endforeach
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
                    @foreach (['Nurse','Pharmacist','Doctor','Finance','Security'] as $position )
                        <option value="{{ $position }}"
                            @if ($employes->position == $position)
                            selected @endif>
                            {{ $position }}
                        </option>
                    @endforeach
                </select>
                <small class="text-danger">
                    @error('position')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="d-flex gap-2 mx-3 mt-2">
                <a href="{{ route('employees.index') }}" class="btn btn-warning"><i class="fas fa-arrow-left"></i>Kembali</a>
                <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Update</button>
            </div>
            </form>
        </div>
    </div>
@endsection