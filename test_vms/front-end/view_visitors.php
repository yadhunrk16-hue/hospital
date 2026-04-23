<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: admin_login.php");
    exit();
}
include "db_connect.php";

$search = "";
if(isset($_GET['search'])){
    $search = $_GET['search'];
}

$query = "
SELECT visitors.*, 
patients.patient_name, 
patients.room_number
FROM visitors
LEFT JOIN patients 
ON visitors.patient_id = patients.id
WHERE 
visitors.visitor_name LIKE '%$search%'
OR visitors.phone_number LIKE '%$search%'
OR visitors.whom_to_meet LIKE '%$search%'
OR patients.patient_name LIKE '%$search%'
ORDER BY visitors.visit_date DESC, visitors.check_in_time DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitor Logs | MediLink</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="modern_style.css">
</head>
<body class="dashboard-layout">

    <!-- SIDEBAR -->
    <?php include "admin_sidebar.php"; ?>

    <!-- MAIN AREA -->
    <main class="main-area">
        
        <header class="top-header">
            <div>
                <h1 class="header-title">Visitor Logs</h1>
                <div class="header-subtitle">Monitor and track hospital entry records</div>
            </div>
            <div class="d-flex gap-2">
                <a href="add_visitor.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Manual Pass</a>
            </div>
        </header>

        <div class="dashboard-content animate-slide-up">
            
            <div class="panel-box">
                <div class="panel-header gap-2" style="flex-wrap: wrap;">
                    <h3 class="panel-title">Access History</h3>
                    <form method="GET" class="d-flex align-center gap-1" style="flex: 1; max-width: 400px; background: var(--bg-main); padding: 0.25rem; border-radius: 99px; border: 1px solid var(--border-light);">
                        <i class="fa-solid fa-search" style="color: var(--text-muted); padding-left: 1rem;"></i>
                        <input type="text" name="search" placeholder="Search by name, phone, or doctor..." value="<?php echo htmlspecialchars($search); ?>" style="border: none; outline: none; background: transparent; padding: 0.5rem; flex: 1; font-size: 0.875rem;">
                        <button type="submit" class="btn btn-primary" style="padding: 0.4rem 1rem; border-radius: 99px; font-size: 0.75rem;">Search</button>
                    </form>
                </div>
                
                <div style="overflow-x: auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Log ID</th>
                                <th>Visitor Name</th>
                                <th>Phone</th>
                                <th>Destination</th>
                                <th>Purpose</th>
                                <th>In / Out Time</th>
                                <th>Clearance</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($result)){ ?>
                            <tr>
                                <td style="font-weight: 700;">#<?php echo $row['id']; ?></td>
                                <td><i class="fa-regular fa-id-card" style="color:var(--primary); margin-right:4px;"></i> <?php echo htmlspecialchars($row['visitor_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['phone_number']); ?></td>
                                
                                <td>
                                    <?php
                                    if(!empty($row['patient_name'])){
                                        echo "<span class='status-badge' style='background: #eef2ff; color: #4f46e5; border: 1px solid #c7d2fe;'><i class='fa-solid fa-bed'></i> ".htmlspecialchars($row['patient_name'])." (Room ".htmlspecialchars($row['room_number']).")</span>";
                                    } else {
                                        echo "<span style='font-weight: 600;'><i class='fa-solid fa-user-doctor' style='color:var(--text-muted)'></i> Dr. ".htmlspecialchars($row['whom_to_meet'])."</span>";
                                    }
                                    ?>
                                </td>
                                
                                <td style="max-width: 150px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?php echo htmlspecialchars($row['purpose_of_visit']); ?>">
                                    <?php echo htmlspecialchars($row['purpose_of_visit']); ?>
                                </td>
                                
                                <td style="font-size: 0.8rem;">
                                    <div style="color: var(--accent); font-weight: 700;"><i class="fa-solid fa-arrow-right-to-bracket"></i> <?php echo date("D, h:i A", strtotime($row['check_in_time'])); ?></div>
                                    <?php if($row['check_out_time'] != NULL): ?>
                                        <div style="color: var(--text-muted); font-weight: 600; margin-top: 2px;"><i class="fa-solid fa-arrow-right-from-bracket"></i> <?php echo date("D, h:i A", strtotime($row['check_out_time'])); ?></div>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php
                                    if($row['check_out_time'] == NULL){
                                        echo "<a href='checkout.php?id=".$row['id']."' class='status-badge badge-warning' style='text-decoration:none; display:inline-flex; align-items:center; gap:4px;'><i class='fa-regular fa-clock'></i> Sign Out</a>";
                                    } else {
                                        echo "<span class='status-badge badge-success'><i class='fa-solid fa-check-double'></i> Cleared</span>";
                                    }
                                    ?>
                                </td>

                                <td style="text-align: right; white-space: nowrap;">
                                    <a href="invoice.php?type=visitor&id=<?php echo $row['id']; ?>" target="_blank" class="btn" style="background: var(--bg-main); border: 1px solid var(--border-light); color: var(--text-heading); padding: 0.35rem 0.5rem; font-size: 0.75rem; margin-right: 4px;" title="Print Receipt">
                                        <i class="fa-solid fa-file-invoice"></i>
                                    </a>
                                    <a href="edit_visitor.php?id=<?php echo $row['id']; ?>" class="btn" style="background: var(--primary-light); color: var(--primary); padding: 0.35rem 0.5rem; font-size: 0.75rem; margin-right: 4px;">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this log permanently?');" class="btn" style="background: var(--danger-light); color: var(--danger); padding: 0.35rem 0.6rem; font-size: 0.75rem;">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

            </div>
            
        </div>
    </main>

</body>
</html>