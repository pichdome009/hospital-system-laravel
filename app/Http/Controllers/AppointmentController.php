<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $user  = auth()->user();
        $query = Appointment::with(['patient','doctor']);

        if ($user->isDoctor()) {
            $query->where('doctor_id', $user->id);
        } elseif ($user->isPatient()) {
            $query->where('patient_id', $user->id);
        }

        $appointments = $query
            ->when($request->status, fn($q,$s) => $q->where('status',$s))
            ->when($request->date,   fn($q,$d) => $q->whereDate('appointment_date',$d))
            ->latest('appointment_date')
            ->paginate(10);

        $doctors = User::where('role','doctor')->get();

        return view('appointments.index', compact('appointments','doctors'));
    }

    public function create()
    {
        $doctors = User::where('role','doctor')->get();
        return view('appointments.create', compact('doctors'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'doctor_id'        => 'required|exists:users,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'reason'           => 'nullable|string|max:500',
        ]);

        $data['patient_id'] = auth()->id();
        $data['status']     = 'pending';

        Appointment::create($data);

        return redirect()->route('appointments.index')
                         ->with('success', 'Appointment booked successfully!');
    }

    public function updateStatus(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'notes'  => 'nullable|string|max:1000',
        ]);

        $appointment->update([
            'status' => $request->status,
            'notes'  => $request->notes,
        ]);

        return back()->with('success', 'Appointment updated successfully!');
    }

    public function destroy($id)
    {
        $appointment = Appointment::where('patient_id', auth()->id())
                                  ->findOrFail($id);
        $appointment->delete();

        return back()->with('success', 'Appointment cancelled.');
    }
}