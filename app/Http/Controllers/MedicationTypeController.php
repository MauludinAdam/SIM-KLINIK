<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MedicationType;

class MedicationTypeController extends Controller
{
    public function index()
    {
        $data = [
            'title'         => 'Medication Type',
            'subtitle'      => 'Master Data Medication Type',
            'menu'          => 'medication',
            'medication'    => MedicationType::all(),
        ];

        return view('admin.backend.medications.index', $data);
    }

    public function create()
    {
         $data = [
            'title'         => 'Medication Type',
            'subtitle'      => '',
            'menu'          => 'medication',
        ];

        return view('admin.backend.medications.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'medication_type'       => 'Required',
        ],[
            'medication_type.required'  => 'Medication Type tidak boleh kosong !'
        ]);

        MedicationType::create([
            'medication_type'   => $request->medication_type,
        ]);

        return redirect()->route('medication.index')->with('success','Data Medication Type berhasil di simpan !');
    }

    public function edit($id)
    {
         $data = [
            'title'         => 'Edit Data Medical Type',
            'subtitle'      => '',
            'menu'          => 'medication',
            'medication'    => MedicationType::findOrFail($id),
        ];

        return view('admin.backend.medications.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'medication_type'     => 'required',
        ],[
            'medication_type'     => 'Medication Type tidak boleh kosong !'
        ]);

        $medication = MedicationType::findOrFail($id);
        $medication->update($validated);

        return redirect()->route('medication.index')->with('success','Data medication type berhasil diubah !');
    }

    public function destroy($id)
    {
        $medication = MedicationType::findOrFail($id);

        $medication->delete();

        return redirect()->route('medication.index')->with('success','Data medication type successfully deleted !');
    }
}
