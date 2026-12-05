
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tripora - Login</title>

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body>

<div class="auth-page">

    <div class="background-overlay"></div>

    <div class="auth-card">

        <img
            src="{{ asset('assets/images/logo-tripora.png') }}"
            alt="Tripora Logo"
            class="auth-logo"
        >

        <h1>Login</h1>

        <p class="subtitle">
            Welcome back! Please login to continue.
        </p>

        @if (session('success'))
            <p style="color: green; margin-bottom: 15px;">
                {{ session('success') }}
            </p>
        @endif

        @if (session('error'))
            <p style="color: #b00020; margin-bottom: 15px;">
                {{ session('error') }}
            </p>
        @endif

        @if ($errors->any())
            <div style="color: #b00020; margin-bottom: 15px;">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form id="loginForm"
              action="{{ route('login.process') }}"
              method="POST">

            @csrf

            <!-- EMAIL -->
            <div class="input-group">

                <span class="input-icon">✉</span>

                <input
                    type="email"
                    name="email"
                    id="email"
                    placeholder="Email"
                    value="{{ old('email') }}"
                    required
                >

            </div>

            <!-- PASSWORD -->
            <div class="input-group">

                <span class="input-icon">🔒</span>

                <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="Password"
                    required
                >

                <button
                    type="button"
                    class="password-toggle"
                    onclick="togglePassword()"
                >
                    ◉
                </button>

            </div>

            <!-- REMEMBER -->
            <div class="remember-row">

                <label>

                    <input
                        type="checkbox"
                        name="remember"
                        id="remember"
                    >

                    <span>Remember me</span>

                </label>

                <a href="#">
                    Forgot Password?
                </a>

            </div>

            <!-- LOGIN BUTTON -->
            <button
                type="submit"
                class="login-button"
            >
                Login
            </button>

        </form>

        <!-- REGISTER -->
        <p class="register-text">

            Don't have an account?

            <a href="{{ route('signup') }}">
                Sign Up
            </a>

        </p>

    </div>

</div>

<script>

function togglePassword() {

    const password = document.getElementById("password");

    if (password.type === "password") {
        password.type = "text";
    } else {
        password.type = "password";
    }

}

</script>

</body>
</html>
