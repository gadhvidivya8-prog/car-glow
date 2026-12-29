
<!DOCTYPE html>
<html lang="en">
<head>
    <title>CAR GLOW | Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ"
          crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        body {
            background: linear-gradient(135deg,#172b3c,#526b7c);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px 0;
        }

        .register-box {
            background: #102536;
            color: white;
            width: 450px;
            max-width: 94%;
            padding: 38px;
            border-radius: 22px;
            border: 1px solid #e7b653;
            box-shadow: 0 15px 45px #0008;
        }

        .brand {
            color: #e7b653;
            letter-spacing: 3px;
        }

        .form-control {
            background: #243c4e;
            color: white;
            border: 1px solid #506779;
            padding: 12px;
        }

        .form-control::placeholder { color: #b7c1ca; }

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
            padding: 12px;
        }

        .gold-btn:hover { background: #ffd17a; }

        .eye {
            cursor: pointer;
            background: #e7b653;
            color: #102536;
        }

        a {
            text-decoration: none;
            color: #e7b653;
        }

        .error-msg {
            color: #ff7777;
            font-size: 13px;
            margin-top: 5px;
        }

        .password-info {
            color: #b7c1ca;
            font-size: 12px;
        }
    </style>
</head>

<body>

<div class="register-box">

    <div class="text-center">
        <i class="bi bi-car-front-fill fs-1 text-warning"></i>
        <h2 class="brand fw-bold">CAR GLOW</h2>
        <p class="text-secondary">CREATE YOUR ACCOUNT</p>
    </div>

    <hr class="border-secondary">

    <h3 class="text-center mb-4">Register Now</h3>

    @if($errors->any())
        <div class="alert alert-danger">
            Please check the details entered below.
        </div>
    @endif

    <form action="{{ route('user.registration') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="mb-2">Full Name</label>
            <input type="text"
                   class="form-control"
                   name="name"
                   value="{{ old('name') }}"
                   placeholder="Enter your name"
                   required>

            @error('name')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="mb-2">Email Address</label>
            <input type="email"
                   class="form-control"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="Enter your email"
                   required>

            @error('email')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="mb-2">Password</label>

            <div class="input-group">
                <input type="password"
                       id="password"
                       name="password"
                       class="form-control"
                       placeholder="Enter your password"
                       required>

                <span class="input-group-text eye"
                      onclick="toggle('password','eye1')">
                    <i class="bi bi-eye" id="eye1"></i>
                </span>
            </div>

            <small class="password-info">
                Minimum 5 characters, 1 letter and 1 number required.
            </small>

            @error('password')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="mb-2">Confirm Password</label>

            <div class="input-group">
                <input type="password"
                       id="confirm"
                       class="form-control"
                       name="cpassword"
                       placeholder="Enter your confirm password"
                       required>

                <span class="input-group-text eye"
                      onclick="toggle('confirm','eye2')">
                    <i class="bi bi-eye" id="eye2"></i>
                </span>
            </div>

            @error('cpassword')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn gold-btn w-100">
            REGISTER <i class="bi bi-arrow-right"></i>
        </button>

    </form>

    <p class="text-center mt-4">
        Already have an account?
        <a href="{{ route('login') }}">Login</a>
    </p>

</div>

<script>
function toggle(id, iconId) {
    let p = document.getElementById(id);
    let icon = document.getElementById(iconId);

    if (p.type === "password") {
        p.type = "text";
        icon.className = "bi bi-eye-slash";
    } else {
        p.type = "password";
        icon.className = "bi bi-eye";
    }
}
</script>

</body>
</html>
