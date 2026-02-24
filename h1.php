<?php
    // session_start(); 
?>

<?php
    $user=$_SESSION["user"];
?>

		<div class="header">
			
			<!-- Logo -->
                <div class="header-left">
                     <a href="user-dashboard.php" class="logo">
						<img src="assets/img/logo.png" width="130" height="40" alt="Logo">
					</a>
					<a href="user-dashboard.php" class="logo2">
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
					<li class="nav-item">
						<div class="top-nav-search">
							<form method="POST">
								<input type="hidden" name="username" value="<?php echo $user;?>">
								<input type="hidden" id="current-time" name="time" class="time-picker">
   								<input type="hidden" id="current-date" name="tdate" class="time-picker">
								   <li class="nav-item dropdown has-arrow main-drop text-center" style="border: 2px solid white; width: 100px; border-radius: 25px; box-shadow: 2.5px 2.5px 2.5px 2.5px rgba(255, 255, 255, .4);">
									<a class="dropdown-toggle nav-link text-light" data-bs-toggle="dropdown">
										<?php 
										include "connect.php";
										  $sql = mysqli_query($db, "SELECT status FROM ttime WHERE username='$user' ORDER BY id DESC LIMIT 1");
										  $row=mysqli_fetch_array($sql);
        									  $sts=$row['status'];
										?>
										<span><?php echo "$sts";?></span>
									</a>
									<div class="dropdown-menu">
										<button class="dropdown-item" type="submit" name="status" value="active">Active</button>
                							<button class="dropdown-item" type="submit" id="breakButton" name="status" value="break">Break</button>
									</div>
								</li>
							</form>				

					<li class="nav-item dropdown has-arrow main-drop">
                    <?php
                        $query = mysqli_query($db, "SELECT * FROM employee WHERE eid='$user'");
                        while ($rows = mysqli_fetch_assoc($query)){
                    ?>
						<a href="#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
							<span class="user-img"><img src="assets/eimg/<?php echo $rows['file_name']; ?>" alt="User Image">
							<?php if($sts == 'active'){ ?>
							<span class="status online"></span>
							<?php } else { ?>
							<span class="status1 offline"></span>
							<?php } ?></span>
							<span><?php echo $rows['name']; ?></span>
						</a>
                    <?php } ?>
						<div class="dropdown-menu">
							<a class="dropdown-item" href="user-profile.php">My Profile</a>
							<form method="POST">
								<input type="hidden" name="username" value="<?php echo $user;?>">
								<input type="hidden" id="current-time1" name="time" class="time-picker">
   								<input type="hidden" id="current-date1" name="tdate" class="time-picker">
								<button class="dropdown-item" type="submit" name="status" value="logout">Logout</button>
							</form>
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
								<input type="hidden" id="current-time2" name="time" class="time-picker">
   								<input type="hidden" id="current-date2" name="tdate" class="time-picker">
							<button class="dropdown-item" type="submit" name="status" value="logout">Logout</button>
						</form>
				    </div>
				</div>
				<!-- /Mobile Menu -->
			</div> 


			<style>
            /* Popup container */
		        #active {
		            display: none; /* Hidden by default */
		            position: fixed; /* Stay in place */
		            z-index: 0; /* Sit on top */
		            left: 0;
		            top: 0;
		            width: 100%; /* Full width */
		            height: 100%; /* Full height */
		            background-color: rgba(0, 0, 0, 0.5); 
		            justify-content: center;
		            align-items: center;
		        }

		        #break {
		            display: none; /* Hidden by default */
		            position: fixed; /* Stay in place */
		            z-index: 9999; /* Sit on top */
		            left: 0;
		            top: 0;
		            width: 100%; /* Full width */
		            height: 100%; /* Full height */
		            background-color: rgba(0, 0, 0, 0.5); 
		            justify-content: center;
		            align-items: center;
		        }

		        /* Popup content */
		        #popup-content {
		            background-color: #fff;
		            padding: 40px;
		            border-radius: 15px;
		            width: 800px;
		            text-align: center;
		        }
		    </style>

<?php $sele = mysqli_query($db, "SELECT status FROM ttime WHERE username='$user' ORDER BY id DESC LIMIT 1"); 
		    $srow = $sele->fetch_assoc();
        	$status = $srow["status"];?> 

			<div <?php if($status == 'break'){?> id="break" <?php } else{ ?> id="active" <?php } ?>>
			    <div id="popup-content">
			    	<div class="modal-dialog modal-dialog-centered">
						<div class="modal-content">
							<div class="modal-body">
								<div class="form-header">
									<h3>Enjoy Your Break ! <i class="fa-solid fa-face-smile text-warning" style="font-size: 30px"></i></h3>
									<input type="hidden" id="status" value="<?php echo $status; ?>" readonly>
									<p class="mt-3">Break Timing is : <span class="text-warning" id="timer" style="font-size:30px; font-weight: bold;">00:00:00</span></p>
								</div>
								<div class="modal-btn delete-action">
									<div class="row">
										<div class="col-12">
											<form method="POST">
												<input type="hidden" name="username" value="<?php echo $user;?>">
												<input type="hidden" id="current-time3" name="time" class="time-picker">
   												<input type="hidden" id="current-date3" name="tdate" class="time-picker">
												<center><button class="btn btn-primary continue-btn" style="width:80%" type="submit" name="status" value="active">Active</button></center>
											</form>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
			    </div>
			</div>
        

            <?php
// include "connect.php";

// if (isset($_POST['status'])) {
//     $username = $_POST['username'];
//     $status = $_POST['status'];
//     $tdate = $_POST['tdate'];
//     $time = $_POST['time'];

//    // Check for the last entry in ttime for the user
//     $sql = mysqli_query($db, "SELECT id, time FROM ttime WHERE username='$username' ORDER BY id DESC LIMIT 1");
//     if ($sql->num_rows > 0) {
//         // Fetch the last ID and time
//         $row = $sql->fetch_assoc();
//         $lastId = $row["id"];
//         $ot = $row["time"];

//         // Calculate the total time difference
//         $otTimestamp = new DateTime($ot);
//         $newTimestamp = new DateTime($time);
//         $tot = $otTimestamp->diff($newTimestamp);
//         $total = $tot->format('%h:%i:00'); 

//         // Update the last record in ttime with the calculated total time
//         $update = mysqli_query($db, "UPDATE ttime SET time1='$time', total='$total' WHERE id=$lastId");

//         if ($status != 'logout') {
//             // Insert a new active or break status in ttime
//             $result = mysqli_query($db, "INSERT INTO ttime (username, status, tdate, time) VALUES ('$username', '$status', '$tdate', '$time')");
//             echo "<script> window.location='user-dashboard.php';</script>";
//         } else {
//             // Calculate total active and break times
//             $get = mysqli_query($db, "SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(total))) AS atol FROM ttime WHERE username='$username' AND status = 'active'");
//             $row = mysqli_fetch_array($get);
//             $set = $row['atol'];

//             $get1 = mysqli_query($db, "SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(total))) AS btol FROM ttime WHERE username='$username' AND status = 'break'");
//             $row1 = mysqli_fetch_array($get1);
//             $set1 = $row1['btol'];
            

//             $PartTime = true; 

//             if ($PartTime) {
//                 // Logic for part-time employees
//                 if ($set >= '05:00:00') {
//                     $status = 'fullday';
//                 } elseif ($set < '05:00:00' && $set >= '02:00:00') {
//                     $status = 'halfday';
//                 } else {
//                     $status = 'absent';
//                 }
//             } else {
//                 // Logic for full-time employees
//                 if ($set >= '06:00:00') {
//                     $status = 'fullday';
//                 } elseif ($set < '06:00:00' && $set >= '03:00:00') {
//                     $status = 'halfday';
//                 } else {
//                     $status = 'absent';
//                 }
//             }

//             // Get current active and break times from att table
//             $getCurrent = mysqli_query($db, "SELECT active, break FROM att WHERE username='$username' AND tdate='$tdate'");
//             $currentRow = mysqli_fetch_assoc($getCurrent);

//             $currentActive = $currentRow['active'] ? $currentRow['active'] : '00:00:00';
//             $currentBreak = $currentRow['break'] ? $currentRow['break'] : '00:00:00';

//             // Convert time to seconds for addition
//             $currentActiveSec = strtotime($currentActive) - strtotime('TODAY');
//             $currentBreakSec = strtotime($currentBreak) - strtotime('TODAY');

//             $newActiveSec = strtotime($set) - strtotime('TODAY');
//             $newBreakSec = strtotime($set1) - strtotime('TODAY');

