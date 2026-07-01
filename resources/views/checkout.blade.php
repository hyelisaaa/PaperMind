@php

    $plan = request('plan');
    $title = request('title');
    $price = request('price');

@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Premium</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7f9;
        }

        .container {
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
        }

        .card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
        }

        h2 {
            margin-bottom: 25px;
        }

        .methods {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }

        .method {
            flex: 1;
            border: 2px solid #e5e7eb;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
        }

        .method.active {
            border: 2px solid #19b29b;
        }

        .bank-list {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .bank {
            padding: 10px 18px;
            border: 1px solid #d7e2de;
            border-radius: 12px;
            background: #fff;
            cursor: pointer;
        }

        .bank.active {
            border: 2px solid #2a7c6f;
            color: #2a7c6f;
            font-weight: 600;
        }

        .payment-content {
            margin-top: 25px;
        }

        .payment-content img {
            width: 250px;
            margin-top: 20px;
        }

        .payment-box {
            background: #f8fbfa;
            border: 1px solid #dfe9e5;
            border-radius: 18px;
            padding: 25px;
        }

        .payment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .status {
            background: #eef8f6;
            color: #19b29b;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
        }

        .pay-btn {
            width: 100%;
            margin-top: 25px;
            border: none;
            padding: 18px;
            border-radius: 999px;
            color: white;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;

            background: linear-gradient(90deg,
                    #19b29b,
                    #3d66f5);
        }

        .va-number {
            font-size: 30px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .amount {
            font-size: 36px;
            font-weight: 700;
            color: #2a7c6f;
        }

        .info-box {
            background: #eef8f6;
            color: #2a7c6f;
            padding: 12px;
            border-radius: 12px;
            margin-top: 15px;
            text-align: center;
        }

        .instructions {
            margin-top: 20px;
            text-align: left;
            line-height: 1.9;
        }

        .download-btn,
        .change-btn {
            width: 100%;
            border: none;
            border-radius: 999px;
            padding: 15px;
            cursor: pointer;
            font-weight: 600;
        }

        .download-btn {
            margin-top: 15px;
            background: #fff;
            border: 2px solid #19b29b;
            color: #19b29b;
        }

        .change-btn {
            margin-top: 15px;
            background: #f4f4f4;
            color: #444;
        }

        .qr-image {
            width: 260px;
            margin: 20px auto;
            display: block;
        }

        .bank-title {
            margin-top: 25px;
            margin-bottom: 10px;
            font-weight: 600;
        }
    </style>
</head>

<body>
    @include('partials.navbar')

    <div class="container">

        <div class="card">

            <h2>Checkout Premium</h2>

            <div class="methods" id="methodSection">

                <div class="method active" data-method="BNI">
                    Bank Transfer
                </div>

                <div class="method" data-method="QRIS">
                    QRIS
                </div>

                <div class="method" data-method="GoPay">
                    E-Wallet
                </div>

            </div>

            <div class="bank-list" id="bankList">
                <div class="bank-title">Select Bank:</div>
                <button class="bank active" data-bank="BNI">BNI</button>
                <button class="bank" data-bank="BRI">BRI</button>
                <button class="bank" data-bank="Mandiri">Mandiri</button>
                <button class="bank" data-bank="BSI">BSI</button>
                <button class="bank" data-bank="CIMB">CIMB</button>
            </div>

            <div id="paymentContent" class="payment-content"></div>

            <button id="changeMethodBtn" class="change-btn" style="display:none;margin-top:20px;">
                Change Payment Method
            </button>

        </div>

        <button id="payBtn" class="pay-btn">
            Pay with BNI →
        </button>

    </div>

    <script>
        const methods = document.querySelectorAll('.method');
        const banks = document.querySelectorAll('.bank');
        const content = document.getElementById('paymentContent');
        const payBtn = document.getElementById('payBtn');
        const bankList = document.getElementById('bankList');

        const selectedPrice = {{ $price ?? 0 }};
        const selectedPlan = "{{ $title ?? '' }}";

        const methodSection = document.getElementById('methodSection');
        const changeMethodBtn = document.getElementById('changeMethodBtn');

        let currentBank = 'BNI';
        let selectedMethod = 'BNI';
        let countdownInterval;

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID').format(number);
        }

        function downloadQR() {
            const qr = document.querySelector('.qr-image');

            if (!qr) return;

            const link = document.createElement('a');
            link.href = qr.src;
            link.download = 'papermind-qr.png';

            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        function startCountdown() {

            clearInterval(countdownInterval);

            let timeLeft = 600;

            countdownInterval = setInterval(() => {

                const minutes = Math.floor(timeLeft / 60);
                const seconds = timeLeft % 60;

                const el = document.getElementById('countdown');

                if (el) {
                    el.textContent =
                        `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
                }

                timeLeft--;

            }, 1000);
        }

        function renderBank(bank) {

            content.innerHTML = `
                <div class="payment-box">

                    <div class="payment-header">
                        <h3>Payment via ${bank}</h3>

                        <div class="status">
                            Awaiting Payment
                            <span id="countdown">10:00</span>
                        </div>
                    </div>

                    <div style="margin-top:20px;">
                        <small>Selected Plan</small>

                        <div style="font-size:22px; font-weight:700; color:#2a7c6f;">
                            ${selectedPlan}
                        </div>
                    </div>

                    <div style="margin-top:20px;">
                        <small>Virtual Account Number</small>

                        <div class="va-number">
                            8808998127908
                        </div>
                    </div>

                    <div style="margin-top:25px;">
                        <small>Transfer Amount</small>

                        <div class="amount">
                            Rp${formatRupiah(selectedPrice)}
                        </div>
                    </div>

                    <div class="info-box">
                        Transfer the exact amount of Rp${formatRupiah(selectedPrice)}
                        so the payment is verified automatically
                    </div>

                    <div class="instructions">
                        <strong>How to Transfer:</strong>

                        <ol>
                            <li>Open your mobile banking app</li>
                            <li>Select Transfer → Virtual Account</li>
                            <li>Enter the VA number</li>
                            <li>Enter the payment amount</li>
                            <li>Complete the transaction</li>
                        </ol>
                    </div>

                    <button class="pay-btn" onclick="confirmPayment()" style="margin-top:25px;">
                        I've Already Paid
                    </button>

                </div>
            `;

            startCountdown();
        }

        function renderQR(title, data) {

            content.innerHTML = `
                <div class="payment-box">

                    <div class="payment-header">

                        <h3>${title}</h3>

                        <div class="status">
                            Awaiting Payment
                            <span id="countdown">10:00</span>
                        </div>

                    </div>

                    <div style="margin-bottom:20px;">
                        <small>Selected Plan</small>

                        <div style="font-size:22px; font-weight:700; color:#2a7c6f; margin-top:5px;">
                            ${selectedPlan}
                        </div>

                        <div style="font-size:28px; font-weight:700; color:#2a7c6f; margin-top:10px;">
                            Rp${formatRupiah(selectedPrice)}
                        </div>
                    </div>

                    <img
                        class="qr-image"
                        src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=${data}"
                    >

                    <div class="info-box">
                        Scan the QR code to complete your payment of
                        Rp${formatRupiah(selectedPrice)}
                    </div>

                    <button class="download-btn" onclick="downloadQR()">
                        Download QR Code
                    </button>

                    <button class="pay-btn" onclick="confirmPayment()" style="margin-top:25px;">
                        I've Already Paid
                    </button>
                </div>
            `;

            startCountdown();
        }

        content.innerHTML = `
            <div class="info-box">
                Choose a payment method, then click the Pay button
            </div>
        `;

        banks.forEach(bank => {

            bank.addEventListener('click', () => {

                banks.forEach(b => b.classList.remove('active'));

                bank.classList.add('active');

                currentBank = bank.dataset.bank;

                payBtn.innerHTML = `Pay with ${currentBank} →`;
            });

        });

        methods.forEach(method => {

            method.addEventListener('click', () => {

                methods.forEach(m => m.classList.remove('active'));

                method.classList.add('active');

                const type = method.dataset.method;

                selectedMethod = type;

                if (type === 'BNI') {

                    bankList.style.display = 'flex';

                    payBtn.innerHTML = `Pay with ${currentBank} →`;
                }

                if (type === 'QRIS') {

                    bankList.style.display = 'none';

                    payBtn.innerHTML = `Pay with QRIS →`;
                }

                if (type === 'GoPay') {

                    bankList.style.display = 'none';

                    payBtn.innerHTML = `Pay with GoPay →`;
                }

            });

        });

        payBtn.addEventListener('click', () => {

            methodSection.style.display = 'none';
            bankList.style.display = 'none';
            payBtn.style.display = 'none';

            changeMethodBtn.style.display = 'block';

            if (selectedMethod === 'BNI') {
                renderBank(currentBank);
            }

            if (selectedMethod === 'QRIS') {
                renderQR('QRIS', 'PaperMind-Dummy-Payment');
            }

            if (selectedMethod === 'GoPay') {
                renderQR('GoPay', 'PaperMind-GoPay-Dummy');
            }
        });

        changeMethodBtn.addEventListener('click', () => {

            clearInterval(countdownInterval);

            content.innerHTML = `
                <div class="info-box">
                    Select a payment method, then click the Pay button
                </div>
            `;

            methodSection.style.display = 'flex';

            if (selectedMethod === 'BNI') {
                bankList.style.display = 'flex';
            }

            payBtn.style.display = 'block';
            changeMethodBtn.style.display = 'none';
        });

        function confirmPayment() {

            clearInterval(countdownInterval);

            content.innerHTML = `
                <div class="payment-box" style="text-align:center;">

                    <h2 style="color:#19b29b;">
                        Payment Successful
                    </h2>

                    <p style="margin-top:15px;">
                        Your Premium subscription has been activated
                    </p>

                    <button class="pay-btn" onclick="goToDashboard()" style="margin-top:20px;">
                        Go to Premium Dashboard
                    </button>

                </div>
            `;

            changeMethodBtn.style.display = 'none';
        }

        function goToDashboard() {
            window.location.href = '/payment-success';
        }
    </script>
</body>

</html>