<?php
include "connect.php";
	$id = $_POST['id'];

 	$item=$_POST['item'];
	$cdate=$_POST['cdate'];
	$dstatus=$_POST['dstatus'];

   	$update = mysqli_query($db,"UPDATE expence SET item='$item', cdate='$cdate', dstatus='$dstatus' WHERE id='$id'");
   	echo "<script>(window.location='provided-fund.php');</script>";

?>