<?php
include "doctor_auth.php";
include "db_connect.php";

$doctor_id = $_SESSION['doctor_id'];
$doctor_res = mysqli_query($conn, "SELECT * FROM doctors WHERE id = '$doctor_id'");
$doctor = mysqli_fetch_assoc($doctor_res);

// Fetch patients assigned to this doctor
$patients_res = mysqli_query($conn, "
    SELECT * FROM patients 
    WHERE doctor_id = '$doctor_id' 
    AND (discharge_date IS NULL OR discharge_date = '0000-00-00')
    ORDER BY admission_date DESC
");

    ORDER BY start_date DESC
");

// Photo & Name Helpers
$docName = $doctor['doctor_name'];
$displayName = (stripos($docName, 'Dr.') === 0 || stripos($docName, 'DR') === 0) ? $docName : 'Dr. ' . $docName;

$photoPath = $doctor['photo'];
if (empty($photoPath)) {
    $photoUrl = 'https://ui-avatars.com/api/?name=' . urlencode($docName) . '&background=random';
} elseif (strpos($photoPath, 'http') === 0) {
    $photoUrl = $photoPath;
} else {
    $photoUrl = 'images/' . $photoPath;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | <?php echo htmlspecialchars($displayName); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="modern_style.css">
    <style>
        .leave-card {
            background: rgba(255, 255, 255, 0.6);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-md);
            padding: 1rem;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>
<body class="dashboard-layout">

    <aside class="sidebar">
        <div style="padding: 2rem;">
            <div class="brand-logo" style="margin-bottom: 2rem;">
                <i class="fa-solid fa-hospital"></i>
                <span>CityCare.</span>
            </div>

            <nav>
                <a href="doctor_dashboard.php" class="nav-link active">
                    <i class="fa-solid fa-house"></i> Dashboard
                </a>
                <a href="#patients" class="nav-link">
                    <i class="fa-solid fa-hospital-user"></i> My Patients
                </a>
                <a href="#leave" class="nav-link">
                    <i class="fa-solid fa-calendar-minus"></i> Register Leave
                </a>
                <div style="margin-top: 5rem; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1);">
                    <a href="doctor_logout.php" class="nav-link" style="color: var(--danger);">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </a>
                </div>
            </nav>
        </div>
    </aside>

    <main class="main-area">
        <header class="top-header animate-fade-in">
            <div>
                <h1 class="header-title">Welcome back, <?php echo htmlspecialchars($displayName); ?></h1>
                <div class="header-subtitle">Managing your patients and schedule for today.</div>
            </div>
            <div class="d-flex align-center gap-2">
                <?php 
                $isOnLeave = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM doctor_leaves WHERE doctor_id = '$doctor_id' AND CURDATE() BETWEEN start_date AND end_date AND status = 'Approved'")) > 0;
                if($isOnLeave): ?>
                    <div style="background: var(--danger-light); color: var(--danger); padding: 0.5rem 1.25rem; border-radius: 99px; font-size: 0.85rem; font-weight: 800; border: 1px solid var(--danger);">
                        <i class="fa-solid fa-umbrella-beach"></i> CURRENTLY ON LEAVE
                    </div>
                <?php else: ?>
                    <div style="background: var(--emerald-light); color: var(--emerald); padding: 0.5rem 1.25rem; border-radius: 99px; font-size: 0.85rem; font-weight: 800; border: 1px solid var(--emerald);">
                        <i class="fa-solid fa-circle-check"></i> ON DUTY
                    </div>
                <?php endif; ?>
                <div style="background: white; padding: 0.5rem 1rem; border-radius: 99px; border: 1px solid var(--border-light); font-size: 0.8rem; font-weight: 700;">
                    <i class="fa-solid fa-calendar-day" style="color: var(--primary);"></i> <?php echo date('d M, Y'); ?>
                </div>
            </div>
        </header>

        <div class="dashboard-content animate-slide-up">
            
            <div class="grid" style="grid-template-columns: 2fr 1fr; gap: 1.5rem;">
                
                <!-- Left Column -->
                <div class="d-flex flex-column gap-2">
                    
                    <!-- My Profile Summary -->
                    <div class="panel-box">
                        <div class="panel-header">
                            <h3 class="panel-title">Your Professional Profile</h3>
                            <span class="status-badge badge-success">Active Specialist</span>
                        </div>
                        <div class="grid grid-2" style="gap: 2rem; margin-top: 1.5rem;">
                            <div class="d-flex gap-2">
                                <img src="<?php echo $photoUrl; ?>" 
                                     style="width: 100px; height: 100px; border-radius: var(--radius-lg); object-fit: cover; border: 3px solid white; box-shadow: var(--shadow-sm);">
                                <div>
                                    <div style="font-size: 1.1rem; font-weight: 800; color: var(--text-heading);"><?php echo htmlspecialchars($displayName); ?></div>
                                    <div style="color: var(--primary); font-weight: 700; font-size: 0.85rem; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($doctor['specialization']); ?></div>
                                    <div style="font-size: 0.8rem; color: var(--text-muted);"><i class="fa-solid fa-graduation-cap"></i> <?php echo htmlspecialchars($doctor['degree']); ?></div>
                                </div>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                                <div style="background: var(--bg-main); padding: 1rem; border-radius: var(--radius-md);">
                                    <div style="font-size: 0.65rem; color: var(--text-muted); text-transform: uppercase; font-weight: 800;">Experience</div>
                                    <div style="font-size: 1rem; font-weight: 700; color: var(--text-heading);"><?php echo htmlspecialchars($doctor['experience']); ?> Years</div>
                                </div>
                                <div style="background: var(--bg-main); padding: 1rem; border-radius: var(--radius-md);">
                                    <div style="font-size: 0.65rem; color: var(--text-muted); text-transform: uppercase; font-weight: 800;">Room No.</div>
                                    <div style="font-size: 1rem; font-weight: 700; color: var(--text-heading);"><?php echo htmlspecialchars($doctor['room_number']); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Treating Patients -->
                    <div class="panel-box" id="patients">
                        <div class="panel-header">
                            <h3 class="panel-title">Assigned Patients (In-Patient)</h3>
                        </div>
                        <table class="data-table" style="margin-top: 1rem;">
                            <thead>
                                <tr>
                                    <th>Patient Name</th>
                                    <th>Diagnosis</th>
                                    <th>Admission Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(mysqli_num_rows($patients_res) > 0): ?>
                                    <?php while($p = mysqli_fetch_assoc($patients_res)): ?>
                                        <tr>
                                            <td>
                                                <div style="font-weight: 700; color: var(--text-heading);"><?php echo htmlspecialchars($p['patient_name']); ?></div>
                                                <div style="font-size: 0.65rem; color: var(--text-muted);">Ref: #<?php echo $p['id']; ?></div>
                                            </td>
                                            <td><span style="font-size: 0.85rem;"><?php echo htmlspecialchars($p['disease']); ?></span></td>
                                            <td><span style="font-size: 0.85rem; font-weight: 600;"><?php echo date('d M Y', strtotime($p['admission_date'])); ?></span></td>
                                            <td><span class="status-badge badge-warning">Under Treatment</span></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" style="text-align: center; padding: 2rem; color: var(--text-muted);">No active patients assigned to you.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                </div>

                <!-- Right Column -->
                <div class="d-flex flex-column gap-2">
                    
                    <!-- Leave Registration -->
                    <div class="panel-box" id="leave">
                        <div class="panel-header">
                            <h3 class="panel-title">Register Leave</h3>
                        </div>
                        <form action="save_leave.php" method="POST" style="margin-top: 1.5rem;">
                            <div class="input-group" style="margin-bottom: 1rem;">
                                <label style="display: block; font-size: 0.75rem; font-weight: 700; color: var(--text-muted); margin-bottom: 0.5rem; text-transform: uppercase;">Start Date</label>
                                <input type="date" name="start_date" required style="width: 100%; padding: 0.75rem; border-radius: var(--radius-md); border: 1px solid var(--border-light);">
                            </div>
                            <div class="input-group" style="margin-bottom: 1rem;">
                                <label style="display: block; font-size: 0.75rem; font-weight: 700; color: var(--text-muted); margin-bottom: 0.5rem; text-transform: uppercase;">End Date</label>
                                <input type="date" name="end_date" required style="width: 100%; padding: 0.75rem; border-radius: var(--radius-md); border: 1px solid var(--border-light);">
                            </div>
                            <div class="input-group" style="margin-bottom: 1.5rem;">
                                <label style="display: block; font-size: 0.75rem; font-weight: 700; color: var(--text-muted); margin-bottom: 0.5rem; text-transform: uppercase;">Reason</label>
                                <textarea name="reason" placeholder="Brief explanation..." rows="3" style="width: 100%; padding: 0.75rem; border-radius: var(--radius-md); border: 1px solid var(--border-light); font-family: inherit; resize: none;"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-full">
                                <i class="fa-solid fa-paper-plane"></i> Submit Leave Request
                            </button>
                        </form>
                    </div>

                    <!-- Leave History -->
                    <div class="panel-box">
                        <div class="panel-header">
                            <h3 class="panel-title">Leave History</h3>
                        </div>
                        <div style="margin-top: 1.5rem;">
                            <?php if(mysqli_num_rows($leaves_res) > 0): ?>
                                <?php while($l = mysqli_fetch_assoc($leaves_res)): ?>
                                    <div class="leave-card">
                                        <div>
                                            <div style="font-size: 0.85rem; font-weight: 700; color: var(--text-heading);">
                                                <?php echo date('d M', strtotime($l['start_date'])); ?> - <?php echo date('d M', strtotime($l['end_date'])); ?>
                                            </div>
                                            <div style="font-size: 0.7rem; color: var(--text-muted);"><?php echo htmlspecialchars($l['reason']); ?></div>
                                        </div>
                                        <span class="status-badge <?php echo $l['status'] == 'Approved' ? 'badge-success' : 'badge-danger'; ?>" style="font-size: 0.65rem;">
                                            <?php echo $l['status']; ?>
                                        </span>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <p style="font-size: 0.8rem; color: var(--text-muted); text-align: center;">No leave history found.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </main>

</body>
</html>
