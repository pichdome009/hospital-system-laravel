<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\User;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    public function index(Request $request)
    {
        $user  = auth()->user();
        $query = MedicalRecord::with(['patient','doctor']);

        if ($user->isDoctor()) {
            $query->where('doctor_id', $user->id);
        } elseif ($user->isPatient()) {
            $query->where('patient_id', $user->id);
        }

        $records = $query
            ->when($request->search, fn($q,$s) =>
                $q->where('diagnosis','LIKE',"%$s%"))
            ->latest('record_date')
            ->paginate(10);

        return view('records.index', compact('records'));
    }

    public function create()
    {
        $patients = User::where('role','patient')->get();
        return view('records.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id'   => 'required|exists:users,id',
            'diagnosis'    => 'required|string|max:255',
            'prescription' => 'nullable|string',
            'notes'        => 'nullable|string',
            'record_date'  => 'required|date',
        ]);

        $data['doctor_id'] = auth()->id();

        MedicalRecord::create($data);

        return redirect()->route('records.index')
                         ->with('success', 'Medical record created!');
    }

    public function destroy($id)
    {
        $record = MedicalRecord::findOrFail($id);

        if (!auth()->user()->isAdmin() && $record->doctor_id !== auth()->id()) {
            abort(403);
        }

        $record->delete();
        return back()->with('success', 'Record deleted.');
    }
}