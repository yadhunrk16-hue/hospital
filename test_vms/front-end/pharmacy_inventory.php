<?php
include "db_connect.php";

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$where = $search ? "WHERE item_name LIKE '%$search%' OR category LIKE '%$search%'" : "";

$sql = "SELECT * FROM pharmacy_stock $where ORDER BY expiry_date ASC";
$result = mysqli_query($conn, $sql);

// Summary Stats
$total_items = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pharmacy_stock"));
$out_of_stock = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pharmacy_stock WHERE quantity = 0"));
$expired_items = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM pharmacy_stock WHERE expiry_date < CURDATE()"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacy Inventory | CityCare HIS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="modern_style.css">
    <style>
        .inventory-card {
            background: white;
            padding: 1rem;
            border-radius: 12px;
            border: 1px solid var(--border-light);
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .inv-icon {
            width: 40px; height: 40px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center; font-size: 1.1rem;
        }
        .status-pill {
            padding: 2px 8px;
            border-radius: 99px;
            font-size: 0.6rem;
            font-weight: 800;
            text-transform: uppercase;
        }
        .status-critical { background: #fee2e2; color: #ef4444; border: 1px solid #fecaca; }
        .status-warning { background: #fef3c7; color: #d97706; border: 1px solid #fde68a; }
        .status-healthy { background: #dcfce7; color: #22c55e; border: 1px solid #bbf7d0; }

        .item-category {
            font-size: 0.65rem;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body class="dashboard-layout">
    
    <!-- SIDEBAR -->
    <?php include "admin_sidebar.php"; ?>

    <main class="main-area">
        <header class="top-header">
            <div>
                <h1 class="header-title">Pharmacy Vault</h1>
                <div class="header-subtitle">Real-time medicine inventory and expiry tracking.</div>
            </div>
            <div class="d-flex align-center gap-1">
                <div class="search-bar" style="background: white; border: 1px solid var(--border-light); border-radius: 99px; padding: 0 1rem;">
                    <form action="" method="GET" style="display: flex; align-items: center;">
                        <i class="fa-solid fa-search" style="color: var(--text-muted); margin-right: 8px;"></i>
                        <input type="text" name="search" placeholder="Search medicine..." value="<?php echo htmlspecialchars($search); ?>" style="border: none; padding: 0.6rem; font-size: 0.85rem; outline: none; width: 200px;">
                    </form>
                </div>
                <button class="btn-primary" style="padding: 0.6rem 1.2rem; font-size: 0.8rem;"><i class="fa-solid fa-plus"></i> Add New Stock</button>
            </div>
        </header>

        <div class="dashboard-content animate-slide-up">

        <div class="dashboard-grid" style="grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 2rem;">
            <div class="inventory-card">
                <div class="inv-icon" style="background: #e0e7ff; color: #4f46e5;"><i class="fa-solid fa-boxes-stacked"></i></div>
                <div>
                    <div style="font-size: 0.7rem; font-weight: 800; color: var(--text-muted);">TOTAL ITEMS</div>
                    <div style="font-size: 1.25rem; font-weight: 800;"><?php echo $total_items; ?></div>
                </div>
            </div>
            <div class="inventory-card">
                <div class="inv-icon" style="background: #fee2e2; color: #ef4444;"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <div>
                    <div style="font-size: 0.7rem; font-weight: 800; color: var(--text-muted);">OUT OF STOCK</div>
                    <div style="font-size: 1.25rem; font-weight: 800;"><?php echo $out_of_stock; ?></div>
                </div>
            </div>
            <div class="inventory-card">
                <div class="inv-icon" style="background: #ffedd5; color: #f59e0b;"><i class="fa-solid fa-hourglass-half"></i></div>
                <div>
                    <div style="font-size: 0.7rem; font-weight: 800; color: var(--text-muted);">EXPIRED / NEAR</div>
                    <div style="font-size: 1.25rem; font-weight: 800;"><?php echo $expired_items; ?></div>
                </div>
            </div>
        </div>

        <div class="panel-box">
            <div class="panel-header">
                <h3 class="panel-title">Medicine & Supplies Inventory</h3>
                <div style="font-size: 0.75rem; color: var(--text-muted); font-weight: 800;"><i class="fa-solid fa-shield-virus"></i> SECURE STOCK LOG</div>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>Medicine Name</th>
                        <th>Category</th>
                        <th>Stock Qty</th>
                        <th>Expiry Date</th>
                        <th>Unit Price</th>
                        <th>Inventory Status</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): 
                        $qty = $row['quantity'];
                        $expiry = $row['expiry_date'];
                        $isExpired = strtotime($expiry) < time();
                        
                        if($qty == 0 || $isExpired) {
                            $status = "CRITICAL";
                            $statusClass = "status-critical";
                            $icon = "fa-circle-xmark";
                        } elseif($qty < 15 || strtotime($expiry) < strtotime('+30 days')) {
                            $status = "LOW STOCK";
                            $statusClass = "status-warning";
                            $icon = "fa-triangle-exclamation";
                        } else {
                            $status = "HEALTHY";
                            $statusClass = "status-healthy";
                            $icon = "fa-circle-check";
                        }
                    ?>
                    <tr>
                        <td style="font-weight: 800; color: var(--text-heading);"><?php echo htmlspecialchars($row['item_name']); ?></td>
                        <td><span class="item-category"><?php echo $row['category']; ?></span></td>
                        <td style="font-weight: 700;"><?php echo $qty; ?> Units</td>
                        <td style="font-weight: 700; color: <?php echo $isExpired ? 'var(--danger)' : 'inherit'; ?>;">
                            <?php echo date('d M, Y', strtotime($expiry)); ?>
                            <?php if($isExpired): ?> <span style="font-size: 0.6rem; color: var(--danger); font-weight: 800;">[EXPIRED]</span> <?php endif; ?>
                        </td>
                        <td style="font-weight: 800; color: var(--primary);">₹<?php echo number_format($row['unit_price'], 2); ?></td>
                        <td>
                            <span class="status-pill <?php echo $statusClass; ?>">
                                <i class="fa-solid <?php echo $icon; ?>"></i> <?php echo $status; ?>
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <button class="btn" style="background: var(--bg-soft); border: 1px solid var(--border-light); padding: 5px 10px; font-size: 0.7rem; font-weight: 800;">
                                <i class="fa-solid fa-rotate"></i> REFILL
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
