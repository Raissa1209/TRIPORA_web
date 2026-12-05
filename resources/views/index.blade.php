<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tripora - Welcome</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="splash-screen">

    <img
        src="../assets/images/logo-tripora.png"
        alt="Tripora"
        class="splash-logo"
    >

</div>

    <main class="splash">

        <div class="splash-overlay"></div>

        <div class="splash-content">

            <img
                src="../assets/images/logo-tripora.png"
                alt="Tripora Logo"
                class="logo"
            >

            <p class="loading-text">
                Explore. Experience. Together.
            </p>

            <div class="loading-bar">
                <div class="loading-progress"></div>
            </div>

        </div>

    </main>


    <!-- REDIRECT SPLASH → LOGIN -->
    <script>
        setTimeout(function () {
            window.location.href = "login.html";
        }, 2500);
    </script>

</body>

</html>