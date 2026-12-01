@extends('layouts.app')

@section('page_title', 'Dashboard Overview')

@section('content')
@if(Auth::user()->role === 'doctor' && $doctorProfile)
<div class="bg-white border rounded-4 p-4 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
<div class="d-flex align-items-center gap-3">
    
@if(Auth::user()->avatar)
<img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="rounded-circle object-fit-cover border border-2 border-success" style="width: 58px; height: 58px;">
@else
<div class="rounded-circle bg-success d-flex align-items-center justify-content-center text-white fw-bold fs-4" style="width: 58px; height: 58px;">
{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
</div>

@endif
<div>
<h5 class="fw-bold mb-1">Welcome back, {{ Auth::user()->name }}</h5>
<p class="text-muted small mb-0">{{ $doctorProfile->specialization }} • <strong>{{ $doctorProfile->department->name }}</strong> ({{ $doctorProfile->working_days }}, {{ $doctorProfile->working_hours }})</p>
</div>
</div>
<a href="{{ route('appointments.index') }}" class="btn btn-success px-4 py-2 rounded-3 fw-semibold">
Open My Consultation Queue
</a>
</div>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="bg-white border rounded-4 p-4">
                    <div class="d-flex justify-content-between text-muted small mb-2">
                        <span>My Assigned Patients</span>
                        <i class="fas fa-user-injured text-success"></i>
                    </div>
                    <h3 class="fw-bold mb-0 text-dark">{{ $recentAppointments->count() }}</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="bg-white border rounded-4 p-4">
                    <div class="d-flex justify-content-between text-muted small mb-2">
                        <span>Pending Consultations</span>
                        <i class="fas fa-clock text-warning"></i>
                    </div>
                    <h3 class="fw-bold mb-0 text-warning">{{ $recentAppointments->where('status', 'Scheduled')->count() }}</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="bg-white border rounded-4 p-4">
                    <div class="d-flex justify-content-between text-muted small mb-2">
                        <span>Completed Visits</span>
                        <i class="fas fa-check-circle text-success"></i>
                   </div>
                    <h3 class="fw-bold mb-0 text-success">{{ $recentAppointments->where('status', 'Completed')->count() }}</h3>
                </div>
            </div>
        </div>

@endif
@if(Auth::user()->role === 'patient')
    <div class="bg-white border rounded-4 p-4 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-success d-flex align-items-center justify-content-center text-white fw-bold fs-4" style="width: 54px; height: 54px;">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div>
                <h5 class="fw-bold mb-1">Welcome, {{ Auth::user()->name }}</h5>
                <p class="text-muted small mb-0">Patient Health Portal • Track your visits, doctor prescriptions, and UGX receipts.</p>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('appointments.index') }}" class="btn btn-outline-success rounded-3 px-3 fw-semibold">My Prescriptions</a>
            <a href="{{ route('payments.index') }}" class="btn btn-success rounded-3 px-3 fw-semibold">My Receipts</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="bg-white border rounded-4 p-4">
                <div class="d-flex justify-content-between text-muted small mb-2">
                    <span>My Total Visits</span>
                    <i class="fas fa-notes-medical text-success"></i>
                </div>
                <h3 class="fw-bold mb-0 text-dark">{{ $recentAppointments->count() }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="bg-white border rounded-4 p-4">
                <div class="d-flex justify-content-between text-muted small mb-2">
                    <span>Upcoming Appointments</span>
                    <i class="fas fa-calendar-check text-warning"></i>
                </div>
                <h3 class="fw-bold mb-0 text-warning">{{ $recentAppointments->where('status', 'Scheduled')->count() }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="bg-white border rounded-4 p-4">
                <div class="d-flex justify-content-between text-muted small mb-2">
                    <span>Completed Consultations</span>
                    <i class="fas fa-check-circle text-success"></i>
                </div>
                <h3 class="fw-bold mb-0 text-success">{{ $recentAppointments->where('status', 'Completed')->count() }}</h3>
            </div>
        </div>
    </div>
@endif
@if(in_array(Auth::user()->role, ['admin', 'receptionist', 'cashier']))
<div class="row g-3 mb-4">
<div class="{{ in_array(Auth::user()->role, ['admin', 'cashier']) ? 'col-md-3' : 'col-md-4' }}">
<div class="bg-white border rounded-4 p-4 h-100">
<div class="d-flex justify-content-between align-items-center text-muted small mb-2">
<span>Total Patients</span>
<i class="fas fa-users text-success"></i>
</div>
<h3 class="fw-bold mb-1 text-dark">{{ number_format($totalPatients) }}</h3>
<span class="small text-muted">Registered records</span>
</div>
</div>

<div class="{{ in_array(Auth::user()->role, ['admin', 'cashier']) ? 'col-md-3' : 'col-md-4' }}">
<div class="bg-white border rounded-4 p-4 h-100">
<div class="d-flex justify-content-between align-items-center text-muted small mb-2">
<span>Appointments</span>
<i class="fas fa-calendar-check text-success"></i>
</div>
<h3 class="fw-bold mb-1 text-dark">{{ number_format($totalAppointments) }}</h3>
<span class="small text-success fw-semibold">{{ $todayAppointmentsCount }} scheduled today</span>
</div>
</div>
@if(in_array(Auth::user()->role, ['admin', 'cashier']))

<div class="col-md-3">
<div class="bg-white border rounded-4 p-4 h-100">
<div class="d-flex justify-content-between align-items-center text-muted small mb-2">
<span>Total Revenue</span>
<i class="fas fa-wallet text-success"></i>
</div>
<h3 class="fw-bold mb-1 text-dark">UGX {{ number_format($totalRevenue) }}</h3>
<span class="small text-muted">{{ $pendingInvoices }} pending invoice(s)</span>
</div>
</div>
@endif
<div class="{{ in_array(Auth::user()->role, ['admin', 'cashier']) ? 'col-md-3' : 'col-md-4' }}">
<div class="bg-white border rounded-4 p-4 h-100">
<div class="d-flex justify-content-between align-items-center text-muted small mb-2">
<span>Doctors on Duty</span>
<i class="fas fa-user-doctor text-success"></i>
</div>
<h3 class="fw-bold mb-1 text-dark">{{ $doctorsOnDuty }}</h3>
<span class="small text-muted">Active specialists</span>
</div>
</div>
</div>

<div class="row g-3 mb-4">
<div class="col-lg-8">
<div class="row g-3 h-100">
 @if(in_array(Auth::user()->role, ['admin', 'cashier']))   
<div class="col-md-6">
<div class="bg-white border rounded-4 p-4 h-100 d-flex flex-column justify-content-between">
<div class="d-flex justify-content-between align-items-center mb-3">
<div>
<h6 class="fw-bold mb-0">Collected Revenue (UGX)</h6>
<span class="text-muted" style="font-size: 0.75rem;">5-Month Trend</span>
</div>
<span class="badge bg-success-subtle text-success">Live</span>
</div>

@php $maxRev = max(1, ...$monthlyRevenue); @endphp
<div class="d-flex align-items-end justify-content-between gap-2 pt-3" style="height: 180px;">
@foreach($months as $index => $month)
@php
$val = $monthlyRevenue[$index] ?? 0;
$heightPct = $val > 0 ? max(18, round(($val / $maxRev) * 100)) : 8;
@endphp
<div class="text-center flex-fill d-flex flex-column justify-content-end h-100">
<div class="small fw-semibold text-success mb-1" style="font-size: 0.7rem;">
{{ $val > 0 ? number_format($val / 1000) . 'k' : '0' }}
</div>
<div class="rounded-top-3 mx-auto {{ $val > 0 ? 'bg-success' : 'bg-secondary-subtle' }}" style="width: 34px; height: {{ $heightPct }}%;" title="UGX {{ number_format($val) }}"></div>
<div class="text-muted small mt-2" style="font-size: 0.75rem;">{{ $month }}</div>
</div>
@endforeach
</div>
</div>
</div>
@endif  
<div class="{{ in_array(Auth::user()->role, ['admin', 'cashier']) ? 'col-md-6' : 'col-12' }}">
<div class="bg-white border rounded-4 p-4 h-100 d-flex flex-column justify-content-between">
<div class="d-flex justify-content-between align-items-center mb-3">
<div>
<h6 class="fw-bold mb-0">Doctors per Department</h6>
<span class="text-muted" style="font-size: 0.75rem;">Active Clinic Staffing</span>
</div>

<span class="badge bg-light text-muted border">Staffing</span>
</div>

@php $maxDocs = max(1, ...$deptDoctorCounts->toArray()); @endphp
<div class="d-flex flex-column justify-content-center gap-3 my-auto">
@forelse($deptNames as $i => $deptName)
@php
$count = $deptDoctorCounts[$i] ?? 0;
$barWidth = $count > 0 ? max(15, round(($count / $maxDocs) * 100)) : 5;
@endphp
<div>
<div class="d-flex justify-content-between small mb-1">
<span class="fw-semibold text-dark">{{ $deptName }}</span>
<span class="text-success fw-bold">{{ $count }} {{ Str::plural('Doctor', $count) }}</span>
</div>
<div class="progress rounded-pill bg-secondary-subtle" style="height: 8px;">
<div class="progress-bar bg-success rounded-pill" style="width: {{ $barWidth }}%;"></div>
</div>
</div>
@empty
<p class="text-muted small text-center my-4">No departments added yet.</p>
@endforelse
</div>
</div>
</div>
</div>
</div>

<div class="col-lg-4">
<div class="bg-white border rounded-4 p-4 h-100 d-flex flex-column justify-content-between">
<div>
<div class="d-flex justify-content-between align-items-center mb-3">
<h6 class="fw-bold mb-0">Clinic Schedule • Nov 2026</h6>
<a href="{{ route('appointments.index') }}" class="badge bg-success-subtle text-success text-decoration-none">+ Book</a>
</div>
<table class="table table-borderless text-center small mb-0">
<thead class="text-muted">
<tr><th>Su</th><th>Mo</th><th>Tu</th><th>We</th><th>Th</th><th>Fr</th><th>Sa</th></tr>
</thead>
<tbody>
@php $today = (int) date('j'); @endphp
@foreach(array_chunk(range(1, 30), 7) as $week)
<tr>
@foreach($week as $day)
@if($day === $today)
<td>
<a href="{{ route('appointments.index') }}" class="badge bg-success rounded-circle p-2 text-white text-decoration-none" title="Today ({{ $todayAppointmentsCount }} appointments)">
    {{ $day }}
</a>
        </td>
    @else
        <td class="text-dark">{{ $day }}</td>
    @endif
@endforeach
        </tr>
    @endforeach
</tbody>
</table>
</div>

<div class="border-top pt-2 mt-3 d-flex justify-content-between small text-muted">
<span><span class="badge bg-success rounded-circle p-1 me-1">&nbsp;</span> Today ({{ $todayAppointmentsCount }} visits)</span>
<span><span class="badge bg-warning rounded-circle p-1 me-1">&nbsp;</span> Booked Clinic Days</span>
</div>
</div>
</div>
</div>
@endif

<div class="bg-white border rounded-4 p-4">
<div class="d-flex justify-content-between align-items-center mb-3">
<div>
<h6 class="fw-bold mb-0">Upcoming & Recent Appointments</h6>
<span class="text-muted small">Live schedule synced from CityCare database</span>
</div>
<a href="{{ route('appointments.index') }}" class="btn btn-sm btn-outline-secondary rounded-3">View All</a>
</div>

<div class="table-responsive">
<table class="table align-middle small mb-0">
<thead class="table-light">
<tr>
<th>Patient ID</th>
<th>Patient Name</th>
<th>Doctor & Department</th>
<th>Date & Slot</th>
<th>Status</th>
</tr>
</thead>
<tbody>
@forelse($recentAppointments as $appt)
<tr>
<td class="fw-bold text-success">{{ $appt->patient->patient_code }}</td>
<td class="fw-semibold text-dark">{{ $appt->patient->full_name }}</td>
<td>
    <div>{{ $appt->doctor->user->name }}</div>
    <div class="text-muted" style="font-size: 0.75rem;">{{ $appt->doctor->department->name }}</div>
</td>
<td>{{ $appt->appointment_date }} • <strong>{{ $appt->time_slot }}</strong></td>
<td>
    @if($appt->status === 'Completed')
        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-1">Completed</span>
    @elseif($appt->status === 'Cancelled')
        <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-1">Cancelled</span>
    @else
        <span class="badge rounded-pill bg-warning-subtle text-warning px-3 py-1">Scheduled</span>
    @endif
</td>
</tr>
@empty
<tr>
<td colspan="5" class="text-center text-muted py-4">No appointments scheduled yet.</td>
</tr>
@endforelse
</tbody>
</table>
</div>
</div>
@endsection