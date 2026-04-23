<?php
include "db_connect.php";

$id = $_GET['id'];

mysqli_query($conn, "UPDATE patients SET discharge_date = CURDATE() WHERE id = $id");

header("Location:view_patients.php");
?>