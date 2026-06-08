<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login()
    {
        $data = [
            'title'     => 'Login',
        ];

        return view('auth.login', $data);
    }

    public function cekLogin(Request $request)
    {
        $request->validate([
            'password'      => 'required',
            'email'         => 'required',
        ],[
            'password.required'     => 'Password tidak boleh kosong !',
            'email.required'        => 'Email tidak boleh kosong !',
        ]);

        $data = [
            'password'  => $request->password,
            'email'     => $request->email,
        ];

        if(Auth::attempt($data)){
            if(Auth::user()->role == 'Is Super Admin'){
                return redirect()->route('dashboard.index')->with('success','Login successfully !');
            }elseif(Auth::user()->role == 'Is Admin'){
               return redirect()->route('dashboard.index')->with('success','Login successfully !');
            }
        }else{
            return redirect()->route('auth/login')->with('error','Oooops... Email dan password salah !');
        }
    }

    public function register()
    {
        $data = [
            'title'     => 'Registrasi Admin',
        ];

        return view('auth.register', $data);
    }

    public function registerStore(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name'          => 'required',
            'email'         => 'required',
            'password'      => 'required',
            'cpassword'     => 'required',
        ],[
            'name.required'     => 'Nama tidak boleh kosong !',
            'email.required'    => 'Email tidak boleh kosong !',
            'password.required' => 'Password tidak boleh kosong !',
            'cpassword.required'    => 'Confirmasi password tidak boleh kosong !',
        ]);

        User::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'is_admin'      => 1,
            'is_super_admin'    => 0,
            'role'          => 'Is Admin',
        ]);

        return redirect()->route('auth/register')->with('success','Registrasi anda berhasil, Silahkan login !');
    }

    public function logout()
    {
        Auth::logout();

        return redirect()->route('auth/login')->with('success','You successfully logged out!');
    }
}
