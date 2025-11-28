<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Clinic;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));
        $clinicId = $request->input('clinic_id');

        $clinics = Clinic::all();

        $query = Appointment::whereYear('appointment_date', $year)
            ->whereMonth('appointment_date', $month);

        if ($clinicId) {
            $query->whereHas('doctor', function($q) use ($clinicId) {
                $q->where('clinic_id', $clinicId);
            });
        }

        $statistics = $query->selectRaw('
                DATE(appointment_date) as date,
                COUNT(*) as total,
                SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = "confirmed" THEN 1 ELSE 0 END) as confirmed,
                SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status = "cancelled" THEN 1 ELSE 0 END) as cancelled
            ')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $clinicStats = Clinic::withCount(['appointments' => function($query) use ($month, $year) {
            $query->whereYear('appointment_date', $year)
                  ->whereMonth('appointment_date', $month);
        }])->get();

        return view('admin.statistics.index', compact('statistics', 'clinics', 'clinicStats', 'month', 'year', 'clinicId'));
    }
}

