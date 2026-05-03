<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\User; 
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return view('dashboard.admin', [
                'totalDoctors'       => User::where('role','doctor')->count(),
                'totalPatients'      => User::where('role','patient')->count(),
                'totalAppointments'  => Appointment::count(),
                'pendingCount'       => Appointment::where('status','pending')->count(),
                'recentAppointments' => Appointment::with(['patient','doctor'])
                                                   ->latest()->take(6)->get(),
                'doctors'            => User::where('role','doctor')->take(5)->get(),
            ]);
        }

        if ($user->isDoctor()) {
            return view('dashboard.doctor', [
                'todayAppointments'   => Appointment::where('doctor_id', $user->id)
                                                    ->whereDate('appointment_date', today())
                                                    ->with('patient')->get(),
                'pendingAppointments' => Appointment::where('doctor_id', $user->id)
                                                    ->where('status','pending')
                                                    ->with('patient')->count(),
                'totalPatients'       => Appointment::where('doctor_id', $user->id)
                                                    ->distinct('patient_id')->count(),
                'recentRecords'       => MedicalRecord::where('doctor_id', $user->id)
                                                      ->with('patient')->latest()->take(5)->get(),
            ]);
        }

        return view('dashboard.patient', [
            'upcomingAppointments' => Appointment::where('patient_id', $user->id)
                                                 ->whereIn('status',['pending','confirmed'])
                                                 ->whereDate('appointment_date','>=',today())
                                                 ->with('doctor')->latest()->get(),
            'myRecords'            => MedicalRecord::where('patient_id', $user->id)
                                                   ->with('doctor')->latest()->take(5)->get(),
            'doctors'              => User::where('role','doctor')->get(),
            'totalVisits'          => Appointment::where('patient_id', $user->id)
                                                 ->where('status','completed')->count(),
        ]);
    }
}