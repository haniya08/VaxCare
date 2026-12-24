
@extends('layouts.hospital')

@section('title', 'Hospital Profile | VaxCare')

@section('content')

<div class="container-fluid hospital-profile-page">

    {{-- Page Header --}}
    <div class="hospital-profile-header">
        <div>
            <span class="hospital-profile-eyebrow">ACCOUNT SETTINGS</span>
            <h2>Hospital Profile</h2>
            <p>Manage your hospital information and account security.</p>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Profile Information --}}
    <div class="hospital-profile-panel">

        <div class="hospital-profile-panel-heading">
            <div class="hospital-profile-heading-icon">
                <i class="bi bi-hospital"></i>
            </div>
            <div>
                <h4>Hospital Information</h4>
                <p>Update your registered hospital details.</p>
            </div>
        </div>

<form action="{{ route('hospital.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="hospital-profile-form-grid">
                <div class="mb-4">
    <label for="profile_image">Hospital Profile Image</label>

    @if($hospital->profile_image)
        <div class="mb-3">
            <img
                src="{{ asset('storage/' . $hospital->profile_image) }}"
                alt="Hospital Profile"
                width="110"
                height="110"
                style="object-fit: cover; border-radius: 12px;"
            >
        </div>
    @endif

    <input
        type="file"
        name="profile_image"
        id="profile_image"
        class="form-control"
        accept="image/jpeg,image/png,image/webp"
    >

    @error('profile_image')
        <div class="text-danger mt-1">{{ $message }}</div>
    @enderror

    <small class="text-muted">JPG, PNG or WEBP. Maximum size: 2 MB.</small>
</div>

                <div class="mb-3">
                    <label for="hospital_name">Hospital Name</label>
                    <input type="text" id="hospital_name" name="hospital_name"
                        value="{{ old('hospital_name', $hospital->hospital_name) }}"
                        class="form-control @error('hospital_name') is-invalid @enderror"
                        required>
                    @error('hospital_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email"
                        value="{{ old('email', $user->email) }}"
                        class="form-control @error('email') is-invalid @enderror"
                        required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="address">Hospital Address</label>
                    <input type="text" id="address" name="address"
                        value="{{ old('address', $hospital->address) }}"
                        class="form-control @error('address') is-invalid @enderror"
                        required>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="location">City / Location</label>
                    <input type="text" id="location" name="location"
                        value="{{ old('location', $hospital->location) }}"
                        class="form-control @error('location') is-invalid @enderror">
                    @error('location')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone"
                        value="{{ old('phone', $hospital->phone) }}"
                        class="form-control @error('phone') is-invalid @enderror">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="hospital-profile-actions">
                <button type="submit" class="hospital-save-btn">
                    <i class="bi bi-check2-circle"></i>
                    Save Changes
                </button>
            </div>

        </form>
    </div>

    {{-- Password Settings --}}
    <div class="hospital-profile-panel hospital-password-panel">

        <div class="hospital-profile-panel-heading">
            <div class="hospital-profile-heading-icon">
                <i class="bi bi-shield-lock"></i>
            </div>
            <div>
                <h4>Account Security</h4>
                <p>Change your password to keep your account secure.</p>
            </div>
        </div>

        <form action="{{ route('hospital.profile.password') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="hospital-profile-form-grid">

                <div class="mb-3">
                    <label for="current_password">Current Password</label>
                    <input type="password" id="current_password"
                        name="current_password"
                        class="form-control @error('current_password') is-invalid @enderror"
                        required>
                    @error('current_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password">New Password</label>
                    <input type="password" id="password" name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password_confirmation">Confirm New Password</label>
                    <input type="password" id="password_confirmation"
                        name="password_confirmation"
                        class="form-control" required>
                </div>

            </div>

            <div class="hospital-profile-actions">
                <button type="submit" class="hospital-save-btn">
                    <i class="bi bi-lock"></i>
                    Update Password
                </button>
            </div>

        </form>

    </div>

</div>

@endsection
