<?php
include "connect.php";
?>

<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none">

<head>
		<title>Attendance - HRMS admin</title>

        <?php include "head.php";
		 ?>

		<style>
        .green-tick {
            color: green;
        }
        .red-tick {
            color: red;
        }
        .yellow-tick {
            color: yellow;
        }
    </style>
		 
    </head>
    <body>
		<!-- Main Wrapper -->
        <div class="main-wrapper">
		
			<!-- Header -->
            <?php include "header.php"; ?>
			<!-- /Header -->
			
			<!-- Sidebar -->

            <?php 
            $page='attendance'; 
            include "nav.php"; 
            ?>
			<!-- Sidebar -->
			
			<!-- Page Wrapper -->
            <div class="page-wrapper">
                <div class="content container-fluid">
				
					<!-- Page Header -->
					<div class="page-header"> 
					<div class="row align-items-center">
						<!-- <div class="row"> -->
							<div class="col">
								<h3 class="page-title">Attendance</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="admin-dashboard.php">Dashboard</a></li>
									<li class="breadcrumb-item active">Attendance</li>
								</ul>
							</div> 
							<div class="col-auto float-end ms-auto">
								<a href="#" class="btn add-btn" data-bs-toggle="modal" data-bs-target="#add_holiday"><i class="fa-solid fa-plus"></i> Add Absence</a>
							</div>
						</div>
					</div>
					<!-- /Page Header --> 

					<!-- Add Attendance Modal -->
				<div class="modal custom-modal fade" id="add_holiday" role="dialog">
					<div class="modal-dialog modal-dialog-centered" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Add Absence</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">

								<?php
								if(isset($_POST['save']))
								 {
								   	$eid=$_POST['eid'];
								   	$absen=$_POST['absen'];
								   	$get=mysqli_query($db,"INSERT INTO absen (eid,absen) VALUES('$eid','$absen')");
								   	$get1 = mysqli_query($db, "INSERT INTO att (username, tdate, status) VALUES ('$eid', CURDATE(), '$absen')");
								   	echo "<script> window.location='attendance.php';</script>";
								 }
								?>
                                <?php 
                          $query =mysqli_query($db,"SELECT * FROM employee");
                          // $result = $db->query($query);
                          if($query->num_rows> 0){
                            $row= mysqli_fetch_all($query, MYSQLI_ASSOC);
                          }
                                   ?>
								<form method="POST">
									<div class="input-block mb-3">
									<label class="col-form-label" class="eid">Select Staff</label>
												<select class="form-control" name="eid">
													<option disabled selected>--SELECT--</option>
													<?php
													foreach ($row as $rows) {
												     ?>
												  <option value="<?php echo $rows['eid']; ?>" ><?php echo $rows['eid']; ?> - <?php echo $rows['name']; ?></option>
						
												  <?php
													}
												  ?> 
													
												</select>
									</div>
									<div class="input-block mb-3">
										<label class="col-form-label"><span class="text-danger"></span></label>
									    <input class="form-control" type="text" name="absen" id="dateInput" value="absent">
									</div>
									<div class="submit-section">
										<button class="btn btn-primary submit-btn" type="submit" name="save">Submit</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
				<!-- /Add Holiday Modal -->

				<?php
include "connect.php";

// Get the current month and year
$currentMonth = date('m');
$currentYear = date('Y');

// Get all dates in the current month
$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $currentYear);

// Fetch users
$usersQuery = "SELECT eid, name FROM employee ORDER BY eid DESC";
$usersResult = $db->query($usersQuery);
?> 

