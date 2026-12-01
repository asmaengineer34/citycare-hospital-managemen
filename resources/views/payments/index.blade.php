@extends('layouts.app')

@section('page_title', 'Billing & Payments')

@section('content')
<div class="row g-4">
@if(in_array(Auth::user()->role, ['admin', 'cashier']))
<div class="col-lg-4">
<div class="bg-white border rounded-4 p-4">
<h6 class="fw-bold mb-1">Generate Patient Invoice</h6>
<p class="text-muted small mb-3">Auto-pulls doctor's consultation fee in UGX.</p>

@if ($errors->any())
<div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('payments.store') }}">
@csrf
<div class="mb-2">
<label class="form-label small fw-semibold">Select Unbilled Appointment</label>
<select name="appointment_id" class="form-select py-2" required>
    <option value="">Choose Visit</option>
    @foreach($unbilledAppointments as $appt)
        <option value="{{ $appt->id }}">
            {{ $appt->patient->patient_code }} — {{ $appt->patient->full_name }} ({{ $appt->doctor->user->name }} • UGX {{ number_format($appt->doctor->consultation_fee) }})
        </option>
    @endforeach
</select>
</div>

<div class="mb-2">
<label class="form-label small fw-semibold">Extra Lab / Pharmacy Charges (UGX)</label>
<input type="number" name="extra_charges" value="0" min="0" class="form-control py-2">
</div>

<div class="row g-2 mb-3">
<div class="col-6">
    <label class="form-label small fw-semibold">Payment Method</label>
    <select name="payment_method" class="form-select py-2">
        <option value="Cash">Cash</option>
        <option value="Mobile Money">Mobile Money</option>
        <option value="Card">Card</option>
        <option value="Pesapal">Pesapal</option>
    </select>
</div>
<div class="col-6">
    <label class="form-label small fw-semibold">Payment Status</label>
    <select name="status" class="form-select py-2">
        <option value="Pending">Pending</option>
        <option value="Paid">Paid</option>
    </select>
</div>
</div>

<button type="submit" class="btn btn-success w-100 py-2 fw-semibold rounded-3">
Create Invoice
</button>
</form>
</div>
</div>
@endif

<div class="{{ in_array(Auth::user()->role, ['admin', 'cashier']) ? 'col-lg-8' : 'col-12' }}">
<div class="bg-white border rounded-4 p-4">
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
<div>
<h6 class="fw-bold mb-0">Invoices & Receipts ({{ $payments->total() }})</h6>
@if(in_array(Auth::user()->role, ['admin', 'cashier']))
    <span class="text-success small fw-semibold">Total Collected: UGX {{ number_format($totalCollected) }}</span>
@endif
</div>

@if(Auth::user()->role !== 'patient')
<form method="GET" action="{{ route('payments.index') }}" class="d-flex gap-2">
    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Invoice # or patient...">
    <button type="submit" class="btn btn-sm btn-success px-3">Search</button>
</form>
@endif
</div>

<div class="table-responsive">
<table class="table align-middle small mb-0">
<thead class="table-light">
    <tr>
        <th>Invoice #</th>
        <th>Patient</th>
        <th>Amount (UGX)</th>
        <th>Method</th>
        <th>Status</th>
        <th class="text-end">Actions</th>
    </tr>
</thead>
<tbody>
    @forelse($payments as $pay)
        <tr>
            <td class="fw-bold text-success">{{ $pay->invoice_number }}</td>
            <td>
                <div class="fw-semibold text-dark">{{ $pay->patient->full_name }}</div>
                <div class="text-muted" style="font-size: 0.75rem;">{{ $pay->patient->patient_code }}</div>
            </td>
            <td class="fw-bold">{{ number_format($pay->amount) }}</td>
            <td>{{ $pay->payment_method }}</td>
            <td>
                <span class="badge rounded-pill px-3 py-1 {{ $pay->status === 'Paid' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }}">
                    {{ $pay->status }}
                </span>
            </td>
            <td class="text-end text-nowrap">
                @if($pay->status === 'Pending')
                    <button type="button" class="btn btn-sm btn-warning text-dark fw-semibold rounded-2 me-1" data-bs-toggle="modal" data-bs-target="#pesapalModal{{ $pay->id }}">
                        Pay via Pesapal
                    </button>
                @endif

                <button class="btn btn-sm btn-outline-success rounded-2 me-1" data-bs-toggle="modal" data-bs-target="#receiptModal{{ $pay->id }}">
                    Receipt
                </button>

                @if(in_array(Auth::user()->role, ['admin', 'cashier']))
                    <button class="btn btn-sm btn-outline-secondary rounded-2" data-bs-toggle="modal" data-bs-target="#editPayModal{{ $pay->id }}">
                        Edit
                    </button>
                @endif
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center text-muted py-4">No invoices recorded yet.</td>
        </tr>
    @endforelse
</tbody>
</table>
</div>

<div class="mt-3">{{ $payments->links('pagination::bootstrap-5') }}</div>
</div>
</div>
</div>

