<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: admin_login.php");
    exit();
}
include "db_connect.php";
$result = mysqli_query($conn,"SELECT * FROM appointments");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments | MediLink</title>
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
                <h1 class="header-title">Appointments Directory</h1>
                <div class="header-subtitle">Manage upcoming patient consultations</div>
            </div>
            <a href="admin_dashboard.php" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Home</a>
        </header>

        <div class="dashboard-content animate-slide-up">
            
            <div class="panel-box">
                <div class="panel-header">
                    <h3 class="panel-title">All Scheduled Appointments</h3>
                    <div style="font-size: 0.8rem; color: var(--text-muted);"><i class="fa-solid fa-hospital"></i> CityCare</div>
                </div>
                
                <div style="overflow-x: auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Patient Name</th>
                                <th>Phone</th>
                                <th>Doctor</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($result)){ ?>
                            <tr>
                                <td style="font-weight: 700;">#<?php echo $row['id']; ?></td>
                                <td><i class="fa-regular fa-user" style="color:var(--primary); margin-right:4px;"></i> <?php echo htmlspecialchars($row['patient_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                <td style="font-weight: 600;"><?php echo htmlspecialchars($row['doctor']); ?></td>
                                <td><?php echo htmlspecialchars($row['appointment_date']); ?></td>
                                
                                <td>
                                    <?php
                                    $status = $row['status'];
                                    if($status == "Pending"){
                                        echo "<span class='status-badge badge-warning'>Waiting</span>";
                                    } elseif($status == "Approved"){
                                        echo "<span class='status-badge badge-success'>Approved</span>";
                                    } else {
                                        echo "<span class='status-badge badge-danger'>Cancelled</span>";
                                    }
                                    ?>
                                </td>
                                
                                <td style="text-align: right; display: flex; justify-content: flex-end; gap: 0.5rem;">
                                    <a href="approve_appointment.php?id=<?php echo $row['id']; ?>" class="btn" style="background: var(--accent-light); color: var(--accent); padding: 0.25rem 0.5rem; font-size: 0.7rem;">
                                        <i class="fa-solid fa-check"></i> Approve
                                    </a>
                                    
                                    <a href="admit_from_appointment.php?id=<?php echo $row['id']; ?>" class="btn" style="background: var(--primary-light); color: var(--primary); padding: 0.25rem 0.5rem; font-size: 0.7rem;">
                                        <i class="fa-solid fa-bed-pulse"></i> Admit
                                    </a>

                                    <a href="cancel_appointment.php?id=<?php echo $row['id']; ?>" class="btn" style="background: var(--danger-light); color: var(--danger); padding: 0.25rem 0.5rem; font-size: 0.7rem;">
                                        <i class="fa-solid fa-xmark"></i> Cancel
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