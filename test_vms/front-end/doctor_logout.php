<?php
session_start();
// Unset specific doctor session variables
unset($_SESSION['doctor_logged_in']);
unset($_SESSION['doctor_id']);
unset($_SESSION['doctor_name']);

// If no other sessions are needed, session_destroy() is also fine
// but let's just clear the doctor specific ones.
header("Location: index.php");
exit();
?>
