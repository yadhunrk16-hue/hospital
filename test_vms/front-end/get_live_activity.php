<?php
include "db_connect.php";
header('Content-Type: application/json');

$response = [
    'activities' => [],
    'consultations' => []
];

// 1. Recent Patient Admissions (Timeline)
$patients = mysqli_query($conn, "
    SELECT p.patient_name, d.specialization, p.admission_date
    FROM patients p
    JOIN doctors d ON p.doctor_id = d.id
    ORDER BY p.id DESC
    LIMIT 3
");

if($patients && mysqli_num_rows($patients) > 0) {
    while($p = mysqli_fetch_assoc($patients)) {
        $response['activities'][] = [
            'title' => "New Admission: " . htmlspecialchars($p['patient_name']),
            'subtitle' => htmlspecialchars($p['specialization']) . " Ward",
            'time' => date('H:i', strtotime($p['admission_date'])),
            'icon' => 'fa-bed-pulse'
        ];
    }
}

// 2. Recent Appointments (Timeline)
$appointments = mysqli_query($conn, "
    SELECT a.patient_name, a.doctor as doctor_name, a.appointment_date
    FROM appointments a
    WHERE DATE(a.appointment_date) = CURDATE()
    ORDER BY a.id DESC
    LIMIT 2
");

if($appointments && mysqli_num_rows($appointments) > 0) {
    while($a = mysqli_fetch_assoc($appointments)) {
        $response['activities'][] = [
            'title' => "Appointment: " . htmlspecialchars($a['patient_name']),
            'subtitle' => "With Dr. " . htmlspecialchars($a['doctor_name']),
            'time' => date('H:i', strtotime($a['appointment_date'])),
            'icon' => 'fa-calendar-check'
        ];
    }
}

// 3. Live Consultations (Table)
$liveConsultations = mysqli_query($conn, "
    SELECT p.patient_name, d.doctor_name, d.specialization, p.admission_date
    FROM patients p
    JOIN doctors d ON p.doctor_id = d.id
    WHERE p.discharge_date IS NULL
    ORDER BY p.id DESC
    LIMIT 6
");

if($liveConsultations && mysqli_num_rows($liveConsultations) > 0) {
    while($c = mysqli_fetch_assoc($liveConsultations)) {
        $isSurgery = (stripos($c['specialization'], 'Surgery') !== false || stripos($c['specialization'], 'Orthopedic') !== false);
        $response['consultations'][] = [
            'patient' => htmlspecialchars($c['patient_name']),
            'doctor' => htmlspecialchars($c['doctor_name']),
            'dept' => htmlspecialchars($c['specialization']),
            'date_str' => date('d M, Y', strtotime($c['admission_date'])),
            'time_str' => date('H:i A', strtotime($c['admission_date'])),
            'isSurgery' => $isSurgery,
            'ref_id' => "#P-" . str_pad(rand(100,999), 3, '0', STR_PAD_LEFT)
        ];
    }
}

echo json_encode($response);
?>
