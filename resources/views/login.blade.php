
<!DOCTYPE html>
<html lang="en">
<head>
    <title>CAR GLOW - Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ"
          crossorigin="anonymous">

    <style>
        body {
            background: linear-gradient(135deg,#071521,#24445b);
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

        .form-control::placeholder { color: #bbb; }

        .form-control:focus {
            background: #243c4e;
            color: white;
            border-color: #e7b653;
            box-shadow: none;
        }

        .gold-btn {
            background: #e7b653;
            color: #102536;
            font-weight: bold;
        }

        .signin-btn {
            border: 1px solid #e7b653;
            color: #e7b653;
        }

        .signin-btn:hover {
            background: #e7b653;
            color: #102536;
        }

        a { text-decoration: none; }

        .error-text {
            color: #ff8585;
            font-size: 14px;
            text-align: left;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h1 class="brand fw-bold">🚘 CAR GLOW</h1>
    <p class="text-secondary">PREMIUM CAR WASHING STATION</p>

    <hr>

    <h3>Welcome Back!</h3>
    <p class="text-secondary">Login to your account</p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger text-start">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('user.login') }}" method="POST">
        @csrf

        <div class="text-start mb-3">
            <label>Email</label>
            <input type="email"
                   class="form-control"
                   name="email"
                   placeholder="Enter your email"
                   value="{{ old('email') }}"
                   required>
        </div>

        <div class="text-start mb-4">
            <label>Password</label>
            <input type="password"
                   class="form-control"
                   name="password"
                   placeholder="Enter password"
                   required>
        </div>

        <button type="submit" class="btn gold-btn w-100 py-2">
            LOGIN
        </button>
    </form>

    <hr class="border-secondary">

    <p class="mt-3">
        If you don't have any account, so Sign In
    </p>

    <a href="{{ route('registration') }}" class="btn signin-btn">
    Sign In
</a>
</div>

</body>
</html>