@extends('layouts.admin')

@section('title', 'Service Request #' . $service->id)
@section('page_title', 'Service Request #' . $service->id)

@section('content')
<a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
    <i class="bi bi-arrow-left me-1"></i>Back
</a>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h5 class="fw-bold mb-2">{{ $service->title }}</h5>
                <p class="text-muted small mb-3">
                    Submitted by <strong>{{ $service->user->name }}</strong> on {{ $service->created_at->format('d M Y, h:i A') }}
                </p>
                <div class="bg-light rounded p-3">
                    <p class="mb-0">{{ $service->description }}</p>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Update Status & Reply</h6>
                <form method="POST" action="{{ route('admin.services.status', $service->id) }}">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Status</label>
                        <select name="status" class="form-select">
                            <option value="open"        {{ $service->status === 'open'        ? 'selected' : '' }}>Open</option>
                            <option value="in_progress" {{ $service->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="resolved"    {{ $service->status === 'resolved'    ? 'selected' : '' }}>Resolved</option>
                            <option value="closed"      {{ $service->status === 'closed'      ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Admin Note / Reply</label>
                        <textarea name="admin_note" class="form-control" rows="4"
                                  placeholder="Your response to the customer...">{{ $service->admin_note }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-warning fw-semibold">Save Update</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent fw-bold">Customer Info</div>
            <div class="card-body">
                <p class="fw-semibold mb-1">{{ $service->user->name }}</p>
                <p class="text-muted small mb-1">{{ $service->user->email }}</p>
                @if($service->user->profile?->phone)
                    <p class="text-muted small mb-0"><i class="bi bi-telephone me-1"></i>{{ $service->user->profile->phone }}</p>
                @endif
                <hr>
                <p class="text-muted small mb-1">Current Status:</p>
                <span class="badge bg-{{ $service->status_badge }} fs-6">{{ ucfirst(str_replace('_',' ', $service->status)) }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
