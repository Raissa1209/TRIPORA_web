<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tripora - Payment</title>

    <link rel="stylesheet" href="{{ asset('css/booking-flow.css') }}">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body class="flow-page payment-page">

    <!-- HEADER -->
    <header class="flow-header">

        <a href="{{ route('vehicle-rental') }}" class="back-button">
            <i class="fa-solid fa-chevron-left"></i>
        </a>

        <h2>Payment</h2>

        <button class="header-profile" type="button" aria-label="Customer support">
            <i class="fa-solid fa-headset"></i>
        </button>

    </header>


    <!-- MAIN PAYMENT -->
    <main class="flow-container payment-container">

        <!-- ORDER SUMMARY -->
        <section class="order-card reveal">

            <span class="floating-label">Order Summary</span>

            <img
                id="paymentVehicleImage"
                src="{{ asset('assets/images/vehicle/honda-beat.png') }}"
                alt="Honda Beat"
            >

            <div class="order-information">

                <h2 id="paymentVehicleName">Honda Beat</h2>

                <p id="paymentRentalDate">26 - 28 Nov 2026</p>

                <div class="order-price">
                    <span>Total Payment</span>
                    <strong id="paymentTotal">Rp 225.000</strong>
                </div>

            </div>

        </section>


        <!-- BANK TRANSFER -->
        <section class="method-card reveal">

            <span class="floating-label">Payment Method</span>

            <div class="method-heading">

                <i class="fa-solid fa-building-columns"></i>

                <div>
                    <h2>Bank Transfer</h2>
                    <p>Pay via your preferred bank</p>
                </div>

            </div>


            <div class="bank-grid">

                <button
                    class="method-option bank-option"
                    type="button"
                    data-bank="BCA"
                    aria-pressed="false"
                >
                    <span class="bank-logo bca">BCA</span>
                </button>

                <button
                    class="method-option bank-option"
                    type="button"
                    data-bank="BRI"
                    aria-pressed="false"
                >
                    <span class="bank-logo bri">BRI</span>
                </button>

                <button
                    class="method-option bank-option"
                    type="button"
                    data-bank="BNI"
                    aria-pressed="false"
                >
                    <span class="bank-logo bni">BNI</span>
                </button>

                <button
                    class="method-option bank-option"
                    type="button"
                    data-bank="Mandiri"
                    aria-pressed="false"
                >
                    <span class="bank-logo mandiri">Mandiri</span>
                </button>

                <button
                    class="method-option bank-option"
                    type="button"
                    data-bank="BSI"
                    aria-pressed="false"
                >
                    <span class="bank-logo bsi">BSI</span>
                </button>

            </div>

            <!-- BANK ACCOUNT FORM -->
            <div class="bank-detail" id="bankDetail" hidden>

                <h3>Bank Transfer Details</h3>

                <div class="bank-detail-row">
                    <span>Bank Tujuan</span>
                    <strong id="selectedBankName">BCA</strong>
                </div>

               <div class="bank-detail-row">
    <label for="bankAccountNumber">Nomor Rekening Tujuan</label>

    <input
        type="text"
        id="bankAccountNumber"
        name="bank_account_number"
        placeholder="Masukkan nomor rekening tujuan"
        autocomplete="off"
    >
