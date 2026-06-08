@extends('admin.master')

@section('title', $title)

@section('content')
<div class="col-lg-12">
    <div class="card">
        <div class="card-header">
            <div class="card-title"><h5 class="fs-5"><i class="fa-solid fa-book-bookmark"></i> {{ $subtitle }}</h5></div>
        </div>
        <div class="card-body">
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
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($history as $hist)
                        <tr>
                            <td>{{ $hist->date }}</td>
                            <td>{{ $hist->complaint }}</td>
                            <td>{{ $hist->service }}</td>
                            <td>{{ $hist->diagnosis }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
