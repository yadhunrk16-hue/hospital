<?php
include "doctor_auth.php";
include "db_connect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $doctor_id = $_SESSION['doctor_id'];
    $start_date = mysqli_real_escape_string($conn, $_POST['start_date']);
    $end_date = mysqli_real_escape_string($conn, $_POST['end_date']);
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);

    $query = "INSERT INTO doctor_leaves (doctor_id, start_date, end_date, reason) 
              VALUES ('$doctor_id', '$start_date', '$end_date', '$reason')";

    if (mysqli_query($conn, $query)) {
        header("Location: doctor_dashboard.php#leave");
        exit();
    } else {
        echo "Error registering leave: " . mysqli_error($conn);
    }
} else {
    header("Location: doctor_dashboard.php");
    exit();
}
?>
