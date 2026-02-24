<?php 
include "connect.php";

$id = $_GET['id'];
$dlt=mysqli_query($db, "DELETE FROM holiday WHERE id='$id'");
echo "<script>(window.location='holidays.php');</script>";
?>