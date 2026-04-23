<?php
include "db_connect.php";

// 1. Calculate Revenue Metrics
$total_patient_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(fee_amount) as total FROM patients WHERE payment_status = 'Completed'"))['total'];
$total_visitor_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(fee_amount) as total FROM visitors WHERE payment_status = 'Completed'"))['total'];
$total_revenue = $total_patient_revenue + $total_visitor_revenue;

$today_revenue = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT SUM(t.total) as total FROM (
        (SELECT SUM(fee_amount) as total FROM patients WHERE DATE(admission_date) = CURDATE() AND payment_status = 'Completed')
        UNION ALL
        (SELECT SUM(fee_amount) as total FROM visitors WHERE DATE(check_in_time) = CURDATE() AND payment_status = 'Completed')
    ) t
"))['total'];

$outstanding = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT SUM(t.total) as total FROM (
        (SELECT SUM(fee_amount) as total FROM patients WHERE payment_status != 'Completed')
        UNION ALL
        (SELECT SUM(fee_amount) as total FROM visitors WHERE payment_status != 'Completed')
    ) t
"))['total'];

// 2. Fetch Merged Transactions
$transactions_sql = "
    (SELECT 'Patient' as type, id, patient_name as name, fee_amount, payment_method, payment_status, admission_date as date 
     FROM patients)
    UNION ALL
    (SELECT 'Visitor' as type, id, visitor_name as name, fee_amount, payment_method, payment_status, check_in_time as date 
     FROM visitors)
    ORDER BY date DESC
    LIMIT 20
";
$transactions = mysqli_query($conn, $transactions_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing Center | CityCare HIS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="modern_style.css">
    <style>
        .stats-card {
            background: white;
            padding: 1.5rem;
            border-radius: var(--radius-md);
            border: 1px solid var(--border-light);
            display: flex;
            align-items: center;
            gap: 1.25rem;
        }
        .stats-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }
        .stats-info h4 { font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted); font-weight: 800; margin-bottom: 2px; }
        .stats-info span { font-size: 1.5rem; font-weight: 800; color: var(--text-heading); }
        
        .bg-success-light { background: #dcfce7; color: #22c55e; }
        .bg-primary-light { background: #e0e7ff; color: #4f46e5; }
        .bg-warning-light { background: #fef3c7; color: #d97706; }

        .payment-pill {
            padding: 4px 10px;
            border-radius: 99px;
            font-size: 0.65rem;
            font-weight: 800;
            text-transform: uppercase;
        }
        .pill-cash { background: #f0fdf4; color: #16a34a; }
        .pill-upi { background: #eff6ff; color: #2563eb; }
        .pill-card { background: #fdf2f8; color: #db2777; }
    </style>
</head>
<body class="dashboard-layout">
    
    <!-- SIDEBAR -->
    <?php include "admin_sidebar.php"; ?>

    <main class="main-area">
        <header class="top-header">
            <div>
                <h1 class="header-title">Financial Command Center</h1>
                <div class="header-subtitle">Revenue tracking and professional invoicing.</div>
            </div>
            <div class="d-flex align-center gap-1">
                <button onclick="window.print()" class="btn-primary" style="background: white; border: 1px solid var(--border-light); color: var(--text-heading); font-size: 0.8rem; padding: 0.6rem 1.2rem;">
                    <i class="fa-solid fa-print"></i> Download Report
                </button>
            </div>
        </header>

        <div class="dashboard-content animate-slide-up">

        <div class="dashboard-grid" style="grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 2rem;">
            <div class="stats-card">
                <div class="stats-icon bg-success-light"><i class="fa-solid fa-wallet"></i></div>
                <div class="stats-info">
                    <h4>Total Revenue</h4>
                    <span>₹<?php echo number_format($total_revenue, 2); ?></span>
                </div>
            </div>
            <div class="stats-card">
                <div class="stats-icon bg-primary-light"><i class="fa-solid fa-calendar-day"></i></div>
                <div class="stats-info">
                    <h4>Collections Today</h4>
                    <span>₹<?php echo number_format($today_revenue ?? 0, 2); ?></span>
                </div>
            </div>
            <div class="stats-card">
                <div class="stats-icon bg-warning-light"><i class="fa-solid fa-clock-rotate-left"></i></div>
                <div class="stats-info">
                    <h4>Outstanding</h4>
                    <span>₹<?php echo number_format($outstanding ?? 0, 2); ?></span>
                </div>
            </div>
        </div>

        <div class="panel-box">
            <div class="panel-header">
                <h3 class="panel-title">Recent Transactions</h3>
                <div style="font-size: 0.75rem; color: var(--text-muted); font-weight: 800;"><i class="fa-solid fa-list-check"></i> UNIFIED LOG</div>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Bill Holder</th>
                        <th>Amount</th>
                        <th>Payment Method</th>
                        <th>Status</th>
                        <th>Date & Time</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($transactions)): 
                        $pillClass = 'pill-'.strtolower($row['payment_method']);
                    ?>
                    <tr>
                        <td>
                            <span class="pill <?php echo $row['type'] == 'Patient' ? 'pill-blue' : 'pill-yellow'; ?>" style="font-size: 0.6rem; vertical-align: middle;">
                                <?php echo $row['type']; ?>
                            </span>
                        </td>
                        <td style="font-weight: 800; color: var(--text-heading);"><?php echo htmlspecialchars($row['name']); ?></td>
                        <td style="font-weight: 800; color: var(--primary);">₹<?php echo number_format($row['fee_amount'], 2); ?></td>
                        <td><span class="payment-pill <?php echo $pillClass; ?>"><?php echo $row['payment_method']; ?></span></td>
                        <td>
                            <span class="status-badge <?php echo ($row['payment_status'] == 'Completed' || $row['payment_status'] == 'Paid') ? 'badge-success' : 'badge-warning'; ?>" style="font-size: 0.65rem;">
                                <?php echo $row['payment_status']; ?>
                            </span>
                        </td>
                        <td style="font-size: 0.75rem; color: var(--text-muted); font-weight: 700;"><?php echo date('d M, Y | H:i', strtotime($row['date'])); ?></td>
                        <td style="text-align: right;">
                            <a href="invoice.php?type=<?php echo strtolower($row['type']); ?>&id=<?php echo $row['id']; ?>" target="_blank" class="btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.7rem; border-radius: 6px; text-decoration: none;">
                                <i class="fa-solid fa-file-invoice"></i> Receipt
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
