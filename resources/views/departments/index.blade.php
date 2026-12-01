@extends('layouts.app')

@section('page_title', 'Hospital Departments')

@section('content')
<div class="row g-4">
<div class="col-lg-4">
<div class="bg-white border rounded-4 p-4">
<h6 class="fw-bold mb-1">Add Department</h6>
<p class="text-muted small mb-4">Create a medical unit or clinic specialty.</p>

@if ($errors->any())
<div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('departments.store') }}">
@csrf
<div class="mb-3">
<label class="form-label small fw-semibold">Department Name</label>
<input type="text" name="name" class="form-control py-2" placeholder="e.g. Pediatrics" required>
</div>

<div class="mb-3">
<label class="form-label small fw-semibold">Description</label>
<textarea name="description" rows="3" class="form-control" placeholder="Brief summary of services offered..."></textarea>
</div>

<div class="mb-4">
<label class="form-label small fw-semibold">Status</label>
<select name="status" class="form-select py-2">
<option value="Active">Active</option>
<option value="Inactive">Inactive</option>
</select>
</div>

<button type="submit" class="btn btn-teal w-100 py-2 fw-semibold rounded-3">
Save Department
</button>
</form>
</div>
</div>

    <div class="col-lg-8">
        <div class="bg-white border rounded-4 p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <div>
                    <h6 class="fw-bold mb-0">Clinic Departments ({{ $departments->count() }})</h6>
                    <span class="text-muted small">Manage active hospital units</span>
                </div>

                <form method="GET" action="{{ route('departments.index') }}" class="d-flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="width: 180px;" placeholder="Search department...">
                    <button type="submit" class="btn btn-sm btn-success px-3">Search</button>
                    @if(request('search'))
                        <a href="{{ route('departments.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    @endif
                </form>
            </div>


<div class="table-responsive">
<table class="table align-middle small mb-0">
<thead class="table-light">
<tr>
    <th>Department</th>
    <th>Description</th>
    <th>Status</th>
    <th class="text-end">Actions</th>
</tr>
</thead>
<tbody>
@forelse($departments as $dept)
    <tr>
        <td class="fw-semibold text-dark">{{ $dept->name }}</td>
        <td class="text-muted">{{ Str::limit($dept->description, 50) ?: '—' }}</td>
        <td>
            <span class="badge rounded-pill px-3 py-1 {{ $dept->status === 'Active' ? 'bg-success-subtle text-teal' : 'bg-secondary-subtle text-secondary' }}">
                {{ $dept->status }}
            </span>
        </td>
        <td class="text-end text-nowrap">
            <button class="btn btn-sm btn-outline-secondary rounded-2 me-1" data-bs-toggle="modal" data-bs-target="#editDept{{ $dept->id }}">
                Edit
            </button>
            <form method="POST" action="{{ route('departments.destroy', $dept) }}" class="d-inline" onsubmit="return confirm('Delete this department?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger rounded-2">Delete</button>
            </form>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="4" class="text-center text-muted py-4">No departments added yet. Add your first one on the left!</td>
    </tr>
@endforelse
</tbody>
</table>
</div>
</div>
</div>
</div>

@foreach($departments as $dept)
<div class="modal fade" id="editDept{{ $dept->id }}" tabindex="-1">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content rounded-4 border-0 p-2">
<form method="POST" action="{{ route('departments.update', $dept) }}">
@csrf
@method('PUT')
<div class="modal-header border-0">
<h6 class="modal-title fw-bold">Edit {{ $dept->name }}</h6>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<div class="mb-3">
    <label class="form-label small fw-semibold">Department Name</label>
    <input type="text" name="name" value="{{ $dept->name }}" class="form-control" required>
</div>
<div class="mb-3">
    <label class="form-label small fw-semibold">Description</label>
    <textarea name="description" rows="3" class="form-control">{{ $dept->description }}</textarea>
</div>
<div class="mb-2">
    <label class="form-label small fw-semibold">Status</label>
    <select name="status" class="form-select">
        <option value="Active" {{ $dept->status === 'Active' ? 'selected' : '' }}>Active</option>
        <option value="Inactive" {{ $dept->status === 'Inactive' ? 'selected' : '' }}>Inactive</option>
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
@endforeach
@endsection
