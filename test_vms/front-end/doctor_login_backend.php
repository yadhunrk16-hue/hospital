<?php
session_start();
include "db_connect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $doctor_id = mysqli_real_escape_string($conn, $_POST['doctor_id']);
    $login_id = mysqli_real_escape_string($conn, $_POST['login_id']);
    $password = $_POST['password'];

    $query = "SELECT * FROM doctors WHERE id = '$doctor_id' AND login_id = '$login_id'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $doctor = mysqli_fetch_assoc($result);
        
        // In a real app, use password_verify. For this trial, we'll use literal match or simple check.
        if ($password == $doctor['password']) {
            $_SESSION['doctor_logged_in'] = true;
            $_SESSION['doctor_id'] = $doctor['id'];
            $_SESSION['doctor_name'] = $doctor['doctor_name'];
            header("Location: doctor_dashboard.php");
            exit();
        } else {
            $_SESSION['error'] = "Invalid password. Please try again.";
            header("Location: doctor_login.php?id=" . $doctor_id);
            exit();
        }
    } else {
        $_SESSION['error'] = "Invalid Login ID for this doctor.";
        header("Location: doctor_login.php?id=" . $doctor_id);
        exit();
    }
} else {
    header("Location: doctor_portal.php");
    exit();
}
?>
