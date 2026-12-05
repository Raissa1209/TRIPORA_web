
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tripora - Sign Up</title>

    <link rel="stylesheet" href="{{ asset('css/signup.css') }}">
</head>

<body>

<div class="auth-page">

    <div class="background-overlay"></div>

    <div class="auth-card">

        <h1>Sign Up</h1>

        <p class="subtitle">
            Welcome please Sign Up to get started.
        </p>

        @if ($errors->any())
            <div style="color: #b00020; margin-bottom: 15px;">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if (session('success'))
            <p style="color: green; margin-bottom: 15px;">
                {{ session('success') }}
            </p>
        @endif

        <form id="signupForm"
              action="{{ route('signup.process') }}"
              method="POST">

            @csrf

            <!-- FULL NAME -->
            <div class="input-group">
                <span class="input-icon">👤</span>

                <input
                    type="text"
                    name="name"
                    id="fullname"
                    placeholder="Full Name"
                    value="{{ old('name') }}"
                    required
                >
            </div>

            <!-- EMAIL -->
            <div class="input-group">
                <span class="input-icon">✉</span>

                <input
                    type="email"
                    name="email"
                    id="signupEmail"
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
                    id="signupPassword"
                    placeholder="Password"
                    required
                >

                <button
                    type="button"
                    class="password-toggle"
                    onclick="toggleSignupPassword('signupPassword')"
                >
                    ◉
                </button>
            </div>

            <!-- CONFIRM PASSWORD -->
            <div class="input-group">
                <span class="input-icon">🔒</span>

                <input
                    type="password"
                    name="password_confirmation"
                    id="confirmPassword"
                    placeholder="Confirm Password"
                    required
                >

                <button
                    type="button"
                    class="password-toggle"
                    onclick="toggleSignupPassword('confirmPassword')"
                >
                    ◉
                </button>
            </div>

            <!-- REMEMBER -->
            <div class="remember">
                <label>
                    <input type="checkbox" required>
                    <span>Remember me</span>
                </label>
            </div>

            <!-- SIGN UP BUTTON -->
            <button
                type="submit"
                class="signup-button"
            >
                Sign Up
            </button>

        </form>

        <!-- LOGIN -->
        <p class="login-text">
            Already have an account?

            <a href="{{ route('login') }}">
                Login
            </a>
        </p>

    </div>

</div>

<script>

function toggleSignupPassword(id) {

    const password = document.getElementById(id);

    if (password.type === "password") {
        password.type = "text";
    } else {
        password.type = "password";
    }

}

</script>

</body>
</html>
