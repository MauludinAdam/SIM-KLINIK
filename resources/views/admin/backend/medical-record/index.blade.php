@extends('admin.master')

@section('title', $title)

@section('content')
<div class="col-lg-12">
    <div class="card">
        <div class="card-header">
            <div class="card-title"><h5 class="fs-5"><i class="fa-solid fa-book-medical"></i> {{ $subtitle }}</h5></div>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert bg-success text-white">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            <table id="myTable" class="table" style="width: 100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Queue Number</th>
                        <th>Patient Code</th>
                        <th>Name</th>
                        <th>Birth Date</th>
                        <th>Complaint</th>
                        <th>Doctor</th>
                        <th>Diagnose</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($medicals as $medical)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $medical->queue_number }}</td>
                            <td>{{ $medical->patient->patient_code }}</td>
                            <td>{{ $medical->patient->name }}</td>
                            <td>{{ $medical->patient->birth_date }}</td>
                            <td>{{ $medical->complaint }}</td>
                            <td>{{ $medical->doctor->name }}</td>
                            <td>
                                <a href="{{ route('medical-record.edit', $medical->id) }}" class="btn btn-info">Diagnoses</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection