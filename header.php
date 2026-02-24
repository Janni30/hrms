<?php
    session_start(); 
?>

<?php
$user = $_SESSION["user"];
?>

<?php
// include "connect.php";

// if (isset($_POST['status'])) {
//     $username = $_POST['username'];
//     $status = $_POST['status'];
//     $tdate = $_POST['tdate'];
//     $time = $_POST['time'];

//     // Get the last entry for this user
//     $sql = mysqli_query($db, "SELECT id, time, status FROM ttime WHERE username='$username' ORDER BY id DESC LIMIT 1");
    
//     if ($sql->num_rows > 0) {
//         $row = $sql->fetch_assoc();
//         $lastId = $row["id"];
//         $ot = $row["time"];
//         $lastStatus = $row["status"];

//         // Calculate time difference between last entry and current time
//         $otTimestamp = new DateTime($ot);
//         $newTimestamp = new DateTime($time);
//         $tot = $otTimestamp->diff($newTimestamp);

//         $total = $tot->format('%h:%i:%s');

//         // Update the total time for the previous status
//         $update = mysqli_query($db, "UPDATE ttime SET time1='$time', total='$total' WHERE id=$lastId");

//         // Insert a new entry if not logging out
//         if ($status != 'logout') {
//             $result = mysqli_query($db, "INSERT INTO ttime (username, status, tdate, time) 
//                                          VALUES ('$username', '$status', '$tdate', '$time')");
//             echo "<script> window.location='user-dashboard.php';</script>";
//         } else {
//             // Calculate total active and break time
//             $getActive = mysqli_query($db, 
//                 "SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(total))) AS atol 
//                  FROM ttime WHERE username='$username' AND status='active'");
//             $rowActive = mysqli_fetch_assoc($getActive);
//             $activeTime = $rowActive['atol'] ?? '00:00:00';

//             $getBreak = mysqli_query($db, 
//                 "SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(total))) AS btol 
//                  FROM ttime WHERE username='$username' AND status='break'");
//             $rowBreak = mysqli_fetch_assoc($getBreak);
//             $breakTime = $rowBreak['btol'] ?? '00:00:00';

//             // Insert totals into the attendance table
//             $result = mysqli_query($db, "INSERT INTO att (username, tdate, active, break) 
//                                          VALUES ('$username', '$tdate', '$activeTime', '$breakTime')");

//             // Clear today's entries from ttime table
//             $del = mysqli_query($db, "DELETE FROM ttime WHERE username='$username' AND tdate='$tdate'");
//             echo "<script> window.location='index.php';</script>";
//         }
//     } else {
//         // First entry of the day
//         $result = mysqli_query($db, "INSERT INTO ttime (username, status, tdate, time) 
//                                      VALUES ('$username', '$status', '$tdate', '$time')");
//         echo "<script> window.location='user-dashboard.php';</script>";
//     }
// }
?>



<?php
include "connect.php";

if(isset($_POST['status']))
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
        echo "<script> window.location='user-dashboard.php';</script>";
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
            echo "<script> window.location='index.php';</script>";
        }

    } 

    else{
        $result = mysqli_query($db,"INSERT INTO ttime (username,status,tdate,time) VALUES ('$username','$status','$tdate','$time')");

        echo "<script> window.location='user-dashboard.php';</script>";
    }   
}   

?>


<div class="header">
			
			<!-- Logo -->
                <div class="header-left">
                     <a href="admin-dashboard.php" class="logo">
						<img src="assets/img/logo.png" width="130" height="40" alt="Logo">
					</a>
					<a href="admin-dashboard.php" class="logo2">
						<img src="assets/img/logo2.png" width="130" height="40" alt="Logo">
					</a>
                </div>
				<!-- /Logo -->
				
				<a id="toggle_btn" href="javascript:void(0);">
					<span class="bar-icon">
						<span></span>
						<span></span>
						<span></span>
					</span>
				</a>
				
				<!-- Header Title -->
                <div class="page-title-box">
					<h3>Blackstone Infomatics</h3>
                </div>
				<!-- /Header Title -->
				
				<a id="mobile_btn" class="mobile_btn" href="#sidebar"><i class="fa-solid fa-bars"></i></a>
				
				<!-- Header Menu -->
				<ul class="nav user-menu">
				
           
					<!-- Search -->
					
					<!-- /Search -->

				 <li class="nav-item dropdown has-arrow main-drop">
						<a href="#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
							<span class="user-img"><img src="assets/eimg/adminpic.png" alt="User Image"></span> <?php echo $user; ?>
							<span class="status online"></span>
						</a>
                		
						<div class="dropdown-menu">
							<a class="dropdown-item" href="index.php">Logout</a>
						</div>
					</li> 
					
				</ul>
				<!-- /Header Menu -->
				
				<!-- Mobile Menu -->
				<div class="dropdown mobile-user-menu">
					<a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="fa-solid fa-ellipsis-vertical"></i></a>
					<div class="dropdown-menu dropdown-menu-right">
						<a class="dropdown-item" href="#">My Profile</a>
						<form method="POST">
							<input type="hidden" name="username" value="<?php echo $user;?>">
								<input type="hidden" id="current-time" name="time" class="time-picker">
   								<input type="hidden" id="current-date" name="tdate" class="time-picker">
							<button class="dropdown-item" type="submit" name="status" value="logout">Logout</button>
						</form>
			        </div>
				 </div>
				<!-- /Mobile Menu -->
				
            </div>


			
			<script>
// Function to show the popup after 2 minutes
function showBreakPopup() {
    setTimeout(function() {
        alert('Your break was completed.');
    }, 120000); // 2 minutes = 120000 milliseconds
}

document.addEventListener('DOMContentLoaded', function() {
    const now = new Date();
    const today = now.toISOString().substring(0, 10);
    const time = now.toTimeString().substring(0, 5);

    document.getElementById('current-date').value = today;
    document.getElementById('current-time').value = time;

    document.getElementById('current-date1').value = today;
    document.getElementById('current-time1').value = time;

    document.getElementById('current-date2').value = today;
    document.getElementById('current-time2').value = time;

    // Add event listener to the break button
    document.querySelectorAll('button.dropdown-item').forEach(function(button) {
        button.addEventListener('click', function(event) {
            if (this.value === 'break') {
                showBreakPopup();
            }
        });
    });
});
</script> 