//             // Calculate new total times
//             $totalActiveSec = $currentActiveSec + $newActiveSec;
//             $totalBreakSec = $currentBreakSec + $newBreakSec;

//             // Convert back to time format
//             $totalActive = gmdate('H:i:s', $totalActiveSec);
//             $totalBreak = gmdate('H:i:s', $totalBreakSec);

//             // Update the att table with accumulated active and break times
//             $result = mysqli_query($db, "UPDATE att SET status='$status', active='$totalActive', break='$totalBreak', logout='$time' WHERE username='$username' AND tdate='$tdate'");
            
//             // Delete the records from ttime for the user on the current date
//             $del = mysqli_query($db, "DELETE FROM ttime WHERE username='$username' AND tdate='$tdate'");
//             echo "<script> window.location='index.php';</script>";
//         }
//     } else {
//         // Insert the first record in ttime for the session
//         $result = mysqli_query($db, "INSERT INTO ttime (username, status, tdate, time) VALUES ('$username', '$status', '$tdate', '$time')");
//         echo "<script> window.location='user-dashboard.php';</script>";
//     }
// }
?>

<?php
include "connect.php";

if (isset($_POST['status'])) {
    $username = $_POST['username'];
    $status = $_POST['status'];
    $tdate = $_POST['tdate'];
    $time = $_POST['time'];
    
    // Get the current date
    $currentDate = date('Y-m-d');

    // Only proceed if the provided date matches the current date
    if ($tdate === $currentDate) {
        // Check for the last entry in ttime for the user
        $sql = mysqli_query($db, "SELECT id, time FROM ttime WHERE username='$username' ORDER BY id DESC LIMIT 1");
        if ($sql->num_rows > 0) {
            // Fetch the last ID and time
            $row = $sql->fetch_assoc();
            $lastId = $row["id"];
            $ot = $row["time"];

            // Calculate the total time difference
            $otTimestamp = new DateTime($ot);
            $newTimestamp = new DateTime($time);
            $tot = $otTimestamp->diff($newTimestamp);
            $total = $tot->format('%h:%i:00'); 
        
            // Update the last record in ttime with the calculated total time
            $update = mysqli_query($db, "UPDATE ttime SET time1='$time', total='$total' WHERE id=$lastId");

            if ($status != 'logout') {
                // Insert a new active or break status in ttime
                $result = mysqli_query($db, "INSERT INTO ttime (username, status, tdate, time) VALUES ('$username', '$status', '$tdate', '$time')");
                echo "<script> window.location='user-dashboard.php';</script>";
            } else {
                // Calculate total active and break times
                $get = mysqli_query($db, "SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(total))) AS atol FROM ttime WHERE username='$username' AND status = 'active'");
                $row = mysqli_fetch_array($get);
                $set = $row['atol'];

                $get1 = mysqli_query($db, "SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(total))) AS btol FROM ttime WHERE username='$username' AND status = 'break'");
                $row1 = mysqli_fetch_array($get1);
                $set1 = $row1['btol']; 

                // Determine the status based on active time
                $PartTime = true; 

                if ($PartTime) {
                    // Logic for part-time employees
                    if ($set >= '05:00:00') {
                        $status = 'present';
                    } elseif ($set < '05:00:00' && $set >= '02:00:00') {
                        $status = 'halfday';
                    } else {
                        $status = 'absent';
                    }
                } else {
                    // Logic for full-time employees
                    if ($set >= '06:00:00') {
                        $status = 'fullday';
                    } elseif ($set < '06:00:00' && $set >= '03:00:00') {
                        $status = 'halfday';
                    } else {
                        $status = 'absent';
                    }
                } 

                //   Get current active and break times from att table
            $getCurrent = mysqli_query($db, "SELECT active, break FROM att WHERE username='$username' AND tdate='$tdate'");
            $currentRow = mysqli_fetch_assoc($getCurrent);

            $currentActive = $currentRow['active'] ? $currentRow['active'] : '00:00:00';
            $currentBreak = $currentRow['break'] ? $currentRow['break'] : '00:00:00';

            // Convert time to seconds for addition
            $currentActiveSec = strtotime($currentActive) - strtotime('TODAY');
            $currentBreakSec = strtotime($currentBreak) - strtotime('TODAY');

            $newActiveSec = strtotime($set) - strtotime('TODAY');
            $newBreakSec = strtotime($set1) - strtotime('TODAY');

            // Calculate new total times
            $totalActiveSec = $currentActiveSec + $newActiveSec;
            $totalBreakSec = $currentBreakSec + $newBreakSec;

            // Convert back to time format
            $totalActive = gmdate('H:i:s', $totalActiveSec);
            $totalBreak = gmdate('H:i:s', $totalBreakSec);


                // Update the att table with logout time and calculated times
                $result = mysqli_query($db, "UPDATE att SET status='$status', active='$set', break='$set1', logout='$time' WHERE username='$username' AND tdate='$tdate'");
                
                // Delete the records from ttime for the user on the current date
                $del = mysqli_query($db, "DELETE FROM ttime WHERE username='$username' AND tdate='$tdate'");
                echo "<script> window.location='index.php';</script>";
            }
        } else {
            // Insert the first record in ttime for the session
            $result = mysqli_query($db, "INSERT INTO ttime (username, status, tdate, time) VALUES ('$username', '$status', '$tdate', '$time')");
            echo "<script> window.location='user-dashboard.php';</script>";
        }
    } else {
        // If the date does not match today's date, do not insert or update any records
        echo "<script>alert('Only entries for the current date are allowed.');</script>";
    }
}
?>



			<?php
