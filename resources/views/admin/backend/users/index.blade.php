@section('title', $title);

@extends('admin.master')

@section('content')
<div class="col-lg-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <div class="card-title fs-5"><i class="fas fa-users"></i> {{ $subtitle }}</div>
            <a href="{{ route('user.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Data</a>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert bg-success text-white">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            <table id="myTable" class="table" style="width:100%">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Is Super Admin</th>
                        <th>Is Admin</th>
                       <th width="23%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($user as $users)    
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $users->name }}</td>
                        <td>{{ $users->email }}</td>
                        <td class="text-center">
                            @if ($users->is_super_admin == 1)
                                <span class="badge bg-info">Yes</span>
                            @else($users->is_admin == 0)
                                <span class="badge bg-warning">No</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if ($users->is_admin == 0)
                                <span class="badge bg-warning">No</span>
                            @else($users->is_super_admin == 1)
                                <span class="badge bg-info">Yes</span>
                            @endif
                        </td>
                        <td width="18%" class="d-flex gap-1">
                            <a href="{{ route('user.edit', $users->id) }}" class="btn btn-warning btn-sm" style="height: 33px">Edit</a>
                            <form action="{{ route('user.destroy', $users->id) }}" method="POST" onsubmit="return confirm('Are you sure want to deleted this data ?')">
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
