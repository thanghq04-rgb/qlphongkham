<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;
use App\Models\ActivityNews;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_appointments' => Appointment::count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'total_doctors' => Doctor::count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'total_news' => ActivityNews::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}

