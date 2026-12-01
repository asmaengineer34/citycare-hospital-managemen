@extends('layouts.app')

@section('page_title', 'Appointments & Consultations')

@section('content')
<div class="row g-4">
@if(in_array(Auth::user()->role, ['admin', 'receptionist']))
<div class="col-lg-4">
<div class="bg-white border rounded-4 p-4">
<h6 class="fw-bold mb-1">Book Appointment & Triage Vitals</h6>
<p class="text-muted small mb-3">Live AJAX checks doctor slots automatically as you select a doctor & date.</p>

@if ($errors->any())
<div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('appointments.store') }}">
@csrf
<div class="mb-2">
<label class="form-label small fw-semibold">Select Patient</label>
<select name="patient_id" class="form-select py-2" required>
<option value=""> Choose Patient</option>
@foreach($patients as $patient)
<option value="{{ $patient->id }}">{{ $patient->patient_code }} — {{ $patient->full_name }}</option>
@endforeach
</select>
</div>

<div class="mb-2">
<label class="form-label small fw-semibold">Select Doctor</label>
<select name="doctor_id" id="doctorSelect" class="form-select py-2" required>
<option value="">Choose Doctor</option>
@foreach($doctors as $doc)
<option value="{{ $doc->id }}">
{{ $doc->user->name }} ({{ $doc->department->name }} • {{ $doc->working_days }})
</option>
@endforeach
</select>
</div>

<div class="row g-2 mb-2">
<div class="col-6">
<label class="form-label small fw-semibold">Date</label>
<input type="date" name="appointment_date" id="dateSelect" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" class="form-control py-2" required>
</div>
<div class="col-6">
<label class="form-label small fw-semibold">Time Slot</label>
<select name="time_slot" id="slotSelect" class="form-select py-2" required>
<option value="08:00 AM">08:00 AM</option>
<option value="09:00 AM">09:00 AM</option>
<option value="10:00 AM">10:00 AM</option>
<option value="11:00 AM">11:00 AM</option>
<option value="12:00 PM">12:00 PM</option>
<option value="02:00 PM">02:00 PM</option>
<option value="03:00 PM">03:00 PM</option>
<option value="04:00 PM">04:00 PM</option>
</select>
</div>
</div>

<div id="availabilityStatus" class="small mb-2 text-muted">Select a doctor & date to check live slot availability.</div>

<div class="mb-2">
<label class="form-label small fw-semibold">Visit Reason / Symptoms</label>
<input type="text" name="reason" class="form-control py-2" placeholder="e.g. Fever & headache">
</div>

<div class="border-top pt-2 mt-2 mb-3">
<div class="small fw-semibold text-success mb-2">Nurse / Triage Vitals (Optional)</div>
<div class="row g-2">
<div class="col-6">
<input type="text" name="blood_pressure" class="form-control form-control-sm" placeholder="BP (e.g. 120/80)">
</div>
<div class="col-6">
<input type="text" name="temperature" class="form-control form-control-sm" placeholder="Temp (e.g. 37.5°C)">
</div>
<div class="col-6">
<input type="text" name="pulse" class="form-control form-control-sm" placeholder="Pulse (e.g. 78 bpm)">
</div>
<div class="col-6">
<input type="text" name="weight" class="form-control form-control-sm" placeholder="Weight (e.g. 65 kg)">
</div>
</div>
</div>

<button type="submit" class="btn btn-success w-100 py-2 fw-semibold rounded-3">
Confirm Booking
</button>
</form>
</div>
</div>
@endif

<div class="{{ in_array(Auth::user()->role, ['admin', 'receptionist']) ? 'col-lg-8' : 'col-12' }}">
<div class="bg-white border rounded-4 p-4">
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
<div>
    <h6 class="fw-bold mb-0">Clinic Appointments ({{ $appointments->total() }})</h6>
    <span class="text-muted small">Vitals, consultations, and prescription records</span>
</div>

@if(Auth::user()->role !== 'patient')
    <form method="GET" action="{{ route('appointments.index') }}" class="d-flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="width: 170px;" placeholder="Patient name/ID...">
        <input type="date" name="date" value="{{ request('date') }}" class="form-control form-control-sm" style="width: 145px;">
        <button type="submit" class="btn btn-sm btn-success px-3">Filter</button>
        @if(request('search') || request('date'))
            <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
        @endif
    </form>
@endif
</div>



<div class="table-responsive">
<table class="table align-middle small mb-3">
<thead class="table-light">
<tr>
<th>Patient</th>
<th>Doctor</th>
<th>Date & Slot</th>
<th>Vitals</th>
<th>Status</th>
<th class="text-end">Actions</th>
</tr>
</thead>
<tbody>
@forelse($appointments as $appt)
<tr>
<td>
<div class="fw-bold text-success">{{ $appt->patient->patient_code }}</div>
<div class="fw-semibold text-dark">{{ $appt->patient->full_name }}</div>
</td>
<td>
<div class="fw-semibold">{{ $appt->doctor->user->name }}</div>
<div class="text-muted" style="font-size: 0.75rem;">{{ $appt->doctor->department->name }}</div>
</td>
<td>
<div>{{ $appt->appointment_date }}</div>
<span class="badge bg-light text-dark border">{{ $appt->time_slot }}</span>
</td>
<td style="font-size: 0.75rem;">
@if($appt->blood_pressure || $appt->temperature)
<div>BP: <strong>{{ $appt->blood_pressure ?: '—' }}</strong></div>
<div>Temp: <strong>{{ $appt->temperature ?: '—' }}</strong></div>
@else
<span class="text-muted">Not recorded</span>
@endif
</td>
<td>
@if($appt->status === 'Completed')
<span class="badge rounded-pill bg-success-subtle text-success px-3 py-1">Completed</span>
@elseif($appt->status === 'Cancelled')
<span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-1">Cancelled</span>
@else
<span class="badge rounded-pill bg-warning-subtle text-warning px-3 py-1">Scheduled</span>
@endif
</td>
<td class="text-end text-nowrap">
@if(Auth::user()->role !== 'cashier')
<button class="btn btn-sm btn-outline-secondary rounded-2 me-1" data-bs-toggle="modal" data-bs-target="#consultModal{{ $appt->id }}">
    {{ Auth::user()->role === 'patient' ? 'View Notes' : 'Vitals / Consult' }}
