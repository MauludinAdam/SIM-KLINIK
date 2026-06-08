@extends('admin.master')

@section('title', $title)

@section('content')
<div class="col-lg-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <div class="card-title"><h5 class="fs-5">{{ $subtitle }}</h5></div>
            <a href="{{ route('medication.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Data</a>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert bg-success text-white">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            <table id="myTable" class="table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Medication Type</th>
                        <th width="18%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($medication as $item )
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->medication_type }}</td>
                            <td class="d-flex gap-2">
                                <a href="{{ route('medication.edit', $item->id) }}" class="btn btn-warning btn-sm"><i class="fas fa-pen-square"></i></a>
                                <form action="{{ route('medication.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure want to delete this data ?')">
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