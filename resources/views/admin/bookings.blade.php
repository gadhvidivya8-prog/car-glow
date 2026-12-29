
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CAR GLOW - Manage Bookings</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --navy: #102536;
            --blue: #183d5b;
            --gold: #e7b653;
            --light: #f4f7fb;
            --text: #26384a;
        }

        body {
            background: var(--light);
            font-family: Arial, sans-serif;
            color: var(--text);
        }

        .topbar {
            background: var(--navy);
            color: white;
            padding: 22px 35px;
            box-shadow: 0 3px 12px rgba(0,0,0,.12);
        }

        .brand {
            color: var(--gold);
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .page-container {
            padding: 30px;
        }

        .page-title {
            color: var(--navy);
            font-weight: 800;
        }

        .filter-box {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.05);
            margin-bottom: 22px;
        }

        .filter-btn {
            border: 1px solid var(--navy);
            color: var(--navy);
            background: white;
            padding: 10px 19px;
            border-radius: 7px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: var(--navy);
            color: white;
        }

        .gold-btn {
            background: var(--gold);
            color: var(--navy);
            border: none;
            padding: 10px 18px;
            border-radius: 7px;
            font-weight: 700;
        }

        .gold-btn:hover {
            background: #d6a33e;
            color: var(--navy);
        }

        .table-card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 3px 15px rgba(0,0,0,.05);
        }

        .table thead th {
            background: var(--navy);
            color: white;
            padding: 15px 12px;
            white-space: nowrap;
            font-size: 13px;
        }

        .table tbody td {
            padding: 14px 12px;
            vertical-align: middle;
            font-size: 14px;
        }

        .table tbody tr:hover {
            background: #f7faff;
        }

        .form-select {
            min-width: 125px;
            border-color: #d5dce5;
        }

        .status-btn {
            background: var(--navy);
            color: white;
            border: none;
            border-radius: 6px;
            padding: 7px 13px;
            font-size: 13px;
            font-weight: 600;
        }

        .status-btn:hover {
            background: var(--blue);
            color: white;
        }

        .count-text {
            color: var(--navy);
            font-weight: 700;
        }

        .empty-box {
            text-align: center;
            padding: 55px 15px;
            color: #758395;
        }

        .empty-box i {
            font-size: 42px;
            color: var(--gold);
        }

        @media(max-width: 768px) {
            .topbar {
                padding: 18px;
            }

            .page-container {
                padding: 18px 12px;
            }

            .filter-box,
            .table-card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="brand">
            <i class="bi bi-car-front-fill"></i> CAR GLOW
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-light fw-semibold">
            <i class="bi bi-arrow-left"></i> Dashboard
        </a>
    </div>

    <div class="page-container">

        <!-- PAGE TITLE -->
        <div class="mb-4">
            <h2 class="page-title">Manage Bookings</h2>
            <p class="text-secondary mb-0">
                View customer bookings and manage their booking status.
            </p>
        </div>

        <!-- FILTERS -->
        <div class="filter-box">

            <div class="d-flex flex-wrap gap-2 mb-3">

                <a href="{{ route('admin.bookings', ['mode' => 'manage']) }}"
                   class="filter-btn {{ $mode == 'manage' ? 'active' : '' }}">
                    <i class="bi bi-calendar-check"></i> All Bookings
                </a>

                <a href="{{ route('admin.bookings', ['mode' => 'daily']) }}"
                   class="filter-btn {{ $mode == 'daily' ? 'active' : '' }}">
                    <i class="bi bi-calendar-day"></i> Today's Bookings
                </a>

                <a href="{{ route('admin.bookings', ['mode' => 'monthly']) }}"
                   class="filter-btn {{ $mode == 'monthly' ? 'active' : '' }}">
                    <i class="bi bi-calendar-month"></i> Monthly Bookings
                </a>

            </div>

            <!-- MONTH FILTER -->
            @if($mode == 'monthly')
                <form action="{{ route('admin.bookings') }}" method="GET"
                      class="row g-2 align-items-end">

                    <input type="hidden" name="mode" value="monthly">

                    <div class="col-md-3 col-6">
                        <label class="form-label fw-semibold">Select Month</label>
                        <select name="month" class="form-select">
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}"
                                    {{ request('month', now()->month) == $m ? 'selected' : '' }}>
                                    {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-2 col-6">
                        <label class="form-label fw-semibold">Select Year</label>
                        <select name="year" class="form-select">
                            @for($y = now()->year - 2; $y <= now()->year + 2; $y++)
                                <option value="{{ $y }}"
                                    {{ request('year', now()->year) == $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="gold-btn w-100">
                            <i class="bi bi-search"></i> Show
                        </button>
                    </div>

                </form>
            @endif

        </div>

        <!-- BOOKING TABLE -->
        <div class="table-card">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h5 class="page-title mb-0">
                    @if($mode == 'daily')
                        Today's Bookings
                    @elseif($mode == 'monthly')
                        Monthly Bookings
                    @else
                        All Bookings
                    @endif
                </h5>

                <span class="count-text">
                    Total Bookings: {{ $bookings->count() }}
                </span>
            </div>

            @if($bookings->count() > 0)

                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Customer</th>
                                <th>Phone</th>
                                <th>Service</th>
                                <th>Price</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Manage</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($bookings as $booking)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td class="fw-semibold">
                                        {{ $booking->name }}
                                    </td>

                                    <td>{{ $booking->phone }}</td>

                                    <td>{{ $booking->service }}</td>

                                    <td>
                                        ₹{{ number_format($booking->price ?? 0) }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}
                                    </td>

                                    <td>{{ $booking->booking_time }}</td>

                                    <td>
                                        {{ $booking->message ?: '—' }}
                                    </td>

                                    <td>
                                        @php
                                            $statusColor = [
                                                'Pending' => 'warning',
                                                'Confirmed' => 'primary',
                                                'Waiting' => 'info',
                                                'Completed' => 'success',
                                                'Cancelled' => 'danger'
                                            ];
                                        @endphp

                                        <span class="badge text-bg-{{ $statusColor[$booking->status] ?? 'secondary' }}">
                                            {{ $booking->status }}
                                        </span>
                                    </td>

                                    <td>
                                        <form action="{{ route('admin.bookings.update', $booking->id) }}"
                                              method="POST">
                                            @csrf

                                            <div class="d-flex flex-column gap-2">
                                                <select name="status" class="form-select form-select-sm" required>
                                                    @foreach(['Pending', 'Confirmed', 'Waiting', 'Completed', 'Cancelled'] as $status)
                                                        <option value="{{ $status }}"
                                                            {{ $booking->status == $status ? 'selected' : '' }}>
                                                            {{ $status }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                                <button type="submit" class="status-btn">
                                                    <i class="bi bi-check-circle"></i> Update
                                                </button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            @else

                <div class="empty-box">
                    <i class="bi bi-calendar-x"></i>
                    <h5 class="mt-3">No Bookings Found</h5>
                    <p class="mb-0">There are no bookings available for this selection.</p>
                </div>

            @endif

        </div>

    </div>

</body>
</html>