@foreach($payments as $pay)
<!-- PESAPAL MOBILE MONEY & CARD CHECKOUT MODAL -->
@if($pay->status === 'Pending')
<div class="modal fade" id="pesapalModal{{ $pay->id }}" tabindex="-1">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content rounded-4 border-0 p-2">
<form method="POST" action="{{ route('payments.pesapal.pay', $pay) }}">
@csrf
<div class="modal-header border-0 pb-1">
    <div>
        <h6 class="modal-title fw-bold text-dark mb-0">Pesapal Secure Checkout (UGX)</h6>
        <span class="text-muted small">Invoice {{ $pay->invoice_number }} • {{ $pay->patient->full_name }}</span>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body small">
    <div class="bg-success-subtle text-success rounded-3 p-3 d-flex justify-content-between align-items-center mb-3">
        <span class="fw-semibold">Amount to Pay:</span>
        <strong class="fs-5">UGX {{ number_format($pay->amount) }}</strong>
    </div>

    <div class="mb-2">
        <label class="form-label fw-semibold">Select Payment Network / Method</label>
        <select name="channel" class="form-select py-2" required>
            <option value="MTN Mobile Money">MTN Mobile Money (Uganda)</option>
            <option value="Airtel Money">Airtel Money (Uganda)</option>
            <option value="Visa / Mastercard">Visa / Mastercard</option>
        </select>
    </div>

    <div class="mb-2">
        <label class="form-label fw-semibold">Mobile Money Phone / Card Number</label>
        <input type="text" name="account_number" value="{{ $pay->patient->phone }}" class="form-control py-2" placeholder="e.g. 0772123456 or 4111 **** **** 1111" required>
    </div>

    <div class="mb-2">
        <label class="form-label fw-semibold">Account Holder Name</label>
        <input type="text" name="account_name" value="{{ $pay->patient->full_name }}" class="form-control py-2" required>
    </div>

    <div class="text-muted mt-2" style="font-size: 0.75rem;">
  <i class="fas fa-lock text-success me-1"></i> Powered by Pesapal v3 API • Automated email receipt sent upon confirmation.
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success rounded-3 px-4 fw-semibold">
                            Confirm & Pay UGX {{ number_format($pay->amount) }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    <div class="modal fade" id="receiptModal{{ $pay->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 p-3">
                <div class="modal-header border-0 pb-0">
                    <h6 class="modal-title fw-bold text-success">CityCare Medical Centre — Receipt</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body small">
                    <div class="border rounded-3 p-3 bg-light mb-3">
                        <div class="d-flex justify-content-between mb-1"><span>Invoice Number:</span><strong>{{ $pay->invoice_number }}</strong></div>
                        <div class="d-flex justify-content-between mb-1"><span>Patient:</span><strong>{{ $pay->patient->full_name }} ({{ $pay->patient->patient_code }})</strong></div>
                        <div class="d-flex justify-content-between mb-1"><span>Doctor:</span><strong>{{ $pay->appointment->doctor->user->name }}</strong></div>
                        <div class="d-flex justify-content-between mb-1"><span>Purpose of Payment:</span><strong>Consultation Fee ({{ $pay->appointment->doctor->department->name }}){{ $pay->appointment->reason ? ' — ' . $pay->appointment->reason : '' }}</strong></div>
                        <div class="d-flex justify-content-between mb-1"><span>Payment Method:</span><strong>{{ $pay->payment_method }}</strong></div>
                        <div class="d-flex justify-content-between mb-1"><span>Status:</span><strong>{{ $pay->status }}</strong></div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between fs-6"><span>Total Paid:</span><strong class="text-success">UGX {{ number_format($pay->amount) }}</strong></div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Close</button>
                    <button type="button" onclick="window.print()" class="btn btn-success rounded-3 px-4">Print Receipt</button>
                </div>
            </div>
        </div>
    </div>

    @if(in_array(Auth::user()->role, ['admin', 'cashier']))
    <div class="modal fade" id="editPayModal{{ $pay->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 p-2">
                <form method="POST" action="{{ route('payments.update', $pay) }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-header border-0">
                        <h6 class="modal-title fw-bold">Update {{ $pay->invoice_number }}</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Payment Method</label>
                            <select name="payment_method" class="form-select">
                                <option value="Cash" {{ $pay->payment_method === 'Cash' ? 'selected' : '' }}>Cash</option>
                                <option value="Mobile Money" {{ $pay->payment_method === 'Mobile Money' ? 'selected' : '' }}>Mobile Money</option>
                                <option value="Card" {{ $pay->payment_method === 'Card' ? 'selected' : '' }}>Card</option>
                                <option value="Pesapal" {{ $pay->payment_method === 'Pesapal' ? 'selected' : '' }}>Pesapal</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                <option value="Paid" {{ $pay->status === 'Paid' ? 'selected' : '' }}>Paid</option>
                                <option value="Pending" {{ $pay->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success rounded-3 px-4">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
@endforeach
@endsection
