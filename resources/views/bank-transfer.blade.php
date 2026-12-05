
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tripora - Bank Transfer</title>
    <link rel="stylesheet" href="{{ asset('css/booking-flow.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="flow-page bank-page">

<header class="flow-header">
    <a href="{{ route('payment') }}" class="back-button"><i class="fa-solid fa-chevron-left"></i></a>
    <h2>Bank Transfer</h2>
    <span class="header-profile"><i class="fa-solid fa-gear"></i></span>
</header>

<main class="bank-transfer-container reveal">

    <h1>Transfer Details</h1>
    <p class="bank-subtitle">Complete your transfer information</p>

    <div class="fund-source">
        <h3>Sumber Dana</h3>
        <div class="source-card">
            <div class="source-bank-logo" id="sourceBankLogo">BCA</div>
            <div>
                <strong id="sourceBankName">Bank Central Asia</strong>
                <span>Choose your source account</span>
            </div>
        </div>
        <div class="source-card">
            <div class="source-bank-logo other">+</div>
            <div>
                <strong>Other Account</strong>
                <span>Use another bank account</span>
            </div>
        </div>
    </div>

    <form id="transferForm" class="transfer-form">

        <label>
            Nomor Rekening Tujuan
            <input type="text" value="085311114200" readonly>
        </label>

        <label>
            Bank Tujuan
            <input type="text" value="TRIPORA PAYMENT" readonly>
        </label>

        <label>
            Kota Bank Tujuan
            <input type="text" value="JAKARTA" readonly>
        </label>

        <label>
            Nominal
            <input type="text" id="transferAmount" value="225000" readonly>
        </label>

        <label>
            Pesan (opsional)
            <input type="text" id="transferMessage" placeholder="Masukkan pesan">
        </label>

        <label>
            Jenis Nasabah Penerima
            <select>
                <option>Perorangan</option>
                <option>Perusahaan</option>
            </select>
        </label>

        <button type="submit" class="primary-pill transfer-submit">
            Continue <i class="fa-solid fa-arrow-right"></i>
        </button>
    </form>

    <p class="demo-warning">
        <i class="fa-solid fa-circle-info"></i>
        Ini adalah simulasi formulir transfer. Jangan kirim uang ke rekening contoh.
    </p>

</main>

<footer class="flow-footer">
    <img src="{{ asset('assets/images/logo-tripora.png') }}" alt="Tripora">
    <span>Explore. Experience. Together.</span>
</footer>

<script src="{{ asset('js/payment.js') }}"></script>
</body>
</html>
