<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\MedicalRecord;
use App\Models\Medication;
use App\Models\Patient;
use App\Models\Doctor;

class FrontendController extends Controller
{
    public function index()
    {
        $data = [
            'title'     => 'Pendaftaran Pasien',
            'doctors'   => Doctor::with(['clinic'])->get(),
        ];

        return view('frontend.index', $data);
    }

    public function patientSignUp(Request $request)
    {
        // validation input
        $request->validate([
            'name'          => 'required',
            'address'       => 'required',
            'birth_date'    => 'required',
            'gender'        => 'required',
            'phone'         => 'required',
            'religion'      => 'required',
            'education'     => 'required',
            'accupation'    => 'required',
            'complaint'     => 'required',
            'national_id'   => 'required',
            'doctor_id'     => 'required',
        ]);

        // Generation patient code
        $date = now()->format('Ymd');
        $countToday = Patient::whereDate('created_at', now()->toDateString())->count() + 1;
        $patient_code = 'PAT' .$date . str_pad($countToday, 4, '0', STR_PAD_LEFT);

        // Simpan Data Pasien
        $patient = Patient::create([
            'patient_code'  => $patient_code,
            'name'          => $request->name,
            'address'       => $request->address,
            'birth_date'    => $request->birth_date,
            'gender'        => $request->gender,
            'phone'         => $request->phone,
            'religion'      => $request->religion,
            'education'     => $request->education,
            'accupation'    => $request->accupation,
            'complaint'     => $request->complaint,
            'national_id'   => $request->national_id,
            'doctor_id'     => $request->doctor_id,        
        ]);

        // Generate queue number
        $today = date('Y-m-d');
        $queueNumber = 1;
        $lastRecord = MedicalRecord::where(DB::raw('DATE(created_at)'), $today)->latest()->first();

        if($lastRecord) {
            $queueNumber = $lastRecord->queue_number + 1;
        }

        MedicalRecord::create([
            'patient_id'        => $patient->id,
            'complaint'         => $request->complaint,
            'doctor_id'         => $request->doctor_id,
            'queue_number'      => str_pad($queueNumber, 3, '0', STR_PAD_LEFT),
        ]);

        $now = Carbon::now();

        // Simpan Data Antrian ke session
        session()->flash('queueNumber', str_pad($queueNumber, 3, '0', STR_PAD_LEFT));
        session()->flash('nama', $request->name);
         session()->flash('timestamps', Carbon::now()->format('H:i'));
        session()->flash('arrival_schedule', Carbon::now()->addMinutes(30)->format('H:i'));
        session()->flash('examination_date', now()->format('Y-m-d'));

        return redirect('/')->with('success','Pendaftaran berhasil! Silahkan tunggu antrian.');
    }

    public function queue()
    {
        // Ambil Pasien yang sedang di periksa
        $currentPatient = MedicalRecord::where('status', 'In Progress')->first();

        // Kalau tidak ada pasien "In Progress", ambil "Waiting" pertama dan update ke "In Progress"
        if(!$currentPatient){
            $currentPatient = MedicalRecord::where('status','Waiting')->orderBy('created_at')->first();

            if($currentPatient){
                $currentPatient->update(['status' => 'In Progress']);
            }
        }

            // Ambil data pasien yang masih waiting
            $nextPatients = MedicalRecord::where('status', 'Waiting')->orderBy('created_at')->take(3)->get();

            return view('frontend.queue', compact('currentPatient', 'nextPatients'));

        }
}
