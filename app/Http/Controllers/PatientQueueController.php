<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Doctor;

class PatientQueueController extends Controller
{
    public function index()
    {
        $data = [
            'title'     => 'Patient Queue',
            'subtitle'  => 'Data Patient Queue',
            'menu'      => 'queue',
            'queue'     => MedicalRecord::with('patient','doctor')->get(),
        ];

        return view('admin.backend.patient-queue.index', $data);
    }

    public function edit($id)
    {
        $data = [
            'title'     => 'Patient Queue',
            'subtitle'  => 'Data Patient Queue',
            'menu'      => 'queue',
            'patient'   => Patient::all(),
            'doctor'   => Doctor::all(),
            'queue'     => MedicalRecord::findOrFail($id),
            'services'  => ['BPJS', 'Jamkesda', 'KIS', 'Jampersal', 'Prudential', 'AXA Mandiri', 'Allianz', 'Manulife', 'AIA', 'Sinarmas MSIG', 'Sequis Life', 'Jasa Raharja', 'BRI Life', 'Puskesmas', 'RSUD'],
        ];

        return view('admin.backend.patient-queue.edit', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id'        => 'required',
            'doctor_id'        => 'required',
            'service'        => 'required',
            'complaint'        => 'nullable',
            'status'        => 'nullable',
        ]);

        MedicalRecord::create([
            'patient_id'        => $request->patient_id,
            'doctor_id'        => $request->doctor_id,
            'service'        => $request->service,
            'complaint'        => $request->complaint,
            'status'        => 'Waiting',
        ]);

        return redirect()->route('patient-queue.index')->with('success', 'Queue data added successfully !');
    }

   public function update(Request $request, $id)
   {
        $request->validate([
            'patient_id'    => 'required',
            'doctor_id'     => 'required',
            'services'      => 'required',
            'complaint'     => 'nullable',
            'status'        => 'nullable'
        ]);

        // cari data berdasarkan index
        $queue = MedicalRecord::findOrFail($id);

        $queue->update([
            'patient_id'    => $request->patient_id,
            'doctor_id'     => $request->doctor_id,
            'services'      => $request->services,
            'complaint'     => $request->complaint,
            'status'        => $request->status,
        ]);

        return redirect()->route('patient-queue.index')->with('success','queue updated successfully !');
   }

   public function destroy($id)
   {
        $queue = MedicalRecord::findOrFail($id);

        $queue->delete();

        return redirect()->route('patient-queue.index')->with('Queue deleted successfully !');
   }
}
