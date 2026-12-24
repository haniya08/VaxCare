
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | VaxCare</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body>

<div class="admin-shell">

    @include('layouts.admin-sidebar')

    <div class="admin-main">

        @include('layouts.admin-header')

        <main class="dashboard-content">
            <div class="container-fluid px-3 px-lg-4 py-4">

                <div class="page-heading">
                    <div class="page-heading-copy">
                        <span class="page-icon">
                            <i class="bi bi-speedometer2"></i>
                        </span>

                        <div>
                            <p class="eyebrow mb-1">Overview</p>
                            <h1 class="h3 mb-1">Vaccination Overview</h1>
                            <p class="text-muted mb-0">
                                Monitor vaccination records, registered children,
                                parents, and hospitals.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Dashboard Statistics --}}

                <section class="row g-3 mt-1" aria-label="Dashboard metrics">

                    <div class="col-12 col-sm-6 col-xl-3">
                        <article class="metric-card metric-primary">
                            <div class="metric-top">
                                <span class="metric-label">Registered Children</span>
                                <span class="metric-icon">
                                    <i class="bi bi-people"></i>
                                </span>
                            </div>
                            <div class="metric-value">{{ $childrenCount }}</div>
                            <div class="metric-meta">
                                <span>Total registered children</span>
                            </div>
                        </article>
                    </div>

                    <div class="col-12 col-sm-6 col-xl-3">
                        <article class="metric-card metric-success">
                            <div class="metric-top">
                                <span class="metric-label">Pending Requests</span>
                                <span class="metric-icon">
                                    <i class="bi bi-calendar-check"></i>
                                </span>
                            </div>
                            <div class="metric-value">{{ $pendingAppointments }}</div>
                            <div class="metric-meta">
                                <span>Awaiting admin approval</span>
                            </div>
                        </article>
                    </div>

                    <div class="col-12 col-sm-6 col-xl-3">
                        <article class="metric-card metric-warning">
                            <div class="metric-top">
                                <span class="metric-label">Registered Parents</span>
                                <span class="metric-icon">
                                    <i class="bi bi-person-hearts"></i>
                                </span>
                            </div>
                            <div class="metric-value">{{ $parentsCount }}</div>
                            <div class="metric-meta">
                                <span>Total parent accounts</span>
                            </div>
                        </article>
                    </div>

                    <div class="col-12 col-sm-6 col-xl-3">
                        <article class="metric-card metric-danger">
                            <div class="metric-top">
                                <span class="metric-label">Registered Hospitals</span>
                                <span class="metric-icon">
                                    <i class="bi bi-hospital"></i>
                                </span>
                            </div>
                            <div class="metric-value">{{ $hospitalsCount }}</div>
                            <div class="metric-meta">
                                <span>Total hospital accounts</span>
                            </div>
                        </article>
                    </div>

                </section>

                {{-- Appointment Requests --}}

                <section class="panel mt-4">

                    <div class="panel-header">
                        <div>
                            <h2 class="h5 mb-1 section-title">
                                <i class="bi bi-calendar-check"></i>
                                <span>Appointment Requests</span>
                            </h2>
                            <p class="text-muted mb-0">
                                Review and process appointment requests submitted by parents.
                            </p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">

                            <thead>
                                <tr>
                                    <th>Parent</th>
                                    <th>Child</th>
                                    <th>Hospital</th>
                                    <th>Requested Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($appointments as $appointment)

                                    <tr>
                                        <td>
                                            {{ $appointment->parent?->user?->name ?? 'Unknown' }}
                                        </td>

                                        <td>
                                            {{ $appointment->child?->name ?? 'Unknown' }}
                                        </td>

                                        <td>
                                            {{ $appointment->hospital?->hospital_name ?? 'Unknown' }}
                                        </td>

                                        <td>
                                            {{ $appointment->appointment_date->format('d M Y') }}
                                        </td>

                                        <td>
                                            {{ date('h:i A', strtotime($appointment->appointment_time)) }}
                                        </td>

                                        <td>
                                            @if ($appointment->status === 'pending')
                                                <span class="badge text-bg-warning">Pending</span>
                                            @elseif ($appointment->status === 'approved')
                                                <span class="badge text-bg-success">Approved</span>
                                            @elseif ($appointment->status === 'rejected')
                                                <span class="badge text-bg-danger">Rejected</span>
                                            @else
                                                <span class="badge text-bg-secondary">
                                                    {{ ucfirst($appointment->status) }}
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($appointment->status === 'pending')

                                                <form action="{{ url('/admin/appointments/'.$appointment->id.'/approve') }}"
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success btn-sm">
                                                        Approve
                                                    </button>
                                                </form>

                                                <form action="{{ url('/admin/appointments/'.$appointment->id.'/reject') }}"
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        Reject
                                                    </button>
                                                </form>

                                            @else
                                                <span class="text-muted">Processed</span>
                                            @endif
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            No appointment requests have been submitted yet.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>
                    </div>

                </section>

                {{-- Recent Users --}}

                <section class="panel mt-4">

                    <div class="panel-header">
                        <div>
                            <h2 class="h5 mb-1 section-title">
                                <i class="bi bi-people"></i>
                                <span>Recent Users</span>
                            </h2>
                            <p class="text-muted mb-0">
                                Latest registered accounts across VaxCare.
                            </p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">

                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Registered</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($recentUsers as $user)

                                    <tr>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ ucfirst($user->role) }}</td>
                                        <td>{{ $user->created_at->format('d M Y') }}</td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            No users registered yet.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>
                    </div>

                </section>

            </div>
        </main>

        <footer class="admin-footer">
            <div class="container-fluid px-3 px-lg-4">
                <span>VaxCare &copy; 2026. Vaccination Management System.</span>
                <span>Admin Dashboard</span>
            </div>
        </footer>

    </div>
</div>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>

</body>
</html>
