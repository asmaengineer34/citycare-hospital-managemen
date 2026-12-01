<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
        public function index(Request $request)
    {
        $departments = Department::orderBy('name')->get();

        $query = Doctor::with(['user', 'department'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('specialization', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        $doctors = $query->get();

        return view('doctors.index', compact('doctors', 'departments'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'department_id' => 'required|exists:departments,id',
            'specialization' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'consultation_fee' => 'required|integer|min:0',
            'working_days' => 'required|string|max:100',
            'working_hours' => 'required|string|max:100',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'doctor',
        ]);

        Doctor::create([
            'user_id' => $user->id,
            'department_id' => $request->department_id,
            'specialization' => $request->specialization,
            'phone' => $request->phone,
            'consultation_fee' => $request->consultation_fee,
            'working_days' => $request->working_days,
            'working_hours' => $request->working_hours,
        ]);

        return redirect()->route('doctors.index')->with('success', 'Doctor account & schedule created successfully.');
    }

    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'department_id' => 'required|exists:departments,id',
            'specialization' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'consultation_fee' => 'required|integer|min:0',
            'working_days' => 'required|string|max:100',
            'working_hours' => 'required|string|max:100',
            'status' => 'required|in:Available,On Leave',
        ]);

        $doctor->update($request->only(
            'department_id', 'specialization', 'phone', 'consultation_fee', 'working_days', 'working_hours', 'status'
        ));

        return redirect()->route('doctors.index')->with('success', 'Doctor schedule updated.');
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->user()->delete(); // Cascades and deletes doctor profile too
        return redirect()->route('doctors.index')->with('success', 'Doctor removed.');
    }
}
