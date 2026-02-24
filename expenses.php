<?php
include "connect.php";
?>

<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none">

<head>
    <title>Expenses - BlackStone HRM</title>
		
	<?php
	include "head.php";
	?>	
		 
    </head>
    <body>
		<!-- Main Wrapper -->
        <div class="main-wrapper">
		
		<!-- Header -->
            <?php
            	$page='expence';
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
								<h3 class="page-title">Expenses</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="admin-dashboard.php">Dashboard</a></li>
									<li class="breadcrumb-item active">Expenses</li>
								</ul>
							</div>
							<div class="col-auto float-end ms-auto">
								<a href="#" class="btn add-btn" data-bs-toggle="modal" data-bs-target="#add_expense"><i class="fa-solid fa-plus"></i> Add Expense</a>
							</div>
						</div>
					</div>
					<!-- /Page Header -->
					
					<!-- Search Filter -->
					<div class="row filter-row">
						
						<div class="col-sm-6 col-md-3 col-lg-3 col-xl-2 col-12"> 
						<label>From</label> 
							<div class="input-block mb-3 form-focus">
								<div>
									<input class="form-control floating" type="date" id="from">
								</div>
							</div>
						</div>
						<div class="col-sm-6 col-md-3 col-lg-3 col-xl-2 col-12">
						<label>To</label>   
							<div class="input-block mb-3 form-focus">
								<div>
									<input class="form-control floating" type="date" id="to">
								</div>
							</div>
						</div>
						   
           </div>
					<!-- /Search Filter -->
					
					<div class="row">
						<div class="col-md-12">
							<div class="table-responsive">
								<table class="table table-striped custom-table mb-0" id="filter">
									<thead>
										<tr>
											<th>#</th>
											<th>Item</th>
											<th>Purchase Date</th>
											<th>Purchased By</th>
											<th>Amount</th>
											<th>Paid By</th>
											<th class="text-end">Actions</th>
										</tr>
									</thead>

									<?php
									$i=1;
									$jet=mysqli_query($db,"SELECT * FROM expence ORDER BY id DESC");
   									while($row = mysqli_fetch_array($jet)){
   									?>

									<tbody>
										<tr>
											<td><?php echo $i++; ?></td>
											<td>
												<strong><?php echo $row['item'];?></strong>
											</td>
											<td><?php echo $row['pdate'];?></td>
											<td>
												<h2 class="table-avatar">
													<?php echo $row['pby'];?>
												</h2>
											</td>
											<td><?php echo $row['amt'];?></td>
											<td><?php echo $row['paidby'];?></td>
											<td class="text-end">
												<div class="dropdown dropdown-action">
													<a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
													<div class="dropdown-menu dropdown-menu-right">
														<a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#edit_expense<?php echo $row['id'];?>"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
														<a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#delete_expense<?php echo $row['id'];?>"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</a>
													</div>
												</div>
											</td>
										</tr>
									</tbody>

			<!-- Edit Expense Modal -->
				<div id="edit_expense<?php echo $row['id'];?>" class="modal custom-modal fade" role="dialog">
					<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Edit Expense</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">
								<form method="POST" action="eupdate.php?id=<?php echo $row['id']; ?>">
									<div class="row">
										<div class="col-md-6">
											<input type="hidden" name="id" value="<?php echo $row['id']; ?>" readonly>
											<div class="input-block mb-3">
												<label class="col-form-label">Item Name</label>
												<input class="form-control" type="text" name="item" value="<?php echo $row['item']; ?>">
											</div>
										</div>
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Purchase Date</label>
												<div><input class="form-control" type="date" name="pdate" value="<?php echo $row['pdate']; ?>"></div>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Purchased By </label>
												<input class="form-control" type="text" name="pby" value="<?php echo $row['pby']; ?>">
											</div>
										</div>
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Amount</label>
												<input placeholder="₹1000" class="form-control" type="text" name="amt" value="<?php echo $row['amt']; ?>">
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Paid By</label>
												<select class="form-control" name="paidby">
													<option value="<?php echo $row['paidby']; ?>"><?php echo $row['paidby']; ?></option>
													<option value="Cash">Cash</option>
													<option value="Cheque">Cheque</option>
													<option value="UPI">UPI</option>
												</select>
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
				<!-- /Edit Expense Modal -->

				<!-- Delete Expense Modal -->
				<div class="modal custom-modal fade" id="delete_expense<?php echo $row['id'];?>" role="dialog">
					<div class="modal-dialog modal-dialog-centered">
						<div class="modal-content">
							<div class="modal-body">
								<div class="form-header">
									<h3>Delete Expense</h3>
									<p>Are you sure want to delete?</p>
								</div>
								<div class="modal-btn delete-action">
									<div class="row">
										<div class="col-6">
											<a href="edelete.php?id=<?php echo $row['id'];?>" class="btn btn-primary continue-btn">Delete</a>
										</div>
										<div class="col-6">
											<a href="javascript:void(0);" data-bs-dismiss="modal" class="btn btn-primary cancel-btn">Cancel</a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- Delete Expense Modal -->

									<?php
									}
									?>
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

								if(isset($_POST['submit']))
								 {
								   	$item=$_POST['item'];
								   	$pdate=$_POST['pdate'];
								   	$pby=$_POST['pby'];
								   	$amt=$_POST['amt'];
								   	$paidby=$_POST['paidby'];
								   	$type=$_POST['type'];

								   	$get=mysqli_query($db,"INSERT INTO expence (item, pdate, pby, amt, paidby, type) VALUES('$item', '$pdate', '$pby', '$amt', '$paidby','$type')");

								   	$cdate = $_POST['pdate'];
								   	$item=$_POST['item'];
								   	$status = 'dstatus';
                    $dstatus = $_POST['amt'];

								   	$res = mysqli_query($db, "SELECT total FROM funds ORDER BY id DESC LIMIT 1");

                    if ($res->num_rows > 0) {
                    // Fetch the last ID
                      $roww = $res->fetch_assoc();
                      $lastId = $roww["total"];

                      // Increment the last ID by one
                      $newId = $lastId - $dstatus;
                    }

                    $total = $newId;

								   	$get=mysqli_query($db,"INSERT INTO funds (cdate, item, status, dstatus, total) VALUES('$cdate', '$item', '$status', '$dstatus', '$total')");
								   	echo "<script> window.location='expenses.php';</script>";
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
												<label class="col-form-label">Purchased By </label>
												<input class="form-control" type="text" name="pby">
											</div>
										</div>
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Amount</label>
												<input placeholder="₹1000" class="form-control" type="text" name="amt">
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Paid By</label>
												<select class="form-control" name="paidby">
													<option disabled selected>-- Select Option --</option>
													<option value="Cash">Cash</option>
													<option value="Cheque">Cheque</option>
													<option value="UPI">UPI</option>
												</select>
												<input class="form-control" type="hidden" name="type" value="expenses">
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
				<!-- /Add Expense Modal -->
				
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