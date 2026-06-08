<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $data = [
            'title'  => 'Master user Manajement',
            'subtitle'  => 'Master Data User Manajement',
            'menu'      => 'user',
            'user'      => User::all(),
        ];

        return view('admin.backend.users.index', $data);
    }

    public function create()
    {
        $data = [
            'title'  => 'Create New User',
            'subtitle'  => 'Create New User',
            'menu'      => 'user',
            'user'      => User::all(),
        ];

        return view('admin.backend.users.create', $data);   
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name'              => 'required',
            'email'             => 'required|email|unique:users',
            'password'          => 'required',
            'role'              => 'nullable',
            'is_super_admin'    => 'required',
            'is_admin'          => 'required',
        ],[
            'name.required'     => 'Name user tidak boleh kosong !',
            'email.required'     => 'Email user tidak boleh kosong !',
            'email'             => 'Email harus berisi format email !',
            'email'             => 'Email sudah terdaftar !',
            'password.required'     => 'Password user tidak boleh kosong !',
            'role'     => 'Role user tidak boleh kosong !',
            'is_super_admin.required'     => 'Is super admin tidak boleh kosong !',
            'is_admin.required'     => 'Is admin tidak boleh kosong !',
        ]);

        User::create([
            'name'          => $request->name,
            'email'          => $request->email,
            'password'          => Hash::make($request->password),
            'role'          => $request->role,
            'is_super_admin'          => $request->is_super_admin,
            'is_admin'          => $request->is_admin,
        ]);

        return redirect()->route('user.index')->with('success','User created successfully !');
    }

    public function edit($id)
    {
        $data = [
            'title'  => 'Edit User Manajemen',
            'subtitle'  => 'Edit User Manajement',
            'menu'      => 'user',
            'user'      => User::findOrFail($id),
        ];

        return view('admin.backend.users.edit', $data);  
    }

    public function update(Request $request, $id)
    {
         $validated =$request->validate([
            'name'              => 'required',
            'email'             => 'required|email',
            'password'          => 'required',
            'role'              => 'nullable',
            'is_super_admin'    => 'required',
            'is_admin'          => 'required',
        ],[
            'name.required'     => 'Name user tidak boleh kosong !',
            'email.required'     => 'Email user tidak boleh kosong !',
            'email'             => 'Email harus berisi format email !',
            'password.required'     => 'Password user tidak boleh kosong !',
            // 'cpassword.required'     => 'Password user tidak boleh kosong !',
            'role'     => 'Role user tidak boleh kosong !',
            'is_super_admin.required'     => 'Is super admin tidak boleh kosong !',
            'is_admin.required'     => 'Is admin tidak boleh kosong !',
        ]);

        $user = User::findOrFail($id);

        if($request->new_password){
            $user->password = Hash::make($request->new_password);
        }

        $user->update($validated);

        return redirect()->route('user.index')->with('success','User Updated successfully !');
    }

    public function show()
    {
        $data = [
            'title'  => 'Master user Manajement',
            'subtitle'  => 'Master Data User Manajement',
            'menu'      => 'user',
            'user'      => User::all(),
        ];

        return view('admin.backend.users.index', $data);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return redirect()->route('user.index')->with('success','User deleted successfully !');
    }
}
