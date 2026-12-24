<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Children | VaxCare</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <style>
        * {
            box-sizing: border-box;
        }

        body, .admin-shell {
            background: #0b1220;
            color: #e2e8f0;
        }

        .admin-shell {
            display: flex;
            min-height: 100vh;
        }

         .admin-main {
            flex: 1;
            min-width: 0;
            padding: 32px;
            background:
                radial-gradient(circle at 90% 5%, rgba(59,130,246,.07), transparent 30%),
                linear-gradient(135deg, #0d1526, #101a2e);
        }

        /* Page Heading */
        .parents-heading {
            margin-bottom: 28px;
            margin-top: 10px;
        }

        .parents-heading h2 {
            color: #f1f5f9;
            font-size: 26px;
            font-weight: 750;
        }

        .parents-heading p {
            color: #94a3b8;
            margin: 5px 0 0;
        }

        /* Statistics */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: #172338;
            border: 1px solid #293950;
            border-radius: 14px;
            padding: 19px 22px;
            box-shadow: 0 5px 18px rgba(0,0,0,.12);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-card p {
            color: #a5b4c9;
            font-size: 13px;
            font-weight: 600;
            margin: 0;
        }

        .stat-card h3 {
            color: #f1f5f9;
            font-size: 28px;
            font-weight: 750;
            margin: 12px 0 3px;
        }

        .stat-card small {
            color: #8192aa;
            font-size: 11px;
        }

        .stat-icon {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 18px;
            background: rgba(59,130,246,.16);
            color: #60a5fa;
        }

        /* Directory */
        .content-card {
            background: #172338;
            border: 1px solid #293950;
            border-radius: 15px;
            padding: 24px;
            box-shadow: 0 8px 28px rgba(0,0,0,.14);
        }

        .content-card h5 {
            color: #e2eaf5;
            font-size: 17px;
            font-weight: 700;
            margin: 0;
        }

        .directory-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin: 20px 0;
            flex-wrap: wrap;
        }

        .directory-search {
            background: #101c30;
            border: 1px solid #34445c;
            color: #e2e8f0;
            border-radius: 9px;
            padding: 10px 14px;
            width: 280px;
            max-width: 100%;
            outline: none;
        }

        .directory-search::placeholder {
            color: #8192aa;
        }

        .directory-search:focus {
            border-color: #4385f5;
        }

        /* Table */
        .table-responsive {
            overflow-x: auto;
        }

        .table {
            margin: 0;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 850px;
        }

        .table thead th {
            background: linear-gradient(110deg, #244b83, #315f9d, #405b9b);
            color: #eaf2ff;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .7px;
            padding: 16px 13px;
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
            background: #172338;
            color: #cbd5e1;
            font-size: 13px;
            padding: 16px 13px;
            border-bottom: 1px solid #293950;
            vertical-align: middle;
        }

        .table tbody tr:nth-child(even) td {
            background: #1b2a40;
        }

        .table tbody tr:hover td {
            background: #223650;
        }

        /* Children-specific details */
        .child-name {
            color: #f1f5f9;
            font-weight: 600;
        }

        .parent-name {
            color: #9fc5f5;
            font-weight: 600;
        }

        .gender-badge {
            display: inline-block;
            background: rgba(59,130,246,.15);
            color: #7db3ff;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 600;
        }

        .empty-state {
            text-align: center;
            color: #94a3b8 !important;
            padding: 35px !important;
        }

        footer {
            color: #8192aa !important;
        }

        @media(max-width: 768px) {
            .admin-main {
                padding: 18px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .content-card {
                padding: 16px;
            }

            .directory-search {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="admin-shell">

    @include('layouts.admin-sidebar')

    <div class="admin-main">
        @include('layouts.admin-header')

        <!-- Page Heading -->
        <div class="parents-heading">
            <h2>Children Management</h2>
            <p>View and manage all children registered through parent accounts.</p>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">

            <div class="stat-card">
                <div class="stat-top">
                    <p>Total Registered Children</p>
                    <div class="stat-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>

                <h3>{{ $childrenCount }}</h3>
                <small>Children registered in the system</small>
            </div>

        </div>

        <!-- Children Directory -->
        <div class="content-card">

            <h5>Children Directory</h5>

            <div class="directory-controls">

                <div>
                    <small style="color:#8192aa;">
                        All children registered through parent accounts
                    </small>
                </div>

                <input
                    type="text"
                    id="childSearch"
                    class="directory-search"
                    placeholder="Search children or parents..."
                >

            </div>

            <div class="table-responsive">

                <table class="table" id="childrenTable">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Child Name</th>
                            <th>Parent Name</th>
                            <th>Parent Email</th>
                            <th>Date of Birth</th>
                            <th>Gender</th>
                            <th>Birth Certificate No.</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($children as $child)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <span class="child-name">
                                        {{ $child->name }}
                                    </span>
                                </td>

                                <td>
                                    <span class="parent-name">
                                        {{ $child->parent->user->name ?? 'N/A' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $child->parent->user->email ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $child->date_of_birth
                                        ? \Carbon\Carbon::parse($child->date_of_birth)->format('M d, Y')
                                        : 'N/A' }}
                                </td>

                                <td>
                                    <span class="gender-badge">
                                        {{ ucfirst($child->gender ?? 'N/A') }}
                                    </span>
                                </td>

                                <td>
                                    {{ $child->birth_certificate_number ?? 'N/A' }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="empty-state">
                                    <i class="bi bi-people"></i>
                                    No registered children found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script>
    document.getElementById('childSearch').addEventListener('input', function () {

        const searchValue = this.value.toLowerCase();

        document.querySelectorAll('#childrenTable tbody tr').forEach(row => {

            row.style.display = row.innerText.toLowerCase().includes(searchValue)
                ? ''
                : 'none';

        });

    });
</script>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>
