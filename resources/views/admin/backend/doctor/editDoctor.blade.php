@section('title', $subtitle)

@extends('admin.master')

@section('content')
   <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                 @if ($errors->any())
                        <div class="alert bg-danger text-white">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                <form action="{{ route('doctor.update', $doctor->id) }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    @csrf
                    <div class="form-group">
                        <label for="" class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $doctor->name) }}" placeholder="Enter Doctor Name">
                    </div>
                    <div class="form-group">
                        <label for="" class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" value="{{ old('address', $doctor->address) }}" placeholder="Enter Doctor Address">
                    </div>
                    <div class="form-group">
                        <label for="" class="form-label">Clinics</label>
                        <select name="clinic_id" id="clinic" class="form-control">
                           @foreach ($clinic as $klinik )
                               <option value="{{ $klinik->id }}" 
                                @if ($doctor->clinic_id == $klinik->id) selected @endif>
                                   {{ $klinik->name }}
                            </option>
                           @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="" class="form-label">Phone Number</label>
                        <input type="number" name="phone" class="form-control" value="{{ old('phone', $doctor->phone) }}" placeholder="Enter Doctor Number">
                    </div>
                    <div class="form-group">
                        <label for="" class="form-label">Schedule</label>
                        <select name="schedule_id" id="schedule" class="form-control">
                            @foreach ($schedule as $jadwal )
                               <option value="{{ $jadwal->id }}"
                                    @if($doctor->schedule_id == $jadwal->id) selected @endif>
                                    {{ $jadwal->practice_schedule }}
                               </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-flex gap-2 mt-2">
                        <a href="{{ route('doctor.index') }}" class="btn btn-warning"><i class="fas fa-arrow-left"></i> Kembali</a>
                        <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Update</button>
                    </div>
                </form>
            </div>
        </div>
   </div>
@endsection