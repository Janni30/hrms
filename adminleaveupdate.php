<?php 
	include "connect.php";

	$id=$_POST['id'];
	
    $status=$_POST['status'];

    $update = mysqli_query($db,"UPDATE leaves SET status='$status' WHERE id='$id'");

    if($update) 
    {
        echo '<script>alert("Leave Updated successfully")</script>';
        echo "<script>window.location='leaves.php';</script>";
    } 
    else 
    {
        echo "Error: " . mysqli_error($db);
    } 

?>