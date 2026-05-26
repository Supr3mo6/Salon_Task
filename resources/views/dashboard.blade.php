@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:#fce4ec;color:#e91e8c;">
                <i class="bi bi-stars"></i>
            </div>
            <div>
                <div class="stat-value">{{ $totalServices }}</div>
                <div class="stat-label">Total Services</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:#ede9fe;color:#7c3aed;">
                <i class="bi bi-calendar-check"></i>
            </div>
            <div>
                <div class="stat-value">{{ $totalAppointments }}</div>
                <div class="stat-label">Total Appointments</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:#dcfce7;color:#16a34a;">
                <i class="bi bi-cash-stack"></i>
            </div>
            <div>
                <div class="stat-value">₱{{ number_format($totalPaid, 2) }}</div>
                <div class="stat-label">Total Revenue</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:#fee2e2;color:#dc2626;">
                <i class="bi bi-exclamation-circle"></i>
            </div>
            <div>
                <div class="stat-value">{{ $totalUnpaid }}</div>
                <div class="stat-label">Unpaid Bookings</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-clock-history me-2" style="color:#e91e8c;"></i>Recent Appointments</h6>
        <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Service</th>
                        <th>Date & Time</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentAppointments as $appt)
                    <tr>
                        <td class="fw-semibold">{{ $appt->customer_name }}</td>
                        <td>{{ $appt->service->name ?? '-' }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($appt->appointment_date)->format('M d, Y') }}
                            <span class="text-muted">{{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') }}</span>
                        </td>
                        <td>₱{{ number_format($appt->payment->amount ?? 0, 2) }}</td>
                        <td>
                            @if($appt->payment && $appt->payment->status === 'paid')
                                <span class="badge bg-success">Paid</span>
                            @else
                                <span class="badge bg-danger">Unpaid</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No appointments yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
