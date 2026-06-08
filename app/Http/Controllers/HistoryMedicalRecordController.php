<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MedicalRecord;
use App\Models\Patient;

class HistoryMedicalRecordController extends Controller
{
    public function index()
    {
        $data = [
            'title'     => 'History Medical Record',
            'subtitle'  => 'Data History Medical Record',
            'menu'      => 'history',
            'history'   => MedicalRecord::with(['patient'])->get(),
        ];

        return view('admin.backend.hisrory-medical-record.index', $data);
    }
}
