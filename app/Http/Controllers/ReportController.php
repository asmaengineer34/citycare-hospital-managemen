<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('from', date('Y-m-01'));
        $to = $request->input('to', date('Y-m-d'));

        $payments = Payment::with(['patient', 'appointment.doctor.user', 'appointment.doctor.department'])
            ->whereBetween('created_at', [$from . ' 00:00:00', $to . ' 23:59:59'])
            ->latest()
            ->get();

        $appointments = Appointment::with(['patient', 'doctor.user', 'doctor.department'])
            ->whereBetween('appointment_date', [$from, $to])
            ->orderBy('appointment_date')
            ->orderBy('time_slot')
            ->get();

        $doctors = Doctor::with(['user', 'department'])->withCount('appointments')->get();

        $totalCollected = $payments->where('status', 'Paid')->sum('amount');
        $totalPending = $payments->where('status', 'Pending')->sum('amount');
        $totalVisits = $appointments->count();

        return view('reports.index', compact(
            'payments', 'appointments', 'doctors',
            'totalCollected', 'totalPending', 'totalVisits', 'from', 'to'
        ));
    }

    public function exportCsv(Request $request)
    {
        $type = $request->input('type', 'payments');
        $filename = "citycare_{$type}_report_" . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($type) {
            $file = fopen('php://output', 'w');

            if ($type === 'appointments') {
                fputcsv($file, ['Date', 'Time Slot', 'Patient ID', 'Patient Name', 'Doctor', 'Department', 'Status']);
                foreach (Appointment::with(['patient', 'doctor.user', 'doctor.department'])->latest()->get() as $appt) {
                    fputcsv($file, [
                        $appt->appointment_date, $appt->time_slot,
                        $appt->patient->patient_code, $appt->patient->full_name,
                        $appt->doctor->user->name, $appt->doctor->department->name, $appt->status
                    ]);
                }
            } elseif ($type === 'schedules') {
                fputcsv($file, ['Doctor Name', 'Department', 'Specialization', 'Working Days', 'Hours', 'Fee (UGX)', 'Status']);
                foreach (Doctor::with(['user', 'department'])->get() as $doc) {
                    fputcsv($file, [
                        $doc->user->name, $doc->department->name, $doc->specialization,
                        $doc->working_days, $doc->working_hours, $doc->consultation_fee, $doc->status
                    ]);
                }
            } else {
                fputcsv($file, ['Invoice #', 'Patient ID', 'Patient Name', 'Department', 'Doctor', 'Amount (UGX)', 'Method', 'Status', 'Date']);
                foreach (Payment::with(['patient', 'appointment.doctor.user', 'appointment.doctor.department'])->latest()->get() as $pay) {
                    fputcsv($file, [
                        $pay->invoice_number, $pay->patient->patient_code, $pay->patient->full_name,
                        $pay->appointment->doctor->department->name, $pay->appointment->doctor->user->name,
                        $pay->amount, $pay->payment_method, $pay->status, $pay->created_at->format('Y-m-d')
                    ]);
                }
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
