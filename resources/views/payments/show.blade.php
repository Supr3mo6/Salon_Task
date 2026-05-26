@extends('layouts.app')
@section('title', 'Payment Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold"><i class="bi bi-receipt me-2 text-info"></i>Payment Details</h6>
                <div class="d-flex gap-2">
                    <a href="{{ route('payments.edit', $payment) }}" class="btn btn-sm btn-outline-warning">
                        <i class="bi bi-pencil me-1"></i>Update
                    </a>
                    <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
                </div>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Customer</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $payment->appointment->customer_name ?? '-' }}</dd>

                    <dt class="col-sm-4 text-muted">Contact</dt>
                    <dd class="col-sm-8">{{ $payment->appointment->customer_contact ?? '-' }}</dd>

                    <dt class="col-sm-4 text-muted">Service</dt>
                    <dd class="col-sm-8">{{ $payment->appointment->service->name ?? '-' }}</dd>

                    <dt class="col-sm-4 text-muted">Appointment Date</dt>
                    <dd class="col-sm-8">
                        @if($payment->appointment)
                            {{ \Carbon\Carbon::parse($payment->appointment->appointment_date)->format('F d, Y') }}
                            at {{ \Carbon\Carbon::parse($payment->appointment->appointment_time)->format('h:i A') }}
                        @endif
                    </dd>

                    <dt class="col-sm-4 text-muted">Amount</dt>
                    <dd class="col-sm-8 fw-bold fs-5">₱{{ number_format($payment->amount, 2) }}</dd>

                    <dt class="col-sm-4 text-muted">Payment Method</dt>
                    <dd class="col-sm-8">{{ $payment->payment_method ?? '—' }}</dd>

                    <dt class="col-sm-4 text-muted">Status</dt>
                    <dd class="col-sm-8">
                        @if($payment->status === 'paid')
                            <span class="badge bg-success fs-6">Paid</span>
                        @else
                            <span class="badge bg-danger fs-6">Unpaid</span>
                        @endif
                    </dd>

                    @if($payment->paid_at)
                    <dt class="col-sm-4 text-muted">Paid At</dt>
                    <dd class="col-sm-8">{{ $payment->paid_at->format('F d, Y h:i A') }}</dd>
                    @endif
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
