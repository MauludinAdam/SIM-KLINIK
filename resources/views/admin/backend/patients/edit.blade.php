@extends('admin.master')

@section('title', $title)

@section('content')
<div class="col-lg-12">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('patient.update', $patient->id) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @csrf
             @if ($errors->any())
                        <div class="alert bg-danger text-white">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
            <div class="row">
                <div class="col-lg-4">
                        <div class="form-group">
                            <label for="" class="form-label">Patient Code</label>
                            <input type="text" name="patient_code" class="form-control" value="{{ old('patient_code', $patient->patient_code) }}" placeholder="Enter Patient Code" readonly>
                        </div>
                        <div class="form-group">
                            <label for="" class="form-label">Name</label>
                            <input type="text" name="name" class="form-control @error('name')
                                is-invalid
                            @enderror" value="{{ old('name', $patient->name) }}" placeholder="Enter Patient Name">
                            <small class="text-danger">
                                @error('name')
                                    {{ $message }}
                                @enderror
                            </small>
                        </div>
                        <div class="form-group">
                            <label for="" class="form-label">Address</label>
                            <input type="text" name="address" class="form-control @error('address')
                                is-invalid
                            @enderror" value="{{ old('address', $patient->address) }}" placeholder="Enter Patient Address">
                            <small class="text-danger">
                                @error('address')
                                    {{ $message }}
                                @enderror
                            </small>
                        </div>
                        <div class="form-group">
                <label for="complaint" class="form-label">Complaint</label>
                <input type="text" name="complaint" class="form-control @error('complaint')
                    is-invalid
                @enderror" value="{{ old('complaint', $patient->complaint) }}" placeholder="Enter Patient Complaint">
                <small class="text-danger">
                    @error('complaint')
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
                    @enderror" value="{{ old('birth_date', $patient->birth_date) }}" placeholder="Enter Patient Birth Date">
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
                        @foreach (['Male','Female'] as $gender)
                            <option value="{{ $gender }}"
                            @if ($patient->gender == $gender)
                                selected @endif>
                                {{ $gender }}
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
                        <label for="" class="form-label">Phone</label>
                        <input type="number" name="phone" class="form-control @error('phone')
                            is-invalid
                        @enderror" value="{{ old('phone', $patient->phone) }}" placeholder="Enter Patient Phone">
                        <small class="text-danger">
                            @error('phone')
                                {{ $message }}
                            @enderror
                        </small>
                    </div>
                     <div class="form-group">
                <label for="" class="form-label">National ID</label>
                <input type="number" name="national_id" class="form-control @error('national_id')
                    is-invalid
                @enderror" value="{{ old('national_id', $patient->national_id) }}" placeholder="Enter Patient National ID">
                <small class="text-danger">
                    @error('national_id')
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
                @foreach (['Islam','Hindu','Budha','Katolik','Kristen'] as $religion)
                    <option value="{{ $religion }}"
                    @if ($patient->religion == $religion)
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
                <label for="" class="form-label">Education</label>
                <select name="education" id="education" class="form-control @error('education')
                    is-invalid
                @enderror">
                @foreach (['SD','SMP','SMA','S1','S2','S3'] as $education)
                    <option value="{{ $education }}"
                    @if ($patient->education == $education)
                        selected @endif>
                        {{ $education }}
                    </option>
                @endforeach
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
                    @foreach (['Employed','Unemployed'] as $accupation)
                        <option value="{{ $accupation }}"
                        @if ($patient->accupation == $accupation)
                            selected @endif>
                            {{ $accupation }}
                    </option>
                    @endforeach
                </select>
                <small class="text-danger">
                    @error('accupation')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="form-group">
                <label for="" class="form-label">Doctor</label>
                <select name="doctor_id" id="doctor_id" class="form-control @error('doctor_id')
                    is-invalid
                @enderror">
                @foreach ($doctor as $doct)
                    <option value="{{ $doct->id }}" 
                        @if ($patient->doctor_id == $doct->id)
                        selected @endif>{{ $doct->name }} - {{ $doct->clinic->name }}</option>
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
                <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Update</button>
            </div>
            </form>
        </div>
    </div>
</div>
@endsection
