<?php 
include "connect.php";

$id = $_GET['id'];
$dlt=mysqli_query($db, "DELETE FROM dept WHERE id='$id'");
echo "<script>(window.location='designations.php');
</script>";
?>

