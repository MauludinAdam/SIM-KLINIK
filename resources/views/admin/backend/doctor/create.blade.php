@section('title','Add Data Dokter')

@extends('admin.master')

@section('content')
   <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                @if ($errors->any())
                        <div class="alert bg-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                <form action="{{ route('doctor.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="" class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter Doctor Name">
                    </div>
                    <div class="form-group">
                        <label for="" class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" placeholder="Enter Doctor Address">
                    </div>
                    <div class="form-group">
                        <label for="" class="form-label">Clinics</label>
                        <select name="clinic_id" id="clinic" class="form-control">
                            <option selected disabled>--- Pilih Clinics ---</option>
                            @foreach ($clinic as $klinik)
                                <option value="{{ $klinik->id }}">{{ $klinik->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="" class="form-label">Phone Number</label>
                        <input type="number" name="phone" class="form-control" placeholder="Enter Doctor Number">
                    </div>
                    <div class="form-group">
                        <label for="" class="form-label">Schedule</label>
                        <select name="schedule_id" id="schedule" class="form-control">
                            <option selected disabled>--- Select Schedule ---</option>
                           @foreach ($schedule as $jadwal )
                               <option value="{{ $jadwal->id }}">{{ $jadwal->practice_schedule }}</option>
                           @endforeach
                        </select>
                    </div>
                    <div class="d-flex gap-2 mt-2">
                        <a href="{{ route('doctor.index') }}" class="btn btn-warning"><i class="fas fa-arrow-left"></i> Kembali</a>
                        <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
   </div>

@endsection