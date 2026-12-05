
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tripora - Welcome</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
       
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #102b40, #173f5b, #214b69);
    font-family: 'DM Sans', sans-serif;
    overflow: hidden;
}

.splash-container {
    text-align: center;
    animation: fadeIn 1s ease forwards;
}

.logo {
    width: 260px;
    height: auto;
    object-fit: contain;
    animation: float 2s ease-in-out infinite;
}

h1 {
    margin-top: 20px;
    color: #ffffff;
    font-family: 'Playfair Display', serif;
    font-size: 42px;
    letter-spacing: 2px;
}

.tagline {
    margin-top: 8px;
    color: #c5dce9;
    font-size: 14px;
    letter-spacing: 2px;
}

.loading {
    width: 170px;
    height: 4px;
    margin: 38px auto 0;
    background: rgba(255, 255, 255, 0.25);
    border-radius: 20px;
    overflow: hidden;
}

.loading-bar {
    width: 0;
    height: 100%;
    background: #ffffff;
    border-radius: 20px;
    animation: loading 2.5s linear forwards;
}

.loading-text {
    margin-top: 12px;
    color: #c5dce9;
    font-size: 11px;
    letter-spacing: 2px;
}

@keyframes loading {
    to {
        width: 100%;
    }
}

@keyframes float {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-10px);
    }
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

    </style>
</head>

<body>

    <div class="splash-container">

        <img
            src="{{ asset('assets/images/logo-tripora2.png') }}"
            alt="Tripora Logo"
            class="logo"
        >

        <h1>TRIPORA</h1>

        <p class="tagline">
            EXPLORE. EXPERIENCE. TOGETHER.
        </p>

        <div class="loading">
            <div class="loading-bar"></div>
        </div>

        <p class="loading-text">PREPARING YOUR JOURNEY...</p>

    </div>

    <script>
    setTimeout(function () {
        window.location.href = "{{ route('login-choice') }}";
    }, 2500);
    </script>

</body>
</html>
