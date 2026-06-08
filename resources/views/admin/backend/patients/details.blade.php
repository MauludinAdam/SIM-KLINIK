@extends('admin.master')

@section('title', $title)

@section('content')
<div class="col-lg-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <div class="card-title"><h5 class="fs-5">{{ $subtitle }}</h5></div>
            <div class="card-tools">
                <a href="{{ route('patient.index') }}" class="btn btn-warning"><i class="fas fa-arrow-left"></i> Kembali</a>
                <a href="javascript:void(0)" class="btn btn-primary create-medical-btn" data-patient-id="{{ $patient->id }}" data-name="{{ $patient->name }}"><i class="fas fa-plus"></i> Add Data</a>
            </div>
        </div>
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
        @if (session('success'))
            <div class="alert bg-success text-white">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
            <table id="myTable" class="table" style="width: 100%">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Complaint</th>
                        <th>Service</th>
                        <th>Diagnosis</th>
                        <th>Notes</th>
                        <th>Blood Type</th>
                        <th>Height</th>
                        <th>Waist</th>
                        <th>Weight</th>
                        <th>Treatment</th>
                        <th width="20%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($medical_record as $record)
                        <tr>
                            <td>{{ $record->examination_date }}</td>
                            <td>{{ $record->complaint }}</td>
                            <td>{{ $record->service }}</td>
                            <td>{{ $record->diagnosis }}</td>
                            <td>{{ $record->notes }}</td>
                            <td>{{ $record->blood_type }}</td>
                            <td>{{ $record->height }}</td>
                            <td>{{ $record->waist }}</td>
                            <td>{{ $record->weight }}</td>
                            <td>{{ $record->treatment }}</td>
                            <td width="20%" class="d-flex gap-1">
                                <a href="" class="btn btn-warning">Edit</a>
                                <a href="" class="btn btn-danger">Delete</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="createMedicalRecordModal" tabindex="-1" aria-labelledby="createMedicalRecordLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="createMedicalRecordLabel">Create Medical Record</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        @if ($errors->any())
            <div class="alert bg-danger text-white">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form id="createMedicalRecordForm" action="{{ route('patient.medical-record.store', $patient->id) }}" method="POST">
            @csrf
            <input type="hidden" name="patient_id" id="patient_id">
            <div class="row">
                <div class="col-lg-4">
                    <div class="form-group">
                        <label for="inputDoctor" class="form-label">Doctor</label>
                        <select name="doctor_id" id="doctor_id" class="form-control" >
                            @foreach ($doctors as $doctor)
                                <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="inputPatientName" class="form-label">Patient Name</label>
                        <input type="text" name="name" class="form-control" id="patient_name" readonly>
                    </div>
                    <div class="form-group">
                        <label for="inputExaminationDate">Examination Date</label>
                        <input type="text" name="examination_date" class="form-control" value="{{ now()->format('Y-m-d') }}">
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-group">
                        <label for="selectServices" class="form-label">Service Type</label>
                        <select name="service" id="blood_type" class="form-control">
                            <option selected disabled>--- Select Service ---</option>
                          @foreach(["BPJS", "Jamkesda", "KIS", "Jampersal", "Prudential", "AXA Mandiri", "Allianz", "Manulife", "AIA", "Sinarmas MSIG", "Sequis Life", "Jasa Raharja", "BRI Life", "Puskesmas", "RSUD"] as $service)
                               <option value="{{ $service }}">{{ $service }}</option>
                           @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="selectServices" class="form-label">Blood Type</label>
                        <select name="blood_type" id="blood_type" class="form-control">
                            <option selected disabled>--- Select Blood Type ---</option>
                           @foreach (['A','B','AB','O'] as $blood)
                               <option value="{{ $blood }}">{{ $blood }}</option>
                           @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="inputheight" class="form-label">Height (cm)</label>
                        <input type="number" name="height" class="form-control" placeholder="Enter Height Patient" required>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-group">
                        <label for="inputWaist" class="form-label">Waist (cm)</label>
                        <input type="number" name="waist" class="form-control" placeholder="Enter Waist Patient" required>
                    </div>
                    <div class="form-group">
                        <label for="inputWeight" class="form-lable">Weight (kg)</label>
                        <input type="number" name="weight" class="form-control" placeholder="Enter Weight Patient" required>
                    </div>
                    <div class="form-group">
                        <label for="SelectTreatmen" class="form-lable">Treatment</label>
                        <select name="treatment" id="treatment" class="form-control">
                            <option selected disabled>--- Select Treatment ---</option>
                            @foreach (['In-Patient','Out-Patient'] as $treatment)
                                <option value="{{ $treatment }}">{{ $treatment }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-lg-6">
                     <div class="form-group">
                        <label class="form-label">Complaint</label>
                        <textarea class="form-control" name="complaint" required></textarea>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-group">
                        <label for="inputNotes" class="form-label">Notes</label>
                        <textarea name="notes" id="notes" rows="2" class="form-control" required></textarea>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="form-group">
                        <label for="inputDiagnosis" class="form-label">Diagnosis</label>
                        <textarea name="diagnosis" id="diagnosis" class="form-control" rows="2"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i class="fas fa-times"></i> Close</button>
              <button type="submit" class="btn btn-secondary"><i class="fas fa-paper-plane"></i> Simpan</button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function(){
        $('.create-medical-btn').click(function(){
            let patientId = $(this).data('patient-id');
            let patientName = $(this).data('name');

            $('#patient_id').val(patientId);
            $('#patient_name').val(patientName);
            $('#createMedicalRecordModal').modal('show');
        });
    });
</script>
@endsection