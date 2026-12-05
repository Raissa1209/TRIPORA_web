<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TRIPORA - Login</title>

    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    html,
    body {
        width: 100%;
        min-height: 100%;
    }

    body {
        min-height: 100vh;

        font-family: Arial, Helvetica, sans-serif;

        background:
            linear-gradient(
                rgba(20, 55, 75, 0.12),
                rgba(20, 55, 75, 0.12)
            ),
            url("{{ asset('assets/images/splash-bg.png') }}");

        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;

        display: flex;
        justify-content: center;
        align-items: center;

        position: relative;
        overflow: hidden;
    }

        /* =========================================
           OVERLAY
        ========================================= */

        .overlay {
            position: fixed;
            inset: 0;

            background:
                linear-gradient(
                    135deg,
                    rgba(0, 40, 60, 0.10),
                    rgba(255, 255, 255, 0.05)
                );

            z-index: 0;
        }

        /* =========================================
           LIGHT DECORATION
        ========================================= */

        .light {
            position: fixed;

            width: 220px;
            height: 220px;

            border-radius: 50%;

            background: rgba(255, 255, 255, 0.15);

            filter: blur(5px);

            z-index: 1;

            pointer-events: none;

            animation: floatLight 7s ease-in-out infinite;
        }

        .light.one {
            top: 5%;
            right: 15%;
        }

        .light.two {
            bottom: 8%;
            left: 12%;

            width: 150px;
            height: 150px;

            animation-delay: -3s;
        }

        @keyframes floatLight {
            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        /* =========================================
           CONTAINER
        ========================================= */

        .container {
            position: relative;

            z-index: 5;

            width: 90%;
            max-width: 430px;

            min-height: 580px;

            padding: 45px 30px;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            /* GLASS */
            background: rgba(255, 255, 255, 0.27);

            border: 2px solid rgba(255, 255, 255, 0.72);

            border-radius: 45px;

            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);

            box-shadow:
                0 20px 55px rgba(0, 0, 0, 0.22);

            animation: cardAppear 0.9s ease forwards;

            opacity: 0;
            transform: translateY(35px) scale(0.97);
        }

        @keyframes cardAppear {
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* =========================================
           LOGO
        ========================================= */

        .logo {
            width: 159px;
            height: 159px;

            object-fit: contain;

            margin-bottom: 5px;

            filter:
                drop-shadow(0 3px 5px rgba(0, 0, 0, 0.18));

            animation: logoAppear 0.8s ease 0.2s forwards;

            opacity: 0;
            transform: translateY(-15px);
        }

        @keyframes logoAppear {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* =========================================
           BRAND
        ========================================= */

        .brand {
            color: white;

            font-size: 20px;
            font-weight: 800;

            letter-spacing: 2px;

            margin-bottom: 50px;

            text-shadow:
                0 2px 7px rgba(0, 0, 0, 0.35);

            animation: textAppear 0.8s ease 0.35s forwards;

            opacity: 0;
            transform: translateY(15px);
        }

        /* =========================================
           WELCOME
        ========================================= */

        .welcome {
            color: white;

            font-size: 16px;
            font-weight: 600;

            margin-bottom: 25px;

            text-align: center;

            text-shadow:
                0 2px 7px rgba(0, 0, 0, 0.35);

            animation: textAppear 0.8s ease 0.5s forwards;

            opacity: 0;
            transform: translateY(15px);
        }

        @keyframes textAppear {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* =========================================
           BUTTON
        ========================================= */

        .login-button {
            width: 100%;
            max-width: 320px;

            height: 60px;

            margin: 8px 0;

            border: none;

            border-radius: 15px;

            background: #174f68;

            color: white;

            font-size: 16px;
            font-weight: 700;

            cursor: pointer;

            text-decoration: none;

            display: flex;
            align-items: center;
            justify-content: center;

            position: relative;

            overflow: hidden;

            box-shadow:
                0 6px 14px rgba(0, 0, 0, 0.22);

            transition:
                transform 0.25s ease,
                background 0.25s ease,
                box-shadow 0.25s ease;

            opacity: 0;
            transform: translateY(20px);
        }

        /* tombol pertama */
        .login-button:nth-of-type(1) {
            animation: buttonAppear 0.7s ease 0.65s forwards;
        }

        /* tombol kedua */
        .login-button:nth-of-type(2) {
            animation: buttonAppear 0.7s ease 0.8s forwards;
        }

        @keyframes buttonAppear {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* SHINE */
        .login-button::before {
            content: "";

            position: absolute;

            top: 0;
            left: -120%;

            width: 80%;
            height: 100%;

            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.28),
                transparent
            );

            transform: skewX(-20deg);

            transition: left 0.6s ease;
        }

        .login-button:hover::before {
            left: 130%;
        }

        .login-button:hover {
            background: #123f53;

            transform: translateY(-4px) scale(1.02);

            box-shadow:
                0 12px 22px rgba(0, 0, 0, 0.28);
        }

        .login-button:active {
            transform: translateY(-1px) scale(0.99);
        }

        /* =========================================
           ICON
        ========================================= */

        .icon {
            margin-right: 10px;

            font-size: 18px;

            position: relative;
            z-index: 2;
        }

        /* =========================================
           MOBILE
        ========================================= */

        @media (max-width: 600px) {

            body {
                padding: 20px;
            }

            .container {
                width: 100%;

                min-height: 540px;

                padding: 35px 22px;

                border-radius: 38px;
            }

            .logo {
                width: 75px;
                height: 75px;
            }

            .brand {
                font-size: 18px;
                margin-bottom: 42px;
            }

            .welcome {
                font-size: 15px;
            }

            .login-button {
                max-width: 100%;
                height: 56px;
            }
        }
        .overlay {
    position: fixed;
    inset: 0;
    background:
        linear-gradient(
            135deg,
            rgba(0, 40, 60, 0.10),
            rgba(255, 255, 255, 0.05)
        );
    z-index: 0;
}

.light {
    position: fixed;
    width: 220px;
    height: 220px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.15);
    filter: blur(5px);
    z-index: 1;
    pointer-events: none;
    animation: floatLight 7s ease-in-out infinite;
}

.light.one {
    top: 5%;
    right: 15%;
}

.light.two {
    bottom: 8%;
    left: 12%;
    width: 150px;
    height: 150px;
    animation-delay: -3s;
}

@keyframes floatLight {
    0%, 100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(-20px);
    }
}
    </style>
</head>

<body>

    <!-- BACKGROUND OVERLAY -->
    <div class="overlay"></div>

    <!-- DECORATIVE LIGHT -->
    <div class="light one"></div>
    <div class="light two"></div>

    <!-- LOGIN CARD -->
    <div class="container">

        <!-- LOGO TRIPORA -->
        <img
            src="{{ asset('assets/images/logo-tripora2.png') }}"
            alt="TRIPORA Logo"
            class="logo"
        >

        <!-- BRAND -->
        <div class="brand">
            TRIPORA
        </div>

        <!-- WELCOME -->
        <div class="welcome">
            Silakan pilih untuk masuk
        </div>

        <!-- WISATAWAN -->
        <a href="{{ url('/login') }}" class="login-button">
            <span class="icon">✈</span>
            Wisatawan
        </a>

        <!-- ADMIN -->
        <a href="{{ url('/admin/login') }}" class="login-button">
            <span class="icon">⚙</span>
            Admin
        </a>

    </div>

</body>
</html>