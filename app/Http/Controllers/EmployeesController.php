<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employees;

class EmployeesController extends Controller
{
    public function index()
    {
        $data   = [
            'title'     => 'Employees',
            'subtitle'  => 'Master Data Employees',
            'menu'      => 'employes',
            'employe'  => Employees::all(),
        ];

        return view('admin.backend.employees.index', $data);
    }

    public function create()
    {
         $data   = [
            'title'     => 'Create Data Employees',
            'subtitle'  => '',
            'menu'      => 'employes',
        ];

        return view('admin.backend.employees.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'address'           => 'required|string|max:255',
            'gender'            => 'required|string',
            'phone'             => 'required|string|max:255',
            'religion'          => 'required|string',
            'position'          => 'required|string',
        ],[
            'name.required'             => 'Name tidak boleh kosong !',
            'address.required'          => 'Address tidak boleh kosong !',
            'gender.required'           => 'Gender tidak boleh kosong !',
            'phone.required'            => 'Phone tidak boleh kosong !',
            'religion.required'         => 'Religion tidak boleh kosong !',
            'position.required'         => 'Position tidak boleh kosong !',
        ]);

        $date = now()->format('Ymd');
        $countToday = Employees::whereDate('created_at', now()->toDateString())->count() + 1;
        $employees_code = 'EMP'. $date . str_pad($countToday, 4, '0', STR_PAD_LEFT);

        Employees::create([
            'employees_code'     => $employees_code,
            'name'              => $request->name,
            'address'              => $request->address,
            'gender'              => $request->gender,
            'phone'              => $request->phone,
            'religion'              => $request->religion,
            'position'              => $request->position,
        ]);

        return redirect()->route('employees.index')->with('success','Employees created successfully !');
    }

   public function edit($id)
   {
         $data   = [
            'title'     => 'Edit Data Employees',
            'subtitle'  => '',
            'menu'      => 'employes',
            'employes'  => Employees::findOrFail($id),
        ];

        return view('admin.backend.employees.edit', $data);
   }

   public function update(Request $request, $id)
   {
        $validated = $request->validate([
            'employees_code'        => 'required',
            'name'        => 'required',
            'address'        => 'required',
            'gender'        => 'required',
            'phone'        => 'required',
            'religion'        => 'required',
            'position'        => 'required',
        ]);

        $employes = Employees::findOrFail($id);

        $employes->update($validated);

        return redirect()->route('employees.index')->with('success','Employees updated successfully !');
   }

   public function destroy($id)
   {
        $employes = Employees::findOrFail($id);

        $employes->delete();

        return redirect()->route('employees.index')->with('success','Employees deleted successfully !');
   }
}
