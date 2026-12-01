@extends('layouts.app')

@section('page_title', 'Patient Records')

@section('content')
<div class="row g-4">
@if(in_array(Auth::user()->role, ['admin', 'receptionist']))
<div class="col-lg-4">
<div class="bg-white border rounded-4 p-4">
<h6 class="fw-bold mb-1">Register Patient</h6>
<p class="text-muted small mb-3">Auto-generates a CityCare Patient ID (CC-2026-XXXX).</p>

@if ($errors->any())
<div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('patients.store') }}">
@csrf
<div class="mb-2">
<label class="form-label small fw-semibold">Full Name</label>
<input type="text" name="full_name" class="form-control py-2" placeholder="e.g. Sarah Namukasa" required>
</div>

<div class="row g-2 mb-2">
<div class="col-6">
<label class="form-label small fw-semibold">Gender</label>
<select name="gender" class="form-select py-2" required>
<option value="Female">Female</option>
<option value="Male">Male</option>
</select>
</div>
<div class="col-6">
<label class="form-label small fw-semibold">Blood Group</label>
<select name="blood_group" class="form-select py-2">
<option value="">Unknown</option>
<option value="O+">O+</option>
<option value="O-">O-</option>
<option value="A+">A+</option>
<option value="B+">B+</option>
<option value="AB+">AB+</option>
</select>
</div>
</div>

<div class="row g-2 mb-2">
<div class="col-6">
<label class="form-label small fw-semibold">Date of Birth</label>
<input type="date" name="date_of_birth" class="form-control py-2">
</div>
<div class="col-6">
<label class="form-label small fw-semibold">Phone</label>
<input type="text" name="phone" class="form-control py-2" placeholder="0772..." required>
</div>
</div>

<div class="mb-2">
<label class="form-label small fw-semibold">Email (For Receipts)</label>
<input type="email" name="email" class="form-control py-2" placeholder="patient@gmail.com">
</div>

<div class="mb-3">
<label class="form-label small fw-semibold">Address</label>
<input type="text" name="address" class="form-control py-2" placeholder="e.g. Ntinda, Kampala">
</div>

<button type="submit" class="btn btn-success w-100 py-2 fw-semibold rounded-3">
Register Patient
</button>
</form>
</div>
</div>
@endif

<div class="{{ in_array(Auth::user()->role, ['admin', 'receptionist']) ? 'col-lg-8' : 'col-12' }}">
<div class="bg-white border rounded-4 p-4">
<div class="d-flex justify-content-between align-items-center mb-3 gap-2">
<div>
<h6 class="fw-bold mb-0">Registered Patients ({{ $patients->total() }})</h6>
<span class="text-muted small">Search by name, ID, or phone</span>
</div>
<form method="GET" action="{{ route('patients.index') }}" class="d-flex gap-2">
<input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search ID or name...">
<button type="submit" class="btn btn-sm btn-success px-3">Search</button>
</form>
</div>

<div class="table-responsive">
<table class="table align-middle small mb-0">
<thead class="table-light">
<tr>
<th>Patient ID</th>
<th>Name</th>
<th>Gender / Blood</th>
<th>Phone</th>
<th>Address</th>
<th class="text-end">Actions</th>
</tr>
</thead>
<tbody>
@forelse($patients as $patient)
<tr>
<td class="fw-bold text-success">{{ $patient->patient_code }}</td>
<td>
<div class="fw-semibold text-dark">{{ $patient->full_name }}</div>
<div class="text-muted" style="font-size: 0.75rem;">{{ $patient->email ?: 'No email' }}</div>
</td>
<td>{{ $patient->gender }} • <strong>{{ $patient->blood_group ?: '—' }}</strong></td>
<td>{{ $patient->phone }}</td>
<td class="text-muted">{{ $patient->address ?: '—' }}</td>
<td class="text-end text-nowrap">
@if(in_array(Auth::user()->role, ['admin', 'receptionist']))
<button class="btn btn-sm btn-outline-secondary rounded-2 me-1" data-bs-toggle="modal" data-bs-target="#editPat{{ $patient->id }}">Edit</button>
<form method="POST" action="{{ route('patients.destroy', $patient) }}" class="d-inline" onsubmit="return confirm('Delete this patient?')">
@csrf
@method('DELETE')
<button type="submit" class="btn btn-sm btn-outline-danger rounded-2">Delete</button>
</form>
@else
<span class="badge bg-light text-muted border">View Only</span>
@endif
</td>
</tr>
@empty
<tr>
<td colspan="6" class="text-center text-muted py-4">No patients registered yet.</td>
</tr>
@endforelse
</tbody>
</table>
</div>
<div class="mt-3">{{ $patients->links('pagination::bootstrap-5') }}</div>

</div>
</div>
</div>

@if(in_array(Auth::user()->role, ['admin', 'receptionist']))
@foreach($patients as $patient)
<div class="modal fade" id="editPat{{ $patient->id }}" tabindex="-1">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content rounded-4 border-0 p-2">
<form method="POST" action="{{ route('patients.update', $patient) }}">
@csrf
@method('PUT')
<div class="modal-header border-0">
<h6 class="modal-title fw-bold">Edit {{ $patient->patient_code }}</h6>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<div class="mb-2">
<label class="form-label small fw-semibold">Full Name</label>
<input type="text" name="full_name" value="{{ $patient->full_name }}" class="form-control" required>
</div>
<div class="row g-2 mb-2">
<div class="col-6">
<label class="form-label small fw-semibold">Gender</label>
<select name="gender" class="form-select">
<option value="Female" {{ $patient->gender === 'Female' ? 'selected' : '' }}>Female</option>
<option value="Male" {{ $patient->gender === 'Male' ? 'selected' : '' }}>Male</option>
</select>
</div>
<div class="col-6">
<label class="form-label small fw-semibold">Blood Group</label>
<input type="text" name="blood_group" value="{{ $patient->blood_group }}" class="form-control">
</div>
</div>
<div class="row g-2 mb-2">
<div class="col-6">
<label class="form-label small fw-semibold">Date of Birth</label>
<input type="date" name="date_of_birth" value="{{ $patient->date_of_birth }}" class="form-control">
</div>
<div class="col-6">
<label class="form-label small fw-semibold">Phone</label>
<input type="text" name="phone" value="{{ $patient->phone }}" class="form-control" required>
</div>
</div>
<div class="mb-2">
<label class="form-label small fw-semibold">Email</label>
 <input type="email" name="email" value="{{ $patient->email }}" class="form-control">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold">Address</label>
                                <input type="text" name="address" value="{{ $patient->address }}" class="form-control">
                            </div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success rounded-3 px-4">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endif
@endsection