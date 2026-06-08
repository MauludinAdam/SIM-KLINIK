<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Clinic;
use App\Models\MedicalRecord;

class PatientController extends Controller
{
    public function index()
    {
        $data = [
            'title'     => 'Patients',
            'subtitle'  => 'Data Master Patients',
            'menu'      => 'patient',
            'patient'   => Patient::with(['doctor'])->get(),
            'doctor'    => Doctor::with(['clinic'])->get(),
        ];

        return view('admin.backend.patients.index', $data);
    }

    public function create()
    {
        $data = [
            'title'     => 'Create Data Patients',
            'subtitle'  => '',
            'menu'      => 'patient',   
            'doctor'    => Doctor::with('clinic')->get(), 
        ];

        return view('admin.backend.patients.create', $data);
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name'              => 'required',
            'address'              => 'required',
            'birth_date'              => 'required',
            'gender'              => 'required',
            'phone'              => 'required',
            'religion'              => 'required',
            'education'              => 'required',
            'accupation'              => 'required',
            'national_id'              => 'required',
            'doctor_id'              => 'required',
        ],[
            'name.required'         => 'Patient name tidak boleh kosong !',  
            'address.required'         => 'Patient address tidak boleh kosong !',  
            'birth_date.required'         => 'Patient birth date tidak boleh kosong !',  
            'gender.required'           => 'Gender tidak boleh kosong !',
            'phone.required'            => 'Phone tidak boleh kosong !',
            'religion.required'         => 'Religion tidak boleh kosong !',
            'education.required'         => 'Education tidak boleh kosong !',
            'accupation.required'         => 'Accupation tidak boleh kosong !',
            'national_id.required'         => 'NIK tidak boleh kosong !',
            'complaint'                    => 'nullable',
            'doctor_id.required'         => 'Doctor tidak boleh kosong !',
        ]);

        // $date = now()->format('Ymd');
        $countToday = Patient::whereDate('created_at', now()->toDateString())->count() + 1;
        $patient_code = 'PAT-' . str_pad($countToday, 3, '0', STR_PAD_LEFT);

        $patient = Patient::create([
            'patient_code'      => $patient_code,
            'name'      => $request->name,
            'address'      => $request->address,
            'birth_date'      => $request->birth_date,
            'gender'      => $request->gender,
            'phone'      => $request->phone,
            'religion'      => $request->religion,
            'education'      => $request->education,
            'accupation'      => $request->accupation,
            'national_id'      => $request->national_id,
            'doctor_id'      => $request->doctor_id,
        ]);

        return redirect()->route('patient.index')->with('success','Patient created successfully !');
    }

    public function edit($id)
    {
         $data = [
            'title'     => 'Edit Data Patients',
            'subtitle'  => '',
            'menu'      => 'patient',   
            'doctor'    => Doctor::with(['clinic'])->get(), 
            'clinic'    => Clinic::all(), 
            'patient'   => Patient::findOrFail($id),
        ];

        return view('admin.backend.patients.edit', $data);
    }   

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name'          => 'required',
            'address'       => 'required',
            'birth_date'    => 'required',
            'gender'        => 'required',
            'phone'        => 'required',
            'religion'        => 'required',
            'education'        => 'required',
            'accupation'        => 'required',
            'complaint'        => 'nullable',
            'national_id'        => 'required',
            'doctor_id'        => 'required',
        ],[
            'name.required'         => 'Patient name tidak boleh kosong !',  
            'address.required'         => 'Patient address tidak boleh kosong !',  
            'birth_date.required'         => 'Patient birth date tidak boleh kosong !',  
            'gender.required'           => 'Gender tidak boleh kosong !',
            'phone.required'            => 'Phone tidak boleh kosong !',
            'religion.required'         => 'Religion tidak boleh kosong !',
            'education.required'         => 'Education tidak boleh kosong !',
            'accupation.required'         => 'Accupation tidak boleh kosong !',
            'national_id.required'         => 'NIK tidak boleh kosong !',
            'complaint'                    => 'nullable',
            'doctor_id.required'         => 'Doctor tidak boleh kosong !',
        ]);

        $patient = Patient::findOrFail($id);

        $patient->update($validated);

        return redirect()->route('patient.index')->with('success','Patient updated succesfully !');
    }

    public function show()
    {
       $data = [
            'title'     => 'Patients',
            'subtitle'  => 'Data Master Patients',
            'menu'      => 'patient',
            'patient'   => Patient::with(['doctor','clinic'])->get(),
        ];

        return view('admin.backend.patients.index', $data);
    }

    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);
         
        $patient->delete();

        return redirect()->route('patient.index')->with('success','Patient Deleted Successfully !');
    }

    public function details($id)
    {
        $data   = [
            'title'             => 'History Medical Record',
            'subtitle'          => 'Data History Medical Record',
            'menu'              => 'patient',
            'patient'           => Patient::findOrFail($id),
            'doctors'           => DOctor::all(),
            'medical_record'    => MedicalRecord::where('patient_id', $id)->get(),
        ];

        return view('admin.backend.patients.details', $data);
    }

    public function storeMedicalRecord(Request $request, $id)
    {
        $request->validate([
            'examination_date'      => 'required',
            'complaint'      => 'required',
            'diagnosis'      => 'required',
            'doctor_id'      => 'required',
            'service'      => 'required',
            'notes'      => 'nullable',
            'treatment'      => 'nullable',
            'blood_type'      => 'nullable',
            'height'      => 'nullable',
            'weight'      => 'nullable',
            'waist'      => 'nullable',
        ]);

        MedicalRecord::create([
            'patient_id'        => $request->$id,
            'doctor_id'         => $request->doctor->id,
            'examination_date'  => $request->examination_date,
            'complaint'         => $request->complaint,
            'diagnosis'         => $request->diagnosis,
            'service'           => $request->service,
            'notes'             => $request->notes,
            'treatment'         => $request->treatment,
            'blood_type'        => $request->blood_type,
            'height'            => $request->height,
            'weight'            => $request->weight,
            'waist'             => $request->waist,      
        ]);

        return redirect()->back()->with('success','Medical record added successfully !');
    }

       
}
