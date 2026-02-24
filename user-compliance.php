<?php
session_start ();
?>

<?php
$leid = $_SESSION["user"];
?>

<?php 
include "connect.php";
?>

<?php
$gid = isset($_GET['eid']) ? $_GET['eid'] : '';
?>

<?php

	if(isset($_POST['update1']))
	{
		$nationality = $_POST['nationality'];
		$marital = $_POST['marital'];
		$supose = $_POST['supose'];
		$child = $_POST['child'];

		$update = mysqli_query($db,"UPDATE personal_info SET nationality='$nationality', marital='$marital', supose='$supose', child='$child' WHERE eid='$leid'");
		header("location:user-profile.php");
	}

	if(isset($_POST['update2']))
	{
		$pname = $_POST['pname'];
		$prel = $_POST['prel'];
		$pnum = $_POST['pnum'];
		$sname = $_POST['sname'];
		$srel = $_POST['srel'];
		$snum = $_POST['snum'];

		$update = mysqli_query($db,"UPDATE emergency_contact SET pname='$pname', prel='$prel', pnum='$pnum', sname='$sname', srel='$srel', snum='$snum' WHERE eid='$leid'");
		header("location:user-profile.php");
	}

	if(isset($_POST['update3']))
	{
		$bname = $_POST['bname'];
		$accno = $_POST['accno'];
		$ifsc = $_POST['ifsc'];
		$pan = $_POST['pan'];

		$update = mysqli_query($db,"UPDATE bank_details SET bname='$bname', accno='$accno', ifsc='$ifsc', pan='$pan' WHERE eid='$leid'");
		header("location:user-profile.php");
	}
?>
<!DOCTYPE html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none">

