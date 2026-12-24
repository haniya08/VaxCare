@extends('layouts.hospital')

@section('title', 'Hospital Dashboard | VaxCare')

@section('content')

<div class="container-fluid hospital-dashboard-page">

    {{-- Welcome Header --}}
    <div class="hospital-dashboard-header">
        <div>
            <span class="hospital-dashboard-eyebrow">HOSPITAL PORTAL</span>
            <h2>Welcome, {{ $hospital->hospital_name }}</h2>
            <p>Here's an overview of your hospital's vaccination activity.</p>
        </div>

        <a href="{{ url('/hospital/profile') }}" class="hospital-profile-btn">
            <i class="bi bi-person-gear"></i>
            Edit Profile
        </a>
    </div>

    {{-- Summary Cards --}}
    <div class="hospital-dashboard-stats">

        <div class="hospital-stat-card">
            <div class="hospital-stat-icon blue">
                <i class="bi bi-calendar-check"></i>
            </div>
            <div>
                <p>Total Appointments</p>
                <h3>{{ $totalAppointments }}</h3>
            </div>
        </div>

        <div class="hospital-stat-card">
            <div class="hospital-stat-icon orange">
                <i class="bi bi-calendar-event"></i>
            </div>
            <div>
                <p>Upcoming Appointments</p>
                <h3>{{ $upcomingAppointments }}</h3>
            </div>
        </div>

        <div class="hospital-stat-card">
            <div class="hospital-stat-icon green">
                <i class="bi bi-calendar-check-fill"></i>
            </div>
            <div>
                <p>Past Appointments</p>
                <h3>{{ $pastAppointments }}</h3>
            </div>
        </div>

        <div class="hospital-stat-card">
            <div class="hospital-stat-icon purple">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <p>Recent Activity</p>
                <h3>{{ $recentAppointments->count() }}</h3>
                <span>Latest appointments shown below</span>
            </div>
        </div>

    </div>

    {{-- Main Dashboard Content --}}
    <div class="hospital-dashboard-grid">

        {{-- Recent Appointments --}}
        <div class="hospital-dashboard-panel">
            <div class="hospital-panel-heading">
                <div>
                    <h4>Recent Appointments</h4>
                    <p>Your latest approved appointments</p>
                </div>

                <a href="{{ route('hospital.appointments') }}">View All <i class="bi bi-arrow-right"></i></a>
            </div>

            @forelse($recentAppointments as $appointment)

                <div class="hospital-recent-item">
                    <div class="hospital-recent-icon">
                        <i class="bi bi-person"></i>
                    </div>

                    <div class="hospital-recent-info">
                        <h6>{{ $appointment->child->name ?? 'Unknown Patient' }}</h6>
                        <p>
                            {{ $appointment->vaccine_name }}
                            <span>·</span>
                            {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y') }}
                        </p>
                    </div>

                    <span class="hospital-appointment-status">
                        {{ ucfirst($appointment->vaccination_status ?? 'Awaiting Outcome') }}
                    </span>
                </div>

            @empty

                <div class="hospital-dashboard-empty">
                    <i class="bi bi-calendar2-x"></i>
                    <h5>No appointments yet</h5>
                    <p>Approved appointments will appear here.</p>
                </div>

            @endforelse
        </div>

        {{-- Quick Actions --}}
        <div class="hospital-dashboard-panel hospital-quick-actions">
            <div class="hospital-panel-heading">
                <div>
                    <h4>Quick Actions</h4>
                    <p>Manage your hospital portal</p>
                </div>
            </div>

            <a href="{{ route('hospital.appointments') }}">
                <i class="bi bi-calendar2-week"></i>
                <span>
                    <strong>Appointments</strong>
                    <small>Manage scheduled visits</small>
                </span>
                <i class="bi bi-chevron-right"></i>
            </a>

            <a href="{{ route('hospital.patients') }}">
                <i class="bi bi-people"></i>
                <span>
                    <strong>Patient Directory</strong>
                    <small>View patient information</small>
                </span>
                <i class="bi bi-chevron-right"></i>
            </a>

            <a href="{{ route('hospital.vaccination-records') }}">
                <i class="bi bi-clipboard2-check"></i>
                <span>
                    <strong>Vaccination Records</strong>
                    <small>Review recorded outcomes</small>
                </span>
                <i class="bi bi-chevron-right"></i>
            </a>

        </div>

    </div>

</div>

@endsection
