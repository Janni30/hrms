<?php 
	include "connect.php";
	$id=$_POST['id'];
	$eid=$_POST['eid'];
    $ename=$_POST['ename'];
    $ltype=$_POST['ltype'];
    $fdate=$_POST['fdate'];
    $tdate=$_POST['tdate'];
    $nod=$_POST['nod'];
    $reason=$_POST['reason'];
    $status='pending';

    $update = mysqli_query($db,"UPDATE leaves SET eid='$eid', ename='$ename', ltype='$ltype', lfrom='$fdate', lto='$tdate', lday='$nod', reason='$reason', status='$status' WHERE id='$id'");

    if($update) 
    {
        echo '<script>alert("Leave Updated successfully")</script>';
        echo "<script>window.location='user-leaves.php';</script>";
    } 
    else 
    {
        echo "Error: " . mysqli_error($db);
    } 

?>