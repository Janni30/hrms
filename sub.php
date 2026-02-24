<?php
    session_start(); 
?>
<?php
    $user=$_SESSION["user"];
?>

<?php
include "connect.php";

if(isset($_POST['submit']))
{
    $username = $_POST['username'];
    $status = $_POST['status'];
    $tdate = $_POST['tdate'];
    $time= $_POST['time'];
    
    $sql = mysqli_query($db, "SELECT id,time FROM ttime WHERE username='$user' ORDER BY id DESC LIMIT 1");
    if ($sql->num_rows > 0) {
        // Fetch the last ID
        $row = $sql->fetch_assoc();
        $lastId = $row["id"];
        $ot=$row["time"];

        // Convert both times to timestamps
        $otTimestamp =new DateTime($ot);
        $newTimestamp =new DateTime($time);

        $tot=$otTimestamp->diff($newTimestamp);

        $total = $tot->format('%h:%i:00'); 
    
        $update = mysqli_query($db,"UPDATE ttime SET time1='$time', total='$total' WHERE id=$lastId");

        if($status != 'logout')
        {
        $result = mysqli_query($db,"INSERT INTO ttime (username,status,tdate,time) VALUES ('$username','$status','$tdate','$time')");
        echo "<script> window.location='sample1.php';</script>";
        }
        else
        {
            $get = mysqli_query($db, "SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(total))) AS atol FROM ttime WHERE username='$user' AND status = 'active'");
            $row=mysqli_fetch_array($get);
            $set=$row['atol'];
            //echo "$set";

            $get1 = mysqli_query($db, "SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(total))) AS btol FROM ttime WHERE username='$user' AND status = 'break'");
            $row1=mysqli_fetch_array($get1);
            $set1=$row1['btol'];
            //echo "$set1";

            $result = mysqli_query($db,"INSERT INTO att (username,tdate,active,break) VALUES ('$username','$tdate','$set','$set1')");
            $del = mysqli_query($db, "DELETE FROM ttime WHERE username='$user' AND tdate='$tdate'");
            echo "<script> window.location='attendance.php';</script>";
        }

    } 

    else{
        $result = mysqli_query($db,"INSERT INTO ttime (username,status,tdate,time) VALUES ('$username','$status','$tdate','$time')");

        echo "<script> window.location='sample1.php';</script>";
    }   
}   

?>
