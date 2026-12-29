
@extends("layout")

@section("main")

<style>
    .feedback-page {
        max-width: 1100px;
        margin: 20px auto;
        color: #f1f5f9;
    }

    .feedback-page .heading {   
        color: #f5c451;
        font-weight: 800;
    }

    .feedback-page .subtitle {
        color: #aab9c7;
    }

    .feedback-page .stat-card {
        background: #132b3d;
        border: 1px solid #29485c;
        border-radius: 16px;
        padding: 25px;
        text-align: center;
    }

    .feedback-page .stat-card h2 {
        color: #f5c451;
        font-size: 32px;
        font-weight: bold;
    }

    .feedback-page .stars {
        color: #f5c451;
        font-size: 25px;
        letter-spacing: 3px;
    }

    

    .feedback-page label {
        color: #f5c451;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .feedback-page .form-control {
        background: #203d52;
        color: white;
        border: 1px solid #526d80;
        border-radius: 9px;
        padding: 12px;
    }

    .feedback-page .form-control:focus {
        background: #203d52;
        color: white;
        border-color: #f5c451;
        box-shadow: 0 0 0 3px rgba(245,196,81,.12);
    }

    .feedback-page .form-control::placeholder {
        color: #bdcbd5;
    }

    .feedback-page .rating-select {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 8px;
    }

    .feedback-page .rating-select input {
        display: none;
    }

    .feedback-page .rating-select label {
        color: #718394;
        font-size: 38px;
        cursor: pointer;
        margin: 0;
    }

    .feedback-page .rating-select label:hover,
    .feedback-page .rating-select label:hover ~ label,
    .feedback-page .rating-select input:checked ~ label {
        color: #f5c451;
    }

    .feedback-page .btn-gold {
        background: #f5c451;
        color: #102536;
        border: none;
        border-radius: 9px;
        padding: 12px 25px;
        font-weight: bold;
    }

    .feedback-page .btn-gold:hover {
        background: #e4ad36;
        color: #102536;
    }

    .feedback-page .review-card {
        background: #132b3d;
        border: 1px solid #29485c;
        border-radius: 15px;
        padding: 23px;
        margin-bottom: 18px;
    }

    .feedback-page .customer-name {
        color: #f5c451;
        font-weight: bold;
    }

    .feedback-page .review-text {
        color: #e2eaf0;
    }

    .feedback-page .section-title {
        color: #f5c451;
        font-weight: bold;
        margin-bottom: 22px;
    }

    .feedback-page .info-text {
        color: #f5c451;
    }

    @media(max-width: 576px) {
        .feedback-page .feedback-panel {
            padding: 18px;
        }

        .feedback-page .stat-card {
            padding: 18px;
        }
    }
</style>

<div class="feedback-page">

    <!-- PAGE HEADING -->
    <div class="text-center mb-5">
        <h1 class="heading">Customer Feedback</h1>
        <p class="subtitle">
            Your experience matters to us. Share your CAR GLOW experience!
        </p>
    </div>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- RATING STATISTICS -->
    <div class="row g-4 mb-5">

        <div class="col-md-6">
            <div class="stat-card">
                <h2>
                    {{ number_format($averageRating, 1) }} / 5
                </h2>

                <div class="stars">★★★★★</div>

                <p class="subtitle mb-0 mt-2">
                    Average Customer Rating
                </p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="stat-card">
                <h2>{{ $totalReviews }}</h2>

                <div class="stars">
                    <i class="bi bi-people-fill"></i>
                </div>

                <p class="subtitle mb-0 mt-2">
                    Total Customer Reviews
                </p>
            </div>
        </div>

    </div>

    

<!-- CUSTOMER REVIEWS -->
    <h3 class="section-title">What Our Customers Say</h3>

    @forelse($reviews as $item)

        <div class="review-card">

            <h5 class="customer-name">
                <i class="bi bi-person-circle"></i>
                {{ $item->user?->name ?? 'Customer' }}
            </h5>

            <div class="stars mb-3">
                @for($i = 1; $i <= 5; $i++)
                    @if($i <= $item->rating)
                        ★
                    @else
                        <span style="color:#718394">★</span>
                    @endif
                @endfor
            </div>

            <p class="review-text mb-2">
                {{ $item->feedback ?: 'Great experience with CAR GLOW!' }}
            </p>

            <small class="subtitle">
                {{ $item->created_at->format('d M Y') }}
            </small>

        </div>

    @empty

        <div class="review-card text-center">
            <i class="bi bi-chat-square-text heading fs-1"></i>

            <h5 class="mt-3 text-white">No Reviews Yet</h5>

            <p class="subtitle mb-0">
                Be the first customer to share your experience!
            </p>
        </div>

    @endforelse

</div>

@endsection
