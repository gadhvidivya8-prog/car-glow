
@extends("layout")

@section("main")

<style>
    .my-bookings {
        max-width: 1250px;
        margin: 20px auto;
        color: #102b49;
    }

    .my-bookings .page-heading {
        color: #102b49;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .my-bookings .subtitle {
        color: #718096;
        font-size: 13px;
    }

    .my-bookings .booking-table-box {
        background: #ffffff;
        border: 1px solid #dce5ee;
        border-radius: 15px;
        padding: 22px;
        margin-top: 25px;
        box-shadow: 0 8px 25px rgba(16,43,73,.06);
    }

    .my-bookings table {
        min-width: 1050px;
        margin-bottom: 0;
    }

    .my-bookings thead th {
        background: #102b49;
        color: #f1d48c;
        padding: 15px;
        font-size: 12px;
        white-space: nowrap;
        border: none;
    }

    .my-bookings tbody td {
        padding: 15px;
        color: #34495e;
        font-size: 12px;
        vertical-align: middle;
        border-bottom: 1px solid #e8edf2;
    }

    .my-bookings tbody tr:hover {
        background: #f3f7fb;
    }

    .my-bookings .status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .my-bookings .pending {
        background: #fff3d6;
        color: #9a6b08;
    }

    .my-bookings .completed {
        background: #d9f5e5;
        color: #187344;
    }

    .my-bookings .confirmed {
        background: #dcecff;
        color: #245987;
    }

    .my-bookings .cancelled {
        background: #ffe1e1;
        color: #b42318;
    }

    .my-bookings .empty-box {
        background: #ffffff;
        border: 1px solid #dce5ee;
        border-radius: 15px;
        padding: 45px 20px;
        text-align: center;
        margin-top: 25px;
    }

    .my-bookings .empty-box i {
        font-size: 45px;
        color: #d6a63b;
    }

    .my-bookings .back-btn {
        display: inline-block;
        background: #102b49;
        color: white;
        padding: 10px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        margin-top: 18px;
    }

    .my-bookings .back-btn:hover {
        background: #194b76;
        color: white;
    }
</style>

<div class="my-bookings">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2 class="page-heading">My Bookings</h2>
            <p class="subtitle">
                View all your CAR GLOW washing appointments and booking details.
            </p>
        </div>

        <a href="{{ route('dashboard') }}" class="back-btn">
            <i class="bi bi-arrow-left"></i> Dashboard
        </a>
    </div>

    @if($bookings->count() > 0)

        <div class="booking-table-box">

            <div class="table-responsive">
                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Service</th>
                            <th>Price</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Message</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($bookings as $booking)

                            <tr>
                                <td>#{{ $booking->id }}</td>

                                <td>{{ $booking->name }}</td>

                                <td>{{ $booking->phone }}</td>

                                <td>{{ $booking->service }}</td>

                                <td>₹{{ number_format($booking->price) }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($booking->booking_time)->format('h:i A') }}
                                </td>

                                <td>
                                    {{ $booking->message ?: '—' }}
                                </td>

                                <td>
                                    @php
                                        $statusClass = match($booking->status) {
                                            'Completed' => 'completed',
                                            'Confirmed' => 'confirmed',
                                            'Cancelled' => 'cancelled',
                                            default => 'pending',
                                        };
                                    @endphp

                                    <span class="status {{ $statusClass }}">
                                        {{ $booking->status }}
                                    </span>
                                </td>
                            </tr>

                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>

    @else

        <div class="empty-box">
            <i class="bi bi-calendar-x"></i>

            <h4 class="mt-3">No Bookings Yet</h4>

            <p class="subtitle">
                You have not booked any washing service yet.
            </p>

            <a href="{{ route('booking.create') }}" class="back-btn">
                Book Your Appointment
            </a>
        </div>

    @endif

</div>

@endsection
