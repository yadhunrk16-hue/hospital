<?php
include "db_connect.php";
mysqli_query($conn, "UPDATE doctors SET photo = 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=400&h=400&fit=crop' WHERE id = 7");
echo "✓ Set consistent female photo for Dr. Rhea.<br>";
?>
