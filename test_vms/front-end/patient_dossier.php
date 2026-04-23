<?php
include "db_connect.php";

$patient_name = isset($_GET['name']) ? $_GET['name'] : '';
$patient = null;
$history = [];

if ($patient_name) {
    $p_query = mysqli_query($conn, "SELECT * FROM patients WHERE patient_name = '" . mysqli_real_escape_with_mysqli($conn, $patient_name) . "' LIMIT 1");
    $patient = mysqli_fetch_assoc($p_query);

    if ($patient) {
        $patient_id = $patient['id'];
        $h_query = mysqli_query($conn, "
            SELECT mh.*, d.doctor_name, d.specialization 
            FROM medical_history mh
            JOIN doctors d ON mh.doctor_id = d.id
            WHERE mh.patient_id = $patient_id
            ORDER BY mh.treatment_date DESC
        ");
        while ($row = mysqli_fetch_assoc($h_query)) {
            $history[] = $row;
        }
    }
}

// Helper for mysqli_real_escape_string (some older files used custom names)
function mysqli_real_escape_with_mysqli($conn, $str) {
    return mysqli_real_escape_string($conn, $str);
}

$all_doctors = mysqli_query($conn, "SELECT id, doctor_name, specialization FROM doctors");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dossier | CityCare HIS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="modern_style.css">
    <style>
        .timeline {
            position: relative;
            padding: 2rem 0;
            margin-left: 2rem;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--border-light);
        }
        .timeline-item {
            position: relative;
            margin-bottom: 2.5rem;
            padding-left: 2.5rem;
        }
        .timeline-dot {
            position: absolute;
            left: -6px;
            top: 0;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: white;
            border: 3px solid var(--primary);
            box-shadow: 0 0 0 4px var(--bg-main);
        }
        .timeline-content {
            background: white;
            padding: 1.5rem;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-light);
        }
        .timeline-date {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--text-muted);
            margin-bottom: 0.5rem;
            display: block;
        }
        .pill {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 99px;
            font-size: 0.65rem;
            font-weight: 800;
            text-transform: uppercase;
            margin-top: 5px;
        }
        .pill-blue { background: var(--primary-light); color: var(--primary); }
    </style>
