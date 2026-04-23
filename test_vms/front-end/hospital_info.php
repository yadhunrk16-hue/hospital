<?php
include "db_connect.php";
$result = mysqli_query($conn,"SELECT * FROM doctors");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Hospital Information | CityCare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="modern_style.css">
</head>
<body class="dashboard-layout">

    <!-- SIDEBAR -->
    <?php include "admin_sidebar.php"; ?>

    <main class="main-area">
        <header class="top-header">
            <div>
                <h1 class="header-title">Hospital Information</h1>
                <div class="header-subtitle">Advanced Healthcare with Trusted Doctors</div>
            </div>
            <div class="d-flex align-center gap-1">
                <a href="admin_dashboard.php" class="btn btn-outline" style="font-size: 0.8rem; padding: 0.6rem 1.2rem;"><i class="fa-solid fa-arrow-left"></i> Home</a>
            </div>
        </header>

        <div class="dashboard-content animate-slide-up">

    <!-- ABOUT -->
    <div class="feature-card animate-slide-up" style="margin-bottom: 3rem;">
        <div class="d-flex align-center gap-2" style="margin-bottom: 1rem;">
            <div class="icon-box icon-blue" style="margin: 0;"><i class="fa-solid fa-info"></i></div>
            <h2 style="font-size: 1.5rem; color: var(--text-heading);">About Our Hospital</h2>
        </div>
        <p style="font-size: 1.05rem; line-height: 1.8; color: var(--text-body);">
            CityCare Hospital provides modern healthcare services with experienced doctors and advanced medical technology.
            Our mission is to deliver high-quality treatment and compassionate patient care in a state-of-the-art facility designed for your well-being.
        </p>
    </div>

    <!-- DEPARTMENTS & FACILITIES -->
    <div class="grid grid-2 animate-slide-up" style="margin-bottom: 3rem;">
        
        <!-- Depts -->
        <div class="panel-box">
            <h3 class="panel-title" style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                <i class="fa-solid fa-stethoscope" style="color: var(--primary);"></i> Departments
            </h3>
            <div class="grid grid-2" style="gap: 1rem;">
                <div class="metric-card" style="padding: 1rem;">Cardiology</div>
                <div class="metric-card" style="padding: 1rem;">Neurology</div>
                <div class="metric-card" style="padding: 1rem;">Orthopedics</div>
                <div class="metric-card" style="padding: 1rem;">Pediatrics</div>
                <div class="metric-card" style="padding: 1rem;">General Med.</div>
                <div class="metric-card" style="padding: 1rem; border-color: rgba(239, 68, 68, 0.4); background: var(--danger-light); color: var(--danger); font-weight: 700;">Emergency Care</div>
            </div>
        </div>
        
        <!-- Facilities -->
        <div class="panel-box">
            <h3 class="panel-title" style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                <i class="fa-solid fa-building-shield" style="color: var(--accent);"></i> Key Facilities
            </h3>
            <div class="grid grid-2" style="gap: 1rem;">
                <div class="metric-card" style="padding: 1rem;"><i class="fa-solid fa-truck-medical"></i> 24/7 Ambulance</div>
                <div class="metric-card" style="padding: 1rem;"><i class="fa-solid fa-bed-pulse"></i> Modern ICU</div>
                <div class="metric-card" style="padding: 1rem;"><i class="fa-solid fa-flask-vial"></i> Adv. Laboratory</div>
                <div class="metric-card" style="padding: 1rem;"><i class="fa-solid fa-pills"></i> Pharmacy</div>
                <div class="metric-card" style="padding: 1rem;"><i class="fa-solid fa-scalpel"></i> Operation Theatre</div>
                <div class="metric-card" style="padding: 1rem;"><i class="fa-solid fa-bell-concierge"></i> Cafeteria</div>
            </div>
        </div>

    </div>

    <!-- DOCTORS -->
    <div class="section-header animate-slide-up" style="text-align: left; margin-bottom: 2rem;">
        <h2 class="section-title" style="margin-bottom: 0.5rem;">Our Medical Experts</h2>
        <p style="color: var(--text-muted);">Decades of experience dedicated to your health.</p>
    </div>

    <div class="grid grid-4 animate-slide-up" style="margin-bottom: 4rem;">
        <?php while($row = mysqli_fetch_assoc($result)){ ?>
            <div class="feature-card text-center" style="padding: 1.5rem; height: 100%; display: flex; flex-direction: column;">
                <!-- Try loading the image from standard folder, otherwise fallback -->
                <img src="/hospital_vms/images/<?php echo htmlspecialchars($row['photo']); ?>" 
                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=400&h=400&fit=crop';" 
                     class="doctor-img" alt="Doctor Photo">
                <h3 style="font-size: 1.1rem; color: var(--text-heading); margin-bottom: 0.25rem;"><?php echo htmlspecialchars($row['doctor_name']); ?></h3>
                <p style="font-size: 0.8rem; font-weight: 700; color: var(--primary); text-transform: uppercase;"><?php echo htmlspecialchars($row['specialization']); ?></p>
            </div>
        <?php } ?>
    </div>

    <!-- EMERGENCY & CONTACT -->
    <div class="grid grid-2 animate-slide-up" style="margin-bottom: 3rem;">
        
        <div class="feature-card" style="background: var(--danger); color: white; border: none; display: flex; flex-direction: column; justify-content: center; text-align: center;">
            <i class="fa-solid fa-truck-medical" style="font-size: 3rem; margin-bottom: 1rem;"></i>
            <h2 style="color: white; margin-bottom: 0.5rem;">Emergency Ambulance</h2>
            <p style="opacity: 0.9; margin-bottom: 1.5rem;">Available 24/7 for critical medical response.</p>
            <div style="font-size: 3.5rem; font-weight: 800; line-height: 1; letter-spacing: 2px;">108</div>
        </div>

        <div class="feature-card">
            <h3 style="font-size: 1.3rem; margin-bottom: 1.5rem; color: var(--text-heading);">Contact Information</h3>
            
            <div class="d-flex align-center gap-2" style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border-light);">
                <div class="icon-box" style="background: var(--bg-main); margin: 0; width: 40px; height: 40px; font-size: 1rem;"><i class="fa-solid fa-phone"></i></div>
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); font-weight: 700;">PHONE</div>
                    <div style="font-size: 1rem; font-weight: 600;">+91 9876543210</div>
                </div>
            </div>

            <div class="d-flex align-center gap-2" style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border-light);">
                <div class="icon-box" style="background: var(--bg-main); margin: 0; width: 40px; height: 40px; font-size: 1rem;"><i class="fa-solid fa-envelope"></i></div>
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); font-weight: 700;">EMAIL</div>
                    <div style="font-size: 1rem; font-weight: 600;">citycare@hospital.com</div>
                </div>
            </div>

            <div class="d-flex align-center gap-2">
                <div class="icon-box" style="background: var(--bg-main); margin: 0; width: 40px; height: 40px; font-size: 1rem;"><i class="fa-solid fa-location-dot"></i></div>
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); font-weight: 700;">ADDRESS</div>
                    <div style="font-size: 1rem; font-weight: 600;">Thottada, Kannur, Kerala, India</div>
                </div>
            </div>
        </div>

    </div>

    <!-- MAP -->
    <div class="feature-card animate-slide-up" style="padding: 1rem;">
        <iframe width="100%" height="350" style="border:0; border-radius: var(--radius-md);" loading="lazy" allowfullscreen src="https://maps.google.com/maps?q=kannur%20hospital&t=&z=13&ie=UTF8&iwloc=&output=embed"></iframe>
    </div>

</div>

</body>
</html>
