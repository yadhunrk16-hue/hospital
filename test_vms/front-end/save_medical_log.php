<?php
include "db_connect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id = $_POST['patient_id'];
    $patient_name = $_POST['patient_name']; // For redirect
    $doctor_id = $_POST['doctor_id'];
    $diagnosis = $_POST['diagnosis'];
    $prescription = $_POST['prescription'];

    if ($patient_id && $doctor_id && $diagnosis) {
        $stmt = mysqli_prepare($conn, "INSERT INTO medical_history (patient_id, doctor_id, diagnosis, prescription) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iiss", $patient_id, $doctor_id, $diagnosis, $prescription);
        
        if (mysqli_stmt_execute($stmt)) {
            // Redirect back to dossier
            header("Location: patient_dossier.php?name=" . urlencode($patient_name));
            exit();
        } else {
            echo "Error saving record: " . mysqli_error($conn);
        }
    } else {
        echo "Missing required fields.";
    }
} else {
    header("Location: admin_dashboard.php");
    exit();
}
?>
