@extends('admin.master')

@section('title', $title)

@section('content')
<div class="col-lg-12">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('patient.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-lg-6">
                    <div class="form-group">
                        <label for="" class="form-label">Name</label>
                        <input type="text" name="name" class="form-control @error('name')
                            is-invalid
                        @enderror" value="{{ old('name') }}" placeholder="Enter Patient Name">
                        <small class="text-danger">
                            @error('name')
                                {{ $message }}
                            @enderror
                        </small>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-group">
                        <label for="" class="form-label">Address</label>
                        <input type="text" name="address" class="form-control @error('address')
                            is-invalid
                        @enderror" value="{{ old('address') }}" placeholder="Enter Patient Address">
                        <small class="text-danger">
                            @error('address')
                                {{ $message }}
                            @enderror
                        </small>
                    </div>
                </div>
                <div class="col-lg-4">
                     <div class="form-group">
                        <label for="" class="form-label">Birth Date</label>
                        <input type="date" name="birth_date" class="form-control @error('birth_date')
                            is-invalid
                        @enderror" value="{{ old('birth_date') }}" placeholder="Enter Patient Birth Date">
                        <small class="text-danger">
                            @error('birth_date')
                                {{ $message }}
                            @enderror
                        </small>
                    </div>
                    <div class="form-group">
                        <label for="" class="form-label">Gender</label>
                        <select name="gender" id="gender" class="form-control @error('gender')
                            is-invalid
                        @enderror">
                            <option selected disabled>--- Select Gender ---</option>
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
                        <label for="" class="form-label">Phone</label>
                        <input type="number" name="phone" class="form-control @error('phone')
                            is-invalid
                        @enderror" value="{{ old('phone') }}" placeholder="Enter Patient Phone">
                        <small class="text-danger">
                            @error('phone')
                                {{ $message }}
                            @enderror
                        </small>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-group">
                        <label for="" class="form-label">Religion</label>
                        <select name="religion" id="religion" class="form-control @error('religion')
                            is-invalid
                        @enderror">
                            <option selected disabled>--- Select Religion ---</option>
                            <option value="Islam">Islam</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Budha">Budha</option>
                            <option value="Katolik">Katolik</option>
                            <option value="Kristen">Kristen</option>
                        </select>
                        <small class="text-danger">
                            @error('religion')
                                {{ $message }}
                            @enderror
                        </small>
                    </div>
                    <div class="form-group">
                        <label for="" class="form-label">Education</label>
                        <select name="education" id="education" class="form-control @error('education')
                            is-invalid
                        @enderror">
                        <option selected disabled>--- Select Education ---</option>
                        <option value="SD">SD</option>
                        <option value="SMP">SMP</option>
                        <option value="SMA">SMA</option>
                        <option value="S1">S1</option>
                        <option value="S2">S2</option>
                        <option value="S3">S3</option>
                    </select>
                        <small class="text-danger">
                            @error('education')
                                {{ $message }}
                            @enderror
                        </small>
                    </div>
                    <div class="form-group">
                        <label for="accupation" class="form-label">Accupation</label>
                        <select name="accupation" id="accupation" class="form-control">
                            <option selected disabled>--- Select Accupation ---</option>
                            <option value="Employed">Employed</option>
                            <option value="Unemployed">Unemployed</option>
                        </select>
                        <small class="text-danger">
                            @error('accupation')
                                {{ $message }}
                            @enderror
                        </small>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-group">
                        <label for="complaint" class="form-label">Complaint</label>
                        <input type="text" name="complaint" class="form-control @error('complaint')
                            is-invalid
                        @enderror" value="{{ old('complaint') }}" placeholder="Enter Patient Complaint">
                        <small class="text-danger">
                            @error('complaint')
                                {{ $message }}
                            @enderror
                        </small>
                    </div>
                    <div class="form-group">
                        <label for="" class="form-label">National ID</label>
                        <input type="number" name="national_id" class="form-control @error('national_id')
                            is-invalid
                        @enderror" value="{{ old('national_id') }}" placeholder="Enter Patient National ID">
                        <small class="text-danger">
                            @error('national_id')
                                {{ $message }}
                            @enderror
                        </small>
                    </div>
                    <div class="form-group">
                        <label for="" class="form-label">Doctor</label>
                        <select name="doctor_id" id="doctor_id" class="form-control @error('doctor_id')
                            is-invalid
                        @enderror">
                            <option selected disabled>--- select Doctor ---</option>
                            @foreach ($doctor as $doct )
                                <option value="{{ $doct->id }}">{{ $doct->name }} - {{ $doct->clinic->name }}</option>
                            @endforeach
                        </select>
                        <small class="text-danger">
                            @error('doctor_id')
                                {{ $message }}
                            @enderror
                        </small>
                    </div>
                </div>
            </div> 
            <div class="d-flex gap-2 mt-2 mx-2">
                <a href="{{ route('patient.index') }}" class="btn btn-warning"><i class="fas fa-arrow-left"></i>Kembali</a>
                <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Simpan</button>
            </div>
            </form>
        </div>
    </div>
</div>
@endsection