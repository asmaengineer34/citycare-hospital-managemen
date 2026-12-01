<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $query = Patient::latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('full_name', 'like', "%{$search}%")
                  ->orWhere('patient_code', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
        }

$patients = $query->paginate(8)->withQueryString();
        return view('patients.index', compact('patients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'gender' => 'required|in:Male,Female',
            'date_of_birth' => 'nullable|date',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email|max:255',
            'blood_group' => 'nullable|string|max:10',
            'address' => 'nullable|string|max:255',
        ]);

        $nextNumber = (Patient::max('id') ?? 0) + 1;
        $patientCode = 'CC-2026-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        Patient::create([
            'patient_code' => $patientCode,
            'full_name' => $request->full_name,
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'phone' => $request->phone,
            'email' => $request->email,
            'blood_group' => $request->blood_group,
            'address' => $request->address,
        ]);

        return redirect()->route('patients.index')->with('success', "Patient registered ({$patientCode}).");
    }

    public function update(Request $request, Patient $patient)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'gender' => 'required|in:Male,Female',
            'date_of_birth' => 'nullable|date',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email|max:255',
            'blood_group' => 'nullable|string|max:10',
            'address' => 'nullable|string|max:255',
        ]);

        $patient->update($request->only(
            'full_name', 'gender', 'date_of_birth', 'phone', 'email', 'blood_group', 'address'
        ));

        return redirect()->route('patients.index')->with('success', 'Patient record updated.');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('patients.index')->with('success', 'Patient deleted.');
    }
}
