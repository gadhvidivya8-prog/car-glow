
@extends("layout")

@section("main")

<style>
    .dashboard-page {
        max-width: 1250px;
        margin: auto;
        color: #24364a;
    }

    /* TOPBAR */

    .dashboard-page .topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 27px;
    }

    .dashboard-page .eyebrow {
        color: #a47a22;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2px;
    }

    .dashboard-page .page-title {
        color: #102b49;
        font-size: 27px;
        font-weight: 800;
        margin-top: 5px;
    }

    .dashboard-page .user-pill {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #ffffff;
        border: 1px solid #e3eaf1;
        border-radius: 30px;
        padding: 7px 15px 7px 7px;
        color: #102b49;
        font-size: 12px;
        font-weight: 700;
        box-shadow: 0 4px 14px rgba(16,43,73,.05);
    }

    .dashboard-page .user-avatar {
        background: #f5e6bd;
        color: #102b49;
        width: 36px;
        height: 36px;
        display: grid;
        place-items: center;
        border-radius: 50%;
    }

    /* HERO */

    .dashboard-page .hero {
        background: linear-gradient(115deg, #102b49 0%, #194b76 65%, #286b9d 100%);
        border: 1px solid rgba(214,166,59,.55);
        border-radius: 20px;
        padding: 54px 45px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(16,43,73,.13);
    }

    .dashboard-page .hero::before {
        content: "";
        position: absolute;
        width: 320px;
        height: 320px;
        right: -85px;
        top: -145px;
        border: 1px solid rgba(255,255,255,.16);
        border-radius: 50%;
        box-shadow:
            0 0 0 35px rgba(255,255,255,.035),
            0 0 0 75px rgba(255,255,255,.025);
    }

    .dashboard-page .hero-content {
        position: relative;
        z-index: 2;
        max-width: 690px;
    }

    .dashboard-page .hero-kicker {
        color: #f1d48c;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2.5px;
    }

    .dashboard-page .hero h1 {
        color: #ffffff;
        font-size: clamp(30px, 4vw, 45px);
        font-weight: 800;
        line-height: 1.22;
        margin: 17px 0;
    }

    .dashboard-page .hero p {
        color: #d6e3ef;
        line-height: 1.9;
        font-size: 13px;
        max-width: 570px;
        margin-bottom: 25px;
    }

    .dashboard-page .hero-decoration {
        position: absolute;
        right: 55px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 145px;
        color: rgba(255,255,255,.10);
    }

    /* BUTTONS */

    .dashboard-page .cg-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        background: linear-gradient(135deg, #f1d48c, #d6a63b);
        color: #102b49;
        text-decoration: none;
        padding: 13px 21px;
        border: 1px solid #f5dfa9;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 800;
        transition: .25s ease;
        box-shadow: 0 5px 14px rgba(0,0,0,.10);
    }

    .dashboard-page .cg-btn:hover {
        background: #ffffff;
        border-color: #ffffff;
        color: #102b49;
        transform: translateY(-3px);
        box-shadow: 0 9px 20px rgba(0,0,0,.14);
    }

    .dashboard-page .cg-btn-outline {
        background: transparent;
        border: 1px solid rgba(255,255,255,.55);
        color: #ffffff;
        box-shadow: none;
    }

    .dashboard-page .cg-btn-outline:hover {
        background: #ffffff;
        color: #102b49;
        border-color: #ffffff;
    }

    /* SECTIONS */

    .dashboard-page .section-block {
        margin-top: 43px;
    }

    .dashboard-page .section-heading {
        margin-bottom: 22px;
    }

    .dashboard-page .section-heading h2 {
        color: #102b49;
        font-size: 23px;
        font-weight: 800;
        margin: 5px 0 0;
    }

    .dashboard-page .section-subtitle {
        color: #718096;
        font-size: 12px;
        margin-top: 7px;
        margin-bottom: 0;
    }

    /* WASHING SERVICES */

    .dashboard-page #services .service-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px;
    }

    .dashboard-page .service-card {
        height: 100%;
        min-height: 230px;
        padding: 25px;
        background: #ffffff;
        border: 1px solid #e3eaf1;
        border-radius: 15px;
        border-bottom: 3px solid #d6a63b;
        box-shadow: 0 7px 22px rgba(16,43,73,.055);
        transition: .3s ease;
    }

    .dashboard-page .service-card:hover {
        transform: translateY(-6px);
        border-color: #d6a63b;
        box-shadow: 0 15px 30px rgba(16,43,73,.11);
    }

    .dashboard-page .stage {
        color: #a47a22;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.7px;
    }

    .dashboard-page .service-icon {
        width: 49px;
        height: 49px;
        display: grid;
        place-items: center;
        background: #eaf2f9;
        border: 1px solid #dce7f1;
        color: #194b76;
        border-radius: 13px;
        font-size: 23px;
        margin: 17px 0;
    }

    .dashboard-page .service-card h3 {
        color: #102b49;
        font-size: 17px;
        font-weight: 800;
        margin-bottom: 9px;
    }

    .dashboard-page .service-card p {
        color: #718096;
        font-size: 12px;
        line-height: 1.8;
        margin-bottom: 0;
    }

    .dashboard-page .service-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-top: 19px;
    }

    .dashboard-page .price {
        color: #a47a22;
        font-size: 18px;
        font-weight: 800;
    }

    .dashboard-page .service-tag {
        color: #245987;
        background: #eaf2f9;
        border: 1px solid #dce7f1;
        border-radius: 20px;
        padding: 6px 10px;
        font-size: 9px;
        font-weight: 800;
    }

    /* BOOKING BANNER */

    .dashboard-page .booking-banner {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-top: 35px;
        padding: 28px 30px;
        background: linear-gradient(110deg, #102b49, #194b76);
        border: 1px solid rgba(214,166,59,.6);
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(16,43,73,.10);
    }

    .dashboard-page .booking-banner h3 {
        color: #ffffff;
        font-size: 19px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .dashboard-page .booking-banner p {
        color: #d3e0ed;
        font-size: 12px;
        margin-bottom: 0;
    }

    /* FEATURE CARDS */

    .dashboard-page .feature-row {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .dashboard-page .feature-row > div {
        width: 100%;
    }

    .dashboard-page .feature-card {
        display: block;
        height: 100%;
        text-decoration: none;
        color: #24364a;
    }

    .dashboard-page .feature-card .service-card {
        min-height: 195px;
    }

    .dashboard-page .feature-card:hover .service-card {
        border-color: #d6a63b;
    }

    .dashboard-page .feature-card h3 {
        font-size: 16px;
    }

    .dashboard-page .feature-action {
        display: inline-block;
        color: #a47a22;
        font-size: 10px;
        font-weight: 800;
        margin-top: 14px;
        letter-spacing: .5px;
    }

    /* PREMIUM CONTACT SECTION */

    .dashboard-page .contact {
        margin-top: 55px;
        padding: 50px 20px 45px;
        background: linear-gradient(135deg, #102b49, #194b76, #102b49);
        border-top: 2px solid #d6aa43;
        border-bottom: 2px solid #d6aa43;
        border-radius: 0;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .dashboard-page .contact .eyebrow {
        color: #f1d48c;
        font-size: 11px;
        letter-spacing: 3px;
    }

    .dashboard-page .contact h2 {
        color: #ffffff;
        font-size: 28px;
        font-weight: 800;
        margin: 13px 0;
    }

    .dashboard-page .contact p {
        color: #d6e3ef;
        font-size: 13px;
        line-height: 1.8;
        margin-bottom: 12px;
    }

    .dashboard-page .contact-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        color: #f1d48c;
        text-decoration: none;
        font-size: 22px;
        font-weight: 800;
        margin: 12px 0;
        transition: .25s ease;
    }

    .dashboard-page .contact-number:hover {
        color: #ffffff;
    }

    .dashboard-page .contact .cg-btn {
        margin-top: 12px;
    }

    /* FOOTER */

    .dashboard-page footer {
        color: #8795a5;
        text-align: center;
        padding: 25px 10px 5px;
        font-size: 11px;
    }

    /* RESPONSIVE */

    @media(max-width: 767px) {
        .dashboard-page .hero {
            padding: 35px 24px;
        }

        .dashboard-page .hero-decoration {
            display: none;
        }

        .dashboard-page .topbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .dashboard-page .booking-banner {
            align-items: flex-start;
            flex-direction: column;
        }

        .dashboard-page .hero .cg-btn {
            margin: 5px 5px 5px 0 !important;
        }

        .dashboard-page .feature-row {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 600px) {
        .dashboard-page #services .service-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-page .contact h2 {
            font-size: 23px;
        }

        .dashboard-page .contact-number {
            font-size: 19px;
        }
    }
</style>

<div class="dashboard-page">

    <!-- TOPBAR -->
    <div class="topbar">
        <div>
            <div class="eyebrow">CUSTOMER DASHBOARD</div>
            <h2 class="page-title">Welcome to CAR GLOW</h2>
        </div>

        <div class="user-pill">
            <span class="user-avatar">
                <i class="bi bi-person-fill"></i>
            </span>
            <span>{{ auth()->user()?->name ?? 'Guest' }}</span>
        </div>
    </div>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-decoration">
            <i class="bi bi-car-front-fill"></i>
        </div>

        <div class="hero-content">
            <div class="hero-kicker">YOUR CAR DESERVES THE BEST</div>

            <h1>
                Give Your Car<br>
                The Shine It Deserves.
            </h1>

            <p>
                Professional cleaning, premium care and a perfect finish.
                Choose your preferred washing service and book your appointment with CAR GLOW.
            </p>

            <a href="#services" class="cg-btn">
                <i class="bi bi-stars"></i>
                Explore Services
            </a>

            <a href="{{ route('booking.create') }}" class="cg-btn cg-btn-outline ms-2">
                <i class="bi bi-calendar-check"></i>
                Book Appointment
            </a>
        </div>
    </section>

    <!-- WASHING SERVICES -->
    <section class="section-block" id="services">

        <div class="section-heading">
            <div class="eyebrow">OUR SERVICES</div>
            <h2>Our Washing Process</h2>
            <p class="section-subtitle">
                Four stages for a clean, fresh and shining car.
            </p>
        </div>

        <div class="service-grid">

            <div class="service-card">
                <div class="stage">STAGE 01</div>
                <div class="service-icon">
                    <i class="bi bi-droplet-half"></i>
                </div>
                <h3>Normal Washing</h3>
                <p>
                    Basic water washing to remove dust, mud and everyday dirt from your car.
                </p>
                <div class="service-bottom">
                    <span class="price">₹300</span>
                    <span class="service-tag">WATER WASH</span>
                </div>
            </div>

            <div class="service-card">
                <div class="stage">STAGE 02</div>
                <div class="service-icon">
                    <i class="bi bi-moisture"></i>
                </div>
                <h3>Medium Washing</h3>
                <p>
                    Deep cleaning using special shampoo and liquid products for a fresh finish.
                </p>
                <div class="service-bottom">
                    <span class="price">₹500</span>
                    <span class="service-tag">SHAMPOO &amp; LIQUID</span>
                </div>
            </div>

            <div class="service-card">
                <div class="stage">STAGE 03</div>
                <div class="service-icon">
                    <i class="bi bi-stars"></i>
                </div>
                <h3>Standard Washing</h3>
                <p>
                    Wax washing to give your car extra shine and a polished appearance.
                </p>
                <div class="service-bottom">
                    <span class="price">₹800</span>
                    <span class="service-tag">WAX WASHING</span>
                </div>
            </div>

            <div class="service-card">
                <div class="stage">STAGE 04</div>
                <div class="service-icon">
                    <i class="bi bi-wind"></i>
                </div>
                <h3>Drying</h3>
                <p>
                    Final drying using clean microfiber towels for a spotless finish.
                </p>
                <div class="service-bottom">
                    <span class="price">₹1000</span>
                    <span class="service-tag">FINAL FINISH</span>
                </div>
            </div>

        </div>
    </section>

    <!-- BOOKING BANNER -->
    <section class="booking-banner">
        <div>
            <h3>Ready to Book Your Car Wash?</h3>
            <p>
                Select your washing service, date and preferred appointment time.
            </p>
        </div>

        <a href="{{ route('booking.create') }}" class="cg-btn">
            <i class="bi bi-calendar2-check"></i>
            Book Your Appointment
        </a>

        <a href="{{ route('my.bookings') }}" class="cg-btn cg-btn-outline">
            <i class="bi bi-journal-text"></i>
            My Bookings
        </a>
    </section>

    <!-- QUICK FEATURES -->
    <section class="section-block">

        <div class="section-heading">
            <div class="eyebrow">CUSTOMER SERVICES</div>
            <h2>Manage Your Experience</h2>
            <p class="section-subtitle">
                Everything you need in one place.
            </p>
        </div>

        <div class="row g-4 feature-row">

            <div class="col-md-4">
                <a href="{{ route('booking.create') }}" class="feature-card">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <h3>Easy Booking</h3>
                        <p>
                            Choose your preferred washing service, date and time.
                        </p>
                        <span class="feature-action">
                            BOOK NOW <i class="bi bi-arrow-right"></i>
                        </span>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('profile') }}" class="feature-card">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <h3>Booking Status</h3>
                        <p>
                            Check your washing progress and booking details from your profile.
                        </p>
                        <span class="feature-action">
                            CHECK STATUS <i class="bi bi-arrow-right"></i>
                        </span>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('customer.feedback') }}" class="feature-card">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="bi bi-star"></i>
                        </div>
                        <h3>Customer Feedback</h3>
                        <p>
                            Share your experience after your washing is completed.
                        </p>
                        <span class="feature-action">
                            GIVE FEEDBACK <i class="bi bi-arrow-right"></i>
                        </span>
                    </div>
                </a>
            </div>

        </div>
    </section>

    <!-- PREMIUM CONTACT -->
    <section class="contact" id="contact">

        <div class="eyebrow">WE'RE ALWAYS HERE FOR YOU</div>

        <h2>Let's Connect With CAR GLOW</h2>

        <p>
            Have a question or need assistance with your car wash booking?
            We're just one call away.
        </p>

        <a href="tel:8780583345" class="contact-number">
            <i class="bi bi-telephone-fill"></i>
            +91 87805 83345
        </a>

        <div>
            <a href="tel:8780583345" class="cg-btn">
                <i class="bi bi-telephone"></i>
                Call CAR GLOW
            </a>
        </div>

    </section>

    <!-- FOOTER -->
    <footer>
        <div class="fw-bold mb-1">CAR GLOW</div>
        © 2026 CAR GLOW. All Rights Reserved.
        <div class="mt-1">
            Professional Cleaning | Premium Care | Perfect Shine
        </div>
    </footer>

</div>

@endsection
