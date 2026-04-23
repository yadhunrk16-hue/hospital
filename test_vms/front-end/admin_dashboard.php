<?php
session_start();

if(!isset($_SESSION['admin_logged_in'])){
header("Location: admin_login.php");
exit();
}

include "db_connect.php";

/* Set Timezone for Accuracy */
date_default_timezone_set('Asia/Kolkata');

/* Helper Function for Doctor Availability */
function isDoctorActive($timing) {
    if (empty($timing)) return false;
    // Handle formats like "9am-2pm", "10am - 4pm", or "08:00 AM - 12:00 PM"
    $parts = preg_split('/(-| to )/', $timing);
    if (count($parts) < 2) return false;
    
    $tz = new DateTimeZone('Asia/Kolkata');
    try {
        $now = new DateTime('now', $tz);
        $startStr = trim($parts[0]);
        $endStr = trim($parts[1]);
        
        $start = new DateTime($startStr, $tz);
        $end = new DateTime($endStr, $tz);
        
        // Ensure they have today's date for comparison
        $start->setDate($now->format('Y'), $now->format('m'), $now->format('d'));
        $end->setDate($now->format('Y'), $now->format('m'), $now->format('d'));
        
        if ($end < $start) {
            $end->modify('+1 day');
        }
        
        return ($now >= $start && $now <= $end);
    } catch (Exception $e) {
        return false;
    }
}

function isDoctorOnLeave($conn, $doctorId) {
    $today = date('Y-m-d');
    $query = "SELECT id FROM doctor_leaves 
              WHERE doctor_id = '$doctorId' 
              AND '$today' BETWEEN start_date AND end_date 
              AND status = 'Approved' LIMIT 1";
    $result = mysqli_query($conn, $query);
    return (mysqli_num_rows($result) > 0);
}

/* Visitor Statistics */
$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS count FROM visitors"));

$today = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS count
FROM visitors
WHERE DATE(visit_date) = CURDATE()
"));

$active = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS count
FROM visitors
WHERE check_out_time IS NULL
"));

/* Patient Statistics */
$patients = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS count
FROM patients
"));

$admitted = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS count
FROM patients
WHERE discharge_date IS NULL
"));

/* Today's Appointments */

$todayAppointments = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS count 
FROM appointments 
WHERE DATE(appointment_date) = CURDATE()
"));

/* Fetch All Doctors for Dropdown */
$doctorsList = mysqli_query($conn,"SELECT doctor_name FROM doctors");
$doctorsCount = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS count FROM doctors"));