<div class="row">
    <div class="col-lg-12">
        <div class="table-responsive">
            <table class="table table-striped custom-table table-nowrap mb-0">
                <thead>
                    <tr>
                        <th>User</th>
                        <?php for ($day = 1; $day <= $daysInMonth; $day++): ?>
                            <th><?php echo $day; ?></th>
                        <?php endfor; ?>
                        <th>Present</th>
                        <th>Absent</th>
                        <th>Halfday</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($usersResult->num_rows > 0): ?>
                    <?php while($user = mysqli_fetch_array($usersResult)): ?>
                        <tr>
                            <td><?php echo $user['eid']; ?> - <?php echo $user['name']; ?></td>
                            <?php 
                            // Initialize counters
                            $presentCount = 0;
                            $absentCount = 0;
                            $halfdayCount = 0;

                            for ($day = 1; $day <= $daysInMonth; $day++): 
                                $date = $currentYear . '-' . $currentMonth . '-' . str_pad($day, 2, '0', STR_PAD_LEFT);
                                
                                // Check if user_id is a string (assuming it's alphanumeric like 'BS007')
                                $userId = $user['eid'];
                                $userId = is_numeric($userId) ? $userId : "'" . $db->real_escape_string($userId) . "'";

                                $attendanceQuery = "SELECT status FROM att WHERE username = " . $userId . " AND tdate = '" . $date . "'";
                                $attendanceResult = $db->query($attendanceQuery);
                                $status = ($attendanceResult->num_rows > 0) ? $attendanceResult->fetch_assoc()['status'] : '-';

                                // Count the status
                                if ($status == 'fullday' || $status == 'present') {
                                    $presentCount++;
                                    $icon = '<i class="fa fa-check" aria-hidden="true" style="color: green"></i>';
                                } elseif ($status == 'absent') {
                                    $absentCount++;
                                    $icon = '<i class="fa fa-times" aria-hidden="true" style="color: red"></i>';
                                } elseif ($status == 'halfday') {
                                    $halfdayCount++;
                                    $icon = '<i class="fa-regular fa-circle" style="color: blue"></i>';
                                } else {
                                    $icon = '-';
                                }
                            ?> 
                                <td><?php echo $icon; ?></td>
                            <?php endfor; ?>
                            <!-- Display the totals -->
                            <td><?php echo $presentCount; ?></td>
                            <td><?php echo $absentCount; ?></td>
                            <td><?php echo $halfdayCount; ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?php echo $daysInMonth + 4; ?>">No Users Found</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table> 
        </div>
    </div>
</div> 

                                 <!-- Attendance Modal -->
				<div class="modal custom-modal fade" id="attendance_info" role="dialog">
					<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Attendance Info</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">
								<div class="row">
									<div class="col-md-6">
										<div class="card punch-status">
											<div class="card-body">
												<h5 class="card-title">Timesheet <small class="text-muted">11 Mar 2019</small></h5>
												<div class="punch-det">
													<h6>Puch in</h6>
													<p></p>
												</div>
												<div class="punch-info">
													<div class="punch-hours">
														<span>3.45 hrs</span>
													</div>
												</div>
												<div class="punch-det">
													<h6>Punch Out at</h6>
													<p>Wed, 20th Feb 2019 9.00 PM</p>
												</div>
												<div class="statistics">
													<div class="row">
														<div class="col-md-6 col-6 text-center">
															<div class="stats-box">
																<p>Break</p>
																<h6>1.21 hrs</h6>
															</div>
														</div>
														<div class="col-md-6 col-6 text-center">
															<div class="stats-box">
																<p>Overtime</p>
																<h6>3 hrs</h6>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="col-md-6">
										<div class="card recent-activity">
											<div class="card-body">
												<h5 class="card-title">Activity</h5>
												<ul class="res-activity-list">
													<li>
														<p class="mb-0">Punch In at</p>
														<p class="res-activity-time">
															<i class="fa-regular fa-clock"></i>
															10.00 AM.
														</p>
													</li>
													<li>
														<p class="mb-0">Punch Out at</p>
														<p class="res-activity-time">
															<i class="fa-regular fa-clock"></i>
															11.00 AM.
														</p>
													</li>
													<li>
														<p class="mb-0">Punch In at</p>
														<p class="res-activity-time">
															<i class="fa-regular fa-clock"></i>
															11.15 AM.
														</p>
													</li>
													<li>
														<p class="mb-0">Punch Out at</p>
														<p class="res-activity-time">
															<i class="fa-regular fa-clock"></i>
															1.30 PM.
														</p>
													</li>
													<li>
														<p class="mb-0">Punch In at</p>
														<p class="res-activity-time">
															<i class="fa-regular fa-clock"></i>
															2.00 PM.
														</p>
													</li>
													<li>
														<p class="mb-0">Punch Out at</p>
														<p class="res-activity-time">
															<i class="fa-regular fa-clock"></i>
															7.30 PM.
														</p>
													</li>
												</ul>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- /Attendance Modal -->


				<!-- /Page Content -->
				
            </div>
			<!-- Page Wrapper -->
			
        </div>
		<!-- /Main Wrapper -->
		

		<!-- jQuery -->
       <script src="assets/js/jquery-3.7.1.min.js"></script>
		
		<!-- Bootstrap Core JS -->
        <script src="assets/js/bootstrap.bundle.min.js"></script>
		
		<!-- Slimscroll JS -->
		<script src="assets/js/jquery.slimscroll.min.js"></script>
		
		<!-- Select2 JS -->
		<script src="assets/js/select2.min.js"></script>
		
		<!-- Datetimepicker JS -->
		<script src="assets/js/moment.min.js"></script>
		<script src="assets/js/bootstrap-datetimepicker.min.js"></script>
		
		 <!-- Theme Settings JS -->
		<script src="assets/js/layout.js"></script>
		<script src="assets/js/theme-settings.js"></script>
		<script src="assets/js/greedynav.js"></script>
		<!-- Custom JS -->
		<script src="assets/js/app.js"></script>
		
    </body>
</html>