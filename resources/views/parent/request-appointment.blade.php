
@extends('layouts.parent')

@section('title', 'Request Appointment | VaxCare')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/parent-appointment.css') }}">
@endpush

@section('content')

<div class="parent-appointment-page">

    <div class="appointment-page-heading">
        <div>
            <span class="appointment-eyebrow">PARENT PORTAL</span>
            <h2>Request an Appointment</h2>
            <p>Schedule a vaccination visit for your child.</p>
        </div>

        <a href="{{ url('/parent/dashboard') }}" class="appointment-back-link">
            <i class="bi bi-arrow-left"></i>
            Back to Dashboard
        </a>
    </div>

    <div class="appointment-form-card">

        <div class="appointment-card-heading">
            <div class="appointment-icon">
                <i class="bi bi-calendar-plus"></i>
            </div>

            <div>
                <h4>Appointment Details</h4>
                <p>Complete the information below to submit your request.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="appointment-alert appointment-alert-danger">
                <i class="bi bi-exclamation-circle"></i>
                <div>
                    <strong>Please check the following:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @if (session('success'))
            <div class="appointment-alert appointment-alert-success">
                <i class="bi bi-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if ($children->isEmpty())

            <div class="appointment-empty-state">
                <i class="bi bi-people"></i>
                <h5>No Children Registered</h5>
                <p>Register your child before requesting a vaccination appointment.</p>

                <a href="{{ url('/parent/children/create') }}" class="appointment-submit-btn">
                    <i class="bi bi-plus-lg"></i>
                    Register a Child
                </a>
            </div>

        @elseif ($hospitals->isEmpty())

            <div class="appointment-empty-state">
                <i class="bi bi-hospital"></i>
                <h5>No Hospitals Available</h5>
                <p>No hospitals are currently registered in VaxCare. Please try again later.</p>
            </div>

        @else

            <form action="{{ url('/parent/appointments') }}" method="POST">
                @csrf

                <div class="appointment-form-section">
                    <div class="appointment-section-title">
                        <i class="bi bi-person-heart"></i>
                        <span>Patient & Vaccination Information</span>
                    </div>

                    <div class="mb-4">
                        <label class="appointment-label">Select Child</label>

                        <select name="child_id" class="appointment-input" required>
                            <option value="">Choose a child</option>

                            @foreach ($children as $child)
                                <option value="{{ $child->id }}"
                                    {{ old('child_id') == $child->id ? 'selected' : '' }}>
                                    {{ $child->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="appointment-label">Select Hospital</label>

                        <select name="hospital_id" class="appointment-input" required>
                            <option value="">Choose a hospital</option>

                            @foreach ($hospitals as $hospital)
                                <option value="{{ $hospital->id }}"
                                    {{ old('hospital_id') == $hospital->id ? 'selected' : '' }}>
                                    {{ $hospital->hospital_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="appointment-label">Select Vaccine</label>

                        <select name="vaccine_name" class="appointment-input" required>
                            <option value="">Choose a vaccine</option>

                            <option value="BCG" {{ old('vaccine_name') == 'BCG' ? 'selected' : '' }}>BCG</option>
                            <option value="OPV" {{ old('vaccine_name') == 'OPV' ? 'selected' : '' }}>OPV (Polio)</option>
                            <option value="Hepatitis B" {{ old('vaccine_name') == 'Hepatitis B' ? 'selected' : '' }}>Hepatitis B</option>
                            <option value="Pentavalent" {{ old('vaccine_name') == 'Pentavalent' ? 'selected' : '' }}>Pentavalent</option>
                            <option value="PCV" {{ old('vaccine_name') == 'PCV' ? 'selected' : '' }}>PCV</option>
                            <option value="Rotavirus" {{ old('vaccine_name') == 'Rotavirus' ? 'selected' : '' }}>Rotavirus</option>
                            <option value="Measles" {{ old('vaccine_name') == 'Measles' ? 'selected' : '' }}>Measles</option>
                            <option value="MR" {{ old('vaccine_name') == 'MR' ? 'selected' : '' }}>MR (Measles-Rubella)</option>
                        </select>
                    </div>
                </div>

                <div class="appointment-form-section appointment-date-section">

                    <div class="appointment-section-title">
                        <i class="bi bi-calendar-week"></i>
                        <span>Preferred Schedule</span>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="appointment-label">Preferred Date</label>

                            <input
                                type="date"
                                name="appointment_date"
                                class="appointment-input"
                                min="{{ date('Y-m-d') }}"
                                value="{{ old('appointment_date') }}"
                                required
                            >
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="appointment-label">Preferred Time</label>

                            <input
                                type="time"
                                name="appointment_time"
                                class="appointment-input"
                                value="{{ old('appointment_time') }}"
                                required
                            >
                        </div>
                    </div>
                </div>

                <div class="appointment-notice">
                    <i class="bi bi-info-circle"></i>
                    <div>
                        <strong>Awaiting Admin Approval</strong>
                        <p>Your appointment is only confirmed after the Admin reviews and approves your request.</p>
                    </div>
                </div>

                <div class="appointment-form-actions">
                    <a href="{{ url('/parent/dashboard') }}" class="appointment-cancel-btn">
                        Cancel
                    </a>

                    <button type="submit" class="appointment-submit-btn">
                        <i class="bi bi-send"></i>
                        Submit Request
                    </button>
                </div>

            </form>

        @endif

    </div>

</div>

@endsection
