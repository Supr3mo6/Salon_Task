@extends('layouts.app')
@section('title', 'Services')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-stars me-2 text-primary"></i>Salon Services</h5>
    <a href="{{ route('services.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Add Service
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Service Name</th>
                        <th>Price</th>
                        <th>Duration</th>
                        <th>Description</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $service)
                    <tr>
                        <td>{{ $loop->iteration + ($services->currentPage() - 1) * $services->perPage() }}</td>
                        <td class="fw-semibold">{{ $service->name }}</td>
                        <td>₱{{ number_format($service->price, 2) }}</td>
                        <td><span class="badge bg-secondary">{{ $service->duration }}</span></td>
                        <td class="text-muted small">{{ Str::limit($service->description, 60) }}</td>
                        <td class="text-center">
                            <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-outline-warning me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('services.destroy', $service) }}" class="d-inline"
                                  onsubmit="return confirm('Delete this service?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No services found. Add one!</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($services->hasPages())
    <div class="card-footer bg-white">{{ $services->links() }}</div>
    @endif
</div>
@endsection
