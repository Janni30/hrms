<?php
include "connect.php";
    $id = $_POST['id'];

    $fname=$_POST['fname'];
    $fdate=$_POST['fdate'];

    $update = mysqli_query($db,"UPDATE holiday SET fname='$fname', fdate='$fdate' WHERE id='$id'");
    echo "<script>(window.location='holidays.php');</script>";

?> 

