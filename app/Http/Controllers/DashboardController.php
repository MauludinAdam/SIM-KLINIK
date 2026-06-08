<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Employees;
use App\Models\Patient;
use App\Models\Clinic;
use App\Models\MedicalRecord;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'menu'      => 'dashboard',
            'doctor'    => Doctor::count(),
            'patient'   => Patient::count(),
            'employes' => Employees::count(),
            'clinic'   => Clinic::count(),
            'reports'       => MedicalRecord::all(),
        ];
        return view('admin.backend.dashboard.index', $data);
    }
}
