<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medication;
use App\Models\MedicationType;

class MedicationsController extends Controller
{
    public function index()
    {
        $data = [
            'title'     => 'Medications',
            'subtitle'  => 'Data Medications',
            'menu'      => 'medikasi',
            'medikasi'  => Medication::all(),
        ];

        return view('admin.backend.medikasi.index', $data);
    }

    public function create()
    {
        $data = [
            'title'     => 'Add Data Medications',
            'subtitle'  => '',
            'menu'      => 'medikasi',
            'medication'  => MedicationType::all(),
        ];

        return view('admin.backend.medikasi.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'stock'                 => 'required',
            'type_id'               => 'required|exists:medication_types,id',
            'name'                  => 'required',
            'dosage'                => 'required',
            'price'                 => 'required|numeric|min:0',
            'expiration_date'       => 'required|date|min:0'
        ],[
            'stock.required'            => 'Stock tidak boleh kosong !',
            'type_id.required'          => 'Type tidak boleh kosong !',
            'name.required'             => 'Name tidak boleh kosong !',
            'dosage.required'           => 'Dosage tidak boleh kosong !',
            'price.required'            => 'Price tidak boleh kosong !',
            'expiration_date.required'  => 'Date expiration tidak boleh kosong !'
        ]);

        $date = now()->format('Ymd');
        $countToday = Medication::whereDate('created_at', now()->toDateString())->count() + 1;
        $medikasi_code = 'MED' . $date . str_pad($countToday, 4, '0', STR_PAD_LEFT);

        Medication::create([
            'medication_code'       => $medikasi_code,
            'stock'                 => $request->stock,
            'type_id'               => $request->type_id,
            'name'                  => $request->name,
            'dosage'                => $request->dosage,
            'price'                 => $request->price,
            'expiration_date'       => $request->expiration_date,       
        ]);

        return redirect()->route('medikasi.index')->with('success','Data medication add successfully !');
    }

    public function edit($id)
    {
        $data = [
            'title'     => 'Edit Data Medications',
            'subtitle'  => '',
            'menu'      => 'medikasi',
            'medication'  => MedicationType::all(),
            'medikasi'    => Medication::findOrFail($id),
        ];

        return view('admin.backend.medikasi.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'medication_code'       => 'required',
            'stock'                 => 'required',
            'type_id'               => 'required|exists:medication_types,id',
            'name'                  => 'required',
            'dosage'                => 'required',
            'price'                 => 'required|numeric|min:0',
            'expiration_date'       => 'required|date|min:0'
        ],[
            'medication_code.required'  => 'Code medication tidak boleh kosong !',
            'stock.required'            => 'Stock tidak boleh kosong !',
            'type_id.required'          => 'Type tidak boleh kosong !',
            'name.required'             => 'Name tidak boleh kosong !',
            'dosage.required'           => 'Dosage tidak boleh kosong !',
            'price.required'            => 'Price tidak boleh kosong !',
            'expiration_date.required'  => 'Date expiration tidak boleh kosong !'
        ]);

        $medikasi = Medication::findOrFail($id);

        $medikasi->update($validated);

        return redirect()->route('medikasi.index')->with('success','Data medication berhasil di update !');
    }

     public function show()
        {
            $data = [
                'title'     => 'Medications',
                'subtitle'  => 'Data Medications',
                'menu'      => 'medikasi',
                'medikasi'  => Medication::all(),
            ];

            return view('admin.backend.medikasi.index', $data);
        }

    public function destroy($id)
    {
        $medikasi = Medication::findOrFail($id);

        $medikasi->delete();

        return redirect()->route('medikasi.index')->with('success','Data medication deleted successfully !');
    }

    public function editStock($id)
    {
        $data = [
            'title'     => 'Edit Stock Data',
            'medikasi'     => Medication::findOrFail($id),
            'menu'      => 'medikasi',
        ];

        return view('admin.backend.medikasi.edit-stock', $data);
    }

    public function addStock(Request $request, $id)
    {
        $validated = $request->validate([
            'add_stock'     => 'required|integer|min:1'
        ]);

        $medikasi = Medication::findOrFail($id);

        $medikasi->stock += $validated['add_stock'];

        if($request->expiration_date){
            $medikasi->expiration_date = $request->expiration_date;
        }

        $medikasi->save();

        return redirect()->route('medikasi.index')->with('success','Medication Stock Update Successfully !');
    }
}
