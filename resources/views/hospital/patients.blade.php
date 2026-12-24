
@extends('layouts.hospital')

@section('title', 'Patient Directory | VaxCare')

@section('content')

<div class="container-fluid hospital-patients-page">

    <!-- Heading -->
    <div class="mb-4">
        <h2>Patient Directory</h2>
        <p class="text-muted">Manage and review patients associated with your hospital.</p>
    </div>

    <!-- Patient Summary -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card p-4 hospital-patient-summary">
                <div class="d-flex align-items-center gap-3">
                    <div class="patient-summary-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1">Total Patients</p>
                        <h3 class="mb-0">{{ $patientsCount }}</h3>
                    </div>
                </div>
                <span class="text-muted mt-3">Unique children associated with your hospital</span>
            </div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="card p-4 hospital-patient-filters mb-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Find Patients</h5>
            <button type="button" class="btn btn-outline-secondary btn-sm" id="resetPatientFilters">
                Reset
            </button>
        </div>

        <div class="row g-3">

            <div class="col-lg-8">
                <label class="form-label">Search</label>
                <input type="text" id="patientSearch" class="form-control"
                    placeholder="Search child or parent name...">
            </div>

            <div class="col-lg-4">
                <label class="form-label">Vaccination Activity</label>
                <select id="patientStatusFilter" class="form-select">
                    <option value="">All Patients</option>
                    <option value="recorded">Successful doses recorded</option>
                    <option value="none">No successful doses</option>
                </select>
            </div>

        </div>
    </div>

    <!-- Patient Cards -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Registered Patients</h5>
        <span class="badge bg-primary" id="visiblePatientCount">
            {{ $patients->count() }} Patients
        </span>
    </div>

    <div class="row g-4" id="patientCards">

        @forelse($patients as $patient)

            @php
                $successfulDoses = $patient->successful_doses_count;
                $hasSuccessfulDoses = $successfulDoses > 0;
                $patientSearchText = strtolower(
                    $patient->name . ' ' .
                    ($patient->parent->user->name ?? '')
                );
            @endphp

            <div class="col-xl-6 patient-card-item"
                data-search="{{ $patientSearchText }}"
                data-status="{{ $hasSuccessfulDoses ? 'recorded' : 'none' }}">

                <div class="card hospital-patient-card h-100">

                    <!-- Patient Identity -->
                    <div class="card-body p-4">

                        <div class="d-flex align-items-start justify-content-between gap-3">

                            <div class="d-flex align-items-center gap-3">

                                <div class="patient-avatar">
                                    <i class="bi bi-person-fill"></i>
                                </div>

                                <div>
                                    <h5 class="mb-1">{{ $patient->name }}</h5>
                                    <p class="text-muted mb-0">
                                        {{ $patient->gender ? ucfirst($patient->gender) : 'N/A' }}
                                        ·
                                        {{ \Carbon\Carbon::parse($patient->date_of_birth)->age }} years old
                                    </p>
                                </div>

                            </div>

                            @if($hasSuccessfulDoses)
                                <span class="badge bg-success">Doses Recorded</span>
                            @else
                                <span class="badge bg-warning text-dark">No Successful Doses</span>
                            @endif

                        </div>

                        <hr>

                        <!-- Patient Information -->
                        <div class="row g-3">

                            <div class="col-sm-6">
                                <span class="patient-info-label">Parent / Guardian</span>
                                <p class="mb-0">{{ $patient->parent->user->name ?? 'N/A' }}</p>
                            </div>

                            <div class="col-sm-6">
                                <span class="patient-info-label">Date of Birth</span>
                                <p class="mb-0">
                                    {{ \Carbon\Carbon::parse($patient->date_of_birth)->format('d M Y') }}
                                </p>
                            </div>

                            <div class="col-sm-6">
                                <span class="patient-info-label">Successful Doses</span>
                                <p class="mb-0 patient-dose-count">
                                    {{ $successfulDoses }}
                                </p>
                            </div>

                            <div class="col-sm-6">
                                <span class="patient-info-label">Hospital Appointments</span>
                                <p class="mb-0">{{ $patient->total_appointments_count }}</p>
                            </div>

                        </div>

                        <!-- Expandable History -->
                        <button
                            class="btn btn-patient-history w-100 mt-4"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#patientHistory{{ $patient->id }}"
                            aria-expanded="false">

                            <span>View Vaccination History</span>
                            <i class="bi bi-chevron-down"></i>

                        </button>

                        <div class="collapse mt-3" id="patientHistory{{ $patient->id }}">

                            <div class="patient-history-panel">

                                <h6 class="mb-3">Complete Patient History</h6>

                                @forelse($patient->appointments as $appointment)

                                    <div class="patient-history-item">

                                        <div class="d-flex justify-content-between align-items-start gap-2">

                                            <div>
                                                <h6 class="mb-1">
                                                    {{ $appointment->vaccine_name ?? 'Vaccine not specified' }}
                                                </h6>

                                                <span class="text-muted">
                                                    {{ $appointment->appointment_date?->format('d M Y') ?? 'N/A' }}
                                                </span>
                                            </div>

                                            <div>
                                                @if($appointment->vaccination_status === 'vaccinated')
                                                    <span class="badge bg-success">Vaccinated</span>
                                                @elseif($appointment->vaccination_status === 'not_vaccinated')
                                                    <span class="badge bg-danger">Not Vaccinated</span>
                                                @else
                                                    <span class="badge bg-warning text-dark">Awaiting Outcome</span>
                                                @endif
                                            </div>

                                        </div>

                                        @if($appointment->vaccination_notes)
                                            <p class="text-muted mb-0 mt-2">
                                                Notes: {{ $appointment->vaccination_notes }}
                                            </p>
                                        @endif

                                    </div>

                                @empty
                                    <p class="text-muted mb-0">No appointment history available.</p>
                                @endforelse

                            </div>

                        </div>

                    </div>
                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="card hospital-patient-card p-5 text-center">
                    <i class="bi bi-people fs-1 mb-3"></i>
                    <h5>No Patients Yet</h5>
                    <p class="text-muted mb-0">
                        Patients will appear here when appointments are associated with your hospital.
                    </p>
                </div>
            </div>

        @endforelse

        <div class="col-12 text-center py-4" id="noPatientsMessage" style="display:none;">
            <p class="text-muted">No patients match your search or selected filter.</p>
        </div>

    </div>

    <!-- Pagination -->
    @if($patients->hasPages())
        <div class="mt-4">
            {{ $patients->links() }}
        </div>
    @endif

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const search = document.getElementById('patientSearch');
    const status = document.getElementById('patientStatusFilter');
    const reset = document.getElementById('resetPatientFilters');
    const cards = document.querySelectorAll('.patient-card-item');
    const count = document.getElementById('visiblePatientCount');
    const noResults = document.getElementById('noPatientsMessage');

    function filterPatients() {

        const keyword = search.value.toLowerCase().trim();
        const selectedStatus = status.value;
        let visible = 0;

        cards.forEach(function (card) {

            const matchesSearch = card.dataset.search.includes(keyword);
            const matchesStatus = !selectedStatus || card.dataset.status === selectedStatus;

            const show = matchesSearch && matchesStatus;

            card.style.display = show ? '' : 'none';

            if (show) visible++;
        });

        count.textContent = visible + ' Patients';

        if (noResults) {
            noResults.style.display = visible === 0 ? '' : 'none';
        }
    }

    search.addEventListener('input', filterPatients);
    status.addEventListener('change', filterPatients);

    reset.addEventListener('click', function () {
        search.value = '';
        status.value = '';
        filterPatients();
    });

});
</script>
@endpush
