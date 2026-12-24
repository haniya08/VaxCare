
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vaccination Records | VaxCare</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <style>
        body {
            background: #0b1220;
            color: #e2e8f0;
        }

        .admin-shell {
            display: flex;
            min-height: 100vh;
            background: #0b1220;
        }

         .admin-main {
            flex: 1;
            min-width: 0;
            padding: 30px;
             margin-bottom: 30px;
            background:
                radial-gradient(circle at 90% 5%, rgba(59,130,246,.07), transparent 30%),
                linear-gradient(135deg, #0d1526, #101a2e);
                
        }

        .parents-heading {
           padding-top : 40px;
            margin-top: 30px;
        }

        .vax-records-page .page-heading h2 {
            font-size: 26px;
            font-weight: 750;
            color: #f1f5f9;
        }

        .vax-records-page .page-heading p {
            color: #94a3b8;
            margin: 6px 0 0;
        }

        /* Summary cards */
        .vax-records-page .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .vax-records-page .stat-card {
            background: #172338;
            padding: 20px;
            border: 1px solid #293950;
            border-radius: 14px;
            min-width: 0;
        }

        .vax-records-page .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .vax-records-page .stat-card p {
            color: #a5b4c9;
            font-size: 13px;
            font-weight: 600;
            margin: 0;
        }

        .vax-records-page .stat-card h3 {
            color: #f1f5f9;
            font-size: 28px;
            font-weight: 750;
            margin: 0 0 5px;
        }

        .vax-records-page .stat-card small {
            color: #8192aa;
            font-size: 11px;
        }

        .vax-records-page .stat-icon {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 18px;
        }

        .vax-records-page .icon-total {
            background: rgba(59,130,246,.16);
            color: #60a5fa;
        }

        .vax-records-page .icon-success {
            background: rgba(16,185,129,.15);
            color: #34d399;
        }

        .vax-records-page .icon-danger {
            background: rgba(244,63,94,.15);
            color: #fb7185;
        }

        .vax-records-page .icon-pending {
            background: rgba(245,158,11,.15);
            color: #fbbf24;
        }

        /* Panels */
        .vax-records-page .content-card {
            background: #172338;
            padding: 24px;
            border-radius: 15px;
            border: 1px solid #293950;
            box-shadow: 0 8px 28px rgba(0,0,0,.14);
            margin-bottom: 25px;
        }

        .vax-records-page .section-title {
            color: #e2eaf5;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        /* Filters */
        .vax-records-page .form-label {
            color: #a5b4c9;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .vax-records-page .form-control,
        .vax-records-page .form-select {
            background-color: #101c2e;
            color: #e2e8f0;
            border: 1px solid #35465e;
            border-radius: 8px;
            min-height: 42px;
            font-size: 13px;
        }

        .vax-records-page .form-control:focus,
        .vax-records-page .form-select:focus {
            background-color: #101c2e;
            color: #fff;
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px rgba(96,165,250,.12);
        }

        .vax-records-page .form-control::placeholder {
            color: #718198;
        }

        .vax-records-page input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
            cursor: pointer;
        }

        .vax-records-page .btn-filter {
            background: #2563eb;
            color: white;
            border: 1px solid #2563eb;
            border-radius: 8px;
            padding: 9px 17px;
            font-size: 12px;
            font-weight: 600;
        }

        .vax-records-page .btn-filter:hover {
            background: #1d4ed8;
        }

        .vax-records-page .btn-reset {
            background: transparent;
            color: #a5b4c9;
            border: 1px solid #40516a;
            border-radius: 8px;
            padding: 9px 17px;
            font-size: 12px;
        }

        .vax-records-page .btn-reset:hover {
            background: #26364d;
            color: #fff;
        }

        .vax-records-page .btn-export {
            background: #0f766e;
            color: white;
            border: 1px solid #0f766e;
            border-radius: 8px;
            padding: 9px 15px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .vax-records-page .btn-export:hover {
            background: #0d9488;
            color: white;
        }

        /* Table */
        .vax-records-page .table-responsive {
            overflow-x: auto;
        }

        .vax-records-page .table {
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 950px;
        }

        .vax-records-page .table thead th {
            background: linear-gradient(110deg,#244b83,#315f9d,#405b9b);
            color: #eaf2ff;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
            padding: 15px 12px;
            border: none;
            white-space: nowrap;
        }

        .vax-records-page .table thead th:first-child {
            border-radius: 8px 0 0 0;
        }

        .vax-records-page .table thead th:last-child {
            border-radius: 0 8px 0 0;
        }

        .vax-records-page .table tbody td {
            background: #172338;
            color: #cbd5e1;
            font-size: 12px;
            padding: 15px 12px;
            border-bottom: 1px solid #293950;
            vertical-align: middle;
        }

        .vax-records-page .table tbody tr:nth-child(even) td {
            background: #1b2a40;
        }

        .vax-records-page .table tbody tr:hover td {
            background: #223650;
        }

        .vax-records-page .table tbody tr:last-child td {
            border-bottom: none;
        }

        .vax-records-page .primary-text {
            color: #e2e8f0;
            font-weight: 600;
        }

        .vax-records-page .secondary-text {
            color: #8192aa;
            font-size: 11px;
        }

        .vax-records-page .outcome-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .vax-records-page .badge-vaccinated {
            background: rgba(16,185,129,.15);
            color: #4adea4;
        }

        .vax-records-page .badge-not-vaccinated {
            background: rgba(244,63,94,.15);
            color: #fb8295;
        }

        .vax-records-page .badge-rejected {
            background: rgba(245,158,11,.15);
            color: #fbbf24;
        }

        .vax-records-page .record-count {
            background: rgba(59,130,246,.15);
            color: #93c5fd;
            border-radius: 20px;
            padding: 7px 12px;
            font-size: 11px;
        }

        /* Hospital statistics */
        .vax-records-page .hospital-name {
            color: #e2e8f0;
            font-weight: 600;
        }

        .vax-records-page .mini-stat {
            font-weight: 700;
        }

        .vax-records-page .text-vaccinated {
            color: #4adea4;
        }

        .vax-records-page .text-not-vaccinated {
            color: #fb7185;
        }

        .vax-records-page .pagination {
            margin-bottom: 0;
        }

        .vax-records-page .pagination .page-link {
            background: #172338;
            border-color: #35465e;
            color: #cbd5e1;
            font-size: 12px;
        }

        .vax-records-page .pagination .active .page-link {
            background: #2563eb;
            border-color: #2563eb;
            color: white;
        }

        .vax-records-page .pagination .disabled .page-link {
            background: #101c2e;
            color: #64748b;
        }

        .vax-records-page .empty-state {
            padding: 45px 15px;
            text-align: center;
            color: #8192aa;
        }

        .vax-records-page .empty-state i {
            display: block;
            font-size: 32px;
            margin-bottom: 12px;
        }

        .vax-records-page .table-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .vax-records-page .alert {
            border-radius: 9px;
        }

        @media (max-width: 1100px) {
            .vax-records-page .stats-grid {
                grid-template-columns: repeat(2,1fr);
            }
        }

        @media (max-width: 576px) {
            .admin-main {
                padding: 18px !important;
            }

            .vax-records-page .stats-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .vax-records-page .content-card {
                padding: 16px;
            }

            .vax-records-page .page-heading h2 {
                font-size: 22px;
            }

            .vax-records-page .table-footer {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<div class="admin-shell">

    @include('layouts.admin-sidebar')

    <div class="admin-main">

        @include('layouts.admin-header')

        <div class="vax-records-page">

            <!-- Page Heading -->
            <div class="page-heading">
                <h2>Vaccination Records</h2>
                <p>Monitor vaccination outcomes and hospital performance across VaxCare.</p>
            </div>

            <!-- Summary Cards -->
            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-top">
                        <p>Total Records</p>
                        <span class="stat-icon icon-total">
                            <i class="bi bi-clipboard2-pulse"></i>
                        </span>
                    </div>
                    <h3>{{ number_format($totalRecords) }}</h3>
                    <small>Hospital-submitted outcomes</small>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <p>Vaccinated</p>
                        <span class="stat-icon icon-success">
                            <i class="bi bi-shield-check"></i>
                        </span>
                    </div>
                    <h3>{{ number_format($vaccinatedCount) }}</h3>
                    <small>Successfully vaccinated</small>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <p>Not Vaccinated</p>
                        <span class="stat-icon icon-danger">
                            <i class="bi bi-shield-x"></i>
                        </span>
                    </div>
                    <h3>{{ number_format($notVaccinatedCount) }}</h3>
                    <small>Vaccination not completed</small>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <p>Awaiting Confirmation</p>
                        <span class="stat-icon icon-pending">
                            <i class="bi bi-clock-history"></i>
                        </span>
                    </div>
                    <h3>{{ number_format($awaitingCount) }}</h3>
                    <small>Approved appointments without an outcome</small>
                </div>

            </div>

            <!-- Filters -->
            <div class="content-card">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                    <h5 class="section-title mb-0">Filter Vaccination Records</h5>

                    <a href="{{ route('admin.vaccination-records') }}"
                       class="btn-reset text-decoration-none">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset Filters
                    </a>
                </div>

                <form method="GET" action="{{ route('admin.vaccination-records') }}">

                    <div class="row g-3">

                        <div class="col-lg-4 col-md-6">
                            <label class="form-label">Search Patient / Parent</label>
                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   value="{{ request('search') }}"
                                   placeholder="Enter a name...">
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <label class="form-label">Hospital</label>
                            <select name="hospital_id" class="form-select">
                                <option value="">All Hospitals</option>
                                @foreach($hospitals as $hospital)
                                    <option value="{{ $hospital->id }}"
                                        @selected((string)request('hospital_id') === (string)$hospital->id)>
                                        {{ $hospital->hospital_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <label class="form-label">Vaccine</label>
                            <select name="vaccine_name" class="form-select">
                                <option value="">All Vaccines</option>
                                @foreach($vaccines as $vaccine)
                                    <option value="{{ $vaccine }}"
                                        @selected(request('vaccine_name') === $vaccine)>
                                        {{ $vaccine }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <label class="form-label">Vaccination Outcome</label>
                            <select name="outcome" class="form-select">
                                <option value="">All Outcomes</option>
                                <option value="vaccinated" @selected(request('outcome') === 'vaccinated')>
                                    Vaccinated
                                </option>
                                <option value="not_vaccinated" @selected(request('outcome') === 'not_vaccinated')>
                                    Not Vaccinated
                                </option>
                                <option value="rejected" @selected(request('outcome') === 'rejected')>
                                    Rejected
                                </option>
                            </select>
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <label class="form-label">Appointment Date From</label>
                            <input type="date"
                                   name="date_from"
                                   class="form-control"
                                   value="{{ request('date_from') }}">
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <label class="form-label">Appointment Date To</label>
                            <input type="date"
                                   name="date_to"
                                   class="form-control"
                                   value="{{ request('date_to') }}">
                        </div>

                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn-filter">
                            <i class="bi bi-funnel me-1"></i>
                            Apply Filters
                        </button>

                        <a href="{{ route('admin.vaccination-records') }}"
                           class="btn-reset text-decoration-none">
                            Clear
                        </a>
                    </div>

                </form>

            </div>

            <!-- Vaccination History -->
            <div class="content-card">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                    <div>
                        <h5 class="section-title mb-1">Vaccination History</h5>
                        <span class="secondary-text">
                            Hospital-confirmed vaccination outcomes
                        </span>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="record-count">
                            {{ $records->total() }} Records
                        </span>

                        <a href="{{ route('admin.vaccination-records.export', request()->query()) }}"
                           class="btn-export">
                            <i class="bi bi-download me-1"></i>
                            Export CSV
                        </a>
                    </div>

                </div>

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Parent</th>
                                <th>Hospital</th>
                                <th>Vaccine</th>
                                <th>Appointment Date</th>
                                <th>Outcome</th>
                                <th>Notes</th>
                                <th>Recorded On</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($records as $record)

                                <tr>
                                    <td>
                                        <div class="primary-text">
                                            {{ $record->child->name ?? 'N/A' }}
                                        </div>
                                        <div class="secondary-text">
                                            Child ID: #{{ $record->child_id }}
                                        </div>
                                    </td>

                                    <td>
                                        {{ $record->parent->user->name ?? 'N/A' }}
                                    </td>

                                    <td>
                                        {{ $record->hospital->hospital_name ?? 'N/A' }}
                                    </td>

                                    <td>{{ $record->vaccine_name ?? 'N/A' }}</td>

                                    <td>
                                        {{ $record->appointment_date?->format('d M Y') ?? 'N/A' }}
                                    </td>

                                    <td>
                                        @if($record->status === 'rejected')

                                            <span class="outcome-badge badge-rejected">
                                                <i class="bi bi-slash-circle me-1"></i>
                                                Rejected
                                            </span>

                                        @elseif($record->vaccination_status === 'vaccinated')

                                            <span class="outcome-badge badge-vaccinated">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Vaccinated
                                            </span>

                                        @else

                                            <span class="outcome-badge badge-not-vaccinated">
                                                <i class="bi bi-x-circle me-1"></i>
                                                Not Vaccinated
                                            </span>

                                        @endif
                                    </td>

                                    <td>
                                        {{ $record->status === 'rejected'
                                            ? ($record->admin_note ?: 'No rejection note provided')
                                            : ($record->vaccination_notes ?: '—') }}
                                    </td>

                                    <td>
                                        {{ ($record->completed_at ?? $record->updated_at)?->format('d M Y') ?? 'N/A' }}
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <i class="bi bi-clipboard2-x"></i>
                                            <div class="primary-text mb-1">
                                                No vaccination records found
                                            </div>
                                            <small>
                                                Records will appear after hospitals submit vaccination outcomes.
                                            </small>
                                        </div>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="table-footer">
                    <small class="secondary-text">
                        Showing {{ $records->firstItem() ?? 0 }}
                        to {{ $records->lastItem() ?? 0 }}
                        of {{ $records->total() }} records
                    </small>

                    {{ $records->links() }}
                </div>

            </div>

            <!-- Hospital-wise Statistics -->
            <div class="content-card">

                <div class="mb-4">
                    <h5 class="section-title mb-1">Hospital-wise Performance</h5>
                    <span class="secondary-text">
                        Vaccination outcomes submitted by registered hospitals
                    </span>
                </div>

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead>
                            <tr>
                                <th>Hospital</th>
                                <th>Total Records</th>
                                <th>Vaccinated</th>
                                <th>Not Vaccinated</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($hospitalStats as $hospital)

                                <tr>
                                    <td class="hospital-name">
                                        {{ $hospital->hospital_name }}
                                    </td>

                                    <td>
                                        <span class="mini-stat">
                                            {{ $hospital->total_records }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="mini-stat text-vaccinated">
                                            {{ $hospital->vaccinated_count }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="mini-stat text-not-vaccinated">
                                            {{ $hospital->not_vaccinated_count }}
                                        </span>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        No hospital statistics available.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <footer class="mt-4 text-center text-muted">
            <small>© {{ date('Y') }} VaxCare. All rights reserved.</small>
        </footer>

    </div>

</div>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>

</body>
</html>
