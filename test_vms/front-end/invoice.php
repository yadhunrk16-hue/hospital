<?php
include "db_connect.php";

$type = isset($_GET['type']) ? $_GET['type'] : '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$data = null;
$title = "Invoice";

if ($type == 'patient') {
    $sql = "SELECT p.*, d.doctor_name, d.specialization FROM patients p 
            LEFT JOIN doctors d ON p.doctor_id = d.id 
            WHERE p.id = $id";
    $res = mysqli_query($conn, $sql);
    $data = mysqli_fetch_assoc($res);
    $data['name'] = $data['patient_name'];
    $data['desc'] = "Hospital Admission Fee (".$data['disease'].")";
} elseif ($type == 'visitor') {
    $sql = "SELECT * FROM visitors WHERE id = $id";
    $res = mysqli_query($conn, $sql);
    $data = mysqli_fetch_assoc($res);
    $data['name'] = $data['visitor_name'];
    $data['desc'] = "Visitor Registration Fee (".$data['purpose_of_visit'].")";
}

if (!$data) {
    die("Record not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?php echo $id; ?> | CityCare Hospital</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --text-heading: #1e293b;
            --text-body: #475569;
            --border: #e2e8f0;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; color: var(--text-body); background: #f8fafc; padding: 40px; }
        
        .invoice-box {
            max-width: 800px;
            margin: auto;
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            position: relative;
        }

        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 40px; }
        .logo-section h1 { color: var(--primary); font-size: 1.75rem; font-weight: 800; display: flex; align-items: center; gap: 8px; }
        .logo-section p { font-size: 0.75rem; margin-top: 4px; color: #64748b; font-weight: 600; }

        .invoice-details { text-align: right; }
        .invoice-details h2 { font-size: 2rem; color: var(--text-heading); font-weight: 800; text-transform: uppercase; margin-bottom: 10px; }
        .invoice-details p { font-size: 0.875rem; font-weight: 700; color: #64748b; }

        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 40px; padding-bottom: 20px; border-bottom: 1px solid var(--border); }
        .info-label { font-size: 0.7rem; text-transform: uppercase; font-weight: 800; color: #94a3b8; margin-bottom: 5px; }
        .info-value { font-size: 1rem; font-weight: 700; color: var(--text-heading); }

        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 40px; }
        .items-table th { text-align: left; background: #f8fafc; padding: 12px; font-size: 0.75rem; text-transform: uppercase; font-weight: 800; color: #64748b; border-bottom: 2px solid var(--border); }
        .items-table td { padding: 15px 12px; border-bottom: 1px solid var(--border); font-size: 0.9375rem; font-weight: 600; }

        .totals { margin-left: auto; max-width: 250px; }
        .total-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid var(--border); font-size: 0.875rem; }
        .grand-total { border-bottom: none; font-size: 1.25rem; font-weight: 800; color: var(--primary); padding-top: 20px; }

        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 6rem;
            font-weight: 900;
            opacity: 0.05;
            pointer-events: none;
            color: <?php echo ($data['payment_status'] == 'Completed' || $data['payment_status'] == 'Paid') ? '#10b981' : '#f59e0b'; ?>;
        }

        .footer { margin-top: 50px; text-align: center; font-size: 0.75rem; color: #94a3b8; }
        
        .print-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--primary);
            color: white;
            padding: 12px 24px;
            border-radius: 99px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.3);
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        @media print {
            body { background: #fff; padding: 0; }
            .invoice-box { box-shadow: none; border: none; width: 100%; max-width: 100%; }
            .print-btn { display: none; }
        }
    </style>
</head>
<body>

    <div class="invoice-box">
        <div class="watermark"><?php echo strtoupper($data['payment_status']); ?></div>

        <div class="header">
            <div class="logo-section">
                <h1>🏥 CityCare</h1>
                <p>Advanced Hospital Management</p>
                <div style="font-size: 0.7rem; color: #94a3b8; margin-top: 10px; font-weight: 500;">
                    123 Medical Avenue, Global Tech Park<br>
                    Contact: +91 98765 43210
                </div>
            </div>
            <div class="invoice-details">
                <h2>INVOICE</h2>
                <p>No: #CC-<?php echo strtoupper(substr($type, 0, 1)) . '-' . str_pad($id, 4, '0', STR_PAD_LEFT); ?></p>
                <p>Date: <?php echo date('d M Y'); ?></p>
            </div>
        </div>

        <div class="info-grid">
            <div>
                <div class="info-label">BILLED TO</div>
                <div class="info-value"><?php echo htmlspecialchars($data['name']); ?></div>
                <div style="font-size: 0.8rem; margin-top: 4px;">
                    <?php if($type == 'patient'): ?>
                        Patient ID: #P-<?php echo $id; ?><br>
                        Room: <?php echo htmlspecialchars($data['room_number']); ?>
                    <?php else: ?>
                        Visitor Log ID: #V-<?php echo $id; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div>
                <div class="info-label">PAYMENT METHOD</div>
                <div class="info-value" style="color: var(--primary);"><?php echo htmlspecialchars($data['payment_method']); ?></div>
                <div class="info-label" style="margin-top: 10px;">STATUS</div>
                <div class="info-value" style="color: <?php echo ($data['payment_status'] == 'Completed' || $data['payment_status'] == 'Paid') ? '#10b981' : '#f59e0b'; ?>;">
                    ● <?php echo strtoupper($data['payment_status']); ?>
                </div>
            </div>
        </div>

        <table class="items-table">
            <thead>
                <tr>
                    <th>DESCRIPTION</th>
                    <th style="text-align: center;">QTY</th>
                    <th style="text-align: right;">PRICE</th>
                    <th style="text-align: right;">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo $data['desc']; ?></td>
                    <td style="text-align: center;">01</td>
                    <td style="text-align: right;">₹<?php echo number_format($data['fee_amount'], 2); ?></td>
                    <td style="text-align: right;">₹<?php echo number_format($data['fee_amount'], 2); ?></td>
                </tr>
                <?php if($type == 'patient'): ?>
                <tr>
                    <td>Doctor Consultation (Dr. <?php echo $data['doctor_name']; ?>)</td>
                    <td style="text-align: center;">01</td>
                    <td style="text-align: right;">₹500.00</td>
                    <td style="text-align: right;">₹500.00</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="totals">
            <div class="total-row">
                <span style="color: #64748b;">Subtotal</span>
                <span style="font-weight: 700;">₹<?php echo number_format($data['fee_amount'] + ($type=='patient'?500:0), 2); ?></span>
            </div>
            <div class="total-row">
                <span style="color: #64748b;">Tax (0%)</span>
                <span style="font-weight: 700;">₹0.00</span>
            </div>
            <div class="total-row grand-total">
                <span>Grand Total</span>
                <span>₹<?php echo number_format($data['fee_amount'] + ($type=='patient'?500:0), 2); ?></span>
            </div>
        </div>

        <div class="footer">
            <p>Thank you for choosing CityCare Hospital.</p>
            <p style="margin-top: 4px;">This is a computer-generated invoice and does not require a physical signature.</p>
        </div>
    </div>

    <button onclick="window.print()" class="print-btn">
        <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
        Print Invoice
    </button>

</body>
</html>
