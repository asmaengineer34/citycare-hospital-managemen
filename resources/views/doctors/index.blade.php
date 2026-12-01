@extends('layouts.app')

@section('page_title', 'Doctors & Schedules')

@section('content')
<div class="row g-4">
<div class="col-lg-4">
<div class="bg-white border rounded-4 p-4">
<h6 class="fw-bold mb-1">Register Doctor</h6>
<p class="text-muted small mb-3">Creates a doctor login and assigns clinic hours.</p>

@if ($errors->any())
<div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('doctors.store') }}">
@csrf
<div class="mb-2">
<label class="form-label small fw-semibold">Doctor Full Name</label>
<input type="text" name="name" class="form-control" placeholder="e.g. Dr. David " required>
</div>

<div class="mb-2">
<label class="form-label small fw-semibold">Login Email</label>
<input type="email" name="email" class="form-control" placeholder="dokello@citycare.com" required>
</div>

<div class="mb-2">
<label class="form-label small fw-semibold">Initial Password</label>
<input type="password" name="password" class="form-control" placeholder="Min 6 characters" required>
</div>

<div class="mb-2">
<label class="form-label small fw-semibold">Department</label>
<select name="department_id" class="form-select" required>
<option value=""> Select Department </option>
@foreach($departments as $dept)
<option value="{{ $dept->id }}">{{ $dept->name }}</option>
@endforeach
</select>
</div>

<div class="mb-2">
<label class="form-label small fw-semibold">Specialization</label>
<input type="text" name="specialization" class="form-control">
</div>

<div class="row g-2 mb-2">
<div class="col-6">
<label class="form-label small fw-semibold">Phone</label>
<input type="text" name="phone" class="form-control">
</div>
<div class="col-6">
<label class="form-label small fw-semibold">Fee (UGX)</label>
<input type="number" name="consultation_fee" class="form-control">
</div>
</div>

<div class="row g-2 mb-3">
<div class="col-6">
<label class="form-label small fw-semibold">Working Days</label>
<input type="text" name="working_days" class="form-control">
</div>
<div class="col-6">
<label class="form-label small fw-semibold">Hours</label>
<input type="text" name="working_hours" class="form-control">
</div>
</div>

<button type="submit" class="btn btn-teal w-100 py-2 fw-semibold rounded-3">
Save Doctor
</button>
</form>
</div>
</div>

    <div class="col-lg-8">
        <div class="bg-white border rounded-4 p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <div>
                    <h6 class="fw-bold mb-0">Medical Staff Directory ({{ $doctors->count() }})</h6>
                    <span class="text-muted small">Doctors, consultation fees, and duty schedules</span>
                </div>

                <form method="GET" action="{{ route('doctors.index') }}" class="d-flex flex-wrap gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="width: 170px;" placeholder="Name or specialty...">
                    <select name="department_id" class="form-select form-select-sm" style="width: 155px;">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-success px-3">Filter</button>
                    @if(request('search') || request('department_id'))
                        <a href="{{ route('doctors.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    @endif
                </form>
            </div>


<div class="table-responsive">
<table class="table align-middle small mb-0">
<thead class="table-light">
<tr>
<th>Doctor</th>
<th>Department</th>
<th>Fee (UGX)</th>
<th>Schedule</th>
<th>Status</th>
<th class="text-end">Actions</th>
</tr>
</thead>
<tbody>
@forelse($doctors as $doc)
<tr>
<td>
<div class="fw-semibold text-dark">{{ $doc->user->name }}</div>
<div class="text-muted" style="font-size: 0.78rem;">{{ $doc->specialization }}</div>
</td>
<td>{{ $doc->department->name }}</td>
<td class="fw-semibold">{{ number_format($doc->consultation_fee) }}</td>
<td>
<div>{{ $doc->working_days }}</div>
<div class="text-muted" style="font-size: 0.75rem;">{{ $doc->working_hours }}</div>
</td>
<td>
<span class="badge rounded-pill px-3 py-1 {{ $doc->status === 'Available' ? 'bg-success-subtle text-teal' : 'bg-warning-subtle text-warning' }}">
{{ $doc->status }}
</span>
</td>
<td class="text-end text-nowrap">
<button class="btn btn-sm btn-outline-secondary rounded-2 me-1" data-bs-toggle="modal" data-bs-target="#editDoc{{ $doc->id }}">Edit</button>
<form method="POST" action="{{ route('doctors.destroy', $doc) }}" class="d-inline" onsubmit="return confirm('Remove this doctor?')">
@csrf
@method('DELETE')
<button type="submit" class="btn btn-sm btn-outline-danger rounded-2">Delete</button>
</form>
</td>
</tr>

<div class="modal fade" id="editDoc{{ $doc->id }}" tabindex="-1">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content rounded-4 border-0 p-2">
<form method="POST" action="{{ route('doctors.update', $doc) }}">
@csrf
@method('PUT')
<div class="modal-header border-0">
<h6 class="modal-title fw-bold">Edit {{ $doc->user->name }}</h6>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<div class="mb-2">
<label class="form-label small fw-semibold">Department</label>
<select name="department_id" class="form-select">
@foreach($departments as $dept)
    <option value="{{ $dept->id }}" {{ $doc->department_id == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
@endforeach
</select>
</div>
<div class="mb-2">
<label class="form-label small fw-semibold">Specialization</label>
<input type="text" name="specialization" value="{{ $doc->specialization }}" class="form-control" required>
</div>
<div class="row g-2 mb-2">
<div class="col-6">
<label class="form-label small fw-semibold">Phone</label>
<input type="text" name="phone" value="{{ $doc->phone }}" class="form-control">
</div>
<div class="col-6">
<label class="form-label small fw-semibold">Hours</label>
<input type="text" name="working_hours" value="{{ $doc->working_hours }}" class="form-control" required>
</div>
</div>
<div class="mb-2">
<label class="form-label small fw-semibold">Status</label>
<select name="status" class="form-select">
<option value="Available" {{ $doc->status === 'Available' ? 'selected' : '' }}>Available</option>
<option value="On Leave" {{ $doc->status === 'On Leave' ? 'selected' : '' }}>On Leave</option>
</select>
</div>
</div>
<div class="modal-footer border-0">
<button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancel</button>
<button type="submit" class="btn btn-teal rounded-3 px-4">Update</button>
</div>
</form>
</div>
</div>
</div>
@empty
<tr>
<td colspan="6" class="text-center text-muted py-4">No doctors registered yet. Add your first doctor on the left!</td>
</tr>
@endforelse
</tbody>
</table>
</div>
</div>
</div>
</div>
@endsection
