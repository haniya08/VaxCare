
@extends('layouts.hospital')

@section('title', 'Vaccination Records | VaxCare')

@section('content')

<div class="container-fluid hospital-records-page">

    <div class="mb-4">
        <h2>Vaccination Records</h2>
        <p class="text-muted">
            View vaccination outcomes recorded by your hospital.
        </p>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">

        <div class="col-md-6">
            <div class="card p-4 hospital-record-card">
                <p class="text-muted mb-2">Vaccinated</p>
                <h3 class="text-success">{{ $vaccinatedCount }}</h3>
                <span class="text-muted">Successfully vaccinated patients</span>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-4 hospital-record-card">
                <p class="text-muted mb-2">Not Vaccinated</p>
                <h3 class="text-danger">{{ $notVaccinatedCount }}</h3>
                <span class="text-muted">Patients whose vaccination was not completed</span>
            </div>
        </div>

    </div>

    <!-- Filters -->
    <div class="card p-4 hospital-records-panel mb-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Filter Records</h5>
            <button type="button" class="btn btn-outline-secondary btn-sm" id="resetRecordFilters">
                Reset Filters
            </button>
        </div>

        <div class="row g-3">

            <div class="col-lg-3 col-md-6">
                <label class="form-label">Search Patient / Parent</label>
                <input type="text"
                       id="recordSearch"
                       class="form-control"
                       placeholder="Enter a name...">
            </div>

            <div class="col-lg-3 col-md-6">
                <label class="form-label">Vaccination Outcome</label>
                <select id="outcomeFilter" class="form-select">
                    <option value="">All Outcomes</option>
                    <option value="vaccinated">Vaccinated</option>
                    <option value="not_vaccinated">Not Vaccinated</option>
                </select>
            </div>

            <div class="col-lg-3 col-md-6">
                <label class="form-label">Vaccine</label>
                <select id="vaccineFilter" class="form-select">
                    <option value="">All Vaccines</option>
                    @foreach($records->pluck('vaccine_name')->filter()->unique()->sort() as $vaccine)
                        <option value="{{ strtolower($vaccine) }}">{{ $vaccine }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-3 col-md-6">
                <label class="form-label">Appointment Date</label>
                <input type="date" id="dateFilter" class="form-control">
            </div>

        </div>

    </div>

    <!-- Records Table -->
    <div class="card p-4 hospital-records-panel">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0">Vaccination History</h5>

            <span class="badge bg-primary" id="recordCount">
                {{ $records->count() }} Records
            </span>
        </div>

        <div class="table-responsive">

            <table class="table hospital-records-table align-middle">

                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Parent</th>
                        <th>Vaccine</th>
                        <th>Appointment Date</th>
                        <th>Outcome</th>
                        <th>Notes</th>
                        <th>Recorded On</th>
                    </tr>
                </thead>

                <tbody id="recordsTableBody">

                    @forelse($records as $record)

                        <tr class="record-row"
                            data-search="{{ strtolower(($record->child->name ?? '') . ' ' . ($record->parent->user->name ?? '')) }}"
                            data-outcome="{{ $record->vaccination_status }}"
                            data-vaccine="{{ strtolower($record->vaccine_name ?? '') }}"
                            data-date="{{ $record->appointment_date?->format('Y-m-d') }}">

                            <td>{{ $record->child->name ?? 'N/A' }}</td>

                            <td>{{ $record->parent->user->name ?? 'N/A' }}</td>

                            <td>{{ $record->vaccine_name ?? 'N/A' }}</td>

                            <td>{{ $record->appointment_date?->format('d M Y') ?? 'N/A' }}</td>

                            <td>
                                @if($record->vaccination_status === 'vaccinated')
                                    <span class="badge bg-success">Vaccinated</span>
                                @else
                                    <span class="badge bg-danger">Not Vaccinated</span>
                                @endif
                            </td>

                            <td>{{ $record->vaccination_notes ?: '—' }}</td>

                            <td>
                                {{ $record->completed_at?->format('d M Y') ?? 'N/A' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <p class="text-muted mb-1">No vaccination records yet.</p>
                                <span class="text-muted">
                                    Records will appear here after you submit appointment outcomes.
                                </span>
                            </td>
                        </tr>

                    @endforelse

                    @if($records->isNotEmpty())
                        <tr id="noFilteredRecords" style="display:none;">
                            <td colspan="7" class="text-center py-5 text-muted">
                                No records match your selected filters.
                            </td>
                        </tr>
                    @endif

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('recordSearch');
    const outcomeFilter = document.getElementById('outcomeFilter');
    const vaccineFilter = document.getElementById('vaccineFilter');
    const dateFilter = document.getElementById('dateFilter');
    const resetButton = document.getElementById('resetRecordFilters');

    const rows = document.querySelectorAll('.record-row');
    const recordCount = document.getElementById('recordCount');
    const noResults = document.getElementById('noFilteredRecords');

    function filterRecords() {

        const search = searchInput.value.toLowerCase().trim();
        const outcome = outcomeFilter.value;
        const vaccine = vaccineFilter.value;
        const date = dateFilter.value;

        let visibleCount = 0;

        rows.forEach(function (row) {

            const matchesSearch = row.dataset.search.includes(search);
            const matchesOutcome = !outcome || row.dataset.outcome === outcome;
            const matchesVaccine = !vaccine || row.dataset.vaccine === vaccine;
            const matchesDate = !date || row.dataset.date === date;

            const visible = matchesSearch && matchesOutcome && matchesVaccine && matchesDate;

            row.style.display = visible ? '' : 'none';

            if (visible) {
                visibleCount++;
            }
        });

        recordCount.textContent = visibleCount + ' Records';

        if (noResults) {
            noResults.style.display = visibleCount === 0 ? '' : 'none';
        }
    }

    searchInput.addEventListener('input', filterRecords);
    outcomeFilter.addEventListener('change', filterRecords);
    vaccineFilter.addEventListener('change', filterRecords);
    dateFilter.addEventListener('change', filterRecords);

    resetButton.addEventListener('click', function () {

        searchInput.value = '';
        outcomeFilter.value = '';
        vaccineFilter.value = '';
        dateFilter.value = '';

        filterRecords();
    });

});
</script>
@endpush
