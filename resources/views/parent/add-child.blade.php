
@extends('layouts.parent')

@section('title', 'Register Child | VaxCare')

@push('styles')
<style>
        body {
            color: #e2e8f0;
        }

        .add-child-page {
            min-height: calc(100vh - 132px);
            background: #0b1220;
            color: #e2e8f0;
        }

        .form-container {
            max-width: 750px;
            margin: 50px auto;
            padding: 35px;
            background: #182538;
            border: 1px solid #2b3b50;
            border-radius: 8px;
            box-shadow: 0 18px 48px rgba(0, 0, 0, 0.22);
        }

        .form-container h3 {
            color: #e2e8f0;
        }

        .form-container .text-muted {
            color: #94a3b8 !important;
        }

        .form-label {
            font-weight: 600;
            color: #e2e8f0;
        }

        .form-container .form-control,
        .form-container .form-select {
            border-color: #2b3b50;
            background-color: #111c2e;
            color: #e2e8f0;
            color-scheme: dark;
        }

        .form-container .form-control::placeholder {
            color: #94a3b8;
            opacity: 1;
        }

        .form-container .form-control:focus,
        .form-container .form-select:focus {
            border-color: #60a5fa;
            background-color: #111c2e;
            color: #e2e8f0;
            box-shadow: 0 0 0 0.2rem rgba(96, 165, 250, 0.2);
        }

        .form-container .form-select option {
            background: #111c2e;
            color: #e2e8f0;
        }

        .form-container .btn-outline-secondary {
            border-color: #2b3b50;
            background: #111c2e;
            color: #e2e8f0;
        }

        .form-container .btn-outline-secondary:hover,
        .form-container .btn-outline-secondary:focus {
            border-color: #60a5fa;
            background: #1e3a5f;
            color: #e2e8f0;
        }

        .form-container .btn-primary {
            border-color: #60a5fa;
            background: #60a5fa;
            color: #0b1220;
            font-weight: 700;
        }

        .form-container .btn-primary:hover,
        .form-container .btn-primary:focus {
            border-color: #93c5fd;
            background: #93c5fd;
            color: #0b1220;
        }

        @media (max-width: 575.98px) {
            .form-container {
                margin: 24px auto;
                padding: 22px 18px;
            }

            .form-heading {
                flex-direction: column;
                align-items: flex-start !important;
            }
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid add-child-page">

        <div class="form-container">

            <div class="form-heading d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3>Register a Child</h3>
                    <p class="text-muted mb-0">
                        Enter your child's information below.
                    </p>
                </div>

                <a href="{{ url('/parent/dashboard') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('/parent/children') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Child's Full Name</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Enter child's name"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date of Birth</label>
                    <input
                        type="date"
                        name="date_of_birth"
                        class="form-control"
                        value="{{ old('date_of_birth') }}"
                        max="{{ date('Y-m-d') }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select" required>
                        <option value="">Select gender</option>
                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">Birth Certificate Number</label>
                    <input
                        type="text"
                        name="birth_certificate_number"
                        class="form-control"
                        value="{{ old('birth_certificate_number') }}"
                        placeholder="Enter certificate number (optional)">
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-person-plus me-1"></i>
                    Register Child
                </button>

            </form>

        </div>

    </div>
@endsection
