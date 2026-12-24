<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile | VaxCare</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
<div class="admin-shell">
    @include('layouts.admin-sidebar')

    <div class="admin-main">
        @include('layouts.admin-header')

        <main class="admin-profile-page hospital-profile-page">
            <div class="hospital-profile-header">
                <span class="hospital-profile-eyebrow">ACCOUNT SETTINGS</span>
                <h2>Admin Profile</h2>
                <p>Manage your personal information and account security.</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">Please check the form for errors.</div>
            @endif

            <div class="row g-4">
                <section class="col-lg-8" aria-labelledby="admin-profile-heading">
                    <div class="hospital-profile-panel">
                        <div class="hospital-profile-panel-heading">
                            <div class="hospital-profile-heading-icon"><i class="bi bi-person-gear"></i></div>
                            <div>
                                <h4 id="admin-profile-heading">Personal Information</h4>
                                <p>Update your administrator account details.</p>
                            </div>
                        </div>

                        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="hospital-profile-form-grid">
                                <div class="admin-profile-photo-field">
                                    <label for="profile_image">Profile Photograph</label>
                                    <div class="admin-profile-photo-row">
                                        <div class="admin-profile-photo-preview">
                                            <img
                                                id="adminProfilePhotoPreview"
                                                class="admin-avatar-image"
                                                src="{{ $user->profile_image ? asset('storage/' . $user->profile_image) : '' }}"
                                                alt="Admin profile preview"
                                                @if(!$user->profile_image) hidden @endif
                                            >
                                            <span id="adminProfilePhotoInitials" @if($user->profile_image) hidden @endif>
                                                {{ strtoupper(substr($user->name ?? 'AD', 0, 2)) }}
                                            </span>
                                        </div>
                                        <div class="flex-grow-1">
                                            <input
                                                type="file"
                                                name="profile_image"
                                                id="profile_image"
                                                class="form-control @error('profile_image') is-invalid @enderror"
                                                accept="image/jpeg,image/png,image/webp"
                                            >
                                            <small class="admin-profile-help">JPG, PNG or WEBP. Maximum size: 2 MB.</small>
                                            @error('profile_image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label for="name">Full Name</label>
                                    <input type="text" id="name" name="name"
                                           value="{{ old('name', $user->name) }}"
                                           class="form-control @error('name') is-invalid @enderror" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div>
                                    <label for="email">Email Address</label>
                                    <input type="email" id="email" name="email"
                                           value="{{ old('email', $user->email) }}"
                                           class="form-control @error('email') is-invalid @enderror" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div>
                                    <label for="role">Account Role</label>
                                    <input type="text" id="role" class="form-control" value="Administrator" disabled>
                                </div>
                            </div>

                            <div class="hospital-profile-actions">
                                <button type="submit" class="hospital-save-btn">
                                    <i class="bi bi-check2-circle"></i> Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                </section>

                <section class="col-lg-4" aria-labelledby="admin-security-heading">
                    <div class="hospital-profile-panel hospital-password-panel">
                        <div class="hospital-profile-panel-heading">
                            <div class="hospital-profile-heading-icon"><i class="bi bi-shield-lock"></i></div>
                            <div>
                                <h4 id="admin-security-heading">Change Password</h4>
                                <p>Verify your current password first.</p>
                            </div>
                        </div>

                        @if(session('password_success'))
                            <div class="alert alert-success">{{ session('password_success') }}</div>
                        @endif

                        <form action="{{ route('admin.profile.password') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="current_password">Current Password</label>
                                <input type="password" id="current_password" name="current_password"
                                       class="form-control @error('current_password') is-invalid @enderror" required>
                                @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3">
                                <label for="password">New Password</label>
                                <input type="password" id="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror" required>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3">
                                <label for="password_confirmation">Confirm New Password</label>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                       class="form-control" required>
                            </div>

                            <div class="hospital-profile-actions">
                                <button type="submit" class="hospital-save-btn">
                                    <i class="bi bi-lock"></i> Update Password
                                </button>
                            </div>
                        </form>
                    </div>
                </section>
            </div>
        </main>
    </div>
</div>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>
<script>
    const profileImageInput = document.getElementById('profile_image');
    const profileImagePreview = document.getElementById('adminProfilePhotoPreview');
    const profileImageInitials = document.getElementById('adminProfilePhotoInitials');

    profileImageInput.addEventListener('change', (event) => {
        const [file] = event.target.files;
        if (!file) return;

        profileImagePreview.src = URL.createObjectURL(file);
        profileImagePreview.hidden = false;
        profileImageInitials.hidden = true;
    });
</script>
</body>
</html>