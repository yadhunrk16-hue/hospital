<?php
session_start();
if (!isset($_SESSION['doctor_logged_in']) || !isset($_SESSION['doctor_id'])) {
    header("Location: doctor_portal.php");
    exit();
}
?>
