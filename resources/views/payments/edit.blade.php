@extends('layouts.app')
@section('title', 'Process Payment')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-semibold"><i class="bi bi-credit-card me-2 text-success"></i>Process Payment</h6>
            </div>
            <div class="card-body">
                {{-- Booking summary --}}
                <div class="alert alert-light border mb-4">
                    <div class="row">
                        <div class="col-sm-6">
                            <small class="text-muted d-block">Customer</small>
                            <strong>{{ $payment->appointment->customer_name ?? '-' }}</strong>
                        </div>
                        <div class="col-sm-6">
                            <small class="text-muted d-block">Service</small>
                            <strong>{{ $payment->appointment->service->name ?? '-' }}</strong>
                        </div>
                        <div class="col-sm-6 mt-2">
                            <small class="text-muted d-block">Date & Time</small>
                            @if($payment->appointment)
                                {{ \Carbon\Carbon::parse($payment->appointment->appointment_date)->format('M d, Y') }}
                                {{ \Carbon\Carbon::parse($payment->appointment->appointment_time)->format('h:i A') }}
                            @endif
                        </div>
                        <div class="col-sm-6 mt-2">
                            <small class="text-muted d-block">Amount Due</small>
                            <strong class="text-success fs-5">₱{{ number_format($payment->amount, 2) }}</strong>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('payments.update', $payment) }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Payment Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="unpaid" {{ old('status', $payment->status) === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                            <option value="paid"   {{ old('status', $payment->status) === 'paid'   ? 'selected' : '' }}>Paid</option>
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Payment Method</label>
                        <select name="payment_method" class="form-select">
                            <option value="">-- Select method --</option>
                            @foreach(['Cash', 'Credit Card', 'Debit Card', 'GCash', 'PayMaya', 'Bank Transfer'] as $method)
                                <option value="{{ $method }}"
                                    {{ old('payment_method', $payment->payment_method) === $method ? 'selected' : '' }}>
                                    {{ $method }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Save Payment</button>
                        <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
