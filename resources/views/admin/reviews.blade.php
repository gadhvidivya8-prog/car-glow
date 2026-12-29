
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>CAR GLOW - Customer Feedback</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .header {
            background: #102536;
            color: white;
            padding: 25px;
        }

        .brand {
            color: #e7b653;
            font-weight: bold;
        }

        .feedback-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .table th {
            background: #102536;
            color: white;
        }

        .stars {
            color: #e7b653;
            font-size: 20px;
        }

        .back-btn {
            background: #e7b653;
            color: #102536;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="header">
    <h1 class="brand">🚘 CAR GLOW</h1>
    <h4>Customer Feedback</h4>
    <p class="mb-0">Welcome, Admin!</p>
</div>

<div class="container py-5">

    <div class="feedback-card">

        <h3 class="mb-4">⭐ All Customer Reviews</h3>

        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center align-middle">

                <thead>
                    <tr>
                        <th>Customer Name</th>
                        <th>Rating</th>
                        <th>Feedback</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($reviews as $review)

                    <tr>
                        <td>{{ $review->user->name ?? 'Customer' }}</td>

                        <td>
                            <span class="stars">
                                {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                            </span>
                            <br>
                            {{ $review->rating }}/5
                        </td>

                        <td>{{ $review->feedback ?? 'No comment' }}</td>

                        <td>
                            {{ $review->created_at ? $review->created_at->format('d-m-Y') : 'N/A' }}
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="4" class="text-center">
                            No customer feedback available yet.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn back-btn mt-3">
            ← Back to Dashboard
        </a>

    </div>

</div>

</body>
</html>
