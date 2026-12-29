
@extends("layout")

@section("main")

<style>
    .booking-page {
        background: #f2f6fc;
        min-height: 100vh;
        padding: 55px 20px;
        font-family: Arial, sans-serif;
        color: #183653;
    }

    .booking-container {
        max-width: 850px;
        margin: auto;
    }

    .booking-heading {
        text-align: center;
        margin-bottom: 30px;
    }

    .booking-heading h2 {
        color: #12365b;
        font-size: 34px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .booking-heading h2 span {
        color: #d5a943;
    }

    .booking-heading p {
        color: #64758a;
        font-size: 15px;
    }

    .booking-box {
        background: #ffffff;
        padding: 38px;
        border-radius: 18px;
        border: 1px solid #e1e9f2;
        box-shadow: 0 12px 40px rgba(18,54,91,0.10);
    }

    .booking-top {
        background: #12365b;
        color: white;
        padding: 18px 25px;
        border-radius: 12px;
        margin-bottom: 28px;
        border-left: 5px solid #d5a943;
    }

    .booking-top h5 {
        margin: 0;
        font-weight: 700;
    }

    .booking-top p {
        margin: 5px 0 0;
        color: #d9e6f4;
        font-size: 13px;
    }

    .booking-box .form-label {
        color: #183653;
        font-weight: 700;
        font-size: 14px;
        margin-bottom: 9px;
    }

    .booking-box .form-control,
    .booking-box .form-select {
        background-color: #f8fafd;
        color: #183653;
        border: 1px solid #d5dfeb;
        border-radius: 9px;
        padding: 12px 14px;
        font-size: 14px;
    }

    .booking-box .form-control:focus,
    .booking-box .form-select:focus {
        background-color: white;
        border-color: #245d91;
        box-shadow: 0 0 0 3px rgba(36,93,145,0.12);
        color: #183653;
    }

    .booking-box .form-control::placeholder {
        color: #9aa9b9;
    }

    .booking-box .mb-3,
    .booking-box .mb-4 {
        margin-bottom: 23px !important;
    }

    .profile-info {
        background: #edf5ff;
        border: 1px solid #c8ddf4;
        border-left: 4px solid #d5a943;
        padding: 17px;
        border-radius: 10px;
        margin-bottom: 25px;
    }

    .profile-info h6 {
        color: #12365b;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .profile-info p {
        color: #183653;
        margin-bottom: 7px;
        font-size: 14px;
    }

    .profile-info strong {
        color: #12365b;
    }

    .edit-profile-link {
        color: #bd9133;
        font-weight: 700;
        text-decoration: none;
        font-size: 13px;
    }

    .edit-profile-link:hover {
        text-decoration: underline;
    }

    .gold-btn {
        background: #d5a943;
        color: #102c49;
        border: none;
        padding: 14px;
        border-radius: 9px;
        font-weight: 800;
        font-size: 16px;
        letter-spacing: 0.5px;
        transition: 0.3s;
    }

    .gold-btn:hover {
        background: #bd9133;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 7px 18px rgba(189,145,51,0.25);
    }

    .contact {
        background: #f1f6fc;
        border: 1px solid #dce7f2;
        border-radius: 12px;
        padding: 20px;
    }

    .contact h5 {
        color: #12365b;
        font-weight: 800;
    }

    .contact p {
        color: #718096;
    }

    .contact a {
        color: #bd9133 !important;
        text-decoration: none;
        font-size: 17px;
    }

    .back-btn {
        color: #12365b;
        border: 1px solid #12365b;
        padding: 10px 23px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        transition: 0.3s;
    }

    .back-btn:hover {
        background: #12365b;
        color: white;
    }

    @media(max-width:576px) {
        .booking-page {
            padding: 30px 12px;
        }

        .booking-box {
            padding: 22px 17px;
        }

        .booking-heading h2 {
            font-size: 27px;
        }
    }
</style>

<div class="booking-page">

    <div class="booking-container">

        <div class="booking-heading">
            <h2>Book Your <span>Car Wash</span></h2>
            <p>Premium Car Care Starts With A Perfect Booking.</p>
        </div>

        <div class="booking-box">

            <div class="booking-top">
                <h5>CAR GLOW | Appointment Booking</h5>
                <p>Fill in your details and schedule your car wash appointment.</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @php
                $customer = auth()->user();
            @endphp

            @if(!$customer->phone || !$customer->car_name || !$customer->seating_capacity || !$customer->address)

                <div class="alert alert-warning">
                    <strong>Complete Your Profile First!</strong>
                    <p class="mb-2">Please add your phone number, address and car details in your profile before booking.</p>
                    <a href="{{ route('profile') }}" class="fw-bold">
                        Go to My Profile →
                    </a>
                </div>

            @else

                <div class="profile-info">

                    <h6><i class="bi bi-person-check-fill"></i> Your Saved Details</h6>

                    <p><strong>Customer Name:</strong> {{ $customer->name }}</p>

                    <p><strong>Phone Number:</strong> {{ $customer->phone }}</p>

                    <p><strong>Car Name:</strong> {{ $customer->car_name }}</p>

                    <p><strong>Seating Capacity:</strong> {{ $customer->seating_capacity }}</p>

                    <a href="{{ route('profile') }}" class="edit-profile-link">
                        <i class="bi bi-pencil-square"></i> Edit Profile Details
                    </a>

                </div>

                <form action="{{ route('booking.store') }}" method="POST">

                    @csrf

                    <input type="hidden" name="name" value="{{ $customer->name }}">
                    <input type="hidden" name="phone" value="{{ $customer->phone }}">

                    <div class="mb-3">
                        <label class="form-label">Select Washing Service</label>

                        <select name="service" class="form-select" required>
                            <option value="">Choose Your Service</option>

                            <option value="Normal Washing" {{ old('service') == 'Normal Washing' ? 'selected' : '' }}>
                                Normal Washing - ₹300
                            </option>

                            <option value="Medium Washing" {{ old('service') == 'Medium Washing' ? 'selected' : '' }}>
                                Medium Washing - ₹500
                            </option>

                            <option value="Standard Washing" {{ old('service') == 'Standard Washing' ? 'selected' : '' }}>
                                Standard Washing - ₹800
                            </option>

                            <option value="Drying" {{ old('service') == 'Drying' ? 'selected' : '' }}>
                                Drying - ₹1000
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Select Appointment Date</label>

                        <input type="date"
                               name="booking_date"
                               class="form-control"
                               value="{{ old('booking_date') }}"
                               min="{{ date('Y-m-d') }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Select Appointment Time (AM / PM)</label>

                        <select name="booking_time" class="form-select" required>
                            <option value="">Choose Appointment Time</option>

                            <option value="09:00" {{ old('booking_time') == '09:00' ? 'selected' : '' }}>09:00 AM</option>
                            <option value="10:00" {{ old('booking_time') == '10:00' ? 'selected' : '' }}>10:00 AM</option>
                            <option value="11:00" {{ old('booking_time') == '11:00' ? 'selected' : '' }}>11:00 AM</option>
                            <option value="12:00" {{ old('booking_time') == '12:00' ? 'selected' : '' }}>12:00 PM</option>
                            <option value="13:00" {{ old('booking_time') == '13:00' ? 'selected' : '' }}>01:00 PM</option>
                            <option value="14:00" {{ old('booking_time') == '14:00' ? 'selected' : '' }}>02:00 PM</option>
                            <option value="15:00" {{ old('booking_time') == '15:00' ? 'selected' : '' }}>03:00 PM</option>
                            <option value="16:00" {{ old('booking_time') == '16:00' ? 'selected' : '' }}>04:00 PM</option>
                            <option value="17:00" {{ old('booking_time') == '17:00' ? 'selected' : '' }}>05:00 PM</option>
                            <option value="18:00" {{ old('booking_time') == '18:00' ? 'selected' : '' }}>06:00 PM</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Additional Message (Optional)</label>

                        <textarea name="message"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Any special instructions?">{{ old('message') }}</textarea>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="gold-btn">
                            Confirm Booking
                        </button>
                    </div>

                </form>

            @endif

            <div class="contact text-center mt-4">
                <h5>Need Help With Booking?</h5>
                <p class="mb-2">Contact CAR GLOW</p>

                <a href="tel:8780583345" class="fw-bold">
                    📞 8780583345
                </a>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('dashboard') }}" class="back-btn">
                    ← Back to Dashboard
                </a>
            </div>

        </div>
    </div>
</div>

@endsection
