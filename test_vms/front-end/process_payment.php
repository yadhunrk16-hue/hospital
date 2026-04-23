<?php
include "db_connect.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$type = isset($_GET['type']) ? $_GET['type'] : '';

if ($id > 0 && ($type == 'visitor' || $type == 'patient')) {
    $table = ($type == 'visitor') ? 'visitors' : 'patients';
    $sql = "UPDATE $table SET payment_status = 'Completed' WHERE id = $id";
    mysqli_query($conn, $sql);
    echo "SUCCESS";
} else {
    echo "ERROR";
}
?>
