<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\RekamMedis;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDoctors = Doctor::count();
        $totalPatients = Patient::count();
        $totalRekamMedis = RekamMedis::count();

        return view('dashboard', compact('totalDoctors', 'totalPatients', 'totalRekamMedis'));
    }
}
