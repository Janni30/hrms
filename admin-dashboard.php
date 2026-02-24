<?php
    session_start();
?>

<?php
    $admin=$_SESSION["user"];
?>

<?php
if($admin == 'admin')
{
?>
<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark"  data-sidebar-size="lg" data-sidebar-image="none">

<head>
	<title>Dashboard - HRMS admin </title>
	<?php
	include "head.php";
	?>
</head> 

<style> 
.btn-no-border {
  border: none;
  background: transparent;
  padding: 0;
  box-shadow: none;
  cursor: pointer;
}

.btn-no-border:focus {
  outline: none;
  box-shadow: none;
}
	</style>
	
    <body>
	<!-- Main Wrapper -->
        <div class="main-wrapper">
		
		<!-- Header -->
            <?php
            $page = 'home';
            include "header.php";
            ?>
		<!-- /Header -->
			
		<!-- Sidebar -->
		  <?php
		  include "nav.php";
		  ?>
		<!-- /Sidebar -->
			
			
			<!-- Page Wrapper -->
            <div class="page-wrapper">
			
				<!-- Page Content -->
                <div class="content container-fluid">
				
					<!-- Page Header -->
					<div class="page-header">
						<div class="row">
							<div class="col-sm-12">
								<h3 class="page-title">Welcome Admin!</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item active">Dashboard</li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /Page Header -->
				
					<div class="row">
						<div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
							<div class="card dash-widget">
								<div class="card-body">
									<span class="dash-widget-icon"><i class="fa-solid fa-cubes"></i></span>
									<div class="dash-widget-info">
									<?php
										$sql = "SELECT COUNT(*) as taskname FROM task";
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
										<span>Projects</span>
									</div>
								</div>
							</div>
						</div> 

<div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
    <div class="card dash-widget">
        <div class="card-body">
            <span class="dash-widget-icon"><i class="fa-solid fa-check"></i></span>
            <div class="dash-widget-info">

                <?php
                // Query to get the list of present users for today
                $sql = mysqli_query($db, "SELECT * FROM att WHERE status='Present' AND DATE(tdate)=CURDATE()");
                $tp = mysqli_num_rows($sql); 

                $usernames = [];
                if ($tp > 0) {
                    while ($row = mysqli_fetch_assoc($sql)) {
                        $username = $row['username'];
                        
                        $row1 = mysqli_query($db, "SELECT name FROM employee WHERE eid='$username'");
                        if (mysqli_num_rows($row1) > 0) {
                            while ($row2 = mysqli_fetch_assoc($row1)) {
                                $usernames[] = $row2['name'];
                            }
                        }
                    }
                }

                // Create a string of <li> elements for JavaScript
                $usernamesListItems = '';
                foreach ($usernames as $name) {
                    $usernamesListItems .= '<li>' . htmlspecialchars($name) . '</li>';
                }
                ?>

                <h3><?php echo $tp; ?> <span></span></h3>
                <!-- Make the 'Present' text clickable and pass the list items -->
                <span id="present-alert" onclick="showPresentEmployees('<?php echo addslashes($usernamesListItems); ?>')">Present</span>
            </div>
        </div>
    </div>
</div>


<script>
    function showPresentEmployees(listItems) {
        // Get the modal and list elements
        var modal = new bootstrap.Modal(document.getElementById('presentEmployeesModal'));
        var list = document.getElementById('presentEmployeesList');
        
        // Set the inner HTML of the list
        list.innerHTML = listItems;

        // Show the modal
        modal.show();
    }
</script>

						<div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
							<div class="card dash-widget">
								<div class="card-body">
									<span class="dash-widget-icon"><i class="fa-solid fa-xmark"></i></span>
									<div class="dash-widget-info">
										
										<?php
                               	$sql = mysqli_query($db, "SELECT * FROM att WHERE status='Absent' AND DATE(tdate)=CURDATE()");
								$sp = mysqli_num_rows($sql);
                                               ?>

                                     <h3><?php echo $sp; ?> <span></span></h3>
										<span>Absent</span>
									</div>
								</div>
							</div>
						</div> 

						<div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
							<div class="card dash-widget">
								<div class="card-body">
									<span class="dash-widget-icon"><i class="fa-solid fa-user"></i></span>
									<div class="dash-widget-info">
									<?php
										$sql = "SELECT COUNT(*) as eid FROM employee";
										$result = $db->query($sql);

										if ($result->num_rows > 0) {
											// Output data of each row
											while($row = $result->fetch_assoc()) {
												$eid = $row['eid'];
											}
										} else {
											$eid = 0;
										}

                                        ?>
				                        <h3><?php echo $eid; ?></h3>
										
										<span>Employees</span>
										

									</div>
								</div>
							</div>
						</div>
					</div>
					
                  <script>
        document.addEventListener('DOMContentLoaded', function() {
        var presentWidget = document.getElementById('present-widget');
        
        presentWidget.addEventListener('click', function() {
            var presentCount = presentWidget.getAttribute('data-present');
            alert('Number of users present today: ' + presentCount);
        });
    });
</script>
					      
					<div class="row">
						<div class="col-md-3">	
						</div>
						<div class="col-md-6 text-center">
							<div class="card dash-widget">
								<div class="card-body">
									<div class="dash-widget-info">

										<?php
                                        $af=mysqli_query($db,"SELECT total FROM funds ORDER BY id DESC LIMIT 1");
                                        $afs = $af->fetch_assoc();
                                        $ff = $afs["total"];
                                        ?>
                                          <h3 class="card-title text-center"  style="font-family: Georgia, 'Times New Roman', Times, serif;">Available Balance</h3>
                                          <h1 class="text-center" style="color:orange; font-size: 50px; margin-top: -10px; font-weight: bold;font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;">  <?php echo "$ff"; ?></h1>
										  
									</div>
								</div>
							</div>
						</div>
						
						<div class="col-md-3">
						</div>
					</div>
					
					<div class="row">
						<div class="col-md-12">
							<div class="row">
								<div class="col-md-6 text-center">
									<div class="card">
										<div class="card-body">
											
											<?php
											$cmd1=mysqli_query($db,"SELECT SUM(cstatus) as cmtol1 FROM funds WHERE MONTH(cdate)=MONTH(CURDATE()) AND YEAR(cdate)=YEAR(CURDATE())");
											$cmd11=mysqli_fetch_array($cmd1);
											$fcmd1=$cmd11['cmtol1'];

                                            $ct=mysqli_query($db,"SELECT SUM(cstatus) as ctol FROM funds");
                                    		$ct1=mysqli_fetch_array($ct);
                                    		$fct=$ct1['ctol'];
                                            ?>
                                             <br>
											<h3 class="card-title" style="font-family: Georgia, 'Times New Roman', Times, serif;">Total Expenses Received</h3>
											<h1 style="color:orange; font-size: 30px; margin-top: -20px; font-weight: bold;font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;" ><?php echo "$fcmd1";?>/<?php echo "$fct"; ?></h1>

										</div>
									</div>
								</div>
								<div class="col-md-6 text-center">
									<div class="card">
										<div class="card-body">
										<?php

										$cmd=mysqli_query($db,"SELECT SUM(dstatus) as cmtol FROM funds WHERE MONTH(cdate)=MONTH(CURDATE()) AND YEAR(cdate)=YEAR(CURDATE())");
                                        $cmd1=mysqli_fetch_array($cmd);
                                        $fcmd=$cmd1['cmtol'];

                                        $dt=mysqli_query($db,"SELECT SUM(dstatus) as dtol FROM funds");
                                        $dt1=mysqli_fetch_array($dt);
                                        $fdt=$dt1['dtol'];
                                        ?>
										<br>
											<h3 class="card-title" style="font-family: Georgia, 'Times New Roman', Times, serif;" >Total Expenses Spend</h3>
											<h1 style="color:orange; font-size: 28px; margin-top: -20px; font-weight: bold; font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;"><?php echo "$fcmd";?>/<?php echo "$fdt"; ?></h1>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div> 

					<!-- Bootstrap Modal -->
<div class="modal fade" id="presentEmployeesModal" tabindex="-1" aria-labelledby="presentEmployeesModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="presentEmployeesModalLabel">Present Employees</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <ul id="presentEmployeesList">
          <!-- Employee names will be injected here -->
        </ul>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>	
					<!-- Statistics Widget -->
					
            </div>
			<!-- /Page Wrapper -->
   
			
        </div>
		<!-- /Main Wrapper -->
		

		<!-- jQuery -->
       <script data-cfasync="false" src="../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="assets/js/jquery-3.7.1.min.js"></script>
		
		<!-- Bootstrap Core JS -->
        <script src="assets/js/bootstrap.bundle.min.js"></script>
		
		<!-- Slimscroll JS -->
		<script src="assets/js/jquery.slimscroll.min.js"></script>
		
		<!-- Chart JS -->
		<script src="assets/plugins/morris/morris.min.js"></script>
		<script src="assets/plugins/raphael/raphael.min.js"></script>
		<script src="assets/js/chart.js"></script>
		<script src="assets/js/greedynav.js"></script>

		 <!-- Theme Settings JS -->
		<script src="assets/js/layout.js"></script>
		<script src="assets/js/theme-settings.js"></script>

		<!-- Custom JS -->
		<script src="assets/js/app.js"></script>
		
    </body>
</html>
<?php
}

else{
  header ("location:index.php");  
}

?>