@extends('layouts.app')
@section('title', 'New Booking')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-semibold"><i class="bi bi-calendar-plus me-2 text-primary"></i>Create New Appointment</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('appointments.store') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Customer Name <span class="text-danger">*</span></label>
                            <input type="text" name="customer_name"
                                   class="form-control @error('customer_name') is-invalid @enderror"
                                   value="{{ old('customer_name') }}" placeholder="Full name">
                            @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Contact Info <span class="text-danger">*</span></label>
                            <input type="text" name="customer_contact"
                                   class="form-control @error('customer_contact') is-invalid @enderror"
                                   value="{{ old('customer_contact') }}" placeholder="Phone or email">
                            @error('customer_contact')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Service <span class="text-danger">*</span></label>
                        <select name="service_id" id="service_id"
                                class="form-select @error('service_id') is-invalid @enderror"
                                onchange="updatePrice(this)">
                            <option value="">-- Select a service --</option>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}"
                                        data-price="{{ $service->price }}"
                                        data-duration="{{ $service->duration }}"
                                        {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                    {{ $service->name }} — ₱{{ number_format($service->price, 2) }} ({{ $service->duration }})
                                </option>
                            @endforeach
                        </select>
                        @error('service_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div id="service-info" class="alert alert-info d-none mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Price: <strong id="info-price"></strong> &nbsp;|&nbsp; Duration: <strong id="info-duration"></strong>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Date <span class="text-danger">*</span></label>
                            <input type="date" name="appointment_date"
                                   class="form-control @error('appointment_date') is-invalid @enderror"
                                   value="{{ old('appointment_date') }}" min="{{ date('Y-m-d') }}">
                            @error('appointment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Time <span class="text-danger">*</span></label>
                            <input type="time" name="appointment_time"
                                   class="form-control @error('appointment_time') is-invalid @enderror"
                                   value="{{ old('appointment_time') }}">
                            @error('appointment_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" rows="2" class="form-control"
                                  placeholder="Any special requests or notes...">{{ old('notes') }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Book Appointment</button>
                        <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function updatePrice(select) {
    const option = select.options[select.selectedIndex];
    const infoBox = document.getElementById('service-info');
    if (option.value) {
        document.getElementById('info-price').textContent = '₱' + parseFloat(option.dataset.price).toFixed(2);
        document.getElementById('info-duration').textContent = option.dataset.duration;
        infoBox.classList.remove('d-none');
    } else {
        infoBox.classList.add('d-none');
    }
}
// Restore on page load if old value exists
window.addEventListener('DOMContentLoaded', () => {
    const sel = document.getElementById('service_id');
    if (sel.value) updatePrice(sel);
});
</script>
@endsection
