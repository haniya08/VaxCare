
@extends('layouts.parent')

@section('title', 'Parent Dashboard | VaxCare')

@section('content')

            <div class="container-fluid px-3 px-lg-4 py-4">

                <!-- Page Heading -->
                <div class="page-heading">

                    <div class="page-heading-copy">

                        <span class="page-icon">
                            <i class="bi bi-speedometer2"></i>
                        </span>

                        <div>
                            <p class="eyebrow mb-1">Parent Portal</p>

                            <h1 class="h3 mb-1">My Dashboard</h1>

                            <p class="text-muted mb-0">
                                Manage your children's vaccination information.
                            </p>
                        </div>

                    </div>

                    <div class="heading-actions">

                        <a
                            href="{{ url('/parent/children/create') }}"
                            class="btn btn-primary btn-sm"
                        >
                            <i class="bi bi-person-plus me-1"></i>
                            Add Child
                        </a>

                    </div>

                </div>

                <!-- Success Message -->
                @if(session('success'))
                    <div class="alert alert-success mt-3">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Dashboard Metrics -->
                <section class="row g-3 mt-1" aria-label="Parent dashboard metrics">

                    <div class="col-12 col-sm-6 col-xl-4">

                        <article class="metric-card metric-primary">

                            <div class="metric-top">
                                <span class="metric-label">Registered Children</span>

                                <span class="metric-icon">
                                    <i class="bi bi-people"></i>
                                </span>
                            </div>

                            <div class="metric-value">
                                {{ $children->count() }}
                            </div>

                            <div class="metric-meta">
                                <span>Your registered children</span>
                            </div>

                        </article>

                    </div>

                    <div class="col-12 col-sm-6 col-xl-4">

                        <article class="metric-card metric-success">

                            <div class="metric-top">
                                <span class="metric-label">Vaccinations Completed</span>

                                <span class="metric-icon">
                                    <i class="bi bi-shield-check"></i>
                                </span>
                            </div>

                            <div class="metric-value">
                                {{ $completedVaccinationsCount }}
                            </div>

                            <div class="metric-meta">
                                <span>Completed vaccinations</span>
                            </div>

                        </article>

                    </div>

                    <div class="col-12 col-sm-6 col-xl-4">

                        <article class="metric-card metric-warning">

                            <div class="metric-top">
                                <span class="metric-label">Upcoming Vaccinations</span>

                                <span class="metric-icon">
                                    <i class="bi bi-calendar-event"></i>
                                </span>
                            </div>

                            <div class="metric-value">
                                {{ $upcomingVaccinationsCount }}
                            </div>

                            <div class="metric-meta">
                                <span>Approved appointments awaiting vaccination</span>
                            </div>

                        </article>

                    </div>

                </section>

                <!-- Children Section -->
                <section class="panel mt-3" id="children">

                    <div class="panel-header">

                        <div>
                            <h2 class="h5 mb-1 section-title">
                                <i class="bi bi-people"></i>
                                <span>My Children</span>
                            </h2>

                            <p class="text-muted mb-0">
                                View and manage your registered children.
                            </p>
                        </div>

                        <a
                            href="{{ url('/parent/children/create') }}"
                            class="btn btn-primary btn-sm"
                        >
                            <i class="bi bi-plus-lg me-1"></i>
                            Add Child
                        </a>

                    </div>

                    @if($children->isEmpty())

                        <div class="text-center py-5">

                            <i
                                class="bi bi-people text-muted"
                                style="font-size: 42px;"
                            ></i>

                            <h6 class="mt-3">No Children Registered Yet</h6>

                            <p class="text-muted mb-3">
                                Add your child's information to get started.
                            </p>

                            <a
                                href="{{ url('/parent/children/create') }}"
                                class="btn btn-primary btn-sm"
                            >
                                Register a Child
                            </a>

                        </div>

                    @else

                        <div class="table-responsive">

                            <table class="table align-middle mb-0">

                                <thead>
                                    <tr>
                                        <th scope="col">Child's Name</th>
                                        <th scope="col">Date of Birth</th>
                                        <th scope="col">Gender</th>
                                        <th scope="col">Birth Certificate</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach($children as $child)

                                        <tr>
                                            <td class="fw-semibold">
                                                {{ $child->name }}
                                            </td>

                                            <td>
                                                {{ \Carbon\Carbon::parse($child->date_of_birth)->format('d M Y') }}
                                            </td>

                                            <td>
                                                {{ ucfirst($child->gender) }}
                                            </td>

                                            <td>
                                                {{ $child->birth_certificate_number ?? 'Not provided' }}
                                            </td>
                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @endif

                </section>

               

</div>

@endsection
