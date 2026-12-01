<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $patients = Patient::orderBy('full_name')->get();
        $doctors = Doctor::with(['user', 'department'])->where('status', 'Available')->get();

        $query = Appointment::with(['patient', 'doctor.user', 'doctor.department'])->latest();

        if (Auth::user()->role === 'doctor') {
            $doctorProfile = Doctor::where('user_id', Auth::id())->first();
            if ($doctorProfile) {
                $query->where('doctor_id', $doctorProfile->id);
            }
        } elseif (Auth::user()->role === 'patient') {
            $patientRecord = Patient::where('email', Auth::user()->email)->first();
            if ($patientRecord) {
                $query->where('patient_id', $patientRecord->id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('patient_code', 'like', "%{$search}%");
            });
            if ($request->filled('date')) {
    $query->where('appointment_date', $request->date);
}

        }

        $appointments = $query->paginate(8)->withQueryString();

        return view('appointments.index', compact('appointments', 'patients', 'doctors'));
    }

    public function bookedSlots(Request $request)
    {
        $booked = Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_date', $request->date)
            ->where('status', '!=', 'Cancelled')
            ->pluck('time_slot');

        return response()->json(['booked_slots' => $booked]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'time_slot' => 'required|string|max:50',
            'reason' => 'nullable|string|max:255',
            'blood_pressure' => 'nullable|string|max:30',
            'temperature' => 'nullable|string|max:20',
            'pulse' => 'nullable|string|max:20',
            'weight' => 'nullable|string|max:20',
        ]);

        $alreadyBooked = Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_date', $request->appointment_date)
            ->where('time_slot', $request->time_slot)
            ->where('status', '!=', 'Cancelled')
            ->exists();

        if ($alreadyBooked) {
            return back()
                ->withInput()
                ->withErrors(['time_slot' => 'Unavailable: This doctor is already booked for that date and time slot.']);
        }

        $appointment = $Appointment=Appointment::create([
            'patient_id' => $request->patient_id,
            'doctor_id' => $request->doctor_id,
            'appointment_date' => $request->appointment_date,
            'time_slot' => $request->time_slot,
            'reason' => $request->reason,
            'blood_pressure' => $request->blood_pressure,
            'temperature' => $request->temperature,
            'pulse' => $request->pulse,
            'weight' => $request->weight,
            'status' => 'Scheduled',
        ]);
$doctor = Doctor::findOrFail($request->doctor_id);
        $nextInv = (Payment::max('id') ?? 0) + 1;
        Payment::create([
            'invoice_number' => 'INV-2026-' . str_pad($nextInv, 4, '0', STR_PAD_LEFT),
            'appointment_id' => $appointment->id,
            'patient_id' => $appointment->patient_id,
            'amount' => $doctor->consultation_fee,
            'payment_method' => 'Pesapal',
            'status' => 'Pending',
        ]);
        $patient = Patient::find($request->patient_id);
        $doctor = Doctor::with('user')->find($request->doctor_id);
        if ($patient && $patient->email) {
            try {
                Mail::raw(
                    "Hello {$patient->full_name} ({$patient->patient_code}),\n\nYour appointment at CityCare Medical Centre with {$doctor->user->name} is confirmed for {$request->appointment_date} at {$request->time_slot}.\n\nThank you,\nCityCare Medical Centre",
                    function ($message) use ($patient) {
                        $message->to($patient->email)
                                ->subject('CityCare Appointment Confirmation');
                    }
                );
            } catch (\Exception $e) {
            }
        }

        return redirect()->route('appointments.index')->with('success', 'Appointment booked & email confirmation triggered.');
    }

    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'status' => 'required|in:Scheduled,Completed,Cancelled',
            'blood_pressure' => 'nullable|string|max:30',
            'temperature' => 'nullable|string|max:20',
            'pulse' => 'nullable|string|max:20',
            'weight' => 'nullable|string|max:20',
            'doctor_notes' => 'nullable|string',
        ]);

        $appointment->update($request->only(
            'status', 'blood_pressure', 'temperature', 'pulse', 'weight', 'doctor_notes'
        ));

        return redirect()->route('appointments.index')->with('success', 'Vitals, consultation notes & status updated.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('appointments.index')->with('success', 'Appointment deleted.');
    }
}
