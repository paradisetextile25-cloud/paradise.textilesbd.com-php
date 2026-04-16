@extends('layouts.app')

@section('title', 'Service Request')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <h3 class="fw-bold mb-4"><i class="bi bi-headset me-2"></i>Submit a Service Request</h3>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <p class="text-muted mb-4">Have a custom order request, bulk inquiry, or need help? Fill out the form below and our team will get back to you.</p>

                    <form method="POST" action="{{ route('services.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Request Title *</label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title') }}" placeholder="e.g. Bulk order for 500 sarees" required>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Description *</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                      rows="6" placeholder="Describe your requirement in detail — quantity, type, budget, timeline, etc."
                                      required>{{ old('description') }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <button type="submit" class="btn btn-warning fw-semibold px-5">
                            <i class="bi bi-send me-2"></i>Submit Request
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
