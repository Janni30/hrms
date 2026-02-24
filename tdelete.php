<?php 
include "connect.php";

$id = $_GET['id'];
$eid = $_GET['eid'];


$dlt=mysqli_query($db, "DELETE FROM task WHERE id='$id'");
// echo "<script>(window.location='profile.php');</script>";
header("Location: profile1.php?eid=" . urlencode($eid));

?>