@extends('admin.master')

@section('title', $title)

@section('content')
<div class="col-lg-12">
    <div class="card">
        <div class="card-header">
            <div class="card-title"><h5 class="fs-5">{{ $subtitle }}</h5></div>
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
                            <td>{{ $report->created_at }}</td>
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