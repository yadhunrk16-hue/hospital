<?php
include "db_connect.php";
$res = mysqli_query($conn, "SELECT id, doctor_name, photo FROM doctors");
while($row = mysqli_fetch_assoc($res)) {
    echo "ID: " . $row['id'] . " | Name: " . $row['doctor_name'] . " | Photo: " . $row['photo'] . "\n";
}
?>
