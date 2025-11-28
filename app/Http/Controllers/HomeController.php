<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\ActivityNews;
use App\Models\Clinic;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        try {
            $doctors = Doctor::where('status', 'active')->with('clinic')->get();
            $news = ActivityNews::where('status', 'published')
                ->orderBy('published_at', 'desc')
                ->take(6)
                ->get();
            $clinics = Clinic::all();

            return view('home', compact('doctors', 'news', 'clinics'));
        } catch (\Exception $e) {
            // If database error, return simple view
            return view('home', [
                'doctors' => collect([]),
                'news' => collect([]),
                'clinics' => collect([])
            ]);
        }
    }
}