// include "connect.php";

// if (isset($_POST['status'])) {
//     $username = $_POST['username'];
//     $status = $_POST['status'];
//     $tdate = $_POST['tdate'];
//     $time = $_POST['time'];
    
//     // Check for the last entry in ttime for the user
//     $sql = mysqli_query($db, "SELECT id, time FROM ttime WHERE username='$username' ORDER BY id DESC LIMIT 1");
//     if ($sql->num_rows > 0) {
//         // Fetch the last ID and time
//         $row = $sql->fetch_assoc();
//         $lastId = $row["id"];
//         $ot = $row["time"];

//         // Calculate the total time difference
//         $otTimestamp = new DateTime($ot);
//         $newTimestamp = new DateTime($time);
//         $tot = $otTimestamp->diff($newTimestamp);
//         $total = $tot->format('%h:%i:00'); 
    
//         // Update the last record in ttime with the calculated total time
//         $update = mysqli_query($db, "UPDATE ttime SET time1='$time', total='$total' WHERE id=$lastId");

//         if ($status != 'logout') {
//             // Insert a new active or break status in ttime

//             $result = mysqli_query($db, "INSERT INTO ttime (username, status, tdate, time) VALUES ('$username', '$status', '$tdate', '$time')");
//             echo "<script> window.location='user-dashboard.php';</script>";
//         } else {

//             // Calculate total active and break times
//             $get = mysqli_query($db, "SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(total))) AS atol FROM ttime WHERE username='$username' AND status = 'active'");
//             $row = mysqli_fetch_array($get);
//             $set = $row['atol'];

//             $get1 = mysqli_query($db, "SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(total))) AS btol FROM ttime WHERE username='$username' AND status = 'break'");
//             $row1 = mysqli_fetch_array($get1);
//             $set1 = $row1['btol']; 

//             // Determine the status based on active time
//             $PartTime = true; 

//                         if ($PartTime) {
//                             // Logic for part-time employees
//                             if ($set >= '05:00:00') {
//                                 $status = 'present';
//                             } elseif ($set < '05:00:00' && $set >= '02:00:00') {
//                                 $status = 'halfday';
//                             } else {
//                                 $status = 'absent';
//                             }
//                         } else {
//                             // Logic for full-time employees
//                             if ($set >= '06:00:00') {
//                                 $status = 'fullday';
//                             } elseif ($set < '06:00:00' && $set >= '03:00:00') {
//                                 $status = 'halfday';
//                             } else {
//                                 $status = 'absent';
//                             }
//                         }

//             // Update the att table with logout time and calculated times
//             $result = mysqli_query($db, "UPDATE att SET status='$status', active='$set', break='$set1', logout='$time' WHERE username='$username' AND tdate='$tdate'");
            
