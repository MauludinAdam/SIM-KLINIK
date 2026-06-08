@section('title', 'Dashboard')

@extends('admin.master')

@section('content')
<div class="row">
  <div class="container">   
    <div class="col-sm-12 p-2 mb-4 rounded" style="background-color: #040720">
      <h5 class="text-white mt-2"> 👋 Welcome {{ Auth::user()->name }} !...</h5>
      <p class="text-white mx-2"> Welcome to your SIM klinik Dashboard! Monitor your sales,
        track your progress, and gain valuable insights.</p>
    </div>
  </div>
    <div class="col-sm-6 col-md-3">
        <div class="card card-stats card-round">
              <div class="card-body">
                  <div class="row align-items-center">
                      <div class="col-icon">
                          <div class="icon-big text-center icon-primary bubble-shadow-small">
                            <i class="fas fa-user-doctor"></i>
                            </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                  <p class="card-category">Doctor</p>
                                  <h4 class="card-title">{{ $doctor }}</h4>
                                </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                          <div class="card card-stats card-round">
                            <div class="card-body">
                              <div class="row align-items-center">
                                <div class="col-icon">
                                  <div
                                    class="icon-big text-center icon-info bubble-shadow-small"
                                  >
                                    <i class="fas fa-user-check"></i>
                                  </div>
                                </div>
                                <div class="col col-stats ms-3 ms-sm-0">
                                  <div class="numbers">
                                    <p class="card-category">Patient</p>
                                    <h4 class="card-title">{{ $patient }}</h4>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                          <div class="card card-stats card-round">
                            <div class="card-body">
                              <div class="row align-items-center">
                                <div class="col-icon">
                                  <div
                                    class="icon-big text-center icon-success bubble-shadow-small"
                                  >
                                    <i class="fas fa-luggage-cart"></i>
                                  </div>
                                </div>
                                <div class="col col-stats ms-3 ms-sm-0">
                                  <div class="numbers">
                                    <p class="card-category">Employes</p>
                                    <h4 class="card-title">{{ $employes }}</h4>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                          <div class="card card-stats card-round">
                            <div class="card-body">
                              <div class="row align-items-center">
                                <div class="col-icon">
                                  <div
                                    class="icon-big text-center icon-secondary bubble-shadow-small"
                                  >
                                    <i class="far fa-check-circle"></i>
                                  </div>
                                </div>
                                <div class="col col-stats ms-3 ms-sm-0">
                                  <div class="numbers">
                                    <p class="card-category">Clinics</p>
                                    <h4 class="card-title">{{ $clinic }}</h4>
                      </div>
                  </div>
              </div>
            </div>
        </div>
     </div>
</div>

{{-- Menampilkan data daily report --}}
<div class="col-lg-12">
    <div class="card">
      <div class="card-header">
          <div class="card-title"><h5 class="fs-5">Data Daily Report</h5></div>
      </div>
      <div class="card-body">
          <table id="myTable" class="table" style="width: 100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Patient Code</th>
                        <th>Name</th>
                        <th>Examination Date</th>
                        <th>National ID (NIK)</th>
                        <th>Birth Date</th>
                        <th>Blood Type</th>
                        <th>Diagnose</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reports as $report)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $report->patient->patient_code }}</td>
                            <td>{{ $report->patient->name }}</td>
                            <td>{{ $report->examination_date }}</td>
                            <td>{{ $report->patient->national_id }}</td>
                            <td>{{ $report->patient->birth_date }}</td>
                            <td>{{ $report->blood_type }}</td>
                            <td>{{ $report->diagnosis }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
      </div>
    </div>
</div>
@endsection