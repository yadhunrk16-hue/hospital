<?php
include "db_connect.php";

echo "<h2>Searching for Rhea...</h2>";
$res = mysqli_query($conn, "SELECT id, doctor_name FROM doctors WHERE doctor_name LIKE '%Rhea%'");
while($row = mysqli_fetch_assoc($res)) {
    echo "Found Doctor: ";
    print_r($row);
    echo "<br>";
    $did = $row['id'];
    $p_res = mysqli_query($conn, "SELECT id, patient_name FROM patients WHERE doctor_id = '$did'");
    echo "Patients assigned to ID $did:<br>";
    while($p = mysqli_fetch_assoc($p_res)) {
        print_r($p);
        echo "<br>";
    }
}
?>
