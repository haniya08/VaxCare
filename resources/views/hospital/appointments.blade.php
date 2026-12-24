
@extends('layouts.hospital')

@section('title', 'Appointments | VaxCare')

@section('content')

<div class="container-fluid hospital-appointments-page">

    <div class="mb-4">
        <h2>Appointments</h2>
        <p class="text-muted">
            Manage approved vaccination appointments and record their outcomes.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- Appointments Panel -->
    <div class="card p-4 hospital-appointments-panel">

        <!-- Panel Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Approved Appointments</h5>

            <span class="badge bg-primary">
                {{ $appointments->count() }} Appointments
            </span>
        </div>

        <!-- Appointment List -->
        @forelse($appointments as $appointment)

            <div class="border-bottom hospital-appointment-row">

                <div class="row align-items-center g-3">

                    <!-- Patient -->
                    <div class="col-lg-3">
                        <h6 class="mb-1">
                            {{ $appointment->child->name ?? 'Child' }}
                        </h6>

                        <p class="text-muted mb-0">
                            Parent: {{ $appointment->parent->user->name ?? 'N/A' }}
                        </p>
                    </div>

                    <!-- Vaccine -->
                    <div class="col-lg-2">
                        <p class="text-muted mb-1">Vaccine</p>
                        <span>{{ $appointment->vaccine_name }}</span>
                    </div>

                    <!-- Appointment Date -->
                    <div class="col-lg-2">
                        <p class="text-muted mb-1">Appointment Date</p>

                        <span>
                            {{ $appointment->appointment_date->format('d M Y') }}
                        </span>
                    </div>

                    <!-- Outcome -->
                    <div class="col-lg-2">
                        <p class="text-muted mb-1">Outcome</p>

                        @if($appointment->vaccination_status === 'vaccinated')
                            <span class="badge bg-success">Vaccinated</span>

                        @elseif($appointment->vaccination_status === 'not_vaccinated')
                            <span class="badge bg-danger">Not Vaccinated</span>

                        @else
                            <span class="badge bg-warning text-dark">
                                Awaiting Outcome
                            </span>
                        @endif
                    </div>

                    <!-- Update Outcome -->
                    <div class="col-lg-3">

                        <form method="POST"
                              action="{{ route('hospital.appointments.outcome', $appointment->id) }}">

                            @csrf

                            <label class="form-label">Update Outcome</label>

                            <select name="vaccination_status"
                                    class="form-select mb-2"
                                    required>

                                <option value="">Select outcome</option>

                                <option value="vaccinated"
                                    @selected($appointment->vaccination_status === 'vaccinated')>
                                    Vaccinated
                                </option>

                                <option value="not_vaccinated"
                                    @selected($appointment->vaccination_status === 'not_vaccinated')>
                                    Not Vaccinated
                                </option>

                            </select>

                            <textarea name="vaccination_notes"
                                      class="form-control mb-2"
                                      rows="2"
                                      placeholder="Reason if not vaccinated">{{ $appointment->vaccination_notes }}</textarea>

                            <button type="submit"
                                    class="btn btn-primary btn-sm w-100">
                                Save Outcome
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        @empty

            <p class="text-muted mb-0">
                No approved appointments have been assigned to your hospital yet.
            </p>

        @endforelse

    </div>

</div>

@endsection