//             // Delete the records from ttime for the user on the current date
//             $del = mysqli_query($db, "DELETE FROM ttime WHERE username='$username' AND tdate='$tdate'");
//             echo "<script> window.location='index.php';</script>";
//         }
//     } else {
//         // Insert the first record in ttime for the session
//         $result = mysqli_query($db, "INSERT INTO ttime (username, status, tdate, time) VALUES ('$username', '$status', '$tdate', '$time')");
//         echo "<script> window.location='user-dashboard.php';</script>";
//     }
// }
?>

<?php
// include "connect.php";

// if(isset($_POST['status']))
// {
//     $username = $_POST['username'];
//     $status = $_POST['status'];
//     $tdate = $_POST['tdate'];
//     $time= $_POST['time'];
    
//     $sql = mysqli_query($db, "SELECT id,time FROM ttime WHERE username='$user' ORDER BY id DESC LIMIT 1");
//     if ($sql->num_rows > 0) {
//         // Fetch the last ID
//         $row = $sql->fetch_assoc();
//         $lastId = $row["id"];
//         $ot=$row["time"];

//         // Convert both times to timestamps
//         $otTimestamp =new DateTime($ot);
//         $newTimestamp =new DateTime($time);

//         $tot=$otTimestamp->diff($newTimestamp);

//         $total = $tot->format('%h:%i:00'); 
    
//         $update = mysqli_query($db,"UPDATE ttime SET time1='$time', total='$total' WHERE id=$lastId");

//         if($status != 'logout')
//         {
//         $result = mysqli_query($db,"INSERT INTO ttime (username,status,tdate,time) VALUES ('$username','$status','$tdate','$time')");
//         echo "<script> window.location='user-dashboard.php';</script>";
//         }
//         else
//         {
//             $get = mysqli_query($db, "SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(total))) AS atol FROM ttime WHERE username='$user' AND status = 'active'");
//             $row=mysqli_fetch_array($get);
//             $set=$row['atol'];
//             //echo "$set";

//             $get1 = mysqli_query($db, "SELECT SEC_TO_TIME(SUM(TIME_TO_SEC(total))) AS btol FROM ttime WHERE username='$user' AND status = 'break'");
//             $row1=mysqli_fetch_array($get1);
//             $set1=$row1['btol'];
//             //echo "$set1";

//             if($set >= '06:00:00') {
// 		     $status = 'fullday';
// 		  } elseif($set < '06:00:00' && $set >= '03:00:00') {
// 		     $status = 'halfday';
// 		  } else {
// 		     $status = 'absent';
// 		  }
// 		  	$result = mysqli_query($db, "UPDATE att SET username='$username' ,tdate='$tdate', status='$status', active='$set', break='$set1' WHERE username='$username' AND tdate='$tdate'");
//             //$result = mysqli_query($db,"INSERT INTO att (username,tdate,status,active,break) VALUES ('$username','$tdate','$status','$set','$set1')");
//             $del = mysqli_query($db, "DELETE FROM ttime WHERE username='$user' AND tdate='$tdate'");
//             echo "<script> window.location='index.php';</script>";
//         }

//     } 

//     else{
//         $result = mysqli_query($db,"INSERT INTO ttime (username,status,tdate,time) VALUES ('$username','$status','$tdate','$time')");

//         echo "<script> window.location='user-dashboard.php';</script>";
//     }   
// }   

?>    

<script>
        // JavaScript to update the time in real-time
        function updateTime() {
            const timeInput = document.getElementById('current-time');
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const currentTime = ${hours}:${minutes}:${seconds};
            timeInput.value = currentTime;
        }

        // Update the time every second
        setInterval(updateTime, 1000);

        // Initialize the time when the page loads
        updateTime();
    </script>

<script>
        // JavaScript to update the time in real-time
        function updateTime() {
            const timeInput = document.getElementById('current-time1');
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const currentTime = ${hours}:${minutes}:${seconds};
            timeInput.value = currentTime;
        }

        // Update the time every second
        setInterval(updateTime, 1000);

        // Initialize the time when the page loads
        updateTime();
    </script>

<script>
        // JavaScript to update the time in real-time
        function updateTime() {
            const timeInput = document.getElementById('current-time2');
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const currentTime = ${hours}:${minutes}:${seconds};
            timeInput.value = currentTime;
        }

        // Update the time every second
        setInterval(updateTime, 1000);

        // Initialize the time when the page loads
        updateTime();
    </script> 

<script>
        // JavaScript to update the time in real-time
        function updateTime() {
            const timeInput = document.getElementById('current-time3');
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const currentTime = ${hours}:${minutes}:${seconds};
            timeInput.value = currentTime;
        }

        // Update the time every second
        setInterval(updateTime, 1000);

        // Initialize the time when the page loads
        updateTime();
    </script>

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

		<script>
		  // JavaScript to set the inputs to the current date and time
		  document.addEventListener('DOMContentLoaded', function() {
		    const now = new Date();
		    const today = now.toISOString().substring(0, 10);
		    const time = now.toTimeString().substring(0, 5);

		    document.getElementById('current-date1').value = today;
		    document.getElementById('current-time1').value = time;
		  });
		</script>

        <script>
		  // JavaScript to set the inputs to the current date and time
		  document.addEventListener('DOMContentLoaded', function() {
		    const now = new Date();
		    const today = now.toISOString().substring(0, 10);
		    const time = now.toTimeString().substring(0, 5);

		    document.getElementById('current-date2').value = today;
		    document.getElementById('current-time2').value = time;
		  });
		</script>  

<script>
		  // JavaScript to set the inputs to the current date and time
		  document.addEventListener('DOMContentLoaded', function() {
		    const now = new Date();
		    const today = now.toISOString().substring(0, 10);
		    const time = now.toTimeString().substring(0, 5);

		    document.getElementById('current-date3').value = today;
		    document.getElementById('current-time3').value = time;
		  });
		</script>

<script>
    let timerInterval;

    // Function to show the popup
    function showPopup() {
        document.getElementById('break').style.display = 'flex';
    }

    // Function to close the popup
    function closePopup() {
        document.getElementById('break').style.display = 'none';
    }

    // Function to start the timer
    function startTimer() {
        let startTime;

        // Check if status has changed
        const currentStatus = document.getElementById("status").value;
        const savedStatus = localStorage.getItem("status");

        if (savedStatus !== currentStatus) {
            // Status has changed, reset the timer
            startTime = Date.now();
            localStorage.setItem("startTime", startTime);
            localStorage.setItem("status", currentStatus);
        } else {
            // Status has not changed, continue with the previous start time
            if (localStorage.getItem("startTime")) {
                startTime = parseInt(localStorage.getItem("startTime"));
            } else {
                startTime = Date.now();
                localStorage.setItem("startTime", startTime);
            }
        }

        // Clear any existing timer
        clearInterval(timerInterval);

        // Start the interval to update the timer
        timerInterval = setInterval(function() {
            let elapsedTime = Date.now() - startTime;

            let hours = Math.floor(elapsedTime / (1000 * 60 * 60));
            let minutes = Math.floor((elapsedTime % (1000 * 60 * 60)) / (1000 * 60));
            let seconds = Math.floor((elapsedTime % (1000 * 60)) / 1000);

            hours = (hours < 10) ? "0" + hours : hours;
            minutes = (minutes < 10) ? "0" + minutes : minutes;
            seconds = (seconds < 10) ? "0" + seconds : seconds;

            document.getElementById("timer").textContent = hours + ":" + minutes + ":" + seconds;
        }, 1000);
    }

    // Function to handle status change
    function statusChanged() {
        // When the status changes, reset the timer and update local storage
        localStorage.removeItem("startTime"); // Remove previous start time
        startTimer(); // Restart the timer
    }

    // Function to handle page load events
    window.onload = function() {
        // Show the popup automatically when the page loads
        showPopup();

        // Set the initial status from localStorage if it exists
        const savedStatus = localStorage.getItem("status");
        const currentStatus = document.getElementById("status").value;

        if (savedStatus && savedStatus !== currentStatus) {
            // Status in localStorage is different from the database, so reset the timer
            statusChanged();
        } else {
            // No status change detected, so start the timer without resetting
            localStorage.setItem("status", currentStatus);
            startTimer();
        }
    };

    // Check status immediately after setting it from the backend
    document.addEventListener('DOMContentLoaded', function () {
        const savedStatus = localStorage.getItem("status");
        const currentStatus = document.getElementById("status").value;

        if (savedStatus !== currentStatus) {
            statusChanged();
        } else {
            startTimer();
        }
    });

    // Add an event listener to the status input field
    document.getElementById("status").addEventListener("input", statusChanged);
</script>

		<script>setTimeout(function(){location.reload();},60000);</script>