@extends('admin.master')

@section('title', $title)

@section('content')
    <div class="card">
        <div class="card-body">
             @if ($errors->any())
                        <div class="alert bg-danger text-white">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
            <form action="{{ route('patient-queue.update', $queue->id) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <input type="hidden" name="patient_id" value="{{ $queue->patient_id }}">

            <div class="form-group">
                <label for="" class="form-label">Patient Code</label>
                <input type="text" name="patient_code" class="form-control" value="{{ old('patient_code', $queue->patient->patient_code) }}" readonly>
            </div>
            <div class="form-group">
                <label for="" class="form-label">Name</label>
                <input type="text" name="name" class="form-control @error('name')
                    is-invalid
                @enderror" value="{{ old('name', $queue->patient->name) }}">
                <small class="text-danger">
                    @error('name')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="form-group">
                <label for="" class="form-label">Birth Date</label>
                <input type="date" name="birth_date" class="form-control @error('birth_date')
                    is-invalid
                @enderror" value="{{ old('birth_date', $queue->patient->birth_date) }}">
                <small class="text-danger">
                    @error('birth_date')
                        {{ $message }}
                    @enderror
                </small>
            </div>
            <div class="form-group">
                <label for="inputServices" class="form-label">Service</label>
                <select name="services" class="form-control">
                    @foreach ($services as $service)
                        <option value="{{ $service }}" {{ $queue->service == $service ? 'selected' : '' }}>{{ $service }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                    <label>Complaint</label>
                    <textarea class="form-control" name="complaint">{{ $queue->complaint }}</textarea>
            </div>
            <div class="form-group">
                <label for="doctro" class="form-label">Doctor</label>
                <select name="doctor_id" id="doctor_id" class="form-control">
                    @foreach ($doctor as $item)
                        <option value="{{ $item->id }}" {{ $item->id == $queue->doctor_id ? 'selected' : '' }}>{{ $item->name }} - {{ $item->clinic->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="status" class="form-label">Statue</label>
                <select name="status" id="status" class="form-control">
                    <option value="waiting" {{ $queue->status == 'waiting' ? 'selected' : '' }}>Waiting</option>
                    <option value="In Progress" {{ $queue->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="Completed" {{ $queue->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>
            <div class="d-flex gap-2 mx-3 mt-2">
                <a href="{{ route('patient-queue.index') }}" class="btn btn-warning"><i class="fas fa-arrow-left"></i>Kembali</a>
                <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Update</button>
            </div>
            </form>
        </div>
    </div>
@endsection