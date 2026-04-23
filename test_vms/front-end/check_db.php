<?php
include "db_connect.php";
$res_v = mysqli_query($conn, "SHOW COLUMNS FROM visitors LIKE 'fee_amount'");
$res_p = mysqli_query($conn, "SHOW COLUMNS FROM patients LIKE 'fee_amount'");

if(mysqli_num_rows($res_v) > 0 && mysqli_num_rows($res_p) > 0) {
    echo "COLUMNS_EXIST";
} else {
    echo "COLUMNS_MISSING";
}
?>
