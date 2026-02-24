
<?php
	session_start();
?> 

<?php
    $user=$_SESSION["user"];
?>

<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none">

<head>
    <title>Holidays - BlackStone HRM</title>
	
	<?php

       include 'connect.php';

       if (isset($_POST['clear_holidays'])) {
           $deleteQuery = "DELETE FROM holiday";
           if (mysqli_query($db, $deleteQuery)) {
               echo "<script>alert('All holidays have been deleted successfully.');</script>";
               echo "<script>window.location.href = window.location.href;</script>";
           } else {
                echo "Error: " . mysqli_error($db);
            }
       }
       ?>

	<?php
      include "connect.php";
	  include "head.php";
	?>
   <?php
       $page = 'holidays';
	   include "h1.php";
    ?>
   <?php
     include "nav1.php";
	 ?>

    </head>

   <style>
    .hide-actions .dropdown-toggle {
        display: none; 
    }
   </style>

    <body>
		<!-- Main Wrapper -->
        <div class="main-wrapper">
		
			<!-- Header -->
         
		<!-- /Header -->
			
		<!-- Sidebar -->
		  
		<!-- /Sidebar -->
			
			<!-- Page Wrapper -->
            <div class="page-wrapper">
			
				<!-- Page Content -->
                <div class="content container-fluid">
				
					<!-- Page Header -->
					<div class="page-header">
						<div class="row align-items-center">
							<div class="col">
								<h3 class="page-title">Holidays this Year</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="user-dashboard.php">Dashboard</a></li>
									<li class="breadcrumb-item active">Holidays</li>
								</ul>
							</div>
							<div class="container">
							   <div class="row ">
							   <div class="col-auto float-end ms-auto">
                               </div>
							</div>
							</div>
						</div>
					</div>
<!-- /Page Header -->
<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table table-striped custom-table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Holiday Date</th>
                        <th>Day</th>
                    </tr>
                </thead>
                <?php
                $i = 1;
                $jet = mysqli_query($db, "SELECT * FROM holiday");
                while ($row = mysqli_fetch_array($jet)) {
                   
                    $holidayDate = strtotime($row['fdate']);
                    $today = strtotime(date('Y-m-d'));

                    // If holiday date has passed, add a class to hide actions
                    $actionClass = ($holidayDate < $today) ? 'hide-actions' : '';

                ?>
                    <tbody>
                        <tr class="holiday-upcoming <?php echo $actionClass; ?>">
                            <td><?php echo $i++; ?></td>
                            <td><?php echo $row['fname']; ?></td>
                            <td><?php echo $row['fdate']; ?></td>
                            <td><?php echo $row['day']; ?></td>
                            <td class="text-end">
                                <div class="dropdown dropdown-action">
                                  <div class="dropdown-menu dropdown-menu-right">
                                        <?php if ($holidayDate >= $today) { ?>
                                            <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#edit_holiday<?php echo $row['id'] ?>"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                            <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#delete_holidays<?php echo $row['id'] ?>"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</a>
                                        <?php } ?>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>

                   
                <?php
                }
                ?>
            </table>
        </div>
    </div>
</div>
<!-- /Page Content -->

				<script>
				// Reference to the date input
				var dateInput1 = document.getElementById('dateInput1');

				// Add an event listener to the date input
				dateInput1.addEventListener('change', function() {
				  // Get the selected date
				  var selectedDate1 = new Date(this.value);
				  
				  // Get the day of the week (0 = Sunday, 1 = Monday, ..., 6 = Saturday)
				  var dayOfWeek1 = selectedDate1.getDay();
				  
				  // Array to map day of the week index to day names
				  var daysOfWeek1 = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
				  
				  // Update the second input field with the day of the week
				  document.getElementById('dayOfWeekInput1').value = daysOfWeek1[dayOfWeek1];
				});
				</script>
				
				<!-- Add Holiday Modal -->
				<div class="modal custom-modal fade" id="add_holiday" role="dialog">
					<div class="modal-dialog modal-dialog-centered" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Add Holiday</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">

								<?php
								if(isset($_POST['save']))
								 {
								   	$fname=$_POST['fname'];
								   	$fdate=$_POST['fdate'];
								   	$day=$_POST['day'];

								   	$get=mysqli_query($db,"INSERT INTO holiday (fname,fdate,day) VALUES('$fname','$fdate','$day')");
								   	echo "<script> window.location='holidays.php';</script>";
								 }
								?>

								<form method="POST">
									<div class="input-block mb-3">
										<label class="col-form-label">Holiday Name <span class="text-danger">*</span></label>
										<input class="form-control" type="text" name="fname">
									</div>
									<div class="input-block mb-3">
										<label class="col-form-label">Holiday Date <span class="text-danger">*</span></label>
										<div>
											<input class="form-control" type="date" name="fdate" id="dateInput">
											<input type="hidden" id="dayOfWeekInput" name="day" readonly>
										</div>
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

				<script>
				// Reference to the date input
				var dateInput = document.getElementById('dateInput');

				// Add an event listener to the date input
				dateInput.addEventListener('change', function() {
				  // Get the selected date
				  var selectedDate = new Date(this.value);
				  
				  // Get the day of the week (0 = Sunday, 1 = Monday, ..., 6 = Saturday)
				  var dayOfWeek = selectedDate.getDay();
				  
				  // Array to map day of the week index to day names
				  var daysOfWeek = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
				  
				  // Update the second input field with the day of the week
				  document.getElementById('dayOfWeekInput').value = daysOfWeek[dayOfWeek];
				});
				</script>
				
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