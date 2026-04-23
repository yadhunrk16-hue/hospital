<?php
session_start();
include "db_connect.php";

$amount = isset($_GET['amount']) ? $_GET['amount'] : '0';
$type = isset($_GET['type']) ? $_GET['type'] : '';
$id = isset($_GET['id']) ? $_GET['id'] : '';

$redirect_page = ($type == 'visitor') ? 'view_visitors.php' : 'view_patients.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Google Pay</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Google Pay Blue */
            --gpay-blue: #0046b8;
            --gpay-light-blue: #e8f0fe;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-tap-highlight-color: transparent;
        }
        body {
            background-color: var(--gpay-blue);
            height: 100vh;
            display: flex;
            flex-direction: column;
            color: white;
            overflow: hidden;
        }
        .header {
            padding: 2rem;
            display: flex;
            justify-content: flex-start;
        }
        .back-btn {
            font-size: 1.5rem;
            cursor: pointer;
        }
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding-bottom: 2rem;
        }
        .avatar {
            width: 72px;
            height: 72px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gpay-blue);
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .merchant-name {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .amount-display {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 3rem;
        }
        .pin-section {
            width: 100%;
            text-align: center;
            margin-bottom: 2rem;
        }
        .pin-label {
            font-size: 0.75rem;
            letter-spacing: 1.5px;
            opacity: 0.7;
            margin-bottom: 1.5rem;
            text-transform: uppercase;
        }
        .pin-dots {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }
        .dot {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            border: 2px solid white;
            transition: all 0.2s ease;
        }
        .dot.filled {
            background: white;
        }
        .keypad {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            width: 100%;
            max-width: 320px;
            margin: 0 auto;
            gap: 1.5rem;
            padding: 1rem;
        }
        .key {
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            font-weight: 600;
            cursor: pointer;
            border-radius: 12px;
            transition: background 0.1s;
        }
        .key:active {
            background: rgba(255,255,255,0.1);
        }
        
        /* Success Screen */
        .success-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: white;
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 999;
            color: #1e293b;
        }
        .checkmark-circle {
            width: 110px; height: 110px;
            border-radius: 50%;
            background: #10b981;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            animation: bounceIn 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
        @keyframes bounceIn {
            0% { transform: scale(0); opacity: 0; }
            60% { transform: scale(1.1); }
            100% { transform: scale(1); opacity: 1; }
        }
        .verifying-text {
            color: white;
            font-size: 0.9rem;
            margin-top: 1rem;
            display: none;
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="back-btn" onclick="history.back()"><i class="fa-solid fa-arrow-left"></i></div>
    </div>

    <div class="main-content">
        <div class="avatar">C</div>
        <h2 class="merchant-name">CityCare Hospital</h2>
        <div class="amount-display">₹<?php echo number_format($amount); ?></div>

        <div class="pin-section">
            <p class="pin-label">Enter 6-digit UPI PIN</p>
            <div class="pin-dots" id="pinDots">
                <div class="dot"></div>
                <div class="dot"></div>
                <div class="dot"></div>
                <div class="dot"></div>
                <div class="dot"></div>
                <div class="dot"></div>
            </div>
            <p class="verifying-text" id="verifyingText">Verifying with bank...</p>
        </div>

        <div class="keypad">
            <div class="key" onclick="pressKey('1')">1</div>
            <div class="key" onclick="pressKey('2')">2</div>
            <div class="key" onclick="pressKey('3')">3</div>
            <div class="key" onclick="pressKey('4')">4</div>
            <div class="key" onclick="pressKey('5')">5</div>
            <div class="key" onclick="pressKey('6')">6</div>
            <div class="key" onclick="pressKey('7')">7</div>
            <div class="key" onclick="pressKey('8')">8</div>
            <div class="key" onclick="pressKey('9')">9</div>
            <div class="key"></div>
            <div class="key" onclick="pressKey('0')">0</div>
            <div class="key" onclick="deleteKey()"><i class="fa-solid fa-backspace"></i></div>
        </div>
    </div>

    <!-- Success Screen -->
    <div class="success-overlay" id="successOverlay">
        <div class="checkmark-circle">
            <i class="fa-solid fa-check"></i>
        </div>
        <h2 style="font-weight: 800; font-size: 1.75rem;">Payment Successful</h2>
        <p style="color: #64748b; margin-top: 0.5rem;">₹<?php echo $amount; ?> sent to CityCare Hospital</p>
        <div style="margin-top: 3rem; color: #10b981; font-weight: 700; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px;">Redirecting you back</div>
    </div>

    <script>
        let pin = "";
        
        function pressKey(num) {
            if (pin.length < 6) {
                pin += num;
                updateDots();
                if (pin.length === 6) {
                    processPayment();
                }
            }
        }

        function deleteKey() {
            pin = pin.slice(0, -1);
            updateDots();
        }

        function updateDots() {
            const dots = document.getElementById('pinDots').children;
            for (let i = 0; i < 6; i++) {
                if (i < pin.length) {
                    dots[i].classList.add('filled');
                } else {
                    dots[i].classList.remove('filled');
                }
            }
        }

        function processPayment() {
            // Show "Verifying..."
            document.getElementById('verifyingText').style.display = 'block';
            
            setTimeout(() => {
                // Show Success Overlay
                document.getElementById('successOverlay').style.display = 'flex';
                
                // Finalize in Backend
                const recordId = "<?php echo $id; ?>";
                const tableType = "<?php echo $type; ?>";
                
                fetch(`process_payment.php?id=${recordId}&type=${tableType}`)
                    .then(() => {
                        setTimeout(() => {
                            window.location.href = "<?php echo $redirect_page; ?>";
                        }, 3000);
                    });
            }, 1500);
        }
    </script>
</body>
</html>
