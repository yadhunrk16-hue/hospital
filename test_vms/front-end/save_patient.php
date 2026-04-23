<?php

include "db_connect.php";

/* Get Form Data */

$patient_name = $_POST['patient_name'];

$phone_number = $_POST['phone_number'];

$room_number = $_POST['room_number'];   // NEW FIELD

$disease = $_POST['disease'];

$doctor_id = $_POST['doctor_id'];

$admission_date = $_POST['admission_date']; 

/* Payment Data */
$fee_amount = isset($_POST['fee_amount']) ? (int)$_POST['fee_amount'] : 1000;
$payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : 'Cash';
$payment_status = ($payment_method == 'Cash') ? 'Completed' : 'Pending';

/* Insert Data Into Database */

$sql = "INSERT INTO patients
(patient_name, phone_number, room_number, disease, doctor_id, admission_date, fee_amount, payment_method, payment_status)
VALUES
('$patient_name', '$phone_number', '$room_number', '$disease', '$doctor_id', '$admission_date', $fee_amount, '$payment_method', '$payment_status')";

mysqli_query($conn, $sql);
$new_id = mysqli_insert_id($conn);

/* Redirect Logic */
if ($payment_method == 'Cash') {
    header("Location: view_patients.php");
} else {
    header("Location: payment_gateway.php?amount=$fee_amount&type=patient&id=$new_id");
}
exit();

?>