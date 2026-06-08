<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MedicalRecord;

class DailyReportController extends Controller
{
    public function index()
    {
        $data = [
            'title'     => 'Dayli Report',
            'subtitle'     => 'Data Dayli Report',
            'menu'      => 'report',
            'reports'   => MedicalRecord::all(),
        ];

        return view('admin.backend.daily-report.index', $data);
    }
}
