@extends('layouts.admin')

@section('title', 'Service Requests')
@section('page_title', 'Service Requests')

@section('content')

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <select name="status" class="form-select form-select-sm">
            <option value="">All Statuses</option>
            <option value="open"        {{ request('status') === 'open'        ? 'selected' : '' }}>Open</option>
            <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
            <option value="resolved"    {{ request('status') === 'resolved'    ? 'selected' : '' }}>Resolved</option>
            <option value="closed"      {{ request('status') === 'closed'      ? 'selected' : '' }}>Closed</option>
        </select>
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-sm btn-dark">Filter</button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $service)
                    <tr>
                        <td>{{ $service->id }}</td>
                        <td>{{ $service->user->name }}</td>
                        <td>{{ Str::limit($service->title, 50) }}</td>
                        <td><span class="badge bg-{{ $service->status_badge }}">{{ ucfirst(str_replace('_', ' ', $service->status)) }}</span></td>
                        <td class="small text-muted">{{ $service->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('admin.services.show', $service->id) }}" class="btn btn-sm btn-outline-dark">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No service requests.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($services->hasPages())
    <div class="card-footer bg-transparent">
        {{ $services->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
