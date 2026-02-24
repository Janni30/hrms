<?php 
include "connect.php";

$id = $_GET['id'];
$dlt=mysqli_query($db, "DELETE FROM salary WHERE id='$id'");
echo "<script>(window.location='salary.php');
</script>";
?>