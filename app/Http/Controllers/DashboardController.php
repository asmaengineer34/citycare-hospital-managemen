<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Payment;
use App\Models\Doctor;
use App\Models\Department;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalPatients = Patient::count();
        $todayAppointmentsCount = Appointment::whereDate('appointment_date', date('Y-m-d'))->count();
        $totalAppointments = Appointment::count();
        $doctorsOnDuty = Doctor::where('status', 'Available')->count();
        $totalRevenue = Payment::where('status', 'Paid')->sum('amount');
        $pendingInvoices = Payment::where('status', 'Pending')->count();

        $appointmentsQuery = Appointment::with(['patient', 'doctor.user', 'doctor.department'])
            ->orderBy('appointment_date', 'asc')
            ->orderBy('time_slot', 'asc');

        $doctorProfile = null;
        if ($user->role === 'doctor') {
            $doctorProfile = Doctor::with('department')->where('user_id', $user->id)->first();
            if ($doctorProfile) {
                $appointmentsQuery->where('doctor_id', $doctorProfile->id);
            }
        } elseif ($user->role === 'patient') {
            $patientRecord = Patient::where('email', $user->email)->first();
            if ($patientRecord) {
                $appointmentsQuery->where('patient_id', $patientRecord->id);
            } else {
                $appointmentsQuery->whereRaw('1 = 0');
            }
        }

        $recentAppointments = $appointmentsQuery->take(6)->get();

        // Monthly revenue data for Chart.js (last 5 months in UGX)
        $months = [];
        $monthlyRevenue = [];
        for ($i = 4; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M');
            $monthlyRevenue[] = Payment::where('status', 'Paid')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('amount');
        }

        // Doctors per department for Bar Chart
        $departments = Department::withCount('doctors')->get();
        $deptNames = $departments->pluck('name');
        $deptDoctorCounts = $departments->pluck('doctors_count');

        // Dates in November 2026 that have scheduled appointments
        $bookedDays = Appointment::whereYear('appointment_date', 2026)
            ->whereMonth('appointment_date', 11)
            ->where('status', '!=', 'Cancelled')
            ->pluck('appointment_date')
            ->map(fn($date) => (int) date('j', strtotime($date)))
            ->unique()
            ->values()
            ->toArray();

        return view('dashboard', compact(
            'totalPatients',
            'todayAppointmentsCount',
            'totalAppointments',
            'doctorsOnDuty',
            'totalRevenue',
            'pendingInvoices',
            'recentAppointments',
            'doctorProfile',
            'months',
            'monthlyRevenue',
            'deptNames',
            'deptDoctorCounts',
            'bookedDays'
        ));
    }
}
