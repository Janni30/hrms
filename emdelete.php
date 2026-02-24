<?php 
include "connect.php";

$id = $_GET['id'];

$data = mysqli_query($db, "SELECT * FROM employee WHERE id='$id'");
while ($row = mysqli_fetch_assoc($data)) {
	$eid = $row['eid'];
}

$dlt=mysqli_query($db, "DELETE FROM employee WHERE eid='$eid'");
$dlt=mysqli_query($db, "DELETE FROM bank_details WHERE eid='$eid'");
$dlt=mysqli_query($db, "DELETE FROM basic_salary_info WHERE eid='$eid'");
$dlt=mysqli_query($db, "DELETE FROM emergency_contact WHERE eid='$eid'");
$dlt=mysqli_query($db, "DELETE FROM personal_info WHERE eid='$eid'");
echo "<script>(window.location='employees.php');</script>";
?>