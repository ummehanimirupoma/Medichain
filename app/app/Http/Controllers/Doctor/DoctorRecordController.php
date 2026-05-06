<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorRecordController extends Controller
{
    public function index()
    {
        $doctor_id = Auth::id();
        
        $completedAppointments = Appointment::where('doctor_id', $doctor_id)
            ->where('status', 'completed')
            ->join('medical_users', 'appointments.user_id', '=', 'medical_users.user_id')
            ->select(
                'appointments.*',
                'medical_users.first_name',
                'medical_users.last_name'
            )
            ->orderBy('date', 'desc')
            ->paginate(10);

        return view('doctor.records.index', compact('completedAppointments'));
    }

    public function show(Appointment $appointment)
    {
        if ($appointment->doctor_id !== Auth::id()) {
            abort(403);
        }

        return view('doctor.records.show', compact('appointment'));
    }

    public function store(Request $request, Appointment $appointment)
    {
        if ($appointment->doctor_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'diagnosis' => 'required|string|max:1000',
            'prescription' => 'required|string|max:1000',
            'notes' => 'nullable|string|max:1000'
        ]);

        $appointment->update([
            'diagnosis' => $validated['diagnosis'],
            'prescription' => $validated['prescription'],
            'notes' => $validated['notes'],
            'status' => 'completed'
        ]);

        return redirect()->route('doctor.records.show', $appointment->id)
            ->with('success', 'Medical record updated successfully');
    }
}