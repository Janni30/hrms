<?php
include "connect.php";
	$id = $_POST['id'];

 	$des=$_POST['des'];
   	$dept=$_POST['dept'];

   	$update = mysqli_query($db,"UPDATE dept SET des='$des', dept='$dept' WHERE id='$id'");
   	echo "<script>(window.location='designations.php');</script>";

?>