</button>
@else
<span class="badge bg-light text-muted border">Billing View</span>
@endif

@if(in_array(Auth::user()->role, ['admin', 'receptionist']))
<form method="POST" action="{{ route('appointments.destroy', $appt) }}" class="d-inline" onsubmit="return confirm('Remove this appointment?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-outline-danger rounded-2">Delete</button>
</form>
@endif
</td>

</tr>
@empty
<tr>
<td colspan="6" class="text-center text-muted py-4">No appointments found.</td>
</tr>
@endforelse
</tbody>
</table>
</div>
<div>{{ $appointments->links('pagination::bootstrap-5') }}</div>
</div>
</div>
</div>

@foreach($appointments as $appt)
<div class="modal fade" id="consultModal{{ $appt->id }}" tabindex="-1">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content rounded-4 border-0 p-2">
<form method="POST" action="{{ route('appointments.update', $appt) }}">
@csrf
@method('PUT')
<div class="modal-header border-0">
<h6 class="modal-title fw-bold">{{ $appt->patient->full_name }} ({{ $appt->patient->patient_code }})</h6>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<div class="bg-light rounded-3 p-2 px-3 mb-3 small">
<strong>Visit Reason:</strong> {{ $appt->reason ?: 'General consultation' }}
</div>

<div class="row g-2 mb-3">
<div class="col-3">
<label class="form-label small fw-semibold">BP</label>
<input type="text" name="blood_pressure" value="{{ $appt->blood_pressure }}" class="form-control form-control-sm" {{ Auth::user()->role === 'patient' ? 'readonly' : '' }}>
</div>
<div class="col-3">
<label class="form-label small fw-semibold">Temp</label>
<input type="text" name="temperature" value="{{ $appt->temperature }}" class="form-control form-control-sm" {{ Auth::user()->role === 'patient' ? 'readonly' : '' }}>
</div>
<div class="col-3">
<label class="form-label small fw-semibold">Pulse</label>
<input type="text" name="pulse" value="{{ $appt->pulse }}" class="form-control form-control-sm" {{ Auth::user()->role === 'patient' ? 'readonly' : '' }}>
</div>
<div class="col-3">
<label class="form-label small fw-semibold">Weight</label>
<input type="text" name="weight" value="{{ $appt->weight }}" class="form-control form-control-sm" {{ Auth::user()->role === 'patient' ? 'readonly' : '' }}>
</div>
</div>

<div class="mb-3">
<label class="form-label small fw-semibold">Doctor Diagnosis & Prescription Notes</label>
<textarea name="doctor_notes" rows="4" class="form-control" {{ Auth::user()->role === 'patient' ? 'readonly' : '' }} placeholder="Clinical observations, diagnosis, and prescribed medication...">{{ $appt->doctor_notes }}</textarea>
</div>

@if(Auth::user()->role !== 'patient')
<div class="mb-2">
<label class="form-label small fw-semibold">Appointment Status</label>
<select name="status" class="form-select">
<option value="Scheduled" {{ $appt->status === 'Scheduled' ? 'selected' : '' }}>Scheduled</option>
<option value="Completed" {{ $appt->status === 'Completed' ? 'selected' : '' }}>Completed</option>
<option value="Cancelled" {{ $appt->status === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
</select>
</div>
@endif
</div>
<div class="modal-footer border-0">
<button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Close</button>
@if(Auth::user()->role !== 'patient')
<button type="submit" class="btn btn-success rounded-3 px-4">Save Record</button>
@endif
</div>
</form>
</div>
</div>
</div>
@endforeach

<script>
const doctorSelect = document.getElementById('doctorSelect');
const dateSelect = document.getElementById('dateSelect');
const slotSelect = document.getElementById('slotSelect');
const statusBox = document.getElementById('availabilityStatus');

function checkLiveAvailability() {
if (!doctorSelect || !doctorSelect.value || !dateSelect.value) return;

fetch(`{{ route('appointments.bookedSlots') }}?doctor_id=${doctorSelect.value}&date=${dateSelect.value}`)
.then(res => res.json())
.then(data => {
const booked = data.booked_slots || [];
let openCount = 0;

Array.from(slotSelect.options).forEach(opt => {
const baseTime = opt.value;
if (booked.includes(baseTime)) {
opt.disabled = true;
opt.textContent = `${baseTime} (Booked)`;
} else {
opt.disabled = false;
opt.textContent = `${baseTime} (Available)`;
openCount++;
}
});

statusBox.innerHTML = `<span class="text-success fw-semibold">${openCount} slot(s) available</span> • ${booked.length} already booked on ${dateSelect.value}`;
});
}

if (doctorSelect && dateSelect) {
doctorSelect.addEventListener('change', checkLiveAvailability);
dateSelect.addEventListener('change', checkLiveAvailability);
}
</script>
@endsection