</div>

                <div class="bank-detail-row">
                    <span>Nama Penerima</span>
                    <strong>TRIPORA</strong>
                </div>

                <div class="bank-detail-row">
                    <span>Nominal Transfer</span>
                    <strong id="bankTransferTotal">Rp 225.000</strong>
                </div>

                <p class="bank-note">
                    Transfer sesuai nominal yang tertera untuk menyelesaikan
                    pemesanan kendaraan.
                </p>

            </div>

        </section>


        <!-- E-WALLET -->
        <section class="method-card reveal">

            <span class="floating-label">Payment Method</span>

            <div class="method-heading">

                <i class="fa-solid fa-wallet"></i>

                <div>
                    <h2>E-Wallet</h2>
                    <p>Pay faster and more practical</p>
                </div>

            </div>


            <div class="wallet-grid">

                <button
                    class="method-option wallet-option"
                    type="button"
                    data-wallet="DANA"
                    aria-pressed="false"
                >
                    <span class="wallet-mark dana">
                        <i class="fa-solid fa-wallet"></i> DANA
                    </span>
                </button>

                <button
                    class="method-option wallet-option"
                    type="button"
                    data-wallet="GoPay"
                    aria-pressed="false"
                >
                    <span class="wallet-mark gopay">
                        <i class="fa-solid fa-wallet"></i> GoPay
                    </span>
                </button>

            </div>

            <div class="wallet-detail" id="walletDetail" hidden>

                <h3 id="selectedWalletName">DANA</h3>

                <label for="walletPhone">Nomor E-Wallet</label>

                <input
                    type="tel"
                    id="walletPhone"
                    placeholder="Masukkan nomor E-Wallet"
                >

                <p>
                    Pastikan nomor E-Wallet yang dimasukkan sudah benar.
                </p>

            </div>

        </section>


        <!-- QRIS ACCORDION -->
        <section class="accordion-section reveal">

            <button
                class="accordion-payment"
                id="qrisAccordion"
                type="button"
                aria-expanded="false"
                aria-controls="qrisContent"
            >

                <span>
                    <i class="fa-solid fa-qrcode"></i>

                    <span class="accordion-text">
                        E-Wallet
                        <small>Scan QR Code to pay</small>
                    </span>
                </span>

                <i class="fa-solid fa-chevron-down accordion-arrow"></i>

            </button>


            <div class="accordion-content" id="qrisContent" hidden>

                <h3>Scan QR Code to Pay</h3>

                <p class="qris-description">
                    Scan QRIS berikut menggunakan aplikasi pembayaran
                    yang mendukung QRIS.
                </p>

                <div class="qris-image">

                    <img
                        src="{{ asset('assets/images/qris.png') }}"
                        alt="QRIS Tripora"
                    >

                </div>

                <p class="qris-instruction">
                    Pastikan nominal pembayaran sesuai dengan total pesanan.
                </p>

            </div>

        </section>


        <!-- CONVENIENCE STORE ACCORDION -->
        <section class="accordion-section reveal">

            <button
                class="accordion-payment"
                id="storeAccordion"
                type="button"
                aria-expanded="false"
                aria-controls="storeContent"
            >

                <span>
                    <i class="fa-solid fa-store"></i>

                    <span class="accordion-text">
                        Convenience Store
                        <small>Pay at the nearest store</small>
                    </span>
                </span>

                <i class="fa-solid fa-chevron-down accordion-arrow"></i>

            </button>


            <div class="accordion-content store-content" id="storeContent" hidden>

                <h3>Convenience Store Payment</h3>

                <p>
                    Pembayaran melalui minimarket akan tersedia setelah
                    metode pembayaran dipilih.
                </p>

                <div class="store-options">

                    <button type="button" class="store-option" data-store="Alfamart">
                        Alfamart
                    </button>

                    <button type="button" class="store-option" data-store="Indomaret">
                        Indomaret
                    </button>

                </div>

            </div>

        </section>


        <!-- PAYMENT BUTTON -->
        <section class="payment-action reveal">

            <div class="payment-action-total">
                <span>Total Payment</span>
                <strong id="bottomPaymentTotal">Rp 225.000</strong>
            </div>

            <button type="button" id="payButton" class="pay-button">
                Continue Payment
                <i class="fa-solid fa-arrow-right"></i>
            </button>

            <p class="payment-note">
                Please select your payment method before continuing.
            </p>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="flow-footer">

        <img src="{{ asset('assets/images/logo-tripora.png') }}" alt="Tripora">

        <span>Explore. Experience. Together.</span>

        <div>
            Home　 Destinations　 Experiences　 Promo　 Gallery　 Contact
        </div>

    </footer>


    <!-- JAVASCRIPT -->
    <script src="{{ asset('js/payment.js') }}"></script>

</body>
</html>
