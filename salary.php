<?php
include "connect.php";
?>
<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none">

<head>
    <title>salary - BlackStone HRM</title>

<?php
	include "head.php";
	?>
 

	<body>
		<!-- Main Wrapper -->
        <div class="main-wrapper">
		
			<!-- Header -->
            <?php
            $page = 'salary';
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
								<h3 class="page-title">Employee Salary</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="admin-dashboard.php">Dashboard</a></li>
									<li class="breadcrumb-item active">Salary</li>
								</ul>
							</div>
							<div class="col-auto float-end ms-auto">
								<a href="#" class="btn add-btn" data-bs-toggle="modal" data-bs-target="#add_salary"><i class="fa-solid fa-plus"></i> Add Salary</a>
							</div>
						</div>
					</div>
					<!-- /Page Header -->
					<?php 
                          $query =mysqli_query($db,"SELECT * FROM employee");
                          // $result = $db->query($query);
                          if($query->num_rows> 0){
                            $row= mysqli_fetch_all($query, MYSQLI_ASSOC);
                          }
                      ?>
					
					<div class="row">
						<div class="col-md-12">
							<div class="table-responsive">
								<table class="table table-striped custom-table datatable">
									<thead>
										<tr>
										   <th> ID</th>
											<th>Employee ID</th>
											<th>CTC</th>
											<th>LPA</th>
											<th>Payslip</th>
											<th class="text-end">Action</th>
										</tr>
									</thead>
                                      
									<?php
                $i = 1;
                $jet = mysqli_query($db, "SELECT * FROM salary");
                while ($row = mysqli_fetch_array($jet)) {
              ?>

									<tbody>
										<tr>
										   <td> <?php echo $i++; ?></td>
										   <td> <?php  echo $row['eid'];?></td>
										    <td> <?php echo $row['ctc'];?></td>
											<td><?php echo $row['lpa'];?></td>
											<td><a class="btn btn-sm btn-primary" href="salary-view.html">Generate Slip</a></td>
											<td class="text-end">
												<div class="dropdown dropdown-action">
													<a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
													<div class="dropdown-menu dropdown-menu-right">
													<a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#edit_designation<?php echo $row['id'] ?>"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
													<a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#delete_designation<?php echo $row['id'] ?>"><i class="fa-regular fa-trash-can m-r-5"></i> Delete</a></div>
												</div>
											</td>
										</tr>
									</tbody>

                               <!-- edit -->

				<div id="edit_designation<?php echo $row['id'] ?>" class="modal custom-modal fade" role="dialog">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Salary</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form method="POST" action="supdate.php">
									<input type="hidden" value="<?php echo $row['id'] ?>" name="id">
                                    <div class="input-block mb-3">
                                        <label class="col-form-label">CTC<span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="ctc" value="<?php echo $row['ctc'] ?>">
                                    </div>
                                    <div class="input-block mb-3">
                                        <label class="col-form-label">LPA <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="lpa" value="<?php echo $row['lpa'] ?>">
                                    </div>
                                    <div class="submit-section">
                                        <button class="btn btn-primary submit-btn" name="save">Save</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
    
                                <!-- edit -->

                           <!-- Delete Designation Modal -->

                <div class="modal custom-modal fade" id="delete_designation<?php echo $row['id'] ?>" role="dialog">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-body">
                                <div class="form-header">
                                    <h3>Delete Salary</h3>
                                    <p>Are you sure want to delete?</p>
                                </div>
                                <div class="modal-btn delete-action">
                                    <div class="row">
                                        <div class="col-6">
                                            <a href="sdelete.php?id=<?php echo $row['id'];?>" class="btn btn-primary continue-btn">Delete</a>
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

                <!-- /Delete Designation Modal -->


				<?php
                }
                ?>
								</table>
							</div>
						</div>
					</div>
                </div>

				<!-- /Page Content -->
				
				<?php

				include "connect.php";
								if(isset($_POST['save']))
								 {
								   	
								   	$eid=$_POST['eid'];
								   	$ctc=$_POST['ctc'];
								   	$lpa=$_POST['lpa'];
								   	$get=mysqli_query($db,"INSERT INTO salary (eid,ctc,lpa) VALUES('$eid','$ctc','$lpa')");
								   	echo "<script> window.location='salary.php';</script>";
								 }
								?>


				<!-- Add Salary Modal -->
				<div id="add_salary" class="modal custom-modal fade" role="dialog">
					<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Add Staff Salary</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div> 

							<?php 
                          $query =mysqli_query($db,"SELECT * FROM employee");
                          // $result = $db->query($query);
                          if($query->num_rows> 0){
                            $row= mysqli_fetch_all($query, MYSQLI_ASSOC);
                          }
                                   ?>
							 
							<div class="modal-body">
								<form action="" method="POST">
									<div class="row"> 
										<div class="col-sm-6"> 
											<div class="input-block mb-3">
												<label class="col-form-label" class="eid">Select Staff</label>
												<select class="form-control" name="eid">
													<option disabled selected>--SELECT--</option>
													<?php
													foreach ($row as $rows) {
												     ?>
												  <option value="<?php echo $rows['eid']; ?>" ><?php echo $rows['eid']; ?></option>
						
												  <?php
													}
												  ?> 
													
												</select>
											</div>
										</div>
										
									</div>
									<div class="row"> 
										<div class="col-sm-6"> 
											<h4 class="text-primary">Monthly Earnings</h4>
											<div class="input-block mb-3">
												<label class="col-form-label" name="ctc">CTC</label>
												<input class="form-control" type="text" name="ctc">
											</div>
											
										</div>
										<div class="col-sm-6">  
											<h4 class="text-primary">Annual</h4>
											<div class="input-block mb-3">
												<label class="col-form-label" name="lpa">LPA</label>
												<input class="form-control" type="text" name="lpa">
											</div> 
										</div>
									</div>
									<div class="submit-section">
										<button class="btn btn-primary submit-btn" name="save">Submit</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
				<!-- /Add Salary Modal -->
	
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
		
		<!-- Select2 JS -->
		<script src="assets/js/select2.min.js"></script>
		
		<!-- Datetimepicker JS -->
		<script src="assets/js/moment.min.js"></script>
		<script src="assets/js/bootstrap-datetimepicker.min.js"></script>
		
		<!-- Datatable JS -->
		<script src="assets/js/jquery.dataTables.min.js"></script>
		<script src="assets/js/dataTables.bootstrap4.min.js"></script>		

		 <!-- Theme Settings JS -->
		<script src="assets/js/layout.js"></script>
		<script src="assets/js/theme-settings.js"></script>
		<script src="assets/js/greedynav.js"></script>
		<!-- Custom JS -->
		<script src="assets/js/app.js"></script>
		
    </body>

</html>