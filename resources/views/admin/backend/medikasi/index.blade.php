@extends('admin.master')

@section('title', $title)

@section('content')
<div class="col-lg-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <div class="card-title"><h5 class="fs-5">{{ $subtitle }}</h5></div>
            <a href="{{ route('medikasi.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Data</a>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert bg-success text-white">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            <table id="myTable" class="table" style="width="100%">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th class="text-align-right">Medication Code</th>
                            <th class="text-align-right">Stock</th>
                            <th>Name</th>
                            <th>Dosage</th>
                            <th class="text-align-right">Price</th>
                            <th>Created On</th>
                            <th>Expiration Date</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($medikasi as $item)    
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->medication_code }}</td>
                            <td class="text-align-right">{{ $item->stock }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->dosage }}/mg</td>
                            <td class="text-align-right">Rp. {{ number_format($item->price, 2, ',','.') }}</td>
                            <td class="text-align-right">{{ $item->created_at->format('Y-m-d') }}</td>
                            <td class="text-align-right">{{ $item->expiration_date }}</td>
                           <td class="d-flex gap-2">
                                <a href="{{ route('medikasi.edit', $item->id) }}" class="btn btn-warning btn-sm"> Edit</a>
                                <a href="{{ route('medikasi.edit_stock', $item->id) }}" class="btn btn-info btn-sm"> Stock</a>
                                <form action="{{ route('medikasi.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure want to delete this data ?')">
                                    @method('DELETE')
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm"> Delete</button>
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
