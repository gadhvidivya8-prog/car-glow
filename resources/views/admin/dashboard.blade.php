<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CAR GLOW | Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --navy: #0b1d32;
            --blue: #163858;
            --gold: #e7b653;
            --white: #ffffff;
            --muted: #a9bfd4;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f2f5f9;
            font-family: Arial, sans-serif;
            color: #26384a;
        }

        .header {
            background: var(--navy);
            padding: 20px 35px;
            color: white;
            border-bottom: 3px solid var(--gold);
        }

        .brand {
            color: var(--gold);
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .header small {
            color: var(--muted);
        }

        .nav-area {
            background: white;
            padding: 12px 30px;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .nav-link-custom {
            color: #334b62;
            text-decoration: none;
            padding: 11px 16px;
            border-radius: 7px;
            font-weight: 600;
            font-size: 14px;
        }

        .nav-link-custom:hover,
        .nav-link-custom.active {
            background: var(--navy);
            color: white;
        }

        .main {
            max-width: 1250px;
            margin: auto;
            padding: 35px 25px;
        }

        .welcome-title {
            color: var(--navy);
            font-weight: 800;
        }

        .welcome-text {
            color: #748397;
        }

        .stat-card {
            background: white;
            border-radius: 13px;
            padding: 23px;
            height: 100%;
            border: 1px solid #e6ebf1;
            box-shadow: 0 5px 18px rgba(20,40,60,.05);
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 9px 24px rgba(20,40,60,.10);
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 11px;
            background: #edf3f9;
            color: var(--blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 17px;
        }

        .stat-number {
            font-size: 31px;
            font-weight: 800;
            color: var(--navy);
            margin: 8px 0;
        }

        .stat-label {
            color: #718096;
            font-size: 14px;
        }

        .card-link {
            display: inline-block;
            margin-top: 18px;
            background: var(--gold);
            color: var(--navy);
            padding: 10px 17px;
            border-radius: 7px;
            font-weight: 700;
            text-decoration: none;
        }

        .card-link:hover {
            background: #d6a43e;
            color: var(--navy);
        }

        .info-panel {
            background: var(--navy);
            color: white;
            padding: 25px;
            border-radius: 13px;
            margin-top: 30px;
        }

        .info-panel i {
            color: var(--gold);
            font-size: 27px;
        }

        .info-panel p {
            color: var(--muted);
            margin-bottom: 0;
        }

        .logout-btn {
            border: 1px solid var(--gold);
            color: var(--gold);
            background: transparent;
            border-radius: 7px;
            padding: 9px 16px;
            font-weight: 600;
        }

        .logout-btn:hover {
            background: var(--gold);
            color: var(--navy);
        }

        @media(max-width: 600px) {
            .header {
                padding: 18px;
            }

            .nav-area {
                padding: 12px;
            }

            .nav-link-custom {
                padding: 9px 11px;
                font-size: 12px;
            }

            .main {
                padding: 25px 15px;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header class="header d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <div class="brand">
                <i class="bi bi-car-front-fill"></i> CAR GLOW
            </div>
            <small>Car Washing Services | Admin Panel</small>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </header>

    <!-- NAVIGATION TABS -->
    <nav class="nav-area">

        <a href="{{ route('admin.dashboard') }}" class="nav-link-custom active">
            <i class="bi bi-grid-fill"></i> Dashboard
        </a>

        <a href="{{ route('admin.bookings', ['mode' => 'manage']) }}" class="nav-link-custom">
            <i class="bi bi-calendar-check"></i> Manage Bookings
        </a>

        <a href="{{ route('admin.bookings', ['mode' => 'daily']) }}" class="nav-link-custom">
            <i class="bi bi-calendar-day"></i> Today's Bookings
        </a>

        <a href="{{ route('admin.bookings', ['mode' => 'monthly']) }}" class="nav-link-custom">
            <i class="bi bi-calendar-month"></i> Monthly Bookings
        </a>

        <a href="{{ route('admin.reviews') }}" class="nav-link-custom">
            <i class="bi bi-star-fill"></i> Customer Feedback
        </a>

    </nav>

    <!-- MAIN CONTENT -->
    <main class="main">

        <div class="mb-4">
            <h2 class="welcome-title">Admin Dashboard</h2>
            <p class="welcome-text">
                Welcome, Admin! Manage your CAR GLOW washing station here.
            </p>
        </div>

        <!-- SUMMARY CARDS -->
        <div class="row g-4">

            <!-- 1. TOTAL BOOKINGS -->
            <div class="col-md-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-calendar-check-fill"></i>
                    </div>

                    <div class="stat-label">Total Bookings</div>
                    <div class="stat-number">{{ $totalBookings }}</div>

                    <a href="{{ route('admin.bookings', ['mode' => 'manage']) }}" class="card-link">
                        View Bookings <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- 2. TODAY'S BOOKINGS -->
            <div class="col-md-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-calendar-day"></i>
                    </div>

                    <div class="stat-label">Today's Bookings</div>
                    <div class="stat-number">{{ $todayBookings }}</div>

                    <a href="{{ route('admin.bookings', ['mode' => 'daily']) }}" class="card-link">
                        View Today <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- 3. MONTHLY BOOKINGS -->
            <div class="col-md-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-calendar-month"></i>
                    </div>

                    <div class="stat-label">Monthly Bookings</div>
                    <div class="stat-number">{{ $monthlyBookings }}</div>

                    <a href="{{ route('admin.bookings', ['mode' => 'monthly']) }}" class="card-link">
                        View Monthly <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- 4. CUSTOMER REVIEWS -->
            <div class="col-md-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-star-fill"></i>
                    </div>

                    <div class="stat-label">Customer Reviews</div>
                    <div class="stat-number">{{ $totalReviews }}</div>

                    <a href="{{ route('admin.reviews') }}" class="card-link">
                        View Feedback <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

        </div>

        <!-- INFORMATION PANEL -->
        <div class="info-panel">
            <div class="d-flex align-items-center gap-3">
                <i class="bi bi-shield-check"></i>

                <div>
                    <h5 class="fw-bold mb-1">CAR GLOW Administration</h5>

                    <p>
                        Manage all customer bookings, check today's appointments,
                        view monthly records and customer feedback.
                    </p>
                </div>
            </div>
        </div>

    </main>

</body>
</html>
```