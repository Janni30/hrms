<?php
include "connect.php";
    $id = $_POST['id'];
    $eid = $_POST['eid'];
    $taskname=$_POST['taskname'];
    // $fdate=$_POST['fdate']; 
    $tdes = $_POST['tdes'];
    $tsdate = $_POST['tsdate'];
    $tedate = $_POST['tedate'];



    $update = mysqli_query($db,"UPDATE task SET taskname='$taskname', tdes='$tdes',tsdate='$tsdate', tedate='$tedate'  WHERE id='$id'");
   if($update) 
   {
    echo '<script>alert("edit successfully");</script>'; 
    // echo "<script>(window.location='profile.php');</script>";
    header("Location: profile1.php?eid=" . urlencode($eid));
   }
   else{
    
    echo "Error: " . mysqli_error(db);
}
?>