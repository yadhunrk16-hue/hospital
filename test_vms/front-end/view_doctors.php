<?php
session_start();
include "db_connect.php";
$result = mysqli_query($conn,"SELECT * FROM doctors");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Our Doctors | CityCare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="modern_style.css">
    <style>
        .doc-detail {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid var(--border-light);
            font-size: 0.85rem;
        }
        .doc-detail:last-child {
            border-bottom: none;
        }
        .doc-label {
            color: var(--text-muted);
            font-weight: 700;
        }
        .doc-value {
            color: var(--text-heading);
            font-weight: 600;
        }
    </style>
</head>
<body class="dashboard-layout">

    <!-- SIDEBAR -->
    <?php include "admin_sidebar.php"; ?>

    <main class="main-area">
        <header class="top-header">
            <div>
                <h1 class="header-title">Our Specialists</h1>
                <div class="header-subtitle">Expert medical professionals dedicated to your health.</div>
            </div>
            <div class="d-flex align-center gap-1">
                <a href="admin_dashboard.php" class="btn btn-outline" style="font-size: 0.8rem; padding: 0.6rem 1.2rem;"><i class="fa-solid fa-arrow-left"></i> Home</a>
            </div>
        </header>

        <div class="dashboard-content animate-slide-up">

    <div class="grid grid-3">
        <?php while($row = mysqli_fetch_assoc($result)){ ?>
            <div class="feature-card" style="padding: 1.5rem; display: flex; flex-direction: column; height: 100%;">
                
                <img src="/hospital_vms/images/<?php echo htmlspecialchars($row['photo']); ?>" 
                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=400&h=400&fit=crop';" 
                     class="doctor-img" alt="Doctor Photo">
                     
                <h3 style="font-size: 1.25rem; color: var(--text-heading); margin-bottom: 0.25rem; text-align: center;">
                    <?php echo htmlspecialchars($row['doctor_name']); ?>
                </h3>
                
                <p style="text-align: center; margin-bottom: 1.5rem;">
                    <span class="status-badge badge-success"><?php echo htmlspecialchars($row['specialization']); ?></span>
                </p>

                <div style="flex: 1;">
                    <div class="doc-detail">
                        <span class="doc-label"><i class="fa-solid fa-graduation-cap"></i> Degree</span>
                        <span class="doc-value"><?php echo htmlspecialchars($row['degree']); ?></span>
                    </div>
                    <div class="doc-detail">
                        <span class="doc-label"><i class="fa-solid fa-star"></i> Experience</span>
                        <span class="doc-value"><?php echo htmlspecialchars($row['experience']); ?> Years</span>
                    </div>
                    <div class="doc-detail">
                        <span class="doc-label"><i class="fa-solid fa-door-open"></i> Room</span>
                        <span class="doc-value"><?php echo htmlspecialchars($row['room_number']); ?></span>
                    </div>
                    <div class="doc-detail">
                        <span class="doc-label"><i class="fa-regular fa-clock"></i> Timing</span>
                        <span class="doc-value"><?php echo htmlspecialchars($row['timing']); ?></span>
                    </div>
                    <div class="doc-detail">
                        <span class="doc-label"><i class="fa-solid fa-phone"></i> Phone</span>
                        <span class="doc-value"><?php echo htmlspecialchars($row['phone_number']); ?></span>
                    </div>
                </div>

                <div style="margin-top: 2rem;">
                    <a href="book_appointment.php?doctor=<?php echo urlencode($row['doctor_name']); ?>" class="btn btn-primary btn-full">
                        <i class="fa-solid fa-calendar-check"></i> Book Appointment
                    </a>
                </div>

            </div>
        <?php } ?>
    </div>

</div>

</body>
</html>
