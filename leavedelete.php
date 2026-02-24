<?php 
include "connect.php";

$id = $_GET['id'];
$dlt=mysqli_query($db, "DELETE FROM leaves WHERE id='$id'");
if($dlt) 
    {
        echo '<script>alert("Leave Deleted successfully")</script>';
        echo "<script>window.location='user-leaves.php';</script>";
    } 
    else 
    {
        echo "Error: " . mysqli_error($db);
    }
?>