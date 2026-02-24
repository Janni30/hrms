<?php 
include "connect.php";

$id = $_GET['id'];
$dlt=mysqli_query($db, "DELETE FROM funds WHERE id='$id'");
echo "<script>(window.location='provided-fund.php');
</script>";
?>