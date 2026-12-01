
@extends('layouts.app')

@section('page_title', 'Hospital Reports & Summaries')

@section('content')

{{-- REPORT FILTERS AND EXPORTS --}}
<div class="bg-white border rounded-3 p-3 p-md-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">

        <form method="GET" action="{{ route('reports.index') }}"
              class="d-flex flex-wrap align-items-end gap-2">

            <div>
                <label class="form-label small fw-semibold mb-1">From Date</label>
                <input type="date" name="from" value="{{ $from }}"
                       class="form-control form-control-sm">
            </div>

            <div>
                <label class="form-label small fw-semibold mb-1">To Date</label>
                <input type="date" name="to" value="{{ $to }}"
                       class="form-control form-control-sm">
            </div>

            <button type="submit" class="btn btn-sm btn-success px-3">
                Filter Reports
            </button>
        </form>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('reports.export', ['type' => 'payments']) }}"
               class="btn btn-sm btn-outline-success">
                <i class="fas fa-file-csv me-1"></i> Payments CSV
            </a>

            <a href="{{ route('reports.export', ['type' => 'appointments']) }}"
               class="btn btn-sm btn-outline-success">
                <i class="fas fa-file-csv me-1"></i> Appointments CSV
            </a>

            <a href="{{ route('reports.export', ['type' => 'schedules']) }}"
               class="btn btn-sm btn-outline-success">
                <i class="fas fa-file-csv me-1"></i> Doctor Schedules CSV
            </a>

            <button type="button" onclick="window.print()"
                    class="btn btn-sm btn-success">
                <i class="fas fa-print me-1"></i> Print / Save PDF
            </button>
        </div>

    </div>
</div>


{{-- SUMMARY --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="bg-white border border-start border-start-3 border-start-success rounded-2 p-3 h-100">
            <p class="text-muted small mb-2">Collected Revenue (Paid)</p>
            <h4 class="fw-bold text-success mb-0">
                UGX {{ number_format($totalCollected) }}
            </h4>
        </div>
    </div>

    <div class="col-md-4">
        <div class="bg-white border border-start border-start-3 border-start-warning rounded-2 p-3 h-100">
            <p class="text-muted small mb-2">Pending / Unpaid Invoices</p>
            <h4 class="fw-bold text-warning mb-0">
                UGX {{ number_format($totalPending) }}
            </h4>
        </div>
    </div>

    <div class="col-md-4">
        <div class="bg-white border border-start border-start-3 border-start-secondary rounded-2 p-3 h-100">
            <p class="text-muted small mb-2">Total Patient Visits</p>
            <h4 class="fw-bold text-dark mb-0">
                {{ $totalVisits }}
            </h4>
        </div>
    </div>

</div>


{{-- 1. PAYMENT AND BILLING REPORT --}}
<div class="bg-white border rounded-3 p-3 p-md-4 mb-4">

    <h6 class="fw-semibold mb-3 pb-2 border-bottom">
        1. Payment & Billing Report
    </h6>

    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">

            <thead class="table-light">
                <tr>
                    <th>Invoice #</th>
                    <th>Patient</th>
                    <th>Department</th>
                    <th>Doctor</th>
                    <th>Method</th>
                    <th>Status</th>
                    <th class="text-end">Amount (UGX)</th>
                </tr>
            </thead>

            <tbody>
                @forelse($payments as $pay)
                    <tr>
                        <td class="fw-semibold text-success">
                            {{ $pay->invoice_number }}
                        </td>

                        <td>
                            {{ $pay->patient->full_name }}
                            <span class="text-muted small">
                                ({{ $pay->patient->patient_code }})
                            </span>
                        </td>

                        <td>{{ $pay->appointment->doctor->department->name }}</td>

                        <td>{{ $pay->appointment->doctor->user->name }}</td>

                        <td>{{ $pay->payment_method }}</td>

                        <td>
                            <span class="badge rounded-1 px-2 py-1 {{ $pay->status === 'Paid' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }}">
                                {{ $pay->status }}
                            </span>
                        </td>

                        <td class="text-end fw-semibold">
                            {{ number_format($pay->amount) }}
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            No payment records found for this date range.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>


{{-- 2. APPOINTMENT AND PATIENT VISIT REPORT --}}
<div class="bg-white border rounded-3 p-3 p-md-4 mb-4">

    <h6 class="fw-semibold mb-3 pb-2 border-bottom">
        2. Appointment & Patient Visit Summary
    </h6>

    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">

            <thead class="table-light">
                <tr>
                    <th>Date & Slot</th>
                    <th>Patient ID</th>
                    <th>Patient Name</th>
                    <th>Doctor & Department</th>
                    <th>Reason</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($appointments as $appt)
                    <tr>
                        <td>
                            {{ $appt->appointment_date }}
                            <strong>{{ $appt->time_slot }}</strong>
                        </td>

                        <td class="fw-semibold text-success">
                            {{ $appt->patient->patient_code }}
                        </td>

                        <td>{{ $appt->patient->full_name }}</td>

                        <td>
                            {{ $appt->doctor->user->name }}
                            <span class="text-muted">
                                ({{ $appt->doctor->department->name }})
                            </span>
                        </td>

                        <td>{{ $appt->reason ?: 'General visit' }}</td>

                        <td>
                            <span class="badge rounded-1 px-2 py-1 {{ $appt->status === 'Completed' ? 'bg-success-subtle text-success' : ($appt->status === 'Cancelled' ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-warning') }}">
                                {{ $appt->status }}
                            </span>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            No appointments found for this date range.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>


{{-- 3. DOCTOR SCHEDULES AND WORKLOAD REPORT --}}
<div class="bg-white border rounded-3 p-3 p-md-4">

    <h6 class="fw-semibold mb-3 pb-2 border-bottom">
        3. Doctor Schedules & Workload Summary
    </h6>

    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">

            <thead class="table-light">
                <tr>
                    <th>Doctor Name</th>
                    <th>Department</th>
                    <th>Specialization</th>
                    <th>Working Days & Hours</th>
                    <th>Total Appointments</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($doctors as $doc)
                    <tr>
                        <td class="fw-semibold">
                            {{ $doc->user->name }}
                        </td>

                        <td>{{ $doc->department->name }}</td>

                        <td>{{ $doc->specialization }}</td>

                        <td>
                            {{ $doc->working_days }}
                            <span class="text-muted">
                                ({{ $doc->working_hours }})
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-success-subtle text-success rounded-1 px-2 py-1">
                                {{ $doc->appointments_count }} Visits
                            </span>
                        </td>

                        <td>{{ $doc->status }}</td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            No doctors registered yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>

@endsection
