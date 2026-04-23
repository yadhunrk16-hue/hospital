<?php
include "db_connect.php";

// Fetch all rooms and their current occupants (if any)
$sql = "
    SELECT r.*, p.patient_name, d.doctor_name, p.admission_date 
    FROM rooms r
    LEFT JOIN patients p ON r.room_number = p.room_number AND p.discharge_date IS NULL
    LEFT JOIN doctors d ON p.doctor_id = d.id
    ORDER BY r.floor ASC, r.room_number ASC
";
$result = mysqli_query($conn, $sql);

$rooms_by_floor = [];
while ($row = mysqli_fetch_assoc($result)) {
    $rooms_by_floor[$row['floor']][] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bed Management | CityCare HIS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="modern_style.css">
    <style>
        .floor-section {
            margin-bottom: 3rem;
        }
        .floor-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid var(--border-light);
        }
        .floor-badge {
            background: var(--primary);
            color: white;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 800;
        }
        .room-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 1.5rem;
        }
        .room-card {
            background: white;
            border-radius: var(--radius-md);
            padding: 1.25rem;
            border: 1px solid var(--border-light);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .room-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }
        .room-card.occupied {
            border-left: 4px solid var(--danger);
        }
        .room-card.available {
            border-left: 4px solid var(--success);
        }
        .room-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        .room-number {
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--text-heading);
        }
        .ward-type {
            font-size: 0.65rem;
            font-weight: 800;
            text-transform: uppercase;
            padding: 2px 8px;
            border-radius: 4px;
        }
        .ward-icu { background: #fee2e2; color: #ef4444; }
        .ward-general { background: #dcfce7; color: #22c55e; }
        .ward-private { background: #fef3c7; color: #d97706; }
        .ward-deluxe { background: #ede9fe; color: #8b5cf6; }
        .ward-emergency { background: #ffedd5; color: #f59e0b; }

        .occupant-info {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px dashed var(--border-light);
        }
        .patient-name {
            font-size: 0.875rem;
            font-weight: 700;
            color: var(--text-body);
            margin-bottom: 0.25rem;
            display: block;
        }
        .doc-name {
            font-size: 0.7rem;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 4px;
        }
    </style>
</head>
<body class="dashboard-layout">
    
    <!-- SIDEBAR -->
    <?php include "admin_sidebar.php"; ?>

    <main class="main-area">
        <header class="top-header">
            <div>
                <h1 class="header-title">Bed & Ward Visualizer</h1>
                <div class="header-subtitle">Real-time floor-wise occupancy tracking.</div>
            </div>
            <div class="d-flex align-center gap-1">
                <div style="background: white; padding: 0.5rem 1rem; border-radius: 8px; border: 1px solid var(--border-light); font-size: 0.75rem; font-weight: 700;">
                    <span class="status-dot" style="background: var(--accent);"></span> Available
                    <span class="status-dot" style="background: var(--danger); margin-left: 1rem;"></span> Occupied
                </div>
                <a href="add_patient.php" class="btn-primary" style="padding: 0.6rem 1.2rem; font-size: 0.8rem;"><i class="fa-solid fa-plus"></i> Admit Patient</a>
            </div>
        </header>

        <div class="dashboard-content animate-slide-up">

        <div style="padding: 1rem 0;">
            <?php foreach ($rooms_by_floor as $floor => $rooms): ?>
            <section class="floor-section">
                <div class="floor-header">
                    <span class="floor-badge">FLOOR <?php echo $floor; ?></span>
                    <h2 style="font-size: 1.1rem; font-weight: 800; color: var(--text-heading);">
                        <?php 
                            if($floor == 1) echo "Emergency & ICU Unit";
                            elseif($floor == 2) echo "General Wards";
                            elseif($floor == 3) echo "Private Suites";
                            else echo "Deluxe Wings";
                        ?>
                    </h2>
                </div>
                
                <div class="room-grid">
                    <?php foreach ($rooms as $room): 
                        $isOccupied = !empty($room['patient_name']);
                        $statusClass = $isOccupied ? 'occupied' : 'available';
                        $wardClass = 'ward-' . strtolower($room['ward_type']);
                    ?>
                    <div class="room-card <?php echo $statusClass; ?>">
                        <div class="room-header">
                            <div>
                                <div class="room-number"><?php echo htmlspecialchars($room['room_number']); ?></div>
                                <span class="ward-type <?php echo $wardClass; ?>"><?php echo htmlspecialchars($room['ward_type']); ?></span>
                            </div>
                            <i class="fa-solid <?php echo $isOccupied ? 'fa-bed-pulse' : 'fa-check-circle'; ?>" 
                               style="color: <?php echo $isOccupied ? 'var(--danger)' : 'var(--success)'; ?>; font-size: 1.25rem;"></i>
                        </div>

                        <?php if ($isOccupied): ?>
                        <div class="occupant-info">
                            <span class="patient-name"><?php echo htmlspecialchars($room['patient_name']); ?></span>
                            <div class="doc-name">
                                <i class="fa-solid fa-user-doctor"></i> Dr. <?php echo htmlspecialchars($room['doctor_name']); ?>
                            </div>
                            <div style="font-size: 0.6rem; color: var(--text-muted); margin-top: 8px;">
                                <i class="fa-solid fa-clock"></i> Adm: <?php echo date('d M, H:i', strtotime($room['admission_date'])); ?>
                            </div>
                            <a href="patient_dossier.php?name=<?php echo urlencode($room['patient_name']); ?>" 
                               style="display: block; margin-top: 10px; font-size: 0.65rem; font-weight: 800; color: var(--primary); text-decoration: none; text-align: center; background: var(--primary-light); padding: 5px; border-radius: 4px;">
                                VIEW DOSSIER →
                            </a>
                        </div>
                        <?php else: ?>
                        <div style="margin-top: 1.5rem; text-align: center;">
                            <p style="font-size: 0.7rem; color: var(--text-muted); font-weight: 600;">READY FOR PATIENT</p>
                            <a href="add_patient.php?room=<?php echo urlencode($room['room_number']); ?>" 
                               style="display: inline-block; margin-top: 8px; font-size: 0.65rem; font-weight: 800; color: var(--text-muted); text-decoration: none; border: 1px solid var(--border-light); padding: 4px 12px; border-radius: 4px;">
                               ASSIGN
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endforeach; ?>
        </div>
    </main>

</body>
</html>
