<?php
include "connect.php";
?>

<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none">

<head>
    <title>Provided Fund - BlackStone HRM</title>
		
	<?php
	include "head.php";
	?>	


		 
    </head>
    <body>
		<!-- Main Wrapper -->
        <div class="main-wrapper">
		
		<!-- Header -->
            <?php
            	$page='fund';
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
						<div class="row align-items-center">
							<div class="col">
								<h3 class="page-title">Sample</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="admin-dashboard.php">Dashboard</a></li>
									<li class="breadcrumb-item active">Sample</li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /Page Header -->
					
					<div class="row">
						<div class="col-md-12">
							<div class="table-responsive">
								
								<table class="table table-striped custom-table mb-0" id="filter">
									<thead>
										<tr>
											<th>#</th>
											<th>Employee name</th>
											<?php

											$get = mysqli_query($db,"SELECT name FROM att1");
											$afs = $get->fetch_assoc();
                    	$row1s = $afs["name"];


										$j=1;
										$jet1=mysqli_query($db,"SELECT * FROM att WHERE name='$row1s'");
   									while($row1 = mysqli_fetch_array($jet1)){
   									?>
											<th><?php echo $j++;		 ?></th>	
										<?php
										}
										?>
										</tr>
									</thead>

									<tbody>
										<?php
										$i=1;
										$jet=mysqli_query($db,"SELECT * FROM att1");
   									while($row = mysqli_fetch_array($jet)){
   									?>
										<tr>
											<th><?php echo $i++ ?></th>
											<td>
												<strong><?php echo $row['name'];?></strong>
											</td>

											<?php

											$get1 = mysqli_query($db,"SELECT name FROM att1");
											$afs1 = $get1->fetch_assoc();
                    	$row1ss = $afs1["name"];


										$jet1=mysqli_query($db,"SELECT * FROM att WHERE name='$row1ss'");
   									while($row1 = mysqli_fetch_array($jet1)){
   									?>

											<td><?php echo $row1['intime'];?></td>
											<?php
										}
										?>
										</tr>
										<?php
										}
										?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
         </div>
				<!-- /Page Content -->

				<script>
				document.getElementById('from').addEventListener('change', filterTable);
				document.getElementById('to').addEventListener('change', filterTable);

				function filterTable() {
				  var from = document.getElementById('from').value;
				  var to = document.getElementById('to').value;
				  var filterTable = document.getElementById('filter');
				  var tr = filterTable.getElementsByTagName("tr");

				  // Loop through all table rows, and hide those who don't match the search query
				  for (var i = 1; i < tr.length; i++) { // Start from 1 to skip header row
				    var td = tr[i].getElementsByTagName("td")[2]; // Assuming the date is in the third column
				    if (td) {
				      var tdDate = td.textContent || td.innerText;
				      if (tdDate >= from && tdDate <= to || from === "" || to === "") {
				        tr[i].style.display = "";
				      } else {
				        tr[i].style.display = "none";
				      }
				    }       
				  }
				}
				</script>

				<!-- Add Expense Modal -->
				<div id="add_expense" class="modal custom-modal fade" role="dialog">
					<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Add Expense</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">
								<?php

									if(isset($_POST['submit1']))
								 		{
								 		$cdate = $_POST['pdate'];
								   	$item=$_POST['item'];
								   	$status = 'dstatus';
                    $dstatus = $_POST['amt'];

                    $res1 = mysqli_query($db, "SELECT total FROM funds ORDER BY id DESC LIMIT 1");

                    if ($res1->num_rows > 0) {
                    // Fetch the last ID
                      $roww = $res1->fetch_assoc();
                      $lastId = $roww["total"];

                      // Increment the last ID by one
                      $newId = $lastId - $dstatus;
                    }

                    $total = $newId;

								   	$get=mysqli_query($db,"INSERT INTO funds (cdate, item, status, dstatus, total) VALUES('$cdate', '$item', '$status', '$dstatus', '$total')");
								   	echo "<script> window.location='provided-fund.php';</script>";
								 }

								?>
								<form method="POST">
									<div class="row">
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Item Name</label>
												<input class="form-control" type="text" name="item">
											</div>
										</div>
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Purchase Date</label>
												<div><input class="form-control" type="date" name="pdate"></div>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Amount</label>
												<input placeholder="₹1000" class="form-control" type="text" name="amt">
											</div>
										</div>
										<div class="col-md-6">
											<div class="submit-section mb-3">
												<button class="btn btn-primary submit-btn" type="submit" name="submit1">Submit</button>
											</div>
										</div>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
				<!-- /Add Expense Modal -->
				
				<!-- Add Fund Modal -->
				<div id="add_fund" class="modal custom-modal fade" role="dialog">
					<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Add Fund</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">
								<?php

								if(isset($_POST['submit']))
								 {					
								 		$cdate=$_POST['cdate'];
								 		$status='cstatus';
								   	$cstatus=$_POST['cstatus'];

								   	$res = mysqli_query($db, "SELECT total FROM funds ORDER BY id DESC LIMIT 1");

                    if ($res->num_rows > 0) {
                    // Fetch the last ID
                      $roww = $res->fetch_assoc();
                      $lastId = $roww["total"];

                      // Increment the last ID by one
                      $newId = $lastId + $cstatus;
                    }
                    else
                    {
                    	$newId = $_POST['cstatus'];
                    }

                    $total = $newId;

								   	$get=mysqli_query($db,"INSERT INTO funds (cdate, status, cstatus, total) VALUES('$cdate', '$status', '$cstatus', '$total')");
								   	echo "<script> window.location='provided-fund.php';</script>";
								 }

								?>
								<form method="POST">
									<div class="row">
										<div class="col-md-6">
											<div class="input-block">
												<label class="col-form-label">Enter Amount</label>
												<input class="form-control" type="date" id="currentDateInput" name="cdate" readonly style="display: none;">
												<input class="form-control" type="text" name="cstatus">
											</div>
										</div>
										<div class="col-md-6">
											<div class="submit-section mb-3">
												<button class="btn btn-primary submit-btn" type="submit" name="submit">Submit</button>
											</div>
										</div>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
				<!-- /Add Fund Modal -->


				<script>
					document.addEventListener('DOMContentLoaded', (event) => {
    // Get the current date
    const now = new Date();
    const year = now.getFullYear();
    let month = now.getMonth() + 1; // getMonth() returns month from 0 to 11
    let day = now.getDate();

    // Format the month and day with leading zeros if necessary
    month = month < 10 ? '0' + month : month;
    day = day < 10 ? '0' + day : day;

    // Format the date in yyyy-mm-dd format
    const currentDate = `${year}-${month}-${day}`;

    // Set the input field's value to the current date
    document.getElementById('currentDateInput').value = currentDate;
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
		
		<!-- Select2 JS -->
		<script src="assets/js/select2.min.js"></script>
		
		<!-- Datatable JS -->
		<script src="assets/js/jquery.dataTables.min.js"></script>
		<script src="assets/js/dataTables.bootstrap4.min.js"></script>
		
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