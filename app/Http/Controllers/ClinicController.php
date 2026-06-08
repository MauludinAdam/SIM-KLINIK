<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Clinic;

class ClinicController extends Controller
{
    public function index()
    {
        $data = [
            'menu'  => 'clinic',
            'title' => 'Clinic',
            'subtitle' => 'Master Data Clinic',
            'clinic'   => Clinic::all(), 
        ];

        return view('admin.backend.clinic.index', $data);
    }

    public function create()
    {
        $data = [
            'title'     => 'Clinic',
            'subtitle'  => 'Add Data Clinic',
            'menu'      => 'clinic',
        ];

        return view('admin.backend.clinic.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required',
        ],[
            'name.required' => 'Nama tidak boleh kosong !',
        ]);

        Clinic::create([
            'name'      => $request->name,
        ]);


        return redirect()->route('clinic.index')->with('success','Data Clinic berhasil di simpan !');
    }

    public function edit($id)
    {
        $data = [
            'title'     => 'Edit Data Clinik',
            'subtitle'  => '',
            'menu'      => 'clinic',
            'clinic'    => Clinic::findOrFail($id),
        ];

        return view('admin.backend.clinic.editClinic', $data);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name'      => 'required',
        ],[
            'name.required' => 'Nama tidak boleh kosong !',
        ]);

        $clinic = Clinic::findOrFail($id);
         $clinic->update($validated);

        return redirect()->route('clinic.index')->with('success','Data clinic berhasil di update !');
    }

    public function destroy($id)
    {
        $clinic = Clinic::findOrFail($id);

        $clinic->delete();

        return redirect()->route('clinic.index')->with('success','Data clinik berhasil dihapus !');
    }
}
