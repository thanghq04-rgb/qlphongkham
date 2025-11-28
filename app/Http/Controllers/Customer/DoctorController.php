<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Clinic;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::where('status', 'active')->with('clinic')->paginate(12);
        $clinics = Clinic::all();
        
        return view('customer.doctors.index', compact('doctors', 'clinics'));
    }

    public function show(Doctor $doctor)
    {
        $doctor->load('clinic');
        return view('customer.doctors.show', compact('doctor'));
    }
}

