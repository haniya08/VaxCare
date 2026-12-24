<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments | VaxCare</title>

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
            padding: 32px;
            background:
                radial-gradient(circle at 90% 5%, rgba(59,130,246,.07), transparent 30%),
                linear-gradient(135deg, #0d1526, #101a2e);
        }

    /* PAGE HEADING */
    .page-heading {
        margin-bottom: 28px;
        margin-top: 10px;
    }

    .page-heading h2 {
        font-size: 26px;
        font-weight: 750;
        color: #f1f5f9;
        letter-spacing: -.5px;
    }

    .page-heading p {
        color: #94a3b8;
        margin: 6px 0 0;
    }

    /* INTERACTIVE STATISTICS */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 28px;
    }

    .stat-card {
        position: relative;
        text-align: left;
        cursor: pointer;
        background: #172338;
        padding: 17px 20px;
        border-radius: 14px;
        border: 1px solid #293950;
        box-shadow: 0 5px 18px rgba(0, 0, 0, .12);
        transition: all .2s ease;
        font-family: inherit;
        width: 100%;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        background: #1b2a42;
        border-color: #40577a;
        box-shadow: 0 8px 22px rgba(0, 0, 0, .2);
    }

    .stat-card.active {
        border-color: #4385f5;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .17);
        background: #1a2b47;
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }

    .stat-card p {
        color: #a5b4c9;
        font-size: 13px;
        font-weight: 600;
        margin: 0;
    }

    .stat-card h3 {
        font-size: 27px;
        font-weight: 750;
        margin: 0 0 4px;
        color: #f1f5f9;
    }

    .stat-card small {
        color: #8192aa;
        font-size: 11px;
    }

    .stat-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
    }

    .icon-total {
        background: rgba(59, 130, 246, .16);
        color: #60a5fa;
    }

    .icon-pending {
        background: rgba(245, 158, 11, .15);
        color: #fbbf24;
    }

    .icon-approved {
        background: rgba(16, 185, 129, .15);
        color: #34d399;
    }

    .icon-rejected {
        background: rgba(244, 63, 94, .15);
        color: #fb7185;
    }

    /* MAIN TABLE CARD */
    .content-card {
        background: #172338;
        padding: 25px;
        border-radius: 15px;
        border: 1px solid #293950;
        box-shadow: 0 8px 28px rgba(0, 0, 0, .14);
    }

    .content-card h5 {
        font-size: 17px;
        font-weight: 700;
        color: #e2eaf5;
        margin-bottom: 22px;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .table {
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .table thead th {
        background: linear-gradient(110deg, #244b83, #315f9d, #405b9b);
        color: #eaf2ff;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .7px;
        padding: 17px 13px;
        border: none;
        white-space: nowrap;
    }

    .table thead th:first-child {
        border-radius: 9px 0 0 0;
    }

    .table thead th:last-child {
        border-radius: 0 9px 0 0;
    }

    .table tbody td {
        padding: 17px 13px;
        vertical-align: middle;
        color: #cbd5e1;
        font-size: 13px;
        border-bottom: 1px solid #293950;
        background: #172338;
    }

    .table tbody tr:nth-child(even) td {
        background: #1b2a40;
    }

    .table tbody tr:hover td {
        background: #223650;
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    /* STATUS BADGES */
    .status-badge {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-approved {
        background: rgba(16, 185, 129, .15);
        color: #4adea4;
    }

    .status-rejected {
        background: rgba(244, 63, 94, .15);
        color: #fb8295;
    }

    .status-pending {
        background: rgba(245, 158, 11, .15);
        color: #fbbf24;
    }

    /* ACTION BUTTONS */
    .action-buttons {
        display: flex;
        gap: 7px;
    }

    .action-buttons .btn {
        border-radius: 7px;
        font-size: 11px;
        font-weight: 600;
        padding: 6px 11px;
    }

    .action-buttons .btn-success {
        background: #16865f;
        border-color: #16865f;
    }

    .action-buttons .btn-danger {
        background: #be435d;
        border-color: #be435d;
    }

    /* FOOTER */
    footer {
        color: #8192aa !important;
    }

    /* RESPONSIVE */
    @media (max-width: 1100px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 576px) {
        .admin-main {
            padding: 18px;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .content-card {
            padding: 16px;
        }
    }
</style>

</head>

<body>

<div class="admin-shell">

    @include('layouts.admin-sidebar')

    <div class="admin-main">
        @include('layouts.admin-header')

        <div class="page-heading">
            <h2>Appointment Requests</h2>
            <p>Manage and review vaccination appointment requests.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                    
                @endforeach
            </div>
        @endif

       <!-- Interactive Statistics -->
<div class="stats-grid">

    <button type="button" class="stat-card active" data-filter="all">
        <div class="stat-top">
            <p>Total Appointments</p>
            <span class="stat-icon icon-total"><i class="bi bi-calendar-check"></i></span>
        </div>
        <h3>{{ $totalAppointments }}</h3>
        <small>All appointment requests</small>
    </button>

    <button type="button" class="stat-card" data-filter="pending">
        <div class="stat-top">
            <p>Pending</p>
            <span class="stat-icon icon-pending"><i class="bi bi-clock-history"></i></span>
        </div>
        <h3>{{ $pendingCount }}</h3>
        <small>Awaiting review</small>
    </button>

    <button type="button" class="stat-card" data-filter="approved">
        <div class="stat-top">
            <p>Approved</p>
            <span class="stat-icon icon-approved"><i class="bi bi-check-circle"></i></span>
        </div>
        <h3>{{ $approvedCount }}</h3>
        <small>Ready for visit</small>
    </button>

    <button type="button" class="stat-card" data-filter="rejected">
        <div class="stat-top">
            <p>Rejected</p>
            <span class="stat-icon icon-rejected"><i class="bi bi-x-circle"></i></span>
        </div>
        <h3>{{ $rejectedCount }}</h3>
        <small>Requests declined</small>
    </button>

</div>

        <!-- Appointment Table -->
        <div class="content-card">

            <h5 class="mb-4">All Appointment Requests</h5>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Parent</th>
                            <th>Child</th>
                            <th>Hospital</th>
                            <th>Vaccine</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($appointments as $appointment)

                            <tr data-status="{{ strtolower($appointment->status) }}">
                                <td>{{ $appointment->id }}</td>

                                <td>
                                    {{ $appointment->parent->user->name ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $appointment->child->name ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $appointment->vaccine_name ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $appointment->hospital->hospital_name ?? 'N/A' }}
                                </td>

                               <td>
    {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}
</td>

                               <td>
    {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}
</td>

                               <td>
    <span class="status-badge status-{{ strtolower($appointment->status) }}">
        {{ ucfirst($appointment->status) }}
    </span>

                                </td>

                                <td>
                                    @if($appointment->status === 'pending')

                                        <div class="action-buttons">

                                            <form method="POST"
                                                  action="{{ url('/admin/appointments/'.$appointment->id.'/approve') }}">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    Approve
                                                </button>
                                            </form>

                                            <form method="POST"
                                                  action="{{ url('/admin/appointments/'.$appointment->id.'/reject') }}">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Reject
                                                </button>
                                            </form>

                                        </div>

                                    @else
                                        <span class="text-muted">Processed</span>
                                    @endif
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="text-center py-4">
                                    No appointment requests found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

        <footer class="mt-4 text-center text-muted">
            <small>© {{ date('Y') }} VaxCare. All rights reserved.</small>
        </footer>

    </div>
</div>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const cards = document.querySelectorAll('.stat-card');
    const rows = document.querySelectorAll('tbody tr[data-status]');
    const searchInput = document.getElementById('appointmentSearch');

    let activeFilter = 'all';

    function filterAppointments() {

        const searchValue = searchInput
            ? searchInput.value.toLowerCase()
            : '';

        rows.forEach(row => {

            const status = row.dataset.status;
            const rowText = row.textContent.toLowerCase();

            const matchesStatus =
                activeFilter === 'all' || status === activeFilter;

            const matchesSearch = rowText.includes(searchValue);

            row.style.display =
                matchesStatus && matchesSearch ? '' : 'none';
        });
    }

    cards.forEach(card => {

        card.addEventListener('click', function () {

            cards.forEach(item => item.classList.remove('active'));

            this.classList.add('active');

            activeFilter = this.dataset.filter;

            filterAppointments();
        });

    });

    if (searchInput) {
        searchInput.addEventListener('input', filterAppointments);
    }

});
</script>
</body>
</html>
