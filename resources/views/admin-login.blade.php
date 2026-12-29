
<!DOCTYPE html>
<html lang="en">
<head>
    <title>CAR GLOW - Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #071521, #24445b);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            background: #102536;
            color: white;
            padding: 40px;
            width: 400px;
            max-width: 92%;
            border-radius: 20px;
            border: 1px solid #e7b653;
            text-align: center;
        }

        .brand { color: #e7b653; }

        .form-control {
            background: #243c4e;
            color: white;
            padding: 12px;
            border: 1px solid #506779;
        }

        .form-control:focus {
            background: #243c4e;
            color: white;
            border-color: #e7b653;
            box-shadow: none;
        }

        .form-control::placeholder { color: #bbb; }

        .gold-btn {
            background: #e7b653;
            color: #102536;
            font-weight: bold;
        }

        a { text-decoration: none; }
    </style>
</head>

<body>

<div class="login-box">

    <h1 class="brand fw-bold">🚘 CAR GLOW</h1>
    <p class="text-secondary">ADMIN PANEL</p>

    <hr>

    <h3>Admin Login</h3>
    <p class="text-secondary">Welcome to Admin Dashboard</p>

    @if($errors->any())
        <div class="alert alert-danger text-start">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.login.check') }}" method="POST">
        @csrf

        <div class="text-start mb-3">
            <label>Admin Email</label>
            <input type="email"
                   class="form-control"
                   name="email"
                   placeholder="Enter admin email"
                   required>
        </div>

        <div class="text-start mb-4">
            <label>Password</label>
            <input type="password"
                   class="form-control"
                   name="password"
                   placeholder="Enter admin password"
                   required>
        </div>

        <button type="submit" class="btn gold-btn w-100 py-2">
            ADMIN LOGIN
        </button>
    </form>

</div>

</body>
</html>
