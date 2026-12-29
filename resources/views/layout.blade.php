
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CAR GLOW | Premium Car Care</title>

    <!-- Bootstrap 6 Alpha -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #102b49;
            --navy-dark: #0a1d33;
            --blue: #245987;
            --blue-light: #eaf2f9;
            --gold: #d6a63b;
            --gold-light: #f5e6bd;
            --white: #ffffff;
            --text: #24364a;
            --muted: #718096;
            --border: #e3eaf1;
            --page: #f4f7fb;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: var(--page);
            color: var(--text);
            font-family: 'Manrope', sans-serif;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 265px;
            height: 100vh;
            min-height: 0;
            padding: 27px 19px;
            background: linear-gradient(180deg, var(--navy), var(--navy-dark));
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 1000;
            box-shadow: 5px 0 25px rgba(10, 29, 51, .10);

            /* Scrollbar design */
            scrollbar-width: thin;
            scrollbar-color: #d6aa43 #102b49;
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: #102b49;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #d6aa43;
            border-radius: 10px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 7px 5px 25px;
            margin-bottom: 25px;
            border-bottom: 1px solid rgba(255,255,255,.13);
            color: white;
            flex-shrink: 0;
        }

        .brand-mark {
            width: 49px;
            height: 49px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: linear-gradient(145deg, #f1d48c, var(--gold));
            color: var(--navy-dark);
            font-size: 25px;
            box-shadow: 0 7px 20px rgba(214,166,59,.2);
        }

        .brand-name {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 1.4px;
            line-height: 1.1;
        }

        .brand-tagline {
            display: block;
            margin-top: 5px;
            color: #c2d0df;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .nav-label {
            padding: 10px 13px;
            color: #91a8c0;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .sidebar nav {
            flex-shrink: 0;
        }

        .sidebar a,
        .sidebar button {
            display: flex;
            align-items: center;
            gap: 13px;
            width: 100%;
            margin: 5px 0;
            padding: 13px 14px;
            border: 1px solid transparent;
            border-radius: 11px;
            background: transparent;
            color: #e0e9f2;
            text-decoration: none;
            text-align: left;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            transition: .25s ease;
        }

        .sidebar a i,
        .sidebar button i {
            width: 20px;
            color: #e4bd64;
            font-size: 17px;
        }

        .sidebar a:hover,
        .sidebar button:hover,
        .sidebar a.active,
        .sidebar a.section-active {
            background: rgba(214,166,59,.14);
            border-color: rgba(214,166,59,.35);
            color: #ffffff;
            transform: translateX(3px);
        }

        .sidebar a.active i,
        .sidebar a.section-active i {
            color: #f3d58d;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 19px;
            border-top: 1px solid rgba(255,255,255,.13);
            flex-shrink: 0;
        }

        .sidebar-note {
            margin: 0 5px 14px;
            padding: 14px;
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 12px;
            background: rgba(255,255,255,.05);
            color: #c1d0df;
            font-size: 11px;
            line-height: 1.8;
        }

        .sidebar-note i {
            color: #e4bd64;
            margin-right: 5px;
        }

        /* MAIN AREA */

        .main {
            min-height: 100vh;
            margin-left: 265px;
            padding: 32px 38px;
            background: var(--page);
        }

        /* COMMON TOPBAR */

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 28px;
        }

        .eyebrow {
            color: #a47a22;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .page-title {
            display: inline-block;
            margin: 5px 0 0;
            color: var(--navy);
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .user-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 7px 15px 7px 7px;
            border: 1px solid var(--border);
            border-radius: 40px;
            background: white;
            color: var(--navy);
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(16,43,73,.05);
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--gold-light);
            color: var(--navy);
        }

        /* COMMON CONTENT SUPPORT */

        .main .card {
            border: 1px solid var(--border);
            border-radius: 15px;
            background: white;
            color: var(--text);
            box-shadow: 0 5px 18px rgba(16,43,73,.045);
        }

        .main .card h1,
        .main .card h2,
        .main .card h3,
        .main .card h4,
        .main .card h5 {
            color: var(--navy);
        }

        .main .form-control,
        .main .form-select {
            border: 1px solid #d8e1eb;
            border-radius: 9px;
            padding: 11px 13px;
            background-color: #ffffff;
            color: var(--text);
            font-size: 13px;
        }

        .main .form-control::placeholder {
            color: #9aa8b8;
        }

        .main .form-control:focus,
        .main .form-select:focus {
            border-color: var(--gold);
            background-color: #ffffff;
            color: var(--text);
            box-shadow: 0 0 0 .2rem rgba(214,166,59,.14);
        }

        .main .form-select option {
            background: #ffffff;
            color: var(--text);
        }

        .main table {
            color: var(--text);
            border-color: var(--border);
        }

        .main table th {
            background: var(--blue-light);
            color: var(--navy);
        }

        .main table td {
            background: #ffffff;
            color: var(--text);
        }

        .main .text-muted {
            color: var(--muted) !important;
        }

        /* RESPONSIVE */

        @media (max-width: 991px) {
            .sidebar {
                position: relative;
                inset: auto;
                width: 100%;
                height: auto;
                min-height: auto;
                max-height: none;
                overflow: visible;
                padding: 15px;
            }

            .brand {
                padding: 5px 5px 15px;
                margin-bottom: 10px;
            }

            .sidebar nav {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }

            .nav-label {
                width: 100%;
            }

            .sidebar a,
            .sidebar button {
                width: auto;
                margin: 0;
            }

            .sidebar-bottom {
                margin-top: 10px;
                padding-top: 10px;
            }

            .sidebar-note {
                display: none;
            }

            .main {
                margin-left: 0;
                padding: 22px;
            }
        }

        @media (max-width: 576px) {
            .main {
                padding: 16px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-title {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-mark">
                <i class="bi bi-car-front-fill"></i>
            </div>

            <div>
                <div class="brand-name">CAR GLOW</div>
                <span class="brand-tagline">PREMIUM CAR CARE</span>
            </div>
        </div>

        <nav>
            <div class="nav-label">Main Menu</div>

            <a href="{{ route('dashboard') }}"
               id="dashboardNav"
               class="{{ request()->routeIs('dashboard', 'dashboard.page') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                Dashboard
            </a>

            <a href="{{ route('booking.create') }}"
               class="{{ request()->routeIs('booking.*') ? 'active' : '' }}">
                <i class="bi bi-calendar2-check"></i>
                Book Appointment
            </a>

            <a href="{{ route('my.bookings') }}"
               class="{{ request()->routeIs('my.bookings') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i>
                My Bookings
            </a>

            <a href="{{ route('profile') }}"
               class="{{ request()->routeIs('profile') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i>
                My Profile / Status
            </a>

            <a href="{{ route('customer.feedback') }}"
               class="{{ request()->routeIs('customer.feedback') ? 'active' : '' }}">
                <i class="bi bi-star"></i>
                Customer Feedback
            </a>

            <a href="{{ request()->routeIs('dashboard') ? '#contact' : route('dashboard') . '#contact' }}"
               id="contactNav">
                <i class="bi bi-telephone"></i>
                Contact Us
            </a>
        </nav>

        <div class="sidebar-bottom">

            <div class="sidebar-note">
                <i class="bi bi-shield-check"></i>
                Premium car care, professional cleaning and a shine that lasts.
            </div>

            @if (auth()->check())
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">
                        <i class="bi bi-box-arrow-left"></i>
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}">
                    <i class="bi bi-box-arrow-left"></i>
                    Login
                </a>
            @endif

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">
        @yield('main')
    </main>

    <script>
    document.addEventListener('DOMContentLoaded', function () {

        const contactLink = document.getElementById('contactNav');
        const dashboardLink = document.getElementById('dashboardNav');
        const contactSection = document.getElementById('contact');

        if (!contactLink || !contactSection || !dashboardLink) {
            return;
        }

        function updateActiveLink() {

            const rect = contactSection.getBoundingClientRect();

            const contactVisible =
                rect.top < window.innerHeight * 0.65 &&
                rect.bottom > 100;

            if (contactVisible) {
                contactLink.classList.add('section-active');
                dashboardLink.classList.remove('active');
            } else {
                contactLink.classList.remove('section-active');

                if (window.scrollY < 150) {
                    dashboardLink.classList.add('active');
                }
            }
        }

        window.addEventListener('scroll', updateActiveLink);

        contactLink.addEventListener('click', function () {
            setTimeout(updateActiveLink, 500);
        });

        updateActiveLink();
    });
    </script>

</body>
</html>
