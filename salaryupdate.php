<?php 
	include "connect.php";
	
	$eid=$_POST['eid'];
    $ctc=$_POST['ctc'];
    $lpa=$_POST['lpa'];
   

    $update = mysqli_query($db,"UPDATE salary SET eid='$eid', ctc='$ctc', lpa='$lpa' WHERE id='$id'");

    if($update) 
    {
        echo '<script>alert("Salary Updated successfully")</script>';
        echo "<script>window.location='salary.php';</script>";
    } 
    else 
    {
        echo "Error: " . mysqli_error($db);
    } 

?>