@extends('layouts.app')
@section('title', 'Payment History')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-credit-card me-2 text-primary"></i>Payment History</h5>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Service</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Paid At</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                    <tr>
                        <td>{{ $loop->iteration + ($payments->currentPage() - 1) * $payments->perPage() }}</td>
                        <td class="fw-semibold">{{ $payment->appointment->customer_name ?? '-' }}</td>
                        <td>{{ $payment->appointment->service->name ?? '-' }}</td>
                        <td>
                            @if($payment->appointment)
                                {{ \Carbon\Carbon::parse($payment->appointment->appointment_date)->format('M d, Y') }}
                            @endif
                        </td>
                        <td>₱{{ number_format($payment->amount, 2) }}</td>
                        <td>{{ $payment->payment_method ?? '—' }}</td>
                        <td>
                            @if($payment->status === 'paid')
                                <span class="badge bg-success">Paid</span>
                            @else
                                <span class="badge bg-danger">Unpaid</span>
                            @endif
                        </td>
                        <td>
                            {{ $payment->paid_at ? $payment->paid_at->format('M d, Y h:i A') : '—' }}
                        </td>
                        <td class="text-center">
                            <a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-outline-info me-1" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('payments.edit', $payment) }}" class="btn btn-sm btn-outline-warning" title="Update">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">No payment records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($payments->hasPages())
    <div class="card-footer bg-white">{{ $payments->links() }}</div>
    @endif
</div>
@endsection
