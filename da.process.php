<?php
include ("da.connection.php");
if(isset($_POST['submit']));
{
    $name=$_POST['name'];
    $gender=$_POST['gender'];
    $department=$_POST['department'];
    $salary=$_POST['salary'];
    $date=$_POST['date'];
    $notes=$_POST['notes'];
    $result=mysqli_query($con,"insert into emda values('$name','$gender','$department','$salary','$date','$notes') ");
    if($result)
    {
        echo "Register Successfully.....";
    }
    else
    {
        echo "Failed!!";
    }
}
?>