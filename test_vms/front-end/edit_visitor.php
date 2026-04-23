<?php
include "db_connect.php";
$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM visitors WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<html>
<head>
<title>Edit Visitor</title>
<link rel="stylesheet" href="modern_style.css">
</head>

<body class="center-wrapper">

<div class="form-container">

<a href="view_visitors.php" class="btn back-btn">⬅ Back</a>

<h2 class="text-center">Edit Visitor</h2>

<form action="update.php" method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<label>Visitor Name</label>
<input type="text" name="visitor_name" value="<?php echo $row['visitor_name']; ?>" required 
       pattern="^[a-zA-Z\s]+$" title="Only letters allowed"
       oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')">

<label>Phone Number</label>
<input type="text" name="phone_number" value="<?php echo $row['phone_number']; ?>" required 
       pattern="^[0-9]{10}$" maxlength="10" title="Only 10 digits allowed"
       oninput="this.value = this.value.replace(/[^0-9]/g, '')">

<button type="submit" class="btn btn-primary" style="width:100%;">Update Visitor</button>

</form>

</div>

</body>
</html>