</head>
<body class="dashboard-layout">
    
    <!-- SIDEBAR -->
    <?php include "admin_sidebar.php"; ?>

    <main class="main-area">
        <header class="top-header">
            <div>
                <h1 class="header-title">Medical Dossier</h1>
                <div class="header-subtitle">Full treatment history for <?php echo $patient_name ? htmlspecialchars($patient_name) : 'Select Patient'; ?></div>
            </div>
            <div class="d-flex align-center gap-1">
                <button onclick="window.history.back()" class="btn btn-outline" style="font-size: 0.8rem; padding: 0.6rem 1.2rem;">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </button>
                <button onclick="document.getElementById('addLogModal').classList.add('active')" class="btn-primary" style="font-size: 0.8rem; padding: 0.6rem 1.2rem;">
                    <i class="fa-solid fa-plus"></i> Add Treatment Log
                </button>
            </div>
        </header>

        <div class="dashboard-content animate-slide-up">

        <div class="dashboard-grid">
            <!-- Left Side: Patient Info Card -->
            <div class="grid-col-4">
                <div class="panel-box">
                    <?php if ($patient): ?>
                    <div style="text-align: center; margin-bottom: 2rem;">
                        <div style="width: 80px; height: 80px; background: var(--primary-light); color: var(--primary); border-radius: 50%; display: flex; align-items:center; justify-content:center; margin: 0 auto 1rem; font-size: 2rem; font-weight: 800;">
                            <?php echo strtoupper(substr($patient['patient_name'], 0, 1)); ?>
                        </div>
                        <h2 style="font-size: 1.25rem; font-weight: 800; color: var(--text-heading);"><?php echo htmlspecialchars($patient['patient_name']); ?></h2>
                        <span class="pill pill-blue">ID: #P-<?php echo str_pad($patient['id'], 4, '0', STR_PAD_LEFT); ?></span>
                    </div>

                    <div style="border-top: 1px solid var(--border-light); padding-top: 1.5rem;">
                        <div style="margin-bottom: 1rem;">
                            <label style="display:block; font-size:0.65rem; color: var(--text-muted); text-transform:uppercase; font-weight:800;">Contact Number</label>
                            <span style="font-weight:700; color: var(--text-body);"><?php echo htmlspecialchars($patient['phone_number']); ?></span>
                        </div>
                        <div style="margin-bottom: 1rem;">
                            <label style="display:block; font-size:0.65rem; color: var(--text-muted); text-transform:uppercase; font-weight:800;">Room No.</label>
                            <span style="font-weight:700; color: var(--text-body);"><?php echo htmlspecialchars($patient['room_number']); ?></span>
                        </div>
                        <div style="margin-bottom: 1rem;">
                            <label style="display:block; font-size:0.65rem; color: var(--text-muted); text-transform:uppercase; font-weight:800;">Admission Date</label>
                            <span style="font-weight:700; color: var(--text-body);"><?php echo date('d M, Y', strtotime($patient['admission_date'])); ?></span>
                        </div>
                    </div>
                    <?php else: ?>
                    <div style="text-align:center; padding: 3rem 0;">
                        <i class="fa-solid fa-user-slash" style="font-size: 3rem; color: var(--border-light); margin-bottom: 1rem;"></i>
                        <p style="color: var(--text-muted);">Please select a patient from the dashboard.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Side: Treatment Timeline -->
            <div class="grid-col-8">
                <div class="panel-box">
                    <div class="panel-header">
                        <h3 class="panel-title">Treatment History</h3>
                        <div style="font-size: 0.75rem; color: var(--text-muted); font-weight: 800;"><i class="fa-solid fa-clock-rotate-left"></i> TIMELINE VIEW</div>
                    </div>

                    <?php if (empty($history)): ?>
                    <div style="text-align: center; padding: 5rem 0;">
                        <div style="font-size: 1.5rem; font-weight: 800; color: var(--border-light); margin-bottom: 0.5rem;">NO RECORDS FOUND</div>
                        <p style="color: var(--text-muted); font-size: 0.875rem;">This patient doesn't have any medical logs yet.</p>
                    </div>
                    <?php else: ?>
                    <div class="timeline">
                        <?php foreach($history as $item): ?>
                        <div class="timeline-item">
                            <span class="timeline-dot"></span>
                            <div class="timeline-date"><?php echo date('M d, Y - H:i A', strtotime($item['treatment_date'])); ?></div>
                            <div class="timeline-content">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                                    <div>
                                        <div style="font-size: 0.65rem; color: var(--text-muted); font-weight: 800; text-transform: uppercase;">Attending Doctor</div>
                                        <div style="font-weight: 800; font-size: 1rem; color: var(--primary);">Dr. <?php echo htmlspecialchars($item['doctor_name']); ?></div>
                                        <div style="font-size: 0.7rem; color: var(--text-muted); font-weight: 700;"><?php echo htmlspecialchars($item['specialization']); ?></div>
                                    </div>
                                    <div style="text-align: right;">
                                        <span class="pill pill-blue">Treatment Log</span>
                                    </div>
                                </div>
                                <div style="margin-bottom: 1rem; border-left: 4px solid var(--primary-light); padding-left: 1rem;">
                                    <h4 style="font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem;">Diagnosis / Observation</h4>
                                    <p style="font-size: 0.9375rem; line-height: 1.5; color: var(--text-body);"><?php echo nl2br(htmlspecialchars($item['diagnosis'])); ?></p>
                                </div>
                                <?php if($item['prescription']): ?>
                                <div style="background: var(--bg-soft); padding: 1rem; border-radius: 8px;">
                                    <h4 style="font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem;"><i class="fa-solid fa-pills"></i> Prescribed Medicines</h4>
                                    <p style="font-size: 0.875rem; font-weight: 700; color: var(--text-body);"><?php echo nl2br(htmlspecialchars($item['prescription'])); ?></p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <!-- NEW TREATMENT LOG MODAL -->
    <div id="addLogModal" class="modal-overlay">
        <div class="modal-content" style="max-width: 550px;">
            <div class="modal-header">
                <h3 style="font-weight: 800;">Add New Treatment Log</h3>
                <i class="fa-solid fa-xmark close-modal" onclick="document.getElementById('addLogModal').classList.remove('active')"></i>
            </div>
            <form action="save_medical_log.php" method="POST" style="padding: 1.5rem;">
                <input type="hidden" name="patient_id" value="<?php echo $patient ? $patient['id'] : ''; ?>">
                <input type="hidden" name="patient_name" value="<?php echo $patient ? htmlspecialchars($patient['patient_name']) : ''; ?>">
                
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label style="display:block; margin-bottom: 0.5rem; font-weight: 700; font-size: 0.85rem;">Select Doctor</label>
                    <select name="doctor_id" required style="width: 100%; padding: 0.75rem; border-radius: var(--radius-sm); border: 1px solid var(--border-light); font-family: inherit;">
                        <?php while($doc = mysqli_fetch_assoc($all_doctors)): ?>
                            <option value="<?php echo $doc['id']; ?>">Dr. <?php echo htmlspecialchars($doc['doctor_name']); ?> (<?php echo htmlspecialchars($doc['specialization']); ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 1rem;">
                    <label style="display:block; margin-bottom: 0.5rem; font-weight: 700; font-size: 0.85rem;">Diagnosis / Clinical Notes</label>
                    <textarea name="diagnosis" rows="4" placeholder="Describe the patient's current condition, vitals, or observation..." required style="width: 100%; padding: 0.75rem; border-radius: var(--radius-sm); border: 1px solid var(--border-light); font-family: inherit; resize: vertical;"></textarea>
                </div>

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label style="display:block; margin-bottom: 0.5rem; font-weight: 700; font-size: 0.85rem;">Prescription (Optional)</label>
                    <textarea name="prescription" rows="2" placeholder="List medicines, dosage, and duration..." style="width: 100%; padding: 0.75rem; border-radius: var(--radius-sm); border: 1px solid var(--border-light); font-family: inherit; resize: vertical;"></textarea>
                </div>

                <button type="submit" class="btn-primary" style="width: 100%; padding: 1rem;">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Save to Digital Dossier
                </button>
            </form>
        </div>
    </div>

</body>
</html>
