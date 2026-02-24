<?php
include "connect.php";
$id = $_GET['id'];

 	$fname=$_POST['fname'];
   	$fdate=$_POST['fdate'];
   	$day=$_POST['day'];

   	$update = mysqli_query($db,"UPDATE holiday SET fname='$fname', fdate='$fdate', day='$day' WHERE id='$id'");
   	echo "<script>(window.location='holidays.php');
</script>";

?>