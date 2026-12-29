<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Booking;

class BookingController extends Controller
{
    // CUSTOMER: Booking page
    public function create()
    {
        return view('booking');
    }

    // CUSTOMER: My Bookings
    public function myBookings()
    {
        $bookings = auth()->user()
            ->bookings()
            ->latest()
            ->get();

        return view('my-bookings', compact('bookings'));
    }

    // CUSTOMER: Save booking
    public function store(Request $request)
    {
        $request->validate([
            'service' => 'required|in:Normal Washing,Medium Washing,Standard Washing,Drying',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required',
            'message' => 'nullable|string|max:1000',
        ]);

        $prices = [
            'Normal Washing' => 300,
            'Medium Washing' => 500,
            'Standard Washing' => 800,
            'Drying' => 1000,
        ];

        $user = auth()->user();

        $user->bookings()->create([
            'name' => $user->name,
            'phone' => $user->phone,
            'service' => $request->service,
            'price' => $prices[$request->service],
            'booking_date' => $request->booking_date,
            'booking_time' => $request->booking_time,
            'message' => $request->message,
            'status' => 'Pending',
        ]);

        return redirect()->route('profile')
            ->with('success', 'Your booking has been confirmed!');
    }

    // CUSTOMER: Profile
    public function profile()
    {
        $user = auth()->user();

        $bookings = $user->bookings()->latest()->get();

        $review = $user->review;

        $hasCompletedBooking = $user->bookings()
            ->where('status', 'Completed')
            ->exists();

        return view('profile', compact(
            'user',
            'bookings',
            'review',
            'hasCompletedBooking'
        ));
    }

    // CUSTOMER: Update Profile
    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'required|digits:10',
            'address' => 'required|string|max:1000',
            'car_name' => 'required|string|max:255',
            'seating_capacity' => 'required|in:5 Seater,7 Seater',
        ]);

        auth()->user()->update($validated);

        return redirect()->route('profile')
            ->with('success', 'Your profile details updated successfully!');
    }

    // CUSTOMER: Feedback
    public function customerFeedback()
    {
        $reviews = Review::with('user')->latest()->get();

        $averageRating = Review::avg('rating') ?? 0;

        $totalReviews = Review::count();

        $user = auth()->user();

        $hasCompletedBooking = $user->bookings()
            ->where('status', 'Completed')
            ->exists();

        $review = $user->review;

        return view('customer-feedback', compact(
            'reviews',
            'averageRating',
            'totalReviews',
            'hasCompletedBooking',
            'review'
        ));
    }

    // CUSTOMER: Save Rating
    public function rate(Request $request)
    {
        $user = auth()->user();

        $hasCompletedBooking = $user->bookings()
            ->where('status', 'Completed')
            ->exists();

        if (!$hasCompletedBooking) {
            return back()->with(
                'error',
                'Rating is available after your washing is completed.'
            );
        }

        if ($user->review()->exists()) {
            return back()->with(
                'error',
                'You have already submitted your rating.'
            );
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'feedback' => 'nullable|string|max:1000',
        ]);

        $user->review()->create([
            'rating' => $request->rating,
            'feedback' => $request->feedback,
        ]);

        return redirect()->route('customer.feedback')
            ->with('success', 'Thank you for your rating!');
    }

    // =====================================
    // ADMIN: MANAGE BOOKINGS
    // =====================================

    public function adminBookings(Request $request)
    {
        if (!auth()->check() || !auth()->user()->is_admin) {
            abort(403, 'Unauthorized access');
        }

        $request->validate([
            'mode' => 'nullable|in:manage,daily,monthly',
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:2000|max:2100',
        ]);

        // Default page: Manage all bookings
        $mode = $request->input('mode', 'manage');

        $query = Booking::query();

        // Manage: show every booking
        if ($mode === 'manage') {
            // No date filter
        }

        // New Bookings: show only today's bookings
        elseif ($mode === 'daily') {
            $query->whereDate('booking_date', today());
        }

        // Monthly: show selected month's bookings
        elseif ($mode === 'monthly') {
            $month = $request->input('month', now()->month);
            $year = $request->input('year', now()->year);

            $query->whereMonth('booking_date', $month)
                  ->whereYear('booking_date', $year);
        }

        $bookings = $query
            ->orderBy('booking_date', 'desc')
            ->orderBy('booking_time', 'desc')
            ->get();

        return view('admin.bookings', compact('bookings', 'mode'));
    }

    // ADMIN: Customer Reviews
    public function adminReviews()
    {
        if (!auth()->check() || !auth()->user()->is_admin) {
            abort(403, 'Unauthorized access');
        }

        $reviews = Review::with('user')->latest()->get();

        return view('admin.reviews', compact('reviews'));
    }

    // ADMIN: Update Booking Status
    public function updateStatus(Request $request, $id)
    {
        if (!auth()->check() || !auth()->user()->is_admin) {
            abort(403, 'Unauthorized access');
        }

        $request->validate([
            'status' => 'required|in:Pending,Confirmed,Waiting,Cancelled,Completed',
        ]);

        $booking = Booking::findOrFail($id);

        $booking->status = $request->status;
        $booking->save();

        return back()->with(
            'success',
            'Booking status updated successfully!'
        );
    }
}