/* Recent Visitors */
$recent_visitors = mysqli_query($conn,"
SELECT visitor_name, phone_number, visit_date
FROM visitors
ORDER BY visit_date DESC
LIMIT 5
");

/* Fetch Trend Data (Last 7 Days) */
$trendLabels = [];
$visitorTrend = [];
$appointmentTrend = [];

for($i=6; $i>=0; $i--){
    $date = date('Y-m-d', strtotime("-$i days"));
    $label = date('d M', strtotime($date));
    $trendLabels[] = $label;
    
    // Visitor count for this day
    $v_res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM visitors WHERE DATE(visit_date) = '$date'"));
    $visitorTrend[] = (int)$v_res['count'];
    
    // Appointment count for this day
    $a_res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM appointments WHERE DATE(appointment_date) = '$date'"));
    $appointmentTrend[] = (int)$a_res['count'];
}

/* Fetch Department (Specialization) Data for Patients */
$deptLabels = [];
$deptCounts = [];
$deptQuery = mysqli_query($conn, "
    SELECT d.specialization, COUNT(p.id) as count 
    FROM patients p
    JOIN doctors d ON p.doctor_id = d.id
    GROUP BY d.specialization
");
while($dr = mysqli_fetch_assoc($deptQuery)){
    $deptLabels[] = $dr['specialization'];
    $deptCounts[] = (int)$dr['count'];
}

/* Fetch Top 3 Doctors for Schedule */
$scheduleDocs = mysqli_query($conn, "SELECT id, doctor_name, specialization, photo, timing FROM doctors LIMIT 3");

/* Fetch Live Consultations (Active Patients with assigned Doctors) */
$liveConsultations = mysqli_query($conn, "
    SELECT p.patient_name, d.doctor_name, d.specialization, p.admission_date, p.payment_status
    FROM patients p
    JOIN doctors d ON p.doctor_id = d.id
    WHERE p.discharge_date IS NULL
    ORDER BY p.id DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CityCare - Admin Dashboard</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="modern_style.css">
    
    <style>
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border-light); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--border-dark); }
        
        /* Dashboard Specific Adjustments */
        .search-bar { position: relative; width: 300px; }
        .search-bar input { width: 100%; padding: 0.6rem 1rem 0.6rem 2.5rem; border-radius: 99px; border: none; outline: none; background: white; box-shadow: var(--shadow-sm); font-size: 0.8rem; }
        .search-bar i { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 0.8rem; }
        
        .nav-link.active { background: var(--primary-light); color: var(--primary); }
        
        .upgrade-card { background: linear-gradient(135deg, var(--primary), #3b82f6); border-radius: 1rem; padding: 1.25rem; color: white; margin-top: 2rem; position: relative; overflow: hidden; }
        .upgrade-card i.bg-icon { position: absolute; top: -10px; right: -10px; font-size: 5rem; opacity: 0.1; }
        .upgrade-card .btn { background: white; color: var(--primary); font-size: 0.75rem; padding: 0.5rem; width: 100%; margin-top: 1rem; border-radius: 0.5rem; box-shadow: none; }
        
        .profile-btn { display: flex; align-items: center; gap: 0.75rem; padding: 0.35rem; padding-right: 1rem; background: white; border-radius: 99px; cursor: pointer; border: 1px solid var(--border-light); }
        .profile-btn img { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; }
    </style>
</head>
<body class="dashboard-layout">

    <!-- SIDEBAR -->
    <?php include "admin_sidebar.php"; ?>

    <!-- MAIN AREA -->
    <main class="main-area">
        
        <!-- TOP HEADER -->
        <header class="top-header animate-fade-in">
            <div>
                <h1 class="header-title">Dashboard</h1>
                <div class="header-subtitle">Hospital Management Admin Area</div>
            </div>
            
            <div class="d-flex align-center gap-3">
                <div id="liveClock" style="font-size: 1.25rem; font-weight: 800; color: var(--primary); letter-spacing: 1px; margin-right: 1rem;">
                    00:00:00
                </div>
                <div class="search-bar" style="display: none; @media(min-width: 768px){ display: block; }">
                    <i class="fa-solid fa-search"></i>
                    <input type="text" placeholder="Search here...">
                </div>
                
                <button style="width: 40px; height: 40px; border-radius: 50%; border: none; background: white; color: var(--text-muted); cursor: pointer; position: relative;" onclick="openMessagesModal(event)">
                    <i class="fa-regular fa-bell"></i>
                    <span style="position:absolute; top:8px; right:8px; width:8px; height:8px; background:var(--danger); border-radius:50%; border: 2px solid white;"></span>
                </button>
                
                <div class="profile-btn" id="profileBtn" onclick="toggleDocMenu(event)" tabindex="0" style="position: relative;">
                    <div style="width: 32px; height: 32px; border-radius: 50%; background: var(--primary-light); color: var(--primary); display: flex; align-items:center; justify-content:center; font-weight: 800;">A</div>
                    <div>
                        <div style="font-size: 0.8rem; font-weight: 700; color: var(--text-heading); line-height: 1;">Admin Dashboard</div>
                        <div style="font-size: 0.65rem; color: var(--accent); font-weight: 600;"><i class="fa-solid fa-circle" style="font-size:0.4rem;"></i> Online</div>
                    </div>
                    <i class="fa-solid fa-chevron-down toggle-icon" style="font-size: 0.7rem; color: var(--text-muted); margin-left: 0.25rem;"></i>
                    
                    <!-- Dropdown List of Doctors -->
                    <div class="doc-dropdown-menu">
                        <div style="padding: 0.5rem 1rem; font-size: 0.7rem; color: var(--text-muted); text-transform: uppercase; font-weight: 800; border-bottom: 1px solid var(--border-light);">Available Doctors</div>
                        <?php 
                        $doctorsList = mysqli_query($conn,"SELECT id, doctor_name, timing, photo FROM doctors");
                        while($doc = mysqli_fetch_assoc($doctorsList)) { 
                            $docName = $doc['doctor_name'];
                            $displayName = (stripos($docName, 'Dr.') === 0 || stripos($docName, 'DR') === 0) ? $docName : 'Dr. ' . $docName;
                            
                            $isOnLeave = isDoctorOnLeave($conn, $doc['id']);
                            $isOnline = (!$isOnLeave && isDoctorActive($doc['timing'])) ? 'status-online' : 'status-offline';
                            
                            $statusLabel = $isOnLeave ? ' (On Leave)' : '';
                        ?>
                        <div class="dropdown-item">
                            <span><?php echo htmlspecialchars($displayName) . $statusLabel; ?></span>
                            <span class="status-dot <?php echo $isOnline; ?>" <?php echo $isOnLeave ? 'style="background: var(--warning);"' : ''; ?>></span>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </header>

        <!-- CONTENT -->
        <div class="dashboard-content animate-slide-up">
            
            <!-- METRIC CARDS -->
            <div class="grid grid-4" style="margin-bottom: 1.5rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
                
                <div class="metric-card">
                    <div class="icon-box" style="background: var(--primary-light); color: var(--primary); margin:0;">
                        <i class="fa-solid fa-bed-pulse"></i>
                    </div>
                    <div>
                        <div class="metric-value"><?php echo $patients['count'] > 0 ? $patients['count'] : 600; ?></div>
                        <div class="metric-label">Patients</div>
                    </div>
                </div>

                <div class="metric-card">
                    <div class="icon-box" style="background: #eef2ff; color: #6366f1; margin:0;">
                        <i class="fa-solid fa-user-doctor"></i>
                    </div>
                    <div>
                        <div class="metric-value"><?php echo $doctorsCount['count']; ?></div>
                        <div class="metric-label">Doctors on Staff</div>
                    </div>
                </div>

                <div class="metric-card">
                    <div class="icon-box icon-orange" style="margin:0;">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <div class="metric-value"><?php echo $total['count'] > 0 ? $total['count'] : 0; ?></div>
                        <div class="metric-label">Total Visitors</div>
                    </div>
                </div>

                <div class="metric-card">
                    <div class="icon-box" style="background: #e0f2fe; color: #0ea5e9; margin:0;">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <div>
                        <div class="metric-value"><?php echo isset($todayAppointments['count']) && $todayAppointments['count'] > 0 ? $todayAppointments['count'] : 0; ?></div>
                        <div class="metric-label">Appointments Today</div>
                    </div>
                </div>
                
                <div class="metric-card">
                    <div class="icon-box icon-emerald" style="margin:0;">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </div>
                    <div>
                        <div class="metric-value"><?php echo $active['count'] > 0 ? $active['count'] : 0; ?></div>
                        <div class="metric-label">Active Visitors</div>
                    </div>
                </div>
                
            </div>

            <!-- MAIN DASHBOARD GRID -->
            <div class="grid" style="grid-template-columns: 2fr 1fr; gap: 1.5rem;">
                
                <!-- Left Column (Charts & Lists) -->
                <div class="d-flex flex-column gap-3">
                    
                    <!-- Charts Row -->
                    <div class="grid grid-2">
                        <div class="panel-box" style="height: 450px; display: flex; flex-direction: column;">
                            <div class="panel-header">
                                <h3 class="panel-title">Total Trends</h3>
                                <select style="border:none; outline:none; font-size: 0.75rem; color: var(--text-muted); background: var(--bg-main); padding: 0.25rem 0.5rem; border-radius: 0.25rem;">
                                    <option>Last week</option>
                                </select>
                            </div>
                            <div style="flex: 1; position: relative; cursor: pointer;" onclick="openChartModal('Total Trends', 'trendChart')">
                                <canvas id="trendChart"></canvas>
                            </div>
                        </div>

                        <div class="panel-box" style="height: 450px; display: flex; flex-direction: column;">
                            <div class="panel-header">
                                <h3 class="panel-title">Patients by Department</h3>
                                <select style="border:none; outline:none; font-size: 0.75rem; color: var(--text-muted); background: var(--bg-main); padding: 0.25rem 0.5rem; border-radius: 0.25rem;">
                                    <option>Today</option>
                                </select>
                            </div>
                            <div style="flex: 1; position: relative; display: flex; justify-content: center; align-items: center; cursor: pointer;" onclick="openChartModal('Department Breakdown', 'deptChart')">
                                <canvas id="deptChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Lists Row -->
                    <div class="grid grid-2">
                        
                        <div class="panel-box">
                            <div class="panel-header" style="margin-bottom: 1.5rem;">
                                <h3 class="panel-title">Doctor's Schedule</h3>
                                <i class="fa-solid fa-ellipsis" style="color: var(--text-muted); cursor: pointer;"></i>
                            </div>
                            
                            <?php 
                            if(mysqli_num_rows($scheduleDocs) > 0){
                                while($sDoc = mysqli_fetch_assoc($scheduleDocs)){ 
                                    $onLeave = isDoctorOnLeave($conn, $sDoc['id']);
                                    $active = !$onLeave && isDoctorActive($sDoc['timing']);
                                    
                                    if ($onLeave) {
                                        $statusClass = "badge-danger";
                                        $statusText = "<i class='fa-solid fa-plane-departure'></i> ON LEAVE TODAY";
                                        $glowStyle = "box-shadow: 0 0 12px rgba(239, 68, 68, 0.5); font-weight: 800; letter-spacing: 0.5px;";
                                    } else {
                                        $statusClass = $active ? "badge-success" : "badge-danger";
                                        $statusText = $active ? "Available" : "Unavailable";
                                        $glowStyle = "";
                                    }
                            ?>
                            <div class="d-flex justify-between align-center" style="padding-bottom: 0.75rem; border-bottom: 1px solid var(--bg-main); margin-bottom: 0.75rem;">
                                <div class="d-flex align-center gap-1">
                                    <?php 
                                    $photoPath = $sDoc['photo'];
                                    if (empty($photoPath)) {
                                        $photoUrl = 'https://ui-avatars.com/api/?name=' . urlencode($sDoc['doctor_name']) . '&background=random';
                                    } elseif (strpos($photoPath, 'http') === 0) {
                                        $photoUrl = $photoPath;
                                    } else {
                                        $photoUrl = 'images/' . $photoPath;
                                    }
                                    
                                    $sDocName = $sDoc['doctor_name'];
                                    $sDisplayName = (stripos($sDocName, 'Dr.') === 0 || stripos($sDocName, 'DR') === 0) ? $sDocName : 'Dr. ' . $sDocName;
                                    ?>
                                    <img src="<?php echo $photoUrl; ?>" style="width:36px; height:36px; border-radius:50%; object-fit:cover; border: 2px solid white; box-shadow: var(--shadow-sm);">
                                    <div>
                                        <div style="font-size:0.8rem; font-weight:700; color:var(--text-heading);"><?php echo htmlspecialchars($sDisplayName); ?></div>
                                        <div style="font-size:0.65rem; color:var(--text-muted);"><?php echo htmlspecialchars($sDoc['specialization']); ?></div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="status-badge <?php echo $statusClass; ?> mb-1" style="<?php echo $glowStyle; ?>"><?php echo $statusText; ?></span>
                                    <div style="font-size:0.6rem; color:var(--text-muted);"><i class="fa-regular fa-clock"></i> <?php echo htmlspecialchars($sDoc['timing']); ?></div>
                                </div>
                            </div>
                            <?php } } else { ?>
                                <p style="font-size: 0.8rem; color: var(--text-muted);">No doctors found.</p>
                            <?php } ?>

                        </div>

                        <div class="panel-box">
                            <div class="panel-header" style="margin-bottom: 1.5rem;">
                                <h3 class="panel-title">Report Logs</h3>
                                <i class="fa-solid fa-ellipsis" style="color: var(--text-muted); cursor: pointer;"></i>
                            </div>
                            
                            <!-- Item -->
                            <div class="d-flex justify-between align-center" style="padding-bottom: 0.75rem; border-bottom: 1px solid var(--bg-main); margin-bottom: 0.75rem;">
                                <div class="d-flex align-center gap-1">
                                    <div style="width: 32px; height: 32px; background: var(--primary-light); color: var(--primary); border-radius: 50%; display: flex; align-items:center; justify-content:center; font-size:0.8rem;"><i class="fa-solid fa-flask"></i></div>
                                    <div>
                                        <div style="font-size:0.8rem; font-weight:700; color:var(--text-heading);">Oxygen Cylinder Needed</div>
                                        <div style="font-size:0.65rem; color:var(--text-muted);">12 minutes ago</div>
                                    </div>
                                </div>
                                <i class="fa-solid fa-arrow-right" style="color: var(--primary); font-size: 0.8rem;"></i>
                            </div>
                            
                            <!-- Item -->
                            <div class="d-flex justify-between align-center" style="padding-bottom: 0.75rem; border-bottom: 1px solid var(--bg-main); margin-bottom: 0.75rem;">
                                <div class="d-flex align-center gap-1">
                                    <div style="width: 32px; height: 32px; background: var(--primary-light); color: var(--primary); border-radius: 50%; display: flex; align-items:center; justify-content:center; font-size:0.8rem;"><i class="fa-solid fa-truck-medical"></i></div>
                                    <div>
                                        <div style="font-size:0.8rem; font-weight:700; color:var(--text-heading);">Ambulance Dispatched</div>
                                        <div style="font-size:0.65rem; color:var(--text-muted);">35 minutes ago</div>
                                    </div>
                                </div>
                                <i class="fa-solid fa-arrow-right" style="color: var(--primary); font-size: 0.8rem;"></i>
                            </div>

                        </div>

                    </div>
                </div>

                <!-- Right Column (Calendar/Timeline) -->
                <div>
                    <div class="panel-box">
                        <div class="panel-header">
                            <h3 style="font-size: 1.1rem; font-weight: 800; color: var(--text-heading);" id="calendarMonth">Current Month</h3>
                            <div class="d-flex gap-1" style="user-select: none;">
                                <i class="fa-solid fa-chevron-left" onclick="changeMonth(-1)" style="font-size:0.75rem; color:var(--text-muted); cursor:pointer; padding: 5px;"></i>
                                <i class="fa-solid fa-chevron-right" onclick="changeMonth(1)" style="font-size:0.75rem; color:var(--text-muted); cursor:pointer; padding: 5px;"></i>
                            </div>
                        </div>
                        
                        <!-- Dynamic Calendar Container -->
                        <div style="display: grid; grid-template-columns: repeat(7, 1fr); text-align: center; font-size: 0.75rem; margin-bottom: 1rem; color: var(--text-muted); font-weight: 700;">
                            <div>S</div><div>M</div><div>T</div><div>W</div><div>T</div><div>F</div><div>S</div>
                        </div>
                        <div id="calendarGrid" style="display: grid; grid-template-columns: repeat(7, 1fr); text-align: center; font-size: 0.875rem; color: var(--text-heading); font-weight: 600; gap: 0.5rem 0; margin-bottom: 1.5rem;">
                            <!-- Populated by JS -->
                        </div>

                        <div style="border-top: 1px solid var(--border-light); padding-top: 1.5rem;">
                            <h4 style="font-size: 0.875rem; font-weight: 800; margin-bottom: 1rem;" id="todayDateStr">Today</h4>
                            
                            <div id="timelineContainer" style="border-left: 2px solid var(--border-light); margin-left: 0.5rem; padding-left: 1rem; position: relative;">
                                <!-- Populated by get_live_activity.php via AJAX -->
                                <div style="font-size: 0.75rem; color: var(--text-muted);">Loading live activity...</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- LIVE CONSULTATIONS & PROCEDURES -->
            <div class="panel-box" style="margin-top: 1.5rem;">
                <div class="panel-header" style="margin-bottom: 1.5rem;">
                    <div>
                        <h3 class="panel-title">Live Consultations & Procedures</h3>
                        <p style="font-size: 0.7rem; color: var(--text-muted); margin-top: 2px;">Real-time mapping of doctors to admitted patients.</p>
                    </div>
                    <div style="background: var(--primary-light); color: var(--primary); padding: 4px 12px; border-radius: 99px; font-size: 0.65rem; font-weight: 800; display: flex; align-items:center; gap: 5px;">
                        <span style="width: 6px; height: 6px; background: var(--primary); border-radius: 50%; display:inline-block; animation: pulse 2s infinite;"></span>
                        LIVE DATA
                    </div>
                </div>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Patient Name</th>
                            <th>Assigned Doctor</th>
                            <th>Department</th>
                            <th>Admission Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="liveConsultationsBody">
                        <!-- Populated by get_live_activity.php via AJAX -->
                        <tr>
                            <td colspan="5" class="text-center" style="padding: 2rem; color: var(--text-muted);">Syncing live consultations...</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </main>

    <!-- Modal Overlays -->
    <div class="modal-overlay" id="genericModal">
        <div class="modal-box text-center">
            <div class="modal-close" onclick="closeModal()"><i class="fa-solid fa-xmark"></i></div>
            <h2 id="modalTitle" style="margin-bottom: 1rem; color: var(--text-heading);">Title</h2>
            
            <div id="chartModalBox" style="display: none; height: 350px;">
                <!-- Cloned Chart Canvas goes here -->
                <canvas id="popupCanvas"></canvas>
            </div>
            
            <div id="messagesModalBox" style="display: none; text-align: left;">
                <div style="padding: 1rem; border: 1px solid var(--border-light); border-radius: var(--radius-md); margin-bottom: 0.5rem;">
                    <strong>[System]</strong> Server uptime check completed successfully.
                    <div style="font-size: 0.75rem; color: var(--text-muted);"><i class="fa-solid fa-clock"></i> 2 hours ago</div>
                </div>
                <div style="padding: 1rem; border: 1px solid var(--border-light); border-radius: var(--radius-md); margin-bottom: 0.5rem;">
                    <strong>[Admin]</strong> New doctor credentials need approval.
                    <div style="font-size: 0.75rem; color: var(--text-muted);"><i class="fa-solid fa-clock"></i> 3 hours ago</div>
                </div>
                <div style="padding: 1rem; border: 1px solid var(--border-light); border-radius: var(--radius-md); margin-bottom: 0.5rem;">
                    <strong>[Ward 3]</strong> Requested additional nursing staff.
                    <div style="font-size: 0.75rem; color: var(--text-muted);"><i class="fa-solid fa-clock"></i> 5 hours ago</div>
                </div>
            </div>
            
        </div>
    </div>

    <!-- Chart Configuration Script -->
    <script>
        let myPieChart, myBarChart;
        
        document.addEventListener('DOMContentLoaded', function() {
            // Trend Bar Chart
            const ctxTrend = document.getElementById('trendChart').getContext('2d');
            myBarChart = new Chart(ctxTrend, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode($trendLabels); ?>,
                    datasets: [
                        { label: 'Visitors', data: <?php echo json_encode($visitorTrend); ?>, backgroundColor: '#0ea5e9', borderRadius: 4, barPercentage: 0.6 },
                        { label: 'Appointments', data: <?php echo json_encode($appointmentTrend); ?>, backgroundColor: '#10b981', borderRadius: 4, barPercentage: 0.6 }
                    ]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, ticks: { font: {size: 10, family: "'Plus Jakarta Sans'"} }, border: { display: false } },
                        x: { grid: { display:false }, ticks: { font: {size: 10, family: "'Plus Jakarta Sans'"} }, border: { display: false } }
                    },
                    plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 6, font: { size: 10, family: "'Plus Jakarta Sans'"} } } }
                }
            });

            // Dept Donut Chart
            const ctxDept = document.getElementById('deptChart').getContext('2d');
            myPieChart = new Chart(ctxDept, {
                type: 'doughnut',
                data: {
                    labels: <?php echo json_encode($deptLabels); ?>,
                    datasets: [{
                        data: <?php echo json_encode($deptCounts); ?>,
                        backgroundColor: [
                            '#2563eb', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#6366f1',
                            '#0ea5e9', '#ec4899', '#14b8a6', '#f97316', '#a855f7', '#64748b',
                            '#34d399', '#fbbf24', '#f87171', '#818cf8', '#2dd4bf', '#fb923c',
                            '#c084fc', '#94a3b8'
                        ],
                        borderWidth: 0, cutout: '70%',
                        hoverOffset: 15
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: true, aspectRatio: 1,
                    layout: { padding: { top: 10, bottom: 10, left: 0, right: 0 } },
                    plugins: { 
                        legend: { 
                            position: 'right', 
                            labels: { 
                                usePointStyle: true, 
                                padding: 8, 
                                boxWidth: 6,
                                font: { size: 9, weight: '600', family: "'Plus Jakarta Sans'" } 
                            } 
                        } 
                    },
                }
            });
            
            // Start Clock, Calendar, and Live Data
            startLiveClock();
            
            // Persistent Calendar State
            let calDate = new Date();
            window.currentCalMonth = calDate.getMonth();
            window.currentCalYear = calDate.getFullYear();
            
            buildCalendar(window.currentCalMonth, window.currentCalYear);
            
            // Initial Data Load
            refreshLiveDashboard();
            
            // Global 2-Minute Refresh
            setInterval(refreshLiveDashboard, 120000); 
            
            // Logout confirmation intercept
            document.getElementById('logoutBtn').addEventListener('click', function(e) {
                if(!confirm("Are you sure you want to securely log out?")) {
                    e.preventDefault();
                }
            });
        });

        function startLiveClock() {
            function updateClock() {
                const now = new Date();
                let timeStr = now.toLocaleTimeString('en-US', { hour12: true });
                document.getElementById('liveClock').textContent = timeStr;
            }
            setInterval(updateClock, 1000);
            updateClock();
        }

        function changeMonth(delta) {
            window.currentCalMonth += delta;
            if (window.currentCalMonth > 11) {
                window.currentCalMonth = 0;
                window.currentCalYear++;
            } else if (window.currentCalMonth < 0) {
                window.currentCalMonth = 11;
                window.currentCalYear--;
            }
            buildCalendar(window.currentCalMonth, window.currentCalYear);
        }
        
        function buildCalendar(month, year) {
            const now = new Date();
            const realToday = now.getDate();
            const realMonth = now.getMonth();
            const realYear = now.getFullYear();
            
            const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
            document.getElementById('calendarMonth').textContent = monthNames[month] + " " + year;
            
            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            
            let gridHTML = "";
            for(let i=0; i<firstDay; i++){ gridHTML += `<div></div>`; }
            
            for(let i=1; i<=daysInMonth; i++) {
                const isToday = (i === realToday && month === realMonth && year === realYear);
                const style = isToday ? 'style="background: var(--primary); color: white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: var(--shadow-sm);"' : '';
                gridHTML += `<div ${style}>${i}</div>`;
            }
            document.getElementById('calendarGrid').innerHTML = gridHTML;
            
            const options = { weekday: 'long', day: 'numeric', month: 'long' };
            document.getElementById('todayDateStr').textContent = now.toLocaleDateString('en-US', options);
        }

        /* NEW: Unified Live Activity & Consultation Polling */
        function refreshLiveDashboard() {
            fetch('get_live_activity.php')
                .then(response => response.json())
                .then(data => {
                    // 1. Update Activity Timeline
                    const timelineContainer = document.getElementById('timelineContainer');
                    if (data.activities.length === 0) {
                        timelineContainer.innerHTML = '<div style="font-size: 0.75rem; color: var(--text-muted);">No activity logs.</div>';
                    } else {
                        let activityHtml = "";
                        data.activities.forEach(item => {
                            activityHtml += `
                                <div style="margin-bottom: 1.25rem; position: relative;">
                                    <span style="position: absolute; left:-23px; top: 8px; width: 10px; height: 10px; border-radius: 50%; background: white; border: 2px solid var(--primary);"></span>
                                    <div style="background: var(--bg-main); padding: 0.85rem; border-radius: var(--radius-sm); border-left: 4px solid var(--primary);">
                                        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                            <div style="font-size: 0.75rem; font-weight: 800; color: var(--text-heading);">${item.title}</div>
                                            <div style="font-size: 0.65rem; color: var(--text-muted); font-weight: 700;">${item.time}</div>
                                        </div>
                                        <div style="font-size: 0.65rem; color: var(--text-muted); margin-top: 4px; display: flex; justify-content: space-between; align-items: center;">
                                            <span><i class="fa-solid ${item.icon || 'fa-circle-info'}" style="margin-right: 4px; color: var(--primary);"></i> ${item.subtitle}</span>
                                            <a href="patient_dossier.php?name=${encodeURIComponent(item.title.split(': ')[1])}" style="color: var(--primary); font-weight: 800; text-decoration: none;">View Profile →</a>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                        timelineContainer.innerHTML = activityHtml;
                    }

                    // 2. Update Live Consultations Table
                    const consultationsBody = document.getElementById('liveConsultationsBody');
                    if (data.consultations.length === 0) {
                        consultationsBody.innerHTML = '<tr><td colspan="5" class="text-center" style="padding: 2rem; color: var(--text-muted);">No active procedures.</td></tr>';
                    } else {
                        let consultHtml = "";
                        data.consultations.forEach(item => {
                            const statusClass = item.isSurgery ? 'badge-danger' : 'badge-success';
                            const statusText = item.isSurgery ? 'SURGERY IN PROGRESS' : 'CONSULTATION';
                            const glowStyle = item.isSurgery ? 'box-shadow: 0 0 10px rgba(239, 68, 68, 0.4); animation: pulse 2s infinite;' : '';

                            consultHtml += `
                                <tr>
                                    <td>
                                        <div style="font-weight: 700; color: var(--text-heading);">${item.patient}</div>
                                        <div style="font-size: 0.65rem; color: var(--text-muted);">Ref: ${item.ref_id}</div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-center gap-1">
                                            <div style="width: 24px; height: 24px; background: #f1f5f9; border-radius: 50%; display: flex; align-items:center; justify-content:center; font-size:0.6rem; color: var(--primary);">Dr.</div>
                                            <div style="font-weight: 700; font-size: 0.8rem;">${item.doctor}</div>
                                        </div>
                                    </td>
                                    <td><span style="font-size: 0.75rem; font-weight: 600; color: var(--text-body);">${item.dept}</span></td>
                                    <td>
                                        <div style="font-size: 0.75rem; font-weight: 600;">${item.date_str}</div>
                                        <div style="font-size: 0.65rem; color: var(--text-muted);">${item.time_str}</div>
                                    </td>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <span class="status-badge ${statusClass}" style="font-size: 0.6rem; ${glowStyle}">${statusText}</span>
                                            <a href="patient_dossier.php?name=${encodeURIComponent(item.patient)}" title="View Full Medical Dossier" style="color: var(--primary); background: var(--primary-light); width: 24px; height: 24px; border-radius: 6px; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                                                <i class="fa-solid fa-folder-open" style="font-size: 0.75rem;"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            `;
                        });
                        consultationsBody.innerHTML = consultHtml;
                    }
                })
                .catch(err => console.error("Error refreshing live data:", err));
        }

        // (Initializers now handled in the main Chart block above)

        /* Modal specific functions */
        let popupChartInstance = null;
        
        function openChartModal(title, sourceCanvasId) {
            document.getElementById('genericModal').classList.add('active');
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('chartModalBox').style.display = 'block';
            document.getElementById('messagesModalBox').style.display = 'none';
            
            // Cleanup old chart
            if(popupChartInstance) popupChartInstance.destroy();
            
            const ctxPopup = document.getElementById('popupCanvas').getContext('2d');
            const sourceChart = (sourceCanvasId === 'trendChart') ? myBarChart : myPieChart;
            
            // Clone chart logic for popup
            popupChartInstance = new Chart(ctxPopup, {
                type: sourceChart.config.type,
                data: sourceChart.config.data,
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } }
                }
            });
        }
        
        function openMessagesModal(e) {
            e.preventDefault();
            document.getElementById('genericModal').classList.add('active');
            document.getElementById('modalTitle').textContent = "Support Messages";
            document.getElementById('chartModalBox').style.display = 'none';
            document.getElementById('messagesModalBox').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('genericModal').classList.remove('active');
        }

        /* NEW: Doctors Dropdown Toggle Logic */
        function toggleDocMenu(e) {
            e.stopPropagation();
            const profileBtn = document.getElementById('profileBtn');
            profileBtn.classList.toggle('active');
        }

        // Close dropdown when clicking anywhere else
        window.onclick = function(event) {
            const profileBtn = document.getElementById('profileBtn');
            if (profileBtn && !profileBtn.contains(event.target)) {
                profileBtn.classList.remove('active');
            }
        };
    </script>
</body>
</html>