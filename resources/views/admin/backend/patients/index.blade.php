@extends('admin.master')

@section('title', $title)

@section('content')
<div class="col-lg-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <div class="card-title"><h5 class="fs-5">{{ $subtitle }}</h5></div>
            <a href="{{ route('patient.create') }}" class="btn btn-info"><i class="fas fa-plus"></i> Add Data</a>
        </div>
        <div class="card-body">
            @if (session('success'))
            <div class="alert bg-success text-white">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
            @endif
            <table id="myTable" class="table table-bordered" style="width:100%">
                <thead class="bg-primary">
                    <tr>
                        <th>No</th>
                        <th>Patient Code</th>
                        <th>Name</th>
                        <th>Address</th>
                        <th>Birth Date</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Religion</th>
                        <th>Education</th>
                        <th>Accupation</th>
                        <th>NIK</th>
                        <th>Doctor</th>
                        <th width="23%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($patient as $item)    
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->patient_code }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->address }}</td>
                        <td>{{ $item->birth_date }}</td>
                        <td>{{ $item->gender }}</td>
                        <td>{{ $item->phone }}</td>
                        <td>{{ $item->religion }}</td>
                        <td>{{ $item->education }}</td>
                        <td>{{ $item->accupation }}</td>
                        <td>{{ $item->national_id }}</td>
                        <td>{{ $item->doctor->name }} ({{ $item->doctor->clinic->name }})</td>
                        <td width="23%" class="d-flex gap-1">
                            <a href="{{ route('medical-record.details', $item->id) }}" class="btn btn-info">Info</a>
                            <a href="{{ route('patient.edit', $item->id) }}" class="btn btn-warning">Edit</a>
                            <form action="{{ route('patient.destroy', $item->id) }}" method="POST"
                                onsubmit="return confirm('Are you sure want to delete this data ?')">
                                @method('DELETE')
                                @csrf
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection