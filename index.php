<?php
session_start();
?>

<!--admin login--->
<?php  
	include "connect.php";

	if(isset($_POST['submit']))
	{
			$user=$_POST['user'];
			$pass=$_POST['pass'];

		  $result=mysqli_query($db,"SELECT * FROM admin WHERE user='$user' AND pass='$pass'");
			if(mysqli_num_rows($result)>0){
			$_SESSION["user"] = "$user";
			$_SESSION["pass"] = "$pass";

			header ("location:admin-dashboard.php");

	}
	else
	{  
			echo "<script>alert('login failed');</script>" ;
	}
	}
?> 

 
<?php  
include "connect.php";

if (isset($_POST['submit'])) {
    $user = $_POST['user'];
    $pass = $_POST['pass'];
    $tdate = $_POST['tdate'];
    $ttime = $_POST['ttime'];

    // Check user credentials
    $result = mysqli_query($db, "SELECT * FROM employee WHERE eid='$user' AND pass='$pass'");

    if (mysqli_num_rows($result) > 0) {
        $_SESSION["user"] = $user;
        $_SESSION["pass"] = $pass;

        // Check last login time from the ttime table
        $sql = mysqli_query($db, "SELECT id, time FROM ttime WHERE username='$user' ORDER BY id DESC LIMIT 1");
        if ($sql->num_rows > 0) {
            $row = $sql->fetch_assoc();
            $lastId = $row["id"];
            $ot = $row["time"];

            // Calculate time difference and update ttime
            $otTimestamp = new DateTime($ot);
            $newTimestamp = new DateTime($ttime);
            $tot = $otTimestamp->diff($newTimestamp);
            $total = $tot->format('%h:%i:00'); 

            $update = mysqli_query($db, "UPDATE ttime SET time1='$ttime', total='$total' WHERE id=$lastId");
            $result = mysqli_query($db, "INSERT INTO ttime (username, status, tdate, time) VALUES ('$user', 'active', '$tdate', '$ttime')");
        } else {
            // Insert if no previous entry
            $result = mysqli_query($db, "INSERT INTO ttime (username, status, tdate, time) VALUES ('$user', 'active', '$tdate', '$ttime')");
        }

        // Check if there's already an entry in the att table for the user on the given date
        $sql = mysqli_query($db, "SELECT username, tdate FROM att WHERE username='$user' AND tdate='$tdate'");
        if ($sql->num_rows > 0) {
            // Update the status if entry exists
            $row = $sql->fetch_assoc();
            $lun = $row["username"];
            $ld = $row["tdate"];
            $result1 = mysqli_query($db, "UPDATE att SET username='$user', tdate='$tdate', status='present' WHERE username='$lun' AND tdate='$ld'");
        } else {
            // Fetch job title from employee table
            $jtsql = mysqli_query($db, "SELECT jt FROM employee WHERE eid='$user'");
            $jtrow = $jtsql->fetch_assoc();
            $job = $jtrow['jt'];

            // Insert new record in att table
            $result1 = mysqli_query($db, "INSERT INTO att (username, tdate, status, login, jt) VALUES ('$user', '$tdate', 'present', '$ttime', '$job')");
            $del = mysqli_query($db, "DELETE FROM ttime WHERE username='$user' AND tdate='$tdate'");
         
        }

        // Error handling for insert or update failure
        if (!$result || !$result1) {
            echo "<script>alert('Error inserting login time');</script>";
        }

        // Check if there is an attendance entry for today and insert if not present
        $cdb = mysqli_query($db, "SELECT * FROM att WHERE username='$user' AND tdate=CURDATE()");
        $cdd = mysqli_num_rows($cdb);

        if ($cdd == 0) {
            $ab = mysqli_query($db, "INSERT INTO att (username, status, tdate) VALUES ('$user', 'present', '$tdate')");
            if (!$ab) {
                echo "<script>alert('Error updating attendance.');</script>";
            }
        }

  
        header("Location: user-dashboard.php");
        exit();
    } else {
        echo "<script>alert('Login failed');</script>";
		
    }
}
?>

 


<?php  
// include "connect.php";

// if (isset($_POST['submit'])) {
//     $user = $_POST['user'];
//     $pass = $_POST['pass'];
//     $tdate = $_POST['tdate'];
//     $ttime = $_POST['ttime'];

//     $result = mysqli_query($db, "SELECT * FROM employee WHERE eid='$user' AND pass='$pass'");

//     if (mysqli_num_rows($result) > 0) {
       
//         $_SESSION["user"] = $user;
//         $_SESSION["pass"] = $pass;

// 		$sql = mysqli_query($db, "SELECT id,time FROM ttime WHERE username='$user' ORDER BY id DESC LIMIT 1");
//     if ($sql->num_rows > 0) {
//         // Fetch the last ID
//         $row = $sql->fetch_assoc();
//         $lastId = $row["id"];
//         $ot=$row["time"];

//         // Convert both times to timestamps
//         $otTimestamp =new DateTime($ot);
//         $newTimestamp =new DateTime($ttime);

//         $tot=$otTimestamp->diff($newTimestamp);

//         $total = $tot->format('%h:%i:00'); 
    
//         $update = mysqli_query($db,"UPDATE ttime SET time1='$ttime', total='$total' WHERE id=$lastId");

// 		$result = mysqli_query($db,"INSERT INTO ttime (username,status,tdate,time) VALUES ('$user','active','$tdate','$ttime')");
//         echo "<script> window.location='user-dashboard.php';</script>";
// 	}
// 	else{
// 		$result = mysqli_query($db, "INSERT INTO ttime (username, status, tdate, time) VALUES ('$user', 'active', '$tdate', '$ttime')");
// 	}

// 		$sql = mysqli_query($db, "SELECT username, tdate FROM att WHERE username='$user' AND tdate='$tdate'");
// 		if($sql->num_rows > 0)
// 		{
// 			$row = $sql->fetch_assoc();
//         	$lun = $row["username"];
//         	$ld=$row["tdate"];
// 			$result1 = mysqli_query($db, "UPDATE att SET username='$user', tdate='$tdate', status='present' WHERE username='$lun' AND tdate='$ld'");
// 		}
// 		else{
//             $jtsql = mysqli_query($db, "SELECT jt FROM employee WHERE eid='$user'");
//             $jtrow = $jtsql->fetch_assoc();
//             $job = $jtrow['jt'];
//             $result1 = mysqli_query($db, "INSERT INTO att (username, tdate, status, login, jt) VALUES ('$user', '$tdate', 'present', '$ttime', '$job')");
// 		}
//         if (!$result) {
//             echo "<script>alert('Error inserting login time');</script>";
//         }

//         $cdb = mysqli_query($db, "SELECT * FROM att WHERE username='$user' AND tdate=CURDATE()");
//         $cdd = mysqli_num_rows($cdb);

//         if ($cdd == 0) {
//             $ab= mysqli_query($db, "INSERT INTO att (username, status, tdate) VALUES ('$user', 'present', '$tdate'");
//             if (!$ab) {
//                 echo "<script>alert('Error updating attendance.');</script>";
//             }
//         }

//         header("Location: user-dashboard.php");
//         exit();
//     } else {
//         echo "<script>alert('Login failed');</script>";
		
//     }
// }
?> 


<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none">

<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="Smarthr - Bootstrap Admin Template">
		<meta name="keywords" content="admin, estimates, bootstrap, business, corporate, creative, management, minimal, modern, accounts, invoice, html5, responsive, CRM, Projects">
        <meta name="author" content="Dreamguys - Bootstrap Admin Template">
        <title>Login - BlackStone HRM</title>
		
		<!-- Favicon -->
        <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">
		
		<!-- Bootstrap CSS -->
        <link rel="stylesheet" href="assets/css/bootstrap.min.css">

		<!-- Fontawesome CSS -->
        <link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
    	<link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">

		<!-- Lineawesome CSS -->
        <link rel="stylesheet" href="assets/css/line-awesome.min.css">
		<link rel="stylesheet" href="assets/css/material.css">
			
		<!-- Lineawesome CSS -->
		<link rel="stylesheet" href="assets/css/line-awesome.min.css">
		
		<!-- Main CSS -->
        <link rel="stylesheet" href="assets/css/style.css">

    </head>
    <body class="account-page">
	
		<!-- Main Wrapper -->

        <div class="main-wrapper">
		<div class="account-content">
			<div class="container">
				<div class="account-box">
					<div class="account-wrapper">
						<div class="account-logo">
							<a href="index.php"><img src="assets/img/logo3.png" alt="Blackstone Infomatics"></a>
						</div>
						<p class="account-subtitle">Access to your dashboard</p>
							
						<!-- Account Form -->
						<form method="POST">
							<div class="input-block mb-4">
								<label class="col-form-label">Email Address</label>
								<input class="form-control" type="text" name="user">
							</div>
							<div class="input-block mb-4">
								<div class="row align-items-center">
									<div class="col">
										<label class="col-form-label">Password</label>
									</div>
									<div class="col-auto">
									    <a class="text-muted" href="forgot-password.php">Forgot password?</a>
									</div>
								</div>
								<div class="position-relative">
									<input class="form-control" type="password" id="password" name="pass">
									<span class="fa-solid fa-eye-slash" id="toggle-password"></span>
								</div>
								<input type="hidden" id="current-date" name="tdate">
								<input type="hidden" id="current-time" name="ttime">
							</div>
							<div class="input-block mb-4 text-center">
								<button class="btn btn-primary account-btn" type="submit" name="submit">Login</button>
							</div>
							<div class="account-footer">
								<p>Don't have an account yet? <a class="text-danger" href="tel:+919894737619">Contact HR</a></p>
							</div>
						</form>
						<!-- /Account Form -->		
					</div>
				</div>
			</div>
		</div>
        </div>
	<!-- /Main Wrapper -->
		
	<!-- jQuery -->
       <script src="assets/js/jquery-3.7.1.min.js"></script>
		
	<!-- Bootstrap Core JS -->
        <script src="assets/js/bootstrap.bundle.min.js"></script>
		
	<!-- Custom JS -->
	<script src="assets/js/app.js"></script>

<script>
  // JavaScript to set the inputs to the current date and time
     document.addEventListener('DOMContentLoaded', function() {
    const now = new Date();
    const today = now.toISOString().substring(0, 10);
    const time = now.toTimeString().substring(0, 5);

    document.getElementById('current-date').value = today;
    document.getElementById('current-time').value = time;
  });
</script>
		
    </body>
</html>