	<?php
          session_start();
         ?>

        <?php
           $leid=$_SESSION["user"];
        ?>

		
	
    </head>
    <body>

		<!-- Main Wrapper -->
        	<!-- Page Wrapper -->
		
		<?php
		 include "head.php";
		?>
		<?php
		include "nav1.php";
		?>
		<?php
		  include "h1.php";
		 ?>
            <div class="page-wrapper">
			
				<!-- Page Content -->
                <div class="content container-fluid">
				
					<!-- Page Header -->
					<div class="page-header">
						<div class="row">
						<?php
                           $query = mysqli_query($db, "SELECT * FROM employee WHERE eid='$leid'");
                           while ($rows = mysqli_fetch_assoc($query)){
                         ?>
							<div class="col-sm-12">
								<h3 class="page-title">Welcome!</h3>
								<h1 class="project-title"><?php echo $rows['name']; ?></h1>
								
							</div>
							<?php
	                        }
	                       ?>
						</div>
					</div>
					<!-- /Page Header -->
					
					<!-- Content Starts -->
				
                   <div class="row">
						<div class="col-md-6 col-sm-6 col-lg-6 col-xl-4">
							<div class="card dash-widget">
								<div class="card-body">
									<span class="dash-widget-icon"><i class="fa-solid fa-cubes"></i></span>
									<div class="dash-widget-info">
									<?php
										$sql = "SELECT COUNT(*) as taskname FROM task WHERE eid='$leid' ";
										$result = $db->query($sql);

										if ($result->num_rows > 0) {
											// Output data of each row
											while($row = $result->fetch_assoc()) {
												$taskname = $row['taskname'];
											}
										} else {
											$taskname = 0;
										}

                                        ?>
				                        <h3><?php echo $taskname; ?></h3>
										<a href="user-profile.php"><span>Projects</span></a>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-6 col-sm-6 col-lg-6 col-xl-4">
							<div class="card dash-widget">
								<div class="card-body">
									<span class="dash-widget-icon"><i class="fa-solid fa-right-from-bracket"></i></span>
									<div class="dash-widget-info"> 
									<?php
										$sql = "SELECT COUNT(*) as ltype FROM leaves WHERE eid='$leid' ";
										$result1 = $db->query($sql);

										if ($result1->num_rows > 0) {
											// Output data of each row
											while($row = $result1->fetch_assoc()) {
												$ltype = $row['ltype'];
											}
										} else {
											$ltype = 0;
										}

                                        ?>
				                        <h3><?php echo $ltype; ?></h3>
					
										
										<a href="user-leaves.php"><span>Leave</span></a>
									</div>
								</div>
							</div>
						</div> 

						<div class="col-md-6 col-sm-6 col-lg-6 col-xl-4">
							<div class="card dash-widget">
								<div class="card-body">
									<span class="dash-widget-icon"><i class="fa-regular fa-gem"></i></span>
									<div class="dash-widget-info"> 

									<?php
										$sql = "SELECT COUNT(*) as fname FROM holiday";
										$result2 = $db->query($sql);

										if ($result2->num_rows > 0) {
											// Output data of each row
											while($row = $result2->fetch_assoc()) {
												$fname = $row['fname'];
											}
										} else {
											$fname = 0;
										}

                                        ?> 

                                   <h3><?php echo $fname; ?></h3>

									    <a href="user-holiday.php"><span>Holiday</span></a>
									</div>
								</div>
							</div>
						</div>
						
					</div>

					<div class="row staff-grid-row">
						<?php
							$data = mysqli_query($db,"SELECT * FROM employee WHERE eid='$leid'");
							while ($row = mysqli_fetch_assoc($data)) {
						?>
						<div class="col-md-4 col-sm-6 col-12 col-lg-4 col-xl-12">
							<div class="profile-widget">
								<div class="profile-img">
									<a onclick="location.href='user-profile.php?eid=<?php echo $row['eid'];?>'" class="avatar"><img src="assets/eimg/<?php echo $row['file_name'];?>" alt="User Image"></a>
								</div>
								<div class="dropdown profile-action">
										<div class="dropdown-menu dropdown-menu-right">
                                        <a class="dropdown-item" href="user-profile.php" <?php echo $row['eid'];?> data-bs-toggle="modal" ><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                         </div>
						            </div>
							<h4 class="user-name m-t-10 mb-0 text-ellipsis"><a href="user-dashboard.php"><?php echo $row['name'];?></a></h4>
								<a href="user-dashboard.php"><div class="small text-muted"><?php echo $row['emp_dest'];?></div></a>
								<a href="user-dashboard.php"><div style="color:#ff9b44"><?php echo $row['eid'];?></div></a>
							</div>
						</div>
						<?php
							}
						?>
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
				 
					<!-- /Content End -->
					
                </div>
				<!-- /Page Content -->
				
            </div>
			<!-- /Page Wrapper -->
			
        </div>
		<!-- /Main Wrapper -->
		

		<!-- jQuery -->
       <script src="assets/js/jquery-3.7.1.min.js"></script>
		
		<!-- Bootstrap Core JS -->
        <script src="assets/js/bootstrap.bundle.min.js"></script>
		
		<!-- Slimscroll JS -->
		<script src="assets/js/jquery.slimscroll.min.js"></script>
		
		<!-- Chart JS -->
		<script src="assets/js/Chart.min.js"></script>
		<script src="assets/js/line-chart.js"></script>
		
		 <!-- Theme Settings JS -->
		<script src="assets/js/layout.js"></script>
		<script src="assets/js/theme-settings.js"></script>
		<script src="assets/js/greedynav.js"></script>
		<!-- Custom JS -->
		<script src="assets/js/app.js"></script>
		
    </body>
</html>