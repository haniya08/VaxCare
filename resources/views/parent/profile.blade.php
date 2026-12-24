@extends('layouts.parent')

@section('title', 'Edit Profile | VaxCare')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/parent-profile.css') }}">
@endpush

@section('content')

<div class="parent-profile-page">

    <div class="profile-page-heading">
        <div>
            <span class="profile-eyebrow">ACCOUNT SETTINGS</span>
            <h2>Edit Profile</h2>
            <p>Manage your personal information and account security.</p>
        </div>
        <a href="{{ url('/parent/dashboard') }}" class="profile-back-btn">
            <i class="bi bi-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="profile-alert success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('password_success'))
        <div class="profile-alert success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('password_success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="profile-alert error">
            <i class="bi bi-exclamation-circle-fill"></i>
            Please check the highlighted fields and try again.
        </div>
    @endif

    <div class="profile-layout">

        <!-- Personal Information -->
        <section class="profile-card personal-card">

            <div class="profile-card-heading">
                <div class="profile-heading-icon">
                    <i class="bi bi-person-circle"></i>
                </div>
                <div>
                    <h4>Personal Information</h4>
                    <p>Update your account details and profile photograph.</p>
                </div>
            </div>

            <form action="{{ url('/parent/profile') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="profile-upload-area">

                    <div class="profile-preview">
                        @if($parent && $parent->profile_image)
                            <img src="{{ asset('storage/' . $parent->profile_image) }}"
                                 alt="Profile Photograph">
                        @else
                            <span>{{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}</span>
                        @endif
                    </div>

                    <div class="profile-upload-info">
                        <h6>Profile Photograph</h6>
                        <p>Choose a photograph for your account.</p>
                        <input type="file"
                               name="profile_image"
                               class="profile-file-input"
                               accept="image/jpeg,image/png,image/webp">
                        <small>JPG, PNG or WEBP · Maximum 2 MB</small>

                        @error('profile_image')
                            <span class="profile-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="profile-divider"></div>

                <div class="profile-fields-grid">

                    <div class="profile-field">
                        <label>Full Name</label>
                        <input type="text" name="name"
                               value="{{ old('name', auth()->user()->name) }}"
                               placeholder="Enter your full name" required>
                        @error('name')
                            <span class="profile-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="profile-field">
                        <label>Email Address</label>
                        <input type="email" name="email"
                               value="{{ old('email', auth()->user()->email) }}"
                               placeholder="Enter your email" required>
                        @error('email')
                            <span class="profile-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="profile-field">
                        <label>Phone Number</label>
                        <input type="text" name="phone"
                               value="{{ old('phone', $parent->phone) }}"
                               placeholder="Enter your phone number">
                        @error('phone')
                            <span class="profile-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="profile-field full-width">
                        <label>Address</label>
                        <textarea name="address" rows="3"
                                  placeholder="Enter your residential address">{{ old('address', $parent->address) }}</textarea>
                        @error('address')
                            <span class="profile-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="profile-form-actions">
                    <button type="submit" class="profile-primary-btn">
                        <i class="bi bi-check2-circle"></i> Save Changes
                    </button>
                    <a href="{{ url('/parent/dashboard') }}" class="profile-cancel-btn">
                        Cancel
                    </a>
                </div>

            </form>
        </section>

        <!-- Password -->
        <section class="profile-card password-card">

            <div class="profile-card-heading">
                <div class="profile-heading-icon password-icon">
                    <i class="bi bi-shield-lock"></i>
                </div>
                <div>
                    <h4>Change Password</h4>
                    <p>Keep your account secure.</p>
                </div>
            </div>

            <form action="{{ url('/parent/profile/password') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="profile-field">
                    <label>Current Password</label>
                    <input type="password" name="current_password"
                           placeholder="Enter current password" required>
                    @error('current_password')
                        <span class="profile-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="profile-field">
                    <label>New Password</label>
                    <input type="password" name="password"
                           placeholder="Enter new password" required>
                    @error('password')
                        <span class="profile-field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="profile-field">
                    <label>Confirm New Password</label>
                    <input type="password" name="password_confirmation"
                           placeholder="Confirm new password" required>
                </div>

                <div class="password-note">
                    <i class="bi bi-info-circle"></i>
                    Your new password must contain at least 8 characters.
                </div>

                <button type="submit" class="profile-password-btn">
                    <i class="bi bi-lock"></i> Update Password
                </button>

            </form>
        </section>

    </div>
</div>

@endsection
