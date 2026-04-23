<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: admin_login.php");
    exit();
}
include "db_connect.php";

$query = "SELECT patients.*, doctors.doctor_name
          FROM patients
          LEFT JOIN doctors ON patients.doctor_id = doctors.id";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patients Directory | CityCare</title>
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
                <h1 class="header-title">Admitted Patients</h1>
                <div class="header-subtitle">Manage all inpatient records</div>
            </div>
            <div class="d-flex gap-2">
                <a href="add_patient.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add Patient</a>
            </div>
        </header>

        <div class="dashboard-content animate-slide-up">
            
            <div class="panel-box">
                <div class="panel-header">
                    <h3 class="panel-title">Current Patient Roster</h3>
                    <div style="font-size: 0.8rem; color: var(--text-muted);"><i class="fa-solid fa-hospital"></i> CityCare</div>
                </div>
                
                <div style="overflow-x: auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Patient Name</th>
                                <th>Phone</th>
                                <th>Room</th>
                                <th>Diagnosis</th>
                                <th>Attending Doctor</th>
                                <th>Admission Date</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($result)){ ?>
                            <tr>
                                <td style="font-weight: 700;">#<?php echo $row['id']; ?></td>
                                <td><i class="fa-solid fa-head-side-mask" style="color:var(--primary); margin-right:4px;"></i> <?php echo htmlspecialchars($row['patient_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['phone_number']); ?></td>
                                <td><span class="status-badge" style="background:var(--bg-main); border:1px solid var(--border-light);"><i class="fa-solid fa-door-closed"></i> <?php echo htmlspecialchars($row['room_number']); ?></span></td>
                                <td><?php echo htmlspecialchars($row['disease']); ?></td>
                                <td style="font-weight: 600;"><?php echo htmlspecialchars($row['doctor_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['admission_date']); ?></td>
                                
                                <td style="text-align: right;">
                                    <?php if(empty($row['discharge_date']) || $row['discharge_date'] == '0000-00-00'): ?>
                                        <a href="discharge_patient.php?id=<?php echo $row['id']; ?>" class="btn btn-primary" 
                                           style="padding: 0.5rem 1rem; font-size: 0.75rem; border-radius: 0.5rem; background: var(--primary); color: white;"
                                           onclick="return confirm('Are you sure you want to discharge this patient?')">
                                            <i class="fa-solid fa-person-walking-arrow-right"></i> Discharge Patient
                                        </a>
                                    <?php else: ?>
                                        <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 4px;">
                                            <span class="status-badge badge-success" style="padding: 0.4rem 0.8rem; font-size: 0.7rem;">
                                                <i class="fa-solid fa-check-circle"></i> Discharged
                                            </span>
                                            <span style="font-size: 0.65rem; color: var(--text-muted); font-weight: 600;">
                                                on <?php echo date('d M Y', strtotime($row['discharge_date'])); ?>
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                    <a href="invoice.php?type=patient&id=<?php echo $row['id']; ?>" target="_blank" class="btn" style="background: var(--bg-main); border: 1px solid var(--border-light); color: var(--text-heading); padding: 0.5rem 0.6rem; font-size: 0.75rem; border-radius: 0.5rem; margin-left: 4px;" title="Print Receipt">
                                        <i class="fa-solid fa-file-invoice"></i>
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
