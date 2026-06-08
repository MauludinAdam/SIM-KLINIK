<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Medication;
use App\Models\Doctor;
use App\Models\clinic;
use Illuminate\Support\Facades\DB;

class MedicalRecordController extends Controller
{
    public function index()
    {
        $data = [
            'title'     => 'Medical Record',
            'subtitle'  => 'Data Medical Record',
            'menu'      => 'medical',
            'medicals'   => MedicalRecord::with(['patient','doctor','clinic','medication'])->get(),
        ];

        return view('admin.backend.medical-record.index', $data);
    }

    public function create()
    {
        $data = [
            'title'         => 'Add new Medical Record',
            'subtitle'      => '',
            'patient'       => Patient::all(),
            'doctor'       => Doctor::all(),
            'medication'       => Medication::all(),
            'clinic'       => Clinic::all(),
        ];

        return view('admin.backend.medical-record.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id'            => 'required',
            'doctor_id'             => 'required',
            'medication_id'         => 'nullable',
            'clinic_id'             => 'required',
            'queue_number'          => 'required',
            'examination_date'      => 'required',
            'service'               => 'required',
            'complaint'             => 'required',
            'diagnosis'             => 'required',
            'medication_qty'        => 'required',
            'notes'                 => 'nullable',
            'treatment'             => 'nullable',
            'blood_type'            => 'nullable',
            'height'                => 'nullable',
            'weight'                => 'nullable',
            'waist'                 => 'nullable',
        ]);

        DB:beginTransaction(); // Mulai transaksi biar kalo erro rollback

        try{
            // Simpan data rekam medis
            $medicalRecord = MedicalRecord::create($request->all());

            // kurangi stock obat jika ada
            if($request->medication_id && $request->medication_qty){
                $medication = Medication::find($request->medication_id);

                if($medication && $medication->amount >= $request->medication_qty){
                    $medication->decrement('amount', $request->medication_qty);
                }else{
                    return back()->with('error','Stok obat tidak mencukupi !');
                }
            }

            DB::commit(); // Simpan perubahan didatabase

            return redirect()->route('medical-record.index')->with('success','Medical record created successfully !');
        }catch (\Excaption $e){
            DB::rollBack(); // Batalkan semua perubahan kalau ada error

            return back()->with('error','Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $data = [
            'title'         => 'Edit Medical Record',
            'subtitle'      => '',
            'menu'          => 'medical',
            'patient'       => Patient::all(),
            'doctor'       => Doctor::all(),
            'clinic'       => Clinic::all(),
            'medication'       => Medication::all(),
            'medical'   => MedicalRecord::findOrFail($id),
        ];

        return view('admin.backend.medical-record.edit', $data);
    }

    public function update(Request $request, MedicalRecord $medicalRecord)
    {
        $validated = $request->validate([
            'complaint'         => 'nullable',
            'diagnosis'         => 'nullable',
            'treatment'         => 'nullable',
            'medication_id'     => 'nullable',
            'medication_qty'     => 'nullable',
            'notes'     => 'nullable',
            'blood_type'     => 'nullable',
            'height'     => 'nullable|integer|min:50|max:250',
            'weight'     => 'nullable|integer|min:10|max:300',
            'waist'     => 'nullable|integer|min:10|max:300',
        ]);

        DB::transaction(function () use ($request, $medicalRecord, $validated) {
            // Balikin stock obat lama kalau ada
            if($medicalRecord->medication_id && $medicalRecord->medication_qty) {
                $oldMedication = Medication::find($medicalRecord->medication_id);
                if($oldMedication){
                    $oldMedication->increment('stock', $medicalRecord->medication_qty); // Ganti 'amount' jadi 'stock'
                }
            }

            // update rekam medis
            $medicalRecord->update($validated);

            // Kurangi stock obat baru kalau ada
            if($request->medication_id && $request->medication_qty){
                $newMedication = Medication::find($request->medication_id);
                if($newMedication && $newMedication->stock >= $request->medication_qty){
                    $newMedication->decrement('stcok', $request->medication_qty); // Ganti amount jadi stock
                }else{
                    throw new \Exception('Stock not sufficient');
                }
            }
        });

        return redirect()->route('medical-record.index')->with('success','Medical record updated successfully !');
    }

    public function destroy(MedicalRecord $medicalRecord)
    {
        $medicalRecord->delete();
        return redirect()->route('medical-record.index')->with('success','Medical record deleted successfully !');
    }
}
