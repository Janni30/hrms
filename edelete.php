<?php 
include "connect.php";

$id = $_GET['id'];
$dlt=mysqli_query($db, "DELETE FROM expence WHERE id='$id'");
echo "<script>(window.location='expenses.php');
</script>";
?>