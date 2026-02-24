<?php
include "connect.php";
 $get = mysqli_query($db, "SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(total))) AS atol FROM ttime WHERE username='Admin' AND status = 'active'");
            $row=mysqli_fetch_array($get);
            $set=$row['atol'];

             echo "$set";

 $get1 = mysqli_query($db, "SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(total))) AS btol FROM ttime WHERE username='Admin' AND status = 'break'");
 $row1=mysqli_fetch_array($get1);
 $set1=$row1['btol'];

 echo "$set1";
?>