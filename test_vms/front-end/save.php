<?php
include "db_connect.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){

$visitor_name = $_POST['visitor_name'];
$phone_number = $_POST['phone_number'];
$whom_to_meet = $_POST['whom_to_meet'];
$purpose_of_visit = $_POST['purpose_of_visit'];

/* Optional patient */

if(isset($_POST['patient_id']) && $_POST['patient_id']!=""){
$patient_id = $_POST['patient_id'];
}
else{
$patient_id = "NULL";
}

/* CHECK DUPLICATE PHONE OR NAME */

$check = mysqli_query($conn, "SELECT * FROM visitors WHERE phone_number='$phone_number' OR visitor_name='$visitor_name'");

if(mysqli_num_rows($check) > 0){
    $row = mysqli_fetch_assoc($check);
    if(strtolower($row['visitor_name']) == strtolower($visitor_name)){
        header("Location: add_visitor.php?error=name_exists");
        exit();
    } else {
        header("Location: add_visitor.php?error=phone_exists");
        exit();
    }
}

/* Optional payment fields */
$fee_amount = isset($_POST['fee_amount']) ? (int)$_POST['fee_amount'] : 0;
$payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : 'NULL';
$payment_status = ($payment_method == 'Cash') ? 'Completed' : 'Pending';

/* Insert visitor */

$sql = "INSERT INTO visitors
(visitor_name, phone_number, purpose_of_visit, whom_to_meet, visit_date, patient_id, fee_amount, payment_method, payment_status)

VALUES
('$visitor_name',
'$phone_number',
'$purpose_of_visit',
'$whom_to_meet',
CURDATE(),
$patient_id,
$fee_amount,
'$payment_method',
'$payment_status')";

mysqli_query($conn, $sql);
$new_id = mysqli_insert_id($conn);

/* Redirect Logic */
if ($payment_method == 'Cash' || $fee_amount == 0) {
    header("Location: view_visitors.php");
} else {
    header("Location: payment_gateway.php?amount=$fee_amount&type=visitor&id=$new_id");
}
exit();

}
?>