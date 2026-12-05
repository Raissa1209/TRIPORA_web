<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TRIPORA - Admin Login</title>

    <!-- FONT -->
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <!-- ADMIN LOGIN CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin-login.css') }}">
</head>

<body>

    <!-- BACKGROUND OVERLAY -->
    <div class="overlay"></div>

    <!-- DECORATIVE LIGHT -->
    <div class="light light-one"></div>
    <div class="light light-two"></div>

    <!-- LOGIN CONTAINER -->
    <main class="login-container">

        <div class="login-card">

            <!-- LOGO -->
            <div class="logo-wrapper">
                <img
                    src="{{ asset('assets/images/logo-tripora.png') }}"
                    alt="TRIPORA Logo"
                    class="logo"
                >
            </div>

            <!-- TITLE -->
            <h1>Login Admin</h1>

            <!-- WELCOME -->
            <p class="welcome">
                Welcome back, please login to your account.
            </p>

            <!-- ERROR -->
            @if ($errors->any())
                <div class="error-message">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- LOGIN FORM -->
            <form action="{{ route('admin.login.process') }}" method="POST">
                @csrf

                <!-- USERNAME -->
                <div class="input-box">

                    <span class="input-icon">👤</span>

                    <input
                        type="text"
                        name="username"
                        placeholder="User Name"
                        value="{{ old('username') }}"
                        required
                    >

                </div>

                <!-- PASSWORD -->
                <div class="input-box">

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
                        class="show-password"
                        onclick="togglePassword()"
                        aria-label="Show password"
                    >
                        ◉
                    </button>

                </div>

                <!-- REMEMBER -->
                <label class="remember">

                    <input
                        type="checkbox"
                        name="remember"
                    >

                    <span>Remember me</span>

                </label>

                <!-- LOGIN BUTTON -->
                <button
                    type="submit"
                    class="login-button"
                >
                    Login
                </button>

            </form>

            <!-- BACK -->
            <a href="{{ url('/') }}" class="back-link">
                ← Back to Login Selection
            </a>

        </div>

    </main>

    <script>
        function togglePassword() {

            const password = document.getElementById("password");
            const button = document.querySelector(".show-password");

            if (password.type === "password") {

                password.type = "text";
                button.textContent = "◉";

            } else {

                password.type = "password";
                button.textContent = "◉";

            }
        }
    </script>

</body>
</html>