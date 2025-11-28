<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Clinic;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::with('clinic')->paginate(10);
        return view('admin.doctors.index', compact('doctors'));
    }

    public function create()
    {
        $clinics = Clinic::all();
        return view('admin.doctors.create', compact('clinics'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:doctors,email',
            'phone' => 'required|string',
            'specialization' => 'required|string|max:255',
            'experience' => 'nullable|integer|min:0',
            'qualification' => 'nullable|string',
            'clinic_id' => 'required|exists:clinics,id',
            'status' => 'required|in:active,inactive',
        ]);

        Doctor::create($validated);

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Bác sĩ đã được thêm thành công.');
    }

    public function edit(Doctor $doctor)
    {
        $clinics = Clinic::all();
        return view('admin.doctors.edit', compact('doctor', 'clinics'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:doctors,email,' . $doctor->id,
            'phone' => 'required|string',
            'specialization' => 'required|string|max:255',
            'experience' => 'nullable|integer|min:0',
            'qualification' => 'nullable|string',
            'clinic_id' => 'required|exists:clinics,id',
            'status' => 'required|in:active,inactive',
        ]);

        $doctor->update($validated);

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Thông tin bác sĩ đã được cập nhật thành công.');
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Bác sĩ đã được xóa thành công.');
    }
}

