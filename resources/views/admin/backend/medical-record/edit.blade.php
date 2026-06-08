@extends('admin.master')

@section('title', $title)

@section('content')
    <div class="card">
       <div class="card-body">
            <form action="{{ route('medical-record.update', $medical->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- Kolom 1 -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Patient Code</label>
                            <input type="text" class="form-control" value="{{ $medical->patient->patient_code }}" readonly>
                        </div>

                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" class="form-control" value="{{ $medical->patient->name }}" readonly>
                        </div>

                        <div class="form-group">
                            <label>Complaint</label>
                            <textarea class="form-control" name="complaint">{{ $medical->complaint }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Doctor</label>
                            <input type="text" class="form-control" value="{{ $medical->doctor->name }}" readonly>
                        </div>

                        <div class="form-group">
                            <label>Birth Date</label>
                            <input type="text" class="form-control" value="{{ $medical->patient->birth_date }}" readonly>
                        </div>

                        <div class="form-group">
                            <label>Diagnosis *</label>
                            <input type="text" class="form-control" name="diagnosis" value="{{ $medical->diagnosis }}" required>
                        </div>

                        <div class="form-group">
                            <label>Treatment</label>
                            <select class="form-control" name="treatment">
                                <option value="">Select...</option>
                                <option value="outpatient" {{ $medical->treatment == 'outpatient' ? 'selected' : '' }}>Out patient</option>
                                <option value="inpatient" {{ $medical->treatment == 'inpatient' ? 'selected' : '' }}>in patient</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Medication</label>
                            <select class="form-control" name="medication_id">
                                <option value="">Select medicine...</option>
                                @foreach($medication as $medicine)
                                <option value="{{ $medicine->id }}" {{ $medical->medication_id == $medicine->id ? 'selected' : '' }}>
                                    {{ $medicine->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Kolom 2 -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Medicine Amount</label>
                            <input type="number" class="form-control" name="medication_quantity" value="{{ $medical->medication_quantity }}">
                        </div>

                        <div class="form-group">
                            <label>Notes</label>
                            <textarea class="form-control" name="notes">{{ $medical->notes }}</textarea>
                        </div>

                        <hr>
                        <div class="form-group">
                            <label>Blood Type</label>
                            <select class="form-control" name="blood_type">
                                <option value="">Select...</option>
                                <option value="A" {{ $medical->blood_type == 'A' ? 'selected' : '' }}>A</option>
                                <option value="B" {{ $medical->blood_type == 'B' ? 'selected' : '' }}>B</option>
                                <option value="AB" {{ $medical->blood_type == 'AB' ? 'selected' : '' }}>AB</option>
                                <option value="O" {{ $medical->blood_type == 'O' ? 'selected' : '' }}>O</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Height (cm)</label>
                            <input type="number" class="form-control" name="height" value="{{ $medical->height }}">
                        </div>

                        <div class="form-group">
                            <label>Waist (cm)</label>
                            <input type="number" class="form-control" name="waist" value="{{ $medical->waist }}">
                        </div>

                        <div class="form-group">
                            <label>Weight (kg)</label>
                            <input type="number" class="form-control" name="weight" value="{{ $medical->weight }}">
                        </div>

                        <div class="form-group">
                            <label>Service</label>
                            <select name="service" id="service" class="form-control">
                                @foreach(["BPJS", "Jamkesda", "KIS", "Jampersal", "Prudential", "AXA Mandiri", "Allianz", "Manulife", "AIA", "Sinarmas MSIG", "Sequis Life", "Jasa Raharja", "BRI Life", "Puskesmas", "RSUD"] as $service)
                                <option value="{{ $service }}" aria-readonly="true">{{ $service }}</option>
                                @endforeach
                            </select>
                        </div>  
                        <div class="form-group">
                            <label>Examintion Date</label>
                            <input type="date" class="form-control" name="examination_date" value="{{ $medical->weight }}">
                        </div>
                    
                        </div>
                        <hr>
                        <div class="form-group">
                            <label>National ID</label>
                            <input type="text" class="form-control" value="{{ $medical->patient->national_id }}" readonly>
                        </div>
                    
                            
                            <div class="form-group">
                                <label>Address</label>
                                <input type="text" class="form-control" value="{{ $medical->patient->address }}" readonly>
                            </div>
    
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="text" class="form-control" value="{{ $medical->patient->phone }}" readonly>
                            </div>
    
                            <div class="form-group">
                                <label>Education</label>
                                <input type="text" class="form-control" value="{{ $medical->patient->education }}" readonly>
                            </div>
    
                            <div class="form-group">
                                <label>accupation</label>
                                <input type="text" class="form-control" value="{{ $medical->patient->accupation }}" readonly>
                            </div>
                </div>
                <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Simpan</button>
                <a href="{{ route('medical-record.index') }}" class="btn btn-warning"><i class="fas fa-arrow-left"></i> Back</a>
            </form>
        </div>
    </div>

@endsection