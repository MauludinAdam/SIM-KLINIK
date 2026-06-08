@extends('admin.master')

@section('title', $title)

@section('content')
<div class="col-lg-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <div class="card-title"><h5 class="fs-5">{{ $subtitle }}</h5></div>
            <a href="{{ route('employees.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Data</a>
        </div>
        <div class="card-body">
            @if (session('success'))
            <div class="alert bg-success text-white">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
            @endif
            <table id="myTable" class="table table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Employees Code</th>
                        <th>Name</th>
                        <th>Address</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Religion</th>
                        <th>Postion</th>
                        <th width="22%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($employe as $employees )
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $employees->employees_code }}</td>
                            <td>{{ $employees->name }}</td>
                            <td>{{ $employees->address }}</td>
                            <td>{{ $employees->gender }}</td>
                            <td>{{ $employees->phone }}</td>
                            <td>{{ $employees->religion }}</td>
                            <td>{{ $employees->position }}</td>
                            <td width="10%" class="d-flex gap-2">
                                <a href="{{ route('employees.edit', $employees->id) }}" class="btn btn-warning btn-sm text-white">Edit</a>
                                <form action="{{ route('employees.destroy', $employees->id) }}" method="POST" onsubmit="return confirm('Are you sure want to deleted this data !')">
                                    @method('DELETE')
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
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