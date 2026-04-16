@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <h3 class="fw-bold mb-4"><i class="bi bi-person-circle me-2"></i>My Profile</h3>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('account.profile.update') }}">
                        @csrf
                        @method('PUT')

                        <h5 class="fw-bold mb-3 text-warning">Account Information</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Display Name *</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $user->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Email Address *</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $user->email) }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <h5 class="fw-bold mb-3 text-warning">Personal Details</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">First Name</label>
                                <input type="text" name="first_name" class="form-control"
                                       value="{{ old('first_name', $user->profile?->first_name) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Last Name</label>
                                <input type="text" name="last_name" class="form-control"
                                       value="{{ old('last_name', $user->profile?->last_name) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Phone Number</label>
                                <input type="tel" name="phone" class="form-control"
                                       value="{{ old('phone', $user->profile?->phone) }}"
                                       placeholder="+8801XXXXXXXXX">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">City</label>
                                <input type="text" name="city" class="form-control"
                                       value="{{ old('city', $user->profile?->city) }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold small">Address</label>
                                <textarea name="address" class="form-control" rows="2">{{ old('address', $user->profile?->address) }}</textarea>
                            </div>
                        </div>

                        <h5 class="fw-bold mb-3 text-warning">Change Password</h5>
                        <p class="text-muted small mb-3">Leave blank to keep your current password.</p>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">New Password</label>
                                <input type="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Min. 8 characters">
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Confirm New Password</label>
                                <input type="password" name="password_confirmation" class="form-control"
                                       placeholder="Repeat new password">
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-warning fw-semibold px-4">
                                <i class="bi bi-check2 me-2"></i>Save Changes
                            </button>
                            <a href="{{ route('account.orders') }}" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-bag me-2"></i>My Orders
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
