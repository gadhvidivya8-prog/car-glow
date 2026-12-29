
@extends("layout")

@section("main")

<style>
    .profile-page {
        max-width: 950px;
        margin: 35px auto;
        padding: 15px;
        color: #ffffff;
    }

    .profile-card {
        background: linear-gradient(145deg, #102b49, #0b1d33);
        border: 1px solid #d6aa43;
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.20);
    }

    .profile-avatar {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        background: #d6aa43;
        color: #102b49;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 38px;
        font-weight: bold;
        margin: 0 auto 15px;
    }

    .profile-title {
        color: #65aaff;
        font-weight: 700;
        text-align: center;
    }

    .profile-subtitle {
        color: #c6e1ff;
        text-align: center;
        margin-bottom: 25px;
    }

    .profile-detail {
        background: #16395d;
        border: 1px solid rgba(214,170,67,0.4);
        border-radius: 12px;
        padding: 16px 20px;
        margin-top: 15px;
    }

    .profile-detail label {
        display: block;
        color: #d6aa43;
        font-size: 14px;
        margin-bottom: 7px;
        font-weight: 600;
    }

    .profile-detail p {
        color: white;
        font-size: 17px;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .section-heading {
        color: #65aaff;
        font-weight: 700;
        margin-top: 30px;
        margin-bottom: 18px;
        border-bottom: 1px solid rgba(214,170,67,0.4);
        padding-bottom: 10px;
    }

    .profile-form label {
        color: #d6aa43;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .profile-form .form-control,
    .profile-form .form-select {
        background: #16395d;
        border: 1px solid #54799c;
        color: white;
        border-radius: 9px;
        padding: 12px;
    }

    .profile-form .form-control:focus,
    .profile-form .form-select:focus {
        background: #16395d;
        color: white;
        border-color: #d6aa43;
        box-shadow: 0 0 0 0.15rem rgba(214,170,67,0.15);
    }

    .profile-form .form-select option {
        background: #102b49;
        color: white;
    }

    .profile-form .form-control::placeholder {
        color: #a9bfd6;
    }

    .save-btn {
        background: #d6aa43;
        color: #102b49;
        border: none;
        padding: 12px 28px;
        border-radius: 9px;
        font-weight: 700;
        margin-top: 25px;
    }

    .save-btn:hover {
        background: white;
        color: #102b49;
    }

    .back-btn {
        display: block;
        width: fit-content;
        margin: 25px auto 0;
        background: #16395d;
        color: white;
        border: 1px solid #d6aa43;
        padding: 11px 25px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 700;
    }

    .back-btn:hover {
        background: #d6aa43;
        color: #102b49;
    }

    .profile-alert {
        border-radius: 10px;
        padding: 12px;
        margin-bottom: 18px;
    }

    @media(max-width:576px) {
        .profile-card {
            padding: 22px;
        }
    }
</style>

<div class="profile-page">

    <div class="profile-card">

        <div class="text-center">

            <div class="profile-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <h2 class="profile-title">My Profile</h2>
            <p class="profile-subtitle">
                Manage Your Personal and Car Information
            </p>

        </div>

        @if(session('success'))
            <div class="alert alert-success profile-alert">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger profile-alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <h5 class="section-heading">Account Information</h5>

        <div class="profile-detail">
            <label>Customer ID</label>
            <p>{{ auth()->user()->id }}</p>
        </div>

        <div class="profile-detail">
            <label>Full Name</label>
            <p>{{ auth()->user()->name }}</p>
        </div>

        <div class="profile-detail">
            <label>Email Address</label>
            <p>{{ auth()->user()->email }}</p>
        </div>

        <h5 class="section-heading">Add More Details</h5>

        <form action="{{ route('profile.update') }}"
              method="POST"
              class="profile-form">

            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>Phone Number</label>
                    <input type="tel"
                           name="phone"
                           class="form-control"
                           placeholder="Enter 10 digit mobile number"
                           maxlength="10"
                           pattern="[0-9]{10}"
                           value="{{ old('phone', auth()->user()->phone) }}"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Car Name / Model</label>
                    <input type="text"
                           name="car_name"
                           class="form-control"
                           placeholder="e.g. Swift, Creta, Innova"
                           value="{{ old('car_name', auth()->user()->car_name) }}"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Car Seating Capacity</label>
                    <select name="seating_capacity"
                            class="form-select"
                            required>

                        <option value="">Select Seating Capacity</option>

                        <option value="5 Seater"
                            {{ old('seating_capacity', auth()->user()->seating_capacity) == '5 Seater' ? 'selected' : '' }}>
                            5 Seater
                        </option>

                        <option value="7 Seater"
                            {{ old('seating_capacity', auth()->user()->seating_capacity) == '7 Seater' ? 'selected' : '' }}>
                            7 Seater
                        </option>

                    </select>
                </div>

                <div class="col-md-12 mb-3">
                    <label>Address</label>
                    <textarea name="address"
                              class="form-control"
                              rows="3"
                              placeholder="Enter your full address"
                              required>{{ old('address', auth()->user()->address) }}</textarea>
                </div>

            </div>

            <div class="text-center">

                <button type="submit" class="save-btn">
                    <i class="bi bi-check-circle"></i>
                    Save / Update Details
                </button>

            </div>

        </form>

<h5 class="section-heading">Customer Feedback</h5>

@if($hasCompletedBooking)

    @if(!$review)

        <form action="{{ route('booking.rate') }}" method="POST" class="profile-form">
            @csrf

            <div class="mb-3">
                <label>Give Your Rating</label>
                <select name="rating" class="form-select" required>
                    <option value="">Select Rating</option>
                    <option value="5">★★★★★ - Excellent</option>
                    <option value="4">★★★★ - Very Good</option>
                    <option value="3">★★★ - Good</option>
                    <option value="2">★★ - Average</option>
                    <option value="1">★ - Poor</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Feedback (Optional)</label>
                <textarea name="feedback"
                          class="form-control"
                          rows="3"
                          placeholder="Share your experience..."></textarea>
            </div>

            <div class="text-center">
                <button type="submit" class="save-btn">
                    Submit Feedback
                </button>
            </div>
        </form>

    @else

        <div class="profile-detail">
            <label>Your Submitted Rating</label>
            <p>{{ $review->rating }} / 5 Stars</p>

            <label class="mt-3">Your Feedback</label>
            <p>{{ $review->feedback ?? 'No feedback message added.' }}</p>
        </div>

    @endif

@else

    <div class="profile-detail">
        <p>Your feedback option will be available after your booking is completed.</p>
    </div>

@endif
        <a href="{{ route('dashboard') }}" class="back-btn">
            <i class="bi bi-arrow-left"></i>
            Back to Dashboard
        </a>
    </div>

</div>

@endsection
