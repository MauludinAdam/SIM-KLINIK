<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Doctor;
use App\Models\Clinic;
use App\Models\Schedule;

class DoctorController extends Controller
{
    public function index()
    {
        $data = [
            'menu'      => 'doctor',
            'subtitle'  => 'Master Data Doctor',
            'doctor'    => Doctor::with(['clinic','schedule'])->get(),
            // 'clinic'    => Clinic::all(),
            // 'schedule'  => Schedule::get(),
        ];

        return view('admin.backend.doctor.index', $data);
    }

    public function create()
    {
        $data = [
            'menu'      => 'doctor',
            'subtitle'  => 'Add Data Doctor',
            'clinic'    => Clinic::all(),
            'schedule'  => Schedule::get(),
        ];

        return view('admin.backend.doctor.create', $data);
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $validator = Validator::make ($request->all(),[
            'name'      => 'required|string|max:225',
            'address'   => 'required|string|max:255',
            'phone'   => 'required|string|max:255',
            'clinic_id'   => 'required|exists:clinics,id',
            'schedule_id'   => 'required|exists:schedules,id',
        ]);

        if($validator->fails()){
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Doctor::create([
            'name'      => $request->name,
            'address'      => $request->address,
            'clinic_id'      => $request->clinic_id,
            'phone'      => $request->phone,
            'schedule_id'      => $request->schedule_id,
        ]);

        return redirect()->route('doctor.index')->with('success','Data Doctor berhasil disimpan !');

        }

        public function edit($id)
        {
            $data = [
                'menu'  => 'doctor',
                'subtitle'  => 'Edit Data Doctor',
                'doctor'    => Doctor::findOrFail($id),
                'clinic'   => Clinic::all(),
                'schedule'   => Schedule::all(),
            ];

            return view('admin.backend.doctor.editDoctor', $data);
        }

        public function update(Request $request, $id)
        {
            // dd($request->all());
            $validated = $request->validate([
                'name'      => 'required|string|max:225',
                'address'   => 'required|string|max:255',
                'phone'   => 'required|string|max:255',
                'clinic_id'   => 'required|exists:clinics,id',
                'schedule_id'   => 'required|exists:schedules,id',
            ]);

            $doctor = Doctor::findOrFail($id);
    
            $doctor->update($validated);

            return redirect()->route('doctor.index')->with('success','Data doctor berhasil diupdate !');
        }

        public function show()
        {
            $data = [
                'menu'  => 'doctor',
                'subtitle' => '',
                'doctor'    => Doctor::all(),
            ];

            return view('admin.backend.doctor.index', $data);
        }

        public function destroy($id)
        {
            $doctor = Doctor::findOrFail($id);

            $doctor->delete();

             return redirect()->route('doctor.index')->with('success','Data doctor berhasil dihapus !');
        }
}
