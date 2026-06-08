
@extends('admin.master')
@section('title','Doctor');

@section('content')
    <div class="col-lg-12">
        <div class="card rounded">
            <div class="card-header d-flex justify-content-between">
                <div class="card-title"><h5 class="fs-5">{{ $subtitle }}</h5></div>
                <a href="{{ route('doctor.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Data</a>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert bg-success text-white">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif
                <table id="myTable" class="table table-striped table-bordered" style="width="100%">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Name</th>
                            <th>Address</th>
                            <th>Clinics</th>
                            <th>Phone Number</th>
                            <th>Schedule</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($doctor as $item)    
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->address }}</td>
                            <td>{{ $item->clinic->name }}</td>
                            <td>{{ $item->phone }}</td>
                            <td>{{ $item->schedule->practice_schedule }}</td>
                           <td width="18%" class="d-flex gap-2">
                                <a href="{{ route('doctor.edit', $item->id) }}" class="btn btn-warning btn-sm" style="height: 29px;"><i class="fas fa-pen-square"></i></a>
                                <form action="{{ route('doctor.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure want to delete this data ?')">
                                    @method('DELETE')
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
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