<head>
    <title>Employee Compliance - BlackStone HRM</title>
	<?php
	include "head.php";
	?>	
	<?php
	include "h1.php";
	?>
		 
    </head>
    <body>
		<!-- Main Wrapper -->
        <div class="main-wrapper">
		
			<!-- Header -->
            
			<!-- /Header -->
			
			<!-- Sidebar -->
               
            <?php
            	$page='compliance';
            	include "nav1.php";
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
								<h3 class="page-title">Compliance</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="user-dashboard.php">Dashboard</a></li>
									<li class="breadcrumb-item active">Compliance</li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /Page Header -->
					
					<?php
					$jetsss=mysqli_query($db,"SELECT * FROM employee WHERE eid='$leid'");
					$rowsss=mysqli_fetch_array($jetsss);
					?>
					
					<div class="card tab-box">
						<div class="row user-tabs">
							<div class="col-lg-12 col-md-12 col-sm-12 line-tabs">
								<ul class="nav nav-tabs nav-tabs-bottom">
									<li class="nav-item"><a href="#policy_management" data-bs-toggle="tab" class="nav-link active">Policy Mnagement</a></li>
									<li class="nav-item"><a href="#Incient_reporting" data-bs-toggle="tab" class="nav-link">Incient Reporting</a></li>
									<li class="nav-item"><a href="#Employee_agreement" data-bs-toggle="tab" class="nav-link">Employee Agreement<small class="text-danger">(Admin Only)</small></a></li>
								</ul>
							</div>
						</div>
					</div>  

					<form method="POST">
									<?php 
									$data = mysqli_query($db,"SELECT * FROM employee WHERE eid='$user'"); 
									$row=mysqli_fetch_array($data);
        							$ename=$row['name'];
        							?>

        							<div class="row">
        								<div class="col-lg-3 col-md-4 col-sm-8 mb-3">
        									<label class="col-form-label">Employee ID <span class="text-danger">*</span></label>
        									<input type="text" name="eid" class="form-control" value="<?php echo $user;?>" readonly>
        								</div>
        								<div class="col-lg-3 col-md-4 col-sm-8 mb-3">
        									<label class="col-form-label">Employee Name <span class="text-danger">*</span></label>
        									<input type="text" name="ename" class="form-control" value="<?php echo $ename;?>" readonly>
        								</div> 
                                    </div> 
                                </form>
					
					      	<!-- Data Security Tab -->
					<div class="tab-content">
						<div id="policy_management" class="pro-overview tab-pane fade show active">
							<div class="row">
								<div class="col-md-6 d-flex">
									<div class="card profile-box flex-fill">
										<div class="card-body">
										<h3 class="card-title">Data Security 
                                        <a href="#" class="edit-icon" data-bs-toggle="modal" data-bs-target="#personal_info_modal">
                                            <i class="fa-solid fa-pencil"></i>
                                        </a>
	                                    <a href="generate_pdf.php?eid=<?php echo $leid; ?>" class="download-icon" data-bs-toggle="modal" data-bs-target="#personal_info_modal" >
                                        <i class="fa-solid fa-download"></i>
                                    </a>
                                    </h3>

										<?php
											$jets1=mysqli_query($db,"SELECT * FROM personal_info WHERE eid='$leid'");
											$row1=mysqli_fetch_array($jets1);
											?>
											<ul class="personal-info">
												<li>
													<div class="title">Basic Salary</div>
													<div class="text"><?php echo $row1['nationality'];?></div>
												</li>
												<li>
													<div class="title">Username</div>
													<div class="text"><?php echo $row1['marital'];?></div>
												</li>
												<li>
													<div class="title">Password</div>
													<div class="text"><?php echo $row1['supose'];?></div>
												</li>
											</ul>
										</div>
									</div>
								</div>
								<div class="col-md-6 d-flex">
									<div class="card profile-box flex-fill">
										<div class="card-body">
											<h3 class="card-title">Healty & Safety <a href="#" class="edit-icon" data-bs-toggle="modal" data-bs-target="#emergency_contact_modal"><i class="fa-solid fa-pencil"></i></a></h3>
											<h5 class="section-title">Primary</h5>
											<?php
											$jets=mysqli_query($db,"SELECT * FROM emergency_contact WHERE eid='$leid'");
											$row=mysqli_fetch_array($jets);
											?>
											<ul class="personal-info">
												<li>
													<div class="title">Name</div>
													<div class="text"><?php echo $row['pname'];?></div>
												</li>
												<li>
													<div class="title">Relationship</div>
													<div class="text"><?php echo $row['prel'];?></div>
												</li>
												<li>
													<div class="title">Phone </div>
													<div class="text"><?php echo $row['pnum'];?></div>
												</li>
											</ul>
											<hr>
											<h5 class="section-title">Secondary</h5>
											<ul class="personal-info">
												<li>
													<div class="title">Name</div>
													<div class="text"><?php echo $row['sname'];?></div>
												</li>
												<li>
													<div class="title">Relationship</div>
													<div class="text"><?php echo $row['srel'];?></div>
												</li>
												<li>
													<div class="title">Phone </div>
													<div class="text"><?php echo $row['snum'];?></div>
												</li>
											</ul>
										</div>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-6 d-flex">
									<div class="card profile-box flex-fill">
										<div class="card-body">
											<h3 class="card-title">Legal <a href="#" class="edit-icon" data-bs-toggle="modal" data-bs-target="#Bank_information_modal"><i class="fa-solid fa-pencil"></i></a></h3>
											<h3 class="card-title"></h3>
											<?php
											$jets2=mysqli_query($db,"SELECT * FROM bank_details WHERE eid='$leid'");
											$row2=mysqli_fetch_array($jets2);
											?>
											<ul class="personal-info">
												<li>
													<div class="title">Bank name</div>
													<div class="text"><?php echo $row2['bname'];?></div>
												</li>
												<li>
													<div class="title">Bank account No.</div>
													<div class="text"><?php echo $row2['accno'];?></div>
												</li>
												<li>
													<div class="title">IFSC Code</div>
													<div class="text"><?php echo $row2['ifsc'];?></div>
												</li>
												<li>
													<div class="title">PAN No</div>
													<div class="text"><?php echo $row2['pan'];?></div>
												</li>
											</ul>
										</div>
									</div>
								</div>
							</div>
						</div>
						<!-- /Data Security Tab -->

						<!-- Incient Reporting Tab --> 

						<div class="tab-pane fade" id="Incient_reporting">
							<div class="row">
							<?php
							$query = mysqli_query($db, "SELECT * FROM task WHERE eid='$leid'");
							while ($rows = mysqli_fetch_assoc($query)){
							?>
							    <div class="col-lg-4 col-sm-6 col-md-4 col-xl-3 d-flex">
							        <div class="card w-100">
							            <div class="card-body">
							                <h4 class="project-title"><?php echo $rows['taskname']; ?></h4><br>
							                <p class="text"><?php echo $rows['tdes']; ?></p>
							                    <div class="pro-deadline m-b-15">
							                        <div class="sub-title">
							                            Project Start Date:
							                        </div>
							                        <div class="text-muted">
							                            <?php echo $rows['tsdate']; ?>
							                        </div><br>
							                        <div class="sub-title">
							                            Project End Date:
							                        </div>
							                        <div class="text-muted">
							                            <?php echo $rows['tedate']; ?>
							                        </div>
							                    </div> 
												<p class="m-b-5">Progress <span class="text-success float-end"><?php echo $rows['sts']; ?>%</span></p>
							                    <div class="progress progress-xs mb-0">
							                        <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $rows['sts']; ?>%;" data-bs-toggle="tooltip" title="<?php echo $rows['sts']; ?>%"></div>
							                    </div>
							                    <div class="dropdown dropdown-action profile-action">
							                        <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
							                        <div class="dropdown-menu dropdown-menu-right">
							                            <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#edit_progress<?php echo $rows['id']; ?>"><i class="fa-solid fa-pencil m-r-5"></i> Progress</a>
							                        </div>
							                    </div> 
							            </div>
							        </div>
							    </div> 

						       <!-- Progress Modal -->
							   <div class="modal fade" id="edit_progress<?php echo $rows['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="progressModalLabel" aria-hidden="true">
					            <div class="modal-dialog" role="document">
					                <div class="modal-content">
					                    <div class="modal-header">
					                        <h5 class="modal-title" id="progressModalLabel">Update Progress</h5>
					                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
					                            <span aria-hidden="true">&times;</span>
					                        </button>
					                    </div>
					                    <div class="modal-body">
					                        <form method="POST" action="update_progress.php">
					                            <div class="form-group">
					                                <label for="progress" class="col-form-label">Progress Status (%)</label>
					                                <input type="number" class="form-control" name="progress" min="0" max="100" required>
					                                <input type="hidden" name="task_id" value="<?php echo $rows['id']; ?>">
					                            </div>
					                            <div class="modal-footer">
					                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
					                                <button type="submit" class="btn btn-primary">Update Progress</button>
					                            </div>
					                        </form>
					                    </div>
					                </div>
					            </div>
					        </div>
				    		<?php
							}
							?>
							</div>
						</div>
						
						<!-- /Incient Reporting Tab -->

						<!-- Employee Agreement Tab -->
						<div class="tab-pane fade" id="Employee_agreement">
							<div class="card">
								<div class="card-body">
									<?php
									if(isset($_POST['save']))
									{
										$basis = $_POST['basis'];
										$amt = $_POST['amt'];
										$type = $_POST['type'];

										$update = mysqli_query($db,"UPDATE basic_salary_info SET basis='$basis', amt='$amt', type='$type' WHERE eid='$leid'");
									}
									?>
									<h3 class="card-title">Agreement & Contract</h3>
									<?php
										$jets2=mysqli_query($db,"SELECT * FROM basic_salary_info WHERE eid='$leid'");
										$row2=mysqli_fetch_array($jets2);
									?>
									<form method="POST">
										<div class="row">
											<div class="col-sm-4">
												<div class="input-block mb-3">
													<label class="col-form-label">Salary basis <span class="text-danger">*</span></label>
													<input type="text" class="form-control" value="<?php echo $row2['basis'];?>" readonly>
											   </div>
											</div>
											<div class="col-sm-4">
												<div class="input-block mb-3">
													<label class="col-form-label">Salary amount <small class="text-muted">per month</small></label>
													<div class="input-group">
														<span class="input-group-text">₹</span>
														<input type="text" class="form-control" placeholder="Type your salary amount" value="<?php echo $row2['amt'];?>" name="amt" readonly>
													</div>
												</div>
											</div>
										</div>

										<div class="submit-section">
											<button class="btn btn-primary submit-btn" type="submit" name="save">Save</button>
										</div>
									</form>
								</div>
							</div>
						</div>
						<!-- /Employee Agreement Tab -->
						
					</div>
                </div>
				<!-- /Page Content -->
							
				<!-- Data Security -->
				<div id="personal_info_modal" class="modal custom-modal fade" role="dialog">
					<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Personal Information</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">

								<form method="POST">
									<div class="row">
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Nationality <span class="text-danger">*</span></label>
												<input class="form-control" type="text" name="nationality" value="">
											</div>
										</div>
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Marital status <span class="text-danger">*</span></label>
												<select class="form-control" name="marital">
													<option></option>
													<option value="Single">Single</option>
													<option value="Married">Married</option>
												</select>
											</div>
										</div>
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Employment of spouse</label>
												<input class="form-control" type="text" name="supose">
											</div>
										</div>
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">No. of children </label>
												<input class="form-control" type="number" name="child">
											</div>
										</div>
									</div>
									<div class="submit-section">
										<button class="btn btn-primary submit-btn" type="submit" name="update1">Submit</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
				<!-- /Data Security -->
				
				<!-- Emergency Contact Modal -->
				<div id="emergency_contact_modal" class="modal custom-modal fade" role="dialog">
					<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Personal Information</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">
								<form method="POST">
									<div class="card">
										<div class="card-body">
											<h3 class="card-title">Primary Contact</h3>
											<div class="row">
												<div class="col-md-6">
													<div class="input-block mb-3">
														<label class="col-form-label">Name <span class="text-danger">*</span></label>
														<input type="text" class="form-control" name="pname" required>
													</div>
												</div>
												<div class="col-md-6">
													<div class="input-block mb-3">
														<label class="col-form-label">Relationship <span class="text-danger">*</span></label>
														<input class="form-control" type="text" name="prel" required>
													</div>
												</div>
												<div class="col-md-6">
													<div class="input-block mb-3">
														<label class="col-form-label">Phone <span class="text-danger">*</span></label>
														<input class="form-control" type="text" name="pnum" required>
													</div>
												</div>
											</div>
										</div>
									</div>
									
									<div class="card">
										<div class="card-body">
											<h3 class="card-title">Secondary Contact</h3>
											<div class="row">
												<div class="col-md-6">
													<div class="input-block mb-3">
														<label class="col-form-label">Name <span class="text-danger">*</span></label>
														<input type="text" class="form-control" name="sname">
													</div>
												</div>
												<div class="col-md-6">
													<div class="input-block mb-3">
														<label class="col-form-label">Relationship <span class="text-danger">*</span></label>
														<input class="form-control" type="text" name="srel">
													</div>
												</div>
												<div class="col-md-6">
													<div class="input-block mb-3">
														<label class="col-form-label">Phone <span class="text-danger">*</span></label>
														<input class="form-control" type="text" name="snum">
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="submit-section">
										<button class="btn btn-primary submit-btn" type="submit" name="update2">Submit</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
				<!-- /Emergency Contact Modal -->  
				
				<!-- Bank information Modal -->
				<div id="Bank_information_modal" class="modal custom-modal fade" role="dialog">
					<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h5 class="modal-title">Personal Information</h5>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">

								<form method="POST">
									<div class="row">
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Bank Name <span class="text-danger">*</span></label>
												<input class="form-control" type="text" name="bname" value="">
											</div>
										</div>
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">Bank Acc. No</label>
												<input class="form-control" type="text" name="accno">
											</div>
										</div>
										
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">IFSC Code</label>
												<input class="form-control" type="text" name="ifsc">
											</div>
										</div>
										<div class="col-md-6">
											<div class="input-block mb-3">
												<label class="col-form-label">PAN No. </label>
												<input class="form-control" type="text" name="pan">
											</div>
										</div>
									</div>
									<div class="submit-section">
										<button class="btn btn-primary submit-btn" type="submit" name="update3">Submit</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
				<!-- Bank information Modal -->
				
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
		
		<!-- Tagsinput JS -->
		<script src="assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.min.js"></script>

		 <!-- Theme Settings JS -->
		<script src="assets/js/layout.js"></script>
		<script src="assets/js/theme-settings.js"></script>
		<script src="assets/js/greedynav.js"></script>
		<!-- Custom JS -->
		<script src="assets/js/app.js"></script>
		
    </body>
</html>
