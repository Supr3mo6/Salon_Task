@extends('layouts.app')
@section('title', 'Appointment Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold"><i class="bi bi-calendar-event me-2 text-info"></i>Appointment Details</h6>
                <div class="d-flex gap-2">
                    <a href="{{ route('appointments.edit', $appointment) }}" class="btn btn-sm btn-outline-warning">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
                </div>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Customer Name</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $appointment->customer_name }}</dd>

                    <dt class="col-sm-4 text-muted">Contact</dt>
                    <dd class="col-sm-8">{{ $appointment->customer_contact }}</dd>

                    <dt class="col-sm-4 text-muted">Service</dt>
                    <dd class="col-sm-8">{{ $appointment->service->name ?? '-' }}</dd>

                    <dt class="col-sm-4 text-muted">Date</dt>
                    <dd class="col-sm-8">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('F d, Y') }}</dd>

                    <dt class="col-sm-4 text-muted">Time</dt>
                    <dd class="col-sm-8">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}</dd>

                    <dt class="col-sm-4 text-muted">Price</dt>
                    <dd class="col-sm-8">₱{{ number_format($appointment->payment->amount ?? 0, 2) }}</dd>

                    <dt class="col-sm-4 text-muted">Payment Status</dt>
                    <dd class="col-sm-8">
                        @if($appointment->payment && $appointment->payment->status === 'paid')
                            <span class="badge bg-success">Paid</span>
                            @if($appointment->payment->paid_at)
                                <small class="text-muted ms-2">on {{ $appointment->payment->paid_at->format('M d, Y h:i A') }}</small>
                            @endif
                        @else
                            <span class="badge bg-danger">Unpaid</span>
                            @if($appointment->payment)
                                <a href="{{ route('payments.edit', $appointment->payment) }}" class="btn btn-sm btn-success ms-2">
                                    <i class="bi bi-credit-card me-1"></i>Process Payment
                                </a>
                            @endif
                        @endif
                    </dd>

                    @if($appointment->notes)
                    <dt class="col-sm-4 text-muted">Notes</dt>
                    <dd class="col-sm-8">{{ $appointment->notes }}</dd>
                    @endif
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
