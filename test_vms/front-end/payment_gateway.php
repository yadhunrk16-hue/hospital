<?php
session_start();
include "db_connect.php";

$amount = isset($_GET['amount']) ? $_GET['amount'] : '0';
$type = isset($_GET['type']) ? $_GET['type'] : '';
$id = isset($_GET['id']) ? $_GET['id'] : '';

// Map type to table for final redirect
$redirect_page = ($type == 'visitor') ? 'view_visitors.php' : 'view_patients.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure Payment Portal | CityCare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="modern_style.css">
    <style>
        .payment-container {
            max-width: 450px;
            width: 90%;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border-radius: 2rem;
            padding: 2.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.4);
            margin: 2rem auto;
        }
        .qr-placeholder {
            width: 200px;
            height: 200px;
            background: white;
            border-radius: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 1.5rem auto;
            border: 8px solid var(--primary-light);
            box-shadow: var(--shadow-sm);
        }
        .credit-card {
            background: linear-gradient(135deg, #1e293b, #334155);
            border-radius: 1rem;
            padding: 1.5rem;
            color: white;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-lg);
            position: relative;
            overflow: hidden;
        }
        .card-chip {
            width: 40px;
            height: 30px;
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            border-radius: 4px;
            margin-bottom: 1.5rem;
        }
        .success-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: white;
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }
        .checkmark-circle {
            width: 100px; height: 100px;
            border-radius: 50%;
            background: var(--accent);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            margin-bottom: 1.5rem;
            animation: bounceIn 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
        @keyframes bounceIn {
            0% { transform: scale(0); opacity: 0; }
            60% { transform: scale(1.1); }
            100% { transform: scale(1); opacity: 1; }
        }
    </style>
</head>
<body class="center-wrapper" style="background: #f1f5f9;">

    <div class="bg-blob blob-1"></div>
    <div class="bg-blob blob-3"></div>

    <div class="payment-container animate-slide-up">
        <div class="text-center" style="margin-bottom: 2rem;">
            <div style="color: var(--primary); font-size: 1.5rem; font-weight: 800; margin-bottom: 0.5rem;">
                <i class="fa-solid fa-shield-check"></i> CityCare Pay
            </div>
            <div style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">Secure Payment Gateway</div>
        </div>

        <div class="panel-box" style="margin-bottom: 2rem; padding: 1.25rem;">
            <div class="d-flex justify-between align-center">
                <span style="font-size: 0.9rem; color: var(--text-muted);">Amount to Pay</span>
                <span style="font-size: 1.5rem; font-weight: 800; color: var(--text-heading);">₹<?php echo number_format($amount); ?></span>
            </div>
            <div style="font-size: 0.7rem; color: var(--accent); font-weight: 700; margin-top: 0.25rem;">
                <i class="fa-solid fa-circle-check"></i> Verified Merchant
            </div>
        </div>

        <form id="paymentForm" onsubmit="simulatePayment(event)">
            <!-- Card View -->
            <div id="cardView">
                <div class="credit-card">
                    <div class="card-chip"></div>
                    <div style="font-size: 1.25rem; letter-spacing: 3px; font-family: monospace; margin-bottom: 1rem;" id="displayCardNum">XXXX XXXX XXXX XXXX</div>
                    <div class="d-flex justify-between align-center">
                        <div style="font-size: 0.6rem; opacity: 0.8; text-transform: uppercase;">Card Holder</div>
                        <div style="font-size: 0.6rem; opacity: 0.8; text-transform: uppercase;">Expires</div>
                    </div>
                    <div class="d-flex justify-between align-center">
                        <div style="font-size: 0.8rem; font-weight: 600;">CITY CARE PATIENT</div>
                        <div style="font-size: 0.8rem; font-weight: 600;">12/28</div>
                    </div>
                </div>

                <div class="floating-group">
                    <input type="text" id="cardInput" class="floating-input" placeholder=" " required maxlength="19" oninput="formatCard(this)">
                    <label class="floating-label">Enter Card Number</label>
                </div>
                
                <div class="grid grid-2" style="gap: 1rem;">
                    <div class="floating-group">
                        <input type="text" class="floating-input" placeholder=" " required maxlength="5">
                        <label class="floating-label">Expiry (MM/YY)</label>
                    </div>
                    <div class="floating-group">
                        <input type="password" class="floating-input" placeholder=" " required maxlength="3">
                        <label class="floating-label">CVV</label>
                    </div>
                </div>
            </div>

            <!-- UPI View -->
                <div id="upiView" style="display: none;">
                    <div class="qr-placeholder" style="cursor: pointer;" onclick="redirectToGPay()">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=CityCareHospital" id="qrImg" style="width: 100%; height: 100%; object-fit: contain; border-radius: 1rem;">
                    </div>
                    <p class="text-center" style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 1.5rem;">Click the QR for Google Pay simulation</p>
                    
                    <div class="floating-group">
                        <input type="text" id="upiAmount" class="floating-input" value="₹<?php echo number_format($amount); ?>" disabled style="background: var(--bg-main); font-weight: 800; color: var(--primary);">
                        <label class="floating-label">Fixed Amount</label>
                    </div>
                </div>

                <button type="submit" id="mainSubmit" class="btn btn-primary btn-full" style="padding: 1.25rem; font-size: 1.125rem;">
                    Confirm Payment <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

            <div class="text-center" style="margin-top: 1.5rem;">
                <a href="#" onclick="toggleMethod()" style="font-size: 0.8rem; color: var(--primary); font-weight: 700;">Switch Payment Method</a>
            </div>
        </div>
    </div>

    <!-- SUCCESS OVERLAY FOR CARD ONLY -->
    <div id="successOverlay" class="success-overlay">
        <div class="checkmark-circle">
            <i class="fa-solid fa-check"></i>
        </div>
        <h2 style="font-size: 2rem; color: var(--text-heading); margin-bottom: 0.5rem;">Payment Successful!</h2>
        <p style="color: var(--text-muted);">Amount of ₹<?php echo $amount; ?> transferred to CityCare Hospital.</p>
        <p style="font-size: 0.75rem; margin-top: 2rem; color: var(--accent); font-weight: 700;">Updating hospital records...</p>
    </div>

    <script>
        let currentMethod = 'Card';
        
        function toggleMethod() {
            currentMethod = (currentMethod === 'Card') ? 'UPI' : 'Card';
            document.getElementById('cardView').style.display = (currentMethod === 'Card') ? 'block' : 'none';
            document.getElementById('upiView').style.display = (currentMethod === 'UPI') ? 'block' : 'none';
            document.getElementById('mainSubmit').style.display = (currentMethod === 'Card') ? 'block' : 'none';
        }

        function redirectToGPay() {
            const amount = "<?php echo $amount; ?>";
            const id = "<?php echo $id; ?>";
            const type = "<?php echo $type; ?>";
            window.location.href = `gpay_simulation.php?amount=${amount}&id=${id}&type=${type}`;
        }

        function formatCard(el) {
            let val = el.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
            let parts = [];
            for (let i = 0, len = val.length; i < len; i += 4) {
                parts.push(val.substring(i, i + 4));
            }
            if (parts.length) {
                el.value = parts.join(' ');
                document.getElementById('displayCardNum').innerText = el.value;
            } else {
                document.getElementById('displayCardNum').innerText = 'XXXX XXXX XXXX XXXX';
            }
        }

        function simulatePayment(e) {
            if(e) e.preventDefault();
            
            // For Card simulation only
            document.getElementById('successOverlay').style.display = 'flex';
            
            const recordId = "<?php echo $id; ?>";
            const tableType = "<?php echo $type; ?>";
            
            fetch(`process_payment.php?id=${recordId}&type=${tableType}`)
                .then(() => {
                    setTimeout(() => {
                        window.location.href = "<?php echo ($type == 'visitor') ? 'view_visitors.php' : 'view_patients.php'; ?>";
                    }, 3000);
                });
        }
    </script>
</body>
